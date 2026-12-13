<?php

require_once __DIR__ . '/../../config/database.php';

class AiChatService
{
    private PDO $db;
    private int $rateLimitPerMinute;

    public function __construct()
    {
        $this->db = Database::getConnection();
        $this->rateLimitPerMinute = max(1, (int) env('CHAT_RATE_LIMIT_PER_MIN', '5'));
    }

    public function getRecentHistory(int $userId, int $limit = 15): array
    {
        $stmt = $this->db->prepare(
            'SELECT user_message, bot_reply, created_at
             FROM chat_logs
             WHERE user_id = :uid
             ORDER BY id DESC
             LIMIT :lim'
        );
        $stmt->bindValue(':uid', $userId, PDO::PARAM_INT);
        $stmt->bindValue(':lim', $limit, PDO::PARAM_INT);
        $stmt->execute();

        return array_reverse($stmt->fetchAll());
    }

    public function handleMessage(int $userId, string $sessionKey, string $userMessage): array
    {
        $userMessage = trim($userMessage);

        if ($userMessage === '') {
            return ['error' => 'Pesan tidak boleh kosong.', 'code' => 400];
        }

        if (mb_strlen($userMessage) > 500) {
            return ['error' => 'Pesan terlalu panjang, maksimal 500 karakter.', 'code' => 400];
        }

        $usedThisMinute = $this->countRecentMessages($sessionKey);
        if ($usedThisMinute >= $this->rateLimitPerMinute) {
            return [
                'error' => "Batas kirim tercapai, maksimal {$this->rateLimitPerMinute} pesan per menit. Tunggu sebentar ya.",
                'code'  => 429,
            ];
        }

        $catalogContext = $this->buildCatalogContextFromDatabase();
        $apiResult = $this->requestAiReply($userMessage, $catalogContext);

        if (isset($apiResult['error'])) {
            return ['error' => $apiResult['error'], 'code' => 502];
        }

        $botReply = $apiResult['reply'];

        $stmt = $this->db->prepare(
            'INSERT INTO chat_logs (user_id, session_key, user_message, bot_reply)
             VALUES (:uid, :skey, :umsg, :breply)'
        );
        $stmt->execute([
            ':uid'    => $userId,
            ':skey'   => $sessionKey,
            ':umsg'   => $userMessage,
            ':breply' => $botReply,
        ]);

        $remaining = max(0, $this->rateLimitPerMinute - ($usedThisMinute + 1));

        return [
            'reply'     => $botReply,
            'remaining' => $remaining,
            'limit'     => $this->rateLimitPerMinute,
        ];
    }

    private function countRecentMessages(string $sessionKey): int
    {
        $stmt = $this->db->prepare(
            'SELECT COUNT(*) FROM chat_logs
             WHERE session_key = :skey
               AND created_at >= (NOW() - INTERVAL 1 MINUTE)'
        );
        $stmt->execute([':skey' => $sessionKey]);
        return (int) $stmt->fetchColumn();
    }

    private function buildCatalogContextFromDatabase(): string
    {
        $stmt = $this->db->query(
            'SELECT sku, name, category, price, stock, description
             FROM products
             ORDER BY category ASC, name ASC'
        );
        $products = $stmt->fetchAll();

        if (empty($products)) {
            return "Saat ini katalog produk sedang kosong.";
        }

        $lines = ["DAFTAR KATALOG PRODUK FLOWERDHISTOIRE.KTB REAL-TIME DARI DATABASE:"];
        foreach ($products as $p) {
            $harga = number_format((float) $p['price'], 0, ',', '.');
            $stokStatus = (int) $p['stock'] > 0 ? "Tersedia {$p['stock']} unit" : "HABIS";
            $desc = $p['description'] ?: '-';
            $lines[] = "- [{$p['sku']}] {$p['name']} | Kategori: {$p['category']} | Harga: Rp {$harga} | Stok: {$stokStatus} | Detail: {$desc}";
        }

        return implode("\n", $lines);
    }

    private function buildSystemPrompt(string $catalogContext): string
    {
        return "Kamu adalah asisten Customer Service virtual untuk toko bunga UMKM 'flowerdhistoire.ktb'. "
            . "Jawab pertanyaan dengan ramah, ringkas, dan sopan dalam Bahasa Indonesia. "
            . "Gunakan HANYA data katalog resmi berikut untuk menjawab soal harga, stok, dan rekomendasi produk. "
            . "Jangan mengarang produk atau harga di luar daftar ini. Jika stok habis, sampaikan dengan jujur dan sarankan alternatif yang tersedia.\n\n"
            . $catalogContext;
    }

    private function requestAiReply(string $userMessage, string $catalogContext): array
    {
        $apiKey   = env('AI_API_KEY', '');
        $provider = strtolower((string) env('AI_PROVIDER', 'groq'));

        if ($apiKey === '' || str_contains($apiKey, 'ISI_API_KEY') || str_contains($apiKey, 'TEMPEL_KEY')) {
            return ['error' => 'API Key AI belum diisi di file .env.'];
        }

        if ($provider === 'groq' || str_starts_with($apiKey, 'gsk_')) {
            return $this->callGroqApi($apiKey, $userMessage, $catalogContext);
        }

        return $this->callGeminiApi($apiKey, $userMessage, $catalogContext);
    }

    private function callGroqApi(string $apiKey, string $userMessage, string $catalogContext): array
    {
        $model = env('AI_MODEL', 'openai/gpt-oss-20b');
        if (!str_contains($model, '/')) {
            $model = 'openai/gpt-oss-20b';
        }

        $endpoint = 'https://api.groq.com/openai/v1/chat/completions';
        $payload = json_encode([
            'model'    => $model,
            'messages' => [
                ['role' => 'system', 'content' => $this->buildSystemPrompt($catalogContext)],
                ['role' => 'user', 'content' => $userMessage],
            ],
            'temperature' => 0.5,
            'max_tokens'  => 450,
        ]);

        $ch = curl_init($endpoint);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST           => true,
            CURLOPT_HTTPHEADER     => [
                'Content-Type: application/json',
                'Authorization: Bearer ' . $apiKey,
            ],
            CURLOPT_POSTFIELDS     => $payload,
            CURLOPT_TIMEOUT        => 20,
            CURLOPT_SSL_VERIFYPEER => false,
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlErr  = curl_error($ch);
        curl_close($ch);

        if ($response === false) {
            return ['error' => 'Gagal terhubung ke server Groq: ' . $curlErr];
        }

        $decoded = json_decode($response, true);
        if ($httpCode !== 200) {
            $apiMsg = $decoded['error']['message'] ?? "HTTP {$httpCode}";
            return ['error' => 'API Groq menolak permintaan: ' . $apiMsg];
        }

        $replyText = $decoded['choices'][0]['message']['content'] ?? null;
        if (!$replyText) {
            return ['error' => 'Bot AI belum mengembalikan jawaban.'];
        }

        return ['reply' => trim($replyText)];
    }

    private function callGeminiApi(string $apiKey, string $userMessage, string $catalogContext): array
    {
        $model    = env('AI_MODEL', 'gemini-2.5-flash');
        $endpoint = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key=" . urlencode($apiKey);

        $payload = json_encode([
            'systemInstruction' => [
                'parts' => [['text' => $this->buildSystemPrompt($catalogContext)]],
            ],
            'contents' => [
                [
                    'role'  => 'user',
                    'parts' => [['text' => $userMessage]],
                ],
            ],
            'generationConfig' => [
                'temperature'     => 0.5,
                'maxOutputTokens' => 450,
            ],
        ]);

        $ch = curl_init($endpoint);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST           => true,
            CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
            CURLOPT_POSTFIELDS     => $payload,
            CURLOPT_TIMEOUT        => 20,
            CURLOPT_SSL_VERIFYPEER => false,
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlErr  = curl_error($ch);
        curl_close($ch);

        if ($response === false) {
            return ['error' => 'Gagal terhubung ke server Gemini: ' . $curlErr];
        }

        $decoded = json_decode($response, true);
        if ($httpCode !== 200) {
            $apiMsg = $decoded['error']['message'] ?? "HTTP {$httpCode}";
            return ['error' => 'API Gemini menolak permintaan: ' . $apiMsg];
        }

        $replyText = $decoded['candidates'][0]['content']['parts'][0]['text'] ?? null;
        if (!$replyText) {
            return ['error' => 'Bot AI belum mengembalikan jawaban.'];
        }

        return ['reply' => trim($replyText)];
    }
}