<?php

require_once __DIR__ . '/../Services/AiChatService.php';

class ChatController
{
    private AiChatService $chatService;

    public function __construct()
    {
        $this->chatService = new AiChatService();
    }

    public function history(): void
    {
        header('Content-Type: application/json; charset=UTF-8');

        if (empty($_SESSION['user'])) {
            http_response_code(401);
            echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
            exit;
        }

        $userId  = (int) $_SESSION['user']['id'];
        $history = $this->chatService->getRecentHistory($userId, 15);

        echo json_encode([
            'status'  => 'ok',
            'history' => $history,
            'limit'   => (int) env('CHAT_RATE_LIMIT_PER_MIN', '5'),
        ]);
        exit;
    }

    public function send(): void
    {
        header('Content-Type: application/json; charset=UTF-8');

        if (empty($_SESSION['user'])) {
            http_response_code(401);
            echo json_encode(['status' => 'error', 'message' => 'Silakan login terlebih dahulu.']);
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['status' => 'error', 'message' => 'Method tidak diizinkan.']);
            exit;
        }

        $csrfHeader = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? ($_POST['csrf_token'] ?? '');
        if (!verify_csrf($csrfHeader)) {
            http_response_code(403);
            echo json_encode(['status' => 'error', 'message' => 'Token keamanan CSRF tidak valid.']);
            exit;
        }

        $rawInput = file_get_contents('php://input');
        $jsonData = json_decode($rawInput, true);
        $message  = is_array($jsonData) ? ($jsonData['message'] ?? '') : ($_POST['message'] ?? '');

        $userId     = (int) $_SESSION['user']['id'];
        $sessionKey = 'user_' . $userId;

        $result = $this->chatService->handleMessage($userId, $sessionKey, (string) $message);

        if (isset($result['error'])) {
            http_response_code($result['code'] ?? 400);
            echo json_encode([
                'status'  => 'error',
                'message' => $result['error'],
            ]);
            exit;
        }

        echo json_encode([
            'status'    => 'ok',
            'reply'     => $result['reply'],
            'remaining' => $result['remaining'],
            'limit'     => $result['limit'],
        ]);
        exit;
    }
}