<?php
$pageTitle = 'Overview';
require __DIR__ . '/layouts/header.php';
?>

<!-- Gallery Mist Hero Banner dengan Ornamen Line-Art Halus -->
<div class="gallery-mist-banner rounded-2xl border border-zinc-200/90 p-7 sm:p-9 mb-8 relative overflow-hidden shadow-xs">
    <!-- Ornamen Garis Organik di Sisi Kanan -->
    <svg class="hidden sm:block absolute right-0 top-0 h-full w-80 text-zinc-300/70 pointer-events-none" viewBox="0 0 320 200" fill="none">
        <path d="M240 -20 C190 60, 290 110, 210 220" stroke="currentColor" stroke-width="1"/>
        <path d="M285 -10 C225 75, 315 130, 245 220" stroke="currentColor" stroke-width="0.8"/>
        <circle cx="245" cy="82" r="38" stroke="currentColor" stroke-width="0.8" stroke-dasharray="3 3"/>
        <circle cx="245" cy="82" r="3" fill="#b91c1c" fill-opacity="0.55"/>
    </svg>

    <div class="relative z-10 flex flex-col sm:flex-row sm:items-end justify-between gap-6">
        <div>
            <div class="flex items-center gap-2.5 mb-3">
                <span class="studio-seal text-[9px] font-bold px-1.5 py-0.5">01</span>
                <span class="text-[11px] font-mono-code uppercase tracking-widest text-zinc-400">
                    STUDIO OVERVIEW &bull; <?= strtoupper(date('d M Y')) ?>
                </span>
            </div>
            <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-zinc-900">
                Ringkasan <span class="font-editorial-serif italic font-normal text-4xl sm:text-5xl text-zinc-500">Operasional.</span>
            </h1>
            <p class="text-xs text-zinc-500 mt-2 max-w-md leading-relaxed">
                Pantau ketersediaan koleksi buket, antrean pesanan aktif, dan akumulasi pendapatan studio hari ini.
            </p>
        </div>

        <div class="flex items-center gap-2.5">
            <a href="<?= e(url('products')) ?>"
               class="px-4 py-2.5 rounded-xl bg-white border border-zinc-200 hover:border-zinc-900 text-zinc-800 text-xs font-mono-code uppercase tracking-wider transition">
                Katalog
            </a>
            <a href="<?= e(url('orders')) ?>"
               class="px-5 py-2.5 rounded-xl bg-zinc-900 hover:bg-zinc-800 text-white text-xs font-mono-code uppercase tracking-wider shadow-xs transition">
                + Kelola Pesanan
            </a>
        </div>
    </div>
</div>

<!-- 4 Kartu Statistik Floating dengan Garis Tipis Vertikal -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    <div class="gallery-card bg-white rounded-2xl border border-zinc-200/90 p-5 flex flex-col justify-between">
        <div class="flex items-center justify-between">
            <span class="text-[10px] font-mono-code uppercase tracking-widest text-zinc-400">Catalog</span>
            <span class="text-[10px] font-mono-code text-zinc-300">01</span>
        </div>
        <div class="mt-4 pl-3 border-l border-zinc-300">
            <p class="text-2xl font-extrabold tracking-tight text-zinc-900"><?= (int) $stats['total_products'] ?></p>
            <p class="text-xs text-zinc-500 mt-0.5">Varian Produk Buket</p>
        </div>
    </div>

    <div class="gallery-card bg-white rounded-2xl border border-zinc-200/90 p-5 flex flex-col justify-between">
        <div class="flex items-center justify-between">
            <span class="text-[10px] font-mono-code uppercase tracking-widest text-zinc-400">Orders</span>
            <span class="text-[10px] font-mono-code text-zinc-300">02</span>
        </div>
        <div class="mt-4 pl-3 border-l border-zinc-300">
            <p class="text-2xl font-extrabold tracking-tight text-zinc-900"><?= (int) $stats['total_orders'] ?></p>
            <p class="text-xs text-zinc-500 mt-0.5">Total Transaksi Masuk</p>
        </div>
    </div>

    <div class="gallery-card bg-white rounded-2xl border border-zinc-200/90 p-5 flex flex-col justify-between">
        <div class="flex items-center justify-between">
            <span class="text-[10px] font-mono-code uppercase tracking-widest text-zinc-400">Active Queue</span>
            <span class="studio-seal text-[8px] px-1 py-0.2">LIVE</span>
        </div>
        <div class="mt-4 pl-3 border-l border-red-300">
            <p class="text-2xl font-extrabold tracking-tight text-zinc-900"><?= (int) $stats['pending_orders'] ?></p>
            <p class="text-xs text-zinc-500 mt-0.5">Menunggu / Diproses</p>
        </div>
    </div>

    <div class="gallery-card bg-white rounded-2xl border border-zinc-200/90 p-5 flex flex-col justify-between">
        <div class="flex items-center justify-between">
            <span class="text-[10px] font-mono-code uppercase tracking-widest text-zinc-400">Revenue</span>
            <span class="text-[10px] font-mono-code text-zinc-300">04</span>
        </div>
        <div class="mt-4 pl-3 border-l border-zinc-900">
            <p class="text-xl font-extrabold tracking-tight text-zinc-900">
                Rp <?= number_format((float) $stats['revenue'], 0, ',', '.') ?>
            </p>
            <p class="text-xs text-zinc-500 mt-0.5">Akumulasi Pendapatan</p>
        </div>
    </div>
</div>

<!-- Tabel Pesanan Terbaru -->
<div class="bg-white rounded-2xl border border-zinc-200/90 overflow-hidden">
    <div class="px-6 py-4 border-b border-zinc-100 flex items-center justify-between">
        <div class="flex items-center gap-2.5">
            <span class="w-1.5 h-1.5 rounded-full bg-zinc-900"></span>
            <h2 class="text-xs font-mono-code uppercase tracking-widest font-bold text-zinc-800">Pesanan Terbaru</h2>
        </div>
        <a href="<?= e(url('orders')) ?>" class="text-xs font-mono-code text-zinc-500 hover:text-zinc-900 transition">
            Lihat Semua &rarr;
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-zinc-50/70 border-b border-zinc-100 text-zinc-400 font-mono-code uppercase text-[10px] tracking-wider">
                <tr>
                    <th class="px-6 py-3.5">Kode Pesanan</th>
                    <th class="px-6 py-3.5">Pelanggan</th>
                    <th class="px-6 py-3.5">Tanggal</th>
                    <th class="px-6 py-3.5">Total Harga</th>
                    <th class="px-6 py-3.5">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-100">
                <?php foreach ($recentOrders as $order): ?>
                <?php
                    $badgeClass = match ($order['status']) {
                        'Selesai'    => 'bg-zinc-900 text-white border-zinc-900',
                        'Diproses'   => 'bg-zinc-100 text-zinc-800 border-zinc-300',
                        'Dibatalkan' => 'bg-white text-zinc-400 border-zinc-200 line-through',
                        default      => 'bg-white text-zinc-800 border-zinc-300',
                    };
                ?>
                <tr class="hover:bg-zinc-50/80 transition">
                    <td class="px-6 py-3.5 font-mono-code text-xs font-bold text-zinc-900"><?= e($order['order_code']) ?></td>
                    <td class="px-6 py-3.5 font-medium text-zinc-800"><?= e($order['customer_name']) ?></td>
                    <td class="px-6 py-3.5 font-mono-code text-xs text-zinc-400"><?= date('d M Y', strtotime($order['created_at'])) ?></td>
                    <td class="px-6 py-3.5 font-mono-code text-xs font-semibold text-zinc-900">
                        Rp <?= number_format((float) $order['total_price'], 0, ',', '.') ?>
                    </td>
                    <td class="px-6 py-3.5">
                        <span class="inline-block px-2.5 py-0.5 rounded-full border text-[10px] font-mono-code uppercase tracking-wider <?= $badgeClass ?>">
                            <?= e($order['status']) ?>
                        </span>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Floating Widget Live Chat CS AI -->
<div id="cs-chat-widget" class="fixed bottom-6 right-6 z-40">
    <!-- Panel Chat (Tersembunyi Awalnya) -->
    <div id="cs-chat-panel" class="hidden mb-3 w-[340px] sm:w-[380px] bg-white rounded-2xl border border-zinc-300 shadow-2xl overflow-hidden flex flex-col">
        <!-- Header Widget -->
        <div class="bg-zinc-900 text-white px-5 py-4 flex items-center justify-between">
            <div class="flex items-center gap-2.5">
                <span class="studio-seal bg-white text-[9px] font-bold px-1.5 py-0.5">AI</span>
                <div>
                    <p class="text-xs font-bold tracking-tight">CS Assistant — flowerdhistoire</p>
                    <p class="text-[10px] font-mono-code text-zinc-400">Live Catalog Sync &bull; Max <?= (int) env('CHAT_RATE_LIMIT_PER_MIN', '5') ?> msg/min</p>
                </div>
            </div>
            <button type="button" id="close-chat-btn" class="text-zinc-400 hover:text-white text-lg leading-none px-1">&times;</button>
        </div>

        <!-- Area Pesan -->
        <div id="cs-chat-messages" class="p-4 h-80 overflow-y-auto space-y-3 bg-zinc-50/70 text-xs">
            <div class="bg-white border border-zinc-200 rounded-2xl rounded-tl-xs p-3.5 text-zinc-700 leading-relaxed shadow-2xs">
                Halo! Saya asisten CS <strong>flowerdhistoire.ktb</strong>. Tanyakan stok buket, rekomendasi acara, atau harga katalog terbaru di sini.
            </div>
        </div>

        <!-- Quick Prompts -->
        <div class="px-3.5 py-2 bg-white border-t border-zinc-100 flex gap-1.5 overflow-x-auto">
            <button type="button" class="quick-prompt shrink-0 px-2.5 py-1 rounded-full border border-zinc-200 hover:border-zinc-900 text-[10px] font-mono-code text-zinc-600 transition">
                Rekomendasi buket wisuda?
            </button>
            <button type="button" class="quick-prompt shrink-0 px-2.5 py-1 rounded-full border border-zinc-200 hover:border-zinc-900 text-[10px] font-mono-code text-zinc-600 transition">
                Cek stok & harga semua produk
            </button>
        </div>

        <!-- Input Form -->
        <form id="cs-chat-form" class="p-3 bg-white border-t border-zinc-200 flex items-center gap-2">
            <input type="text" id="cs-chat-input" maxlength="500" required
                   placeholder="Ketik pertanyaan pelanggan..."
                   class="flex-1 px-3.5 py-2 rounded-xl border border-zinc-200 text-xs focus:outline-none focus:border-zinc-900">
            <button type="submit" id="cs-chat-submit"
                    class="px-4 py-2 rounded-xl bg-zinc-900 hover:bg-zinc-800 text-white text-[11px] font-mono-code uppercase transition disabled:opacity-50">
                Kirim
            </button>
        </form>
    </div>

    <!-- Tombol Floating Bubble -->
    <button type="button" id="toggle-chat-btn"
            class="ml-auto flex items-center gap-2.5 px-4 py-3 rounded-full bg-zinc-900 hover:bg-zinc-800 text-white shadow-lg border border-zinc-700 transition">
        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
        <span class="text-xs font-mono-code uppercase tracking-wider font-bold">CS Live Chat</span>
    </button>
</div>

<script>
const chatPanel    = document.getElementById('cs-chat-panel');
const toggleBtn    = document.getElementById('toggle-chat-btn');
const closeBtn     = document.getElementById('close-chat-btn');
const chatForm     = document.getElementById('cs-chat-form');
const chatInput    = document.getElementById('cs-chat-input');
const chatSubmit   = document.getElementById('cs-chat-submit');
const chatMessages = document.getElementById('cs-chat-messages');
const csrfToken    = <?= json_encode(csrf_token()) ?>;

let historyLoaded = false;

function appendMessage(sender, text, isError = false) {
    const wrapper = document.createElement('div');
    wrapper.className = sender === 'user' ? 'flex justify-end' : 'flex justify-start';

    const bubble = document.createElement('div');
    if (sender === 'user') {
        bubble.className = 'max-w-[82%] bg-zinc-900 text-white rounded-2xl rounded-tr-xs px-3.5 py-2.5 leading-relaxed whitespace-pre-line';
    } else if (isError) {
        bubble.className = 'max-w-[85%] bg-red-50 border border-red-200 text-red-700 rounded-2xl rounded-tl-xs px-3.5 py-2.5 leading-relaxed';
    } else {
        bubble.className = 'max-w-[85%] bg-white border border-zinc-200 text-zinc-800 rounded-2xl rounded-tl-xs px-3.5 py-2.5 leading-relaxed whitespace-pre-line shadow-2xs';
    }

    bubble.textContent = text;
    wrapper.appendChild(bubble);
    chatMessages.appendChild(wrapper);
    chatMessages.scrollTop = chatMessages.scrollHeight;
}

async function loadChatHistory() {
    if (historyLoaded) return;
    historyLoaded = true;
    try {
        const res = await fetch('index.php?route=chat-history');
        const data = await res.json();
        if (data.status === 'ok' && Array.isArray(data.history)) {
            data.history.forEach(item => {
                appendMessage('user', item.user_message);
                appendMessage('bot', item.bot_reply);
            });
        }
    } catch (e) {
        // Abaikan jika riwayat gagal dimuat
    }
}

toggleBtn.addEventListener('click', () => {
    chatPanel.classList.toggle('hidden');
    if (!chatPanel.classList.contains('hidden')) {
        loadChatHistory();
        chatInput.focus();
    }
});

closeBtn.addEventListener('click', () => {
    chatPanel.classList.add('hidden');
});

document.querySelectorAll('.quick-prompt').forEach(btn => {
    btn.addEventListener('click', () => {
        chatInput.value = btn.textContent.trim();
        chatForm.dispatchEvent(new Event('submit'));
    });
});

chatForm.addEventListener('submit', async (e) => {
    e.preventDefault();
    const message = chatInput.value.trim();
    if (!message) return;

    appendMessage('user', message);
    chatInput.value = '';
    chatInput.disabled = true;
    chatSubmit.disabled = true;
    chatSubmit.textContent = '...';

    try {
        const res = await fetch('index.php?route=chat-send', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-Token': csrfToken
            },
            body: JSON.stringify({ message })
        });
        const data = await res.json();

        if (data.status === 'ok') {
            appendMessage('bot', data.reply);
        } else {
            appendMessage('bot', data.message || 'Terjadi kesalahan pada bot.', true);
        }
    } catch (err) {
        appendMessage('bot', 'Koneksi terputus saat menghubungi CS AI.', true);
    } finally {
        chatInput.disabled = false;
        chatSubmit.disabled = false;
        chatSubmit.textContent = 'Kirim';
        chatInput.focus();
    }
});
</script>

<?php require __DIR__ . '/layouts/footer.php'; ?>