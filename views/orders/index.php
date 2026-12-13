<?php
$pageTitle = 'Pesanan & Riwayat';
$isAdmin = ($user['role'] ?? '') === 'admin';
require __DIR__ . '/../layouts/header.php';
?>

<div class="gallery-mist-banner rounded-2xl border border-zinc-200/90 p-7 sm:p-9 mb-6 relative overflow-hidden">
    <svg class="hidden sm:block absolute right-4 top-0 h-full w-64 text-zinc-300/60 pointer-events-none" viewBox="0 0 260 180" fill="none">
        <path d="M210 -10 C170 65, 250 115, 190 190" stroke="currentColor" stroke-width="1"/>
        <circle cx="205" cy="90" r="34" stroke="currentColor" stroke-width="0.8" stroke-dasharray="3 3"/>
        <circle cx="205" cy="90" r="3" fill="#b91c1c" fill-opacity="0.5"/>
    </svg>

    <div class="relative z-10 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div>
            <div class="flex items-center gap-2.5 mb-2.5">
                <span class="studio-seal text-[9px] font-bold px-1.5 py-0.5">03</span>
                <span class="text-[11px] font-mono-code uppercase tracking-widest text-zinc-400">
                    ORDER LEDGER &bull; <?= count($orders) ?> RECORDS
                </span>
            </div>
            <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-zinc-900">
                Pesanan & <span class="font-editorial-serif italic font-normal text-4xl sm:text-5xl text-zinc-500">Riwayat.</span>
            </h1>
            <p class="text-xs text-zinc-500 mt-1.5">
                Kelola transaksi pelanggan, konfirmasi instan ke WhatsApp, dan ekspor laporan CSV.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            <a href="<?= e(url('order-export', ['q' => $keyword, 'status' => $statusFilter, 'sort' => $sortBy])) ?>"
               class="px-4 py-2.5 rounded-xl bg-white border border-zinc-200 hover:border-zinc-900 text-zinc-800 text-xs font-mono-code uppercase tracking-wider transition">
                &darr; Ekspor CSV
            </a>
            <a href="<?= e(url('order-create')) ?>"
               class="px-5 py-2.5 rounded-xl bg-zinc-900 hover:bg-zinc-800 text-white text-xs font-mono-code uppercase tracking-wider transition">
                + Buat Pesanan
            </a>
        </div>
    </div>
</div>

<!-- Filter, Pencarian & Pengurutan -->
<form method="GET" action="index.php" class="bg-white rounded-2xl border border-zinc-200/90 p-4 mb-6">
    <input type="hidden" name="route" value="orders">
    <div class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-center">
        <div class="sm:col-span-5">
            <input type="text" name="q" value="<?= e($keyword) ?>"
                   placeholder="Cari kode pesanan, nama pelanggan, WA, atau buket..."
                   class="w-full px-3.5 py-2 rounded-xl border border-zinc-200 text-xs focus:outline-none focus:border-zinc-900">
        </div>
        <div class="sm:col-span-3">
            <select name="status" class="w-full px-3 py-2 rounded-xl border border-zinc-200 text-xs bg-white focus:outline-none focus:border-zinc-900">
                <option value="ALL" <?= $statusFilter === 'ALL' ? 'selected' : '' ?>>Semua Status</option>
                <?php foreach (['Menunggu', 'Diproses', 'Selesai', 'Dibatalkan'] as $st): ?>
                    <option value="<?= e($st) ?>" <?= $statusFilter === $st ? 'selected' : '' ?>>Status: <?= e($st) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="sm:col-span-3">
            <select name="sort" class="w-full px-3 py-2 rounded-xl border border-zinc-200 text-xs bg-white focus:outline-none focus:border-zinc-900">
                <option value="date_desc" <?= $sortBy === 'date_desc' ? 'selected' : '' ?>>Urut: Terbaru (Merge Sort)</option>
                <option value="date_asc" <?= $sortBy === 'date_asc' ? 'selected' : '' ?>>Urut: Terlama</option>
                <option value="total_desc" <?= $sortBy === 'total_desc' ? 'selected' : '' ?>>Urut: Total Tertinggi</option>
                <option value="total_asc" <?= $sortBy === 'total_asc' ? 'selected' : '' ?>>Urut: Total Terendah</option>
                <option value="name_asc" <?= $sortBy === 'name_asc' ? 'selected' : '' ?>>Urut: Pelanggan A–Z</option>
            </select>
        </div>
        <div class="sm:col-span-1">
            <button type="submit"
                    class="w-full py-2 px-3 rounded-xl bg-zinc-900 hover:bg-zinc-800 text-white text-xs font-mono-code uppercase transition">
                Go
            </button>
        </div>
    </div>
    <div class="mt-2.5 pt-2.5 border-t border-zinc-100 flex flex-wrap items-center justify-between text-[10px] font-mono-code text-zinc-400">
        <span>ALGORITHM: HASH MAP GROUPING + LINEAR SEARCH + MERGE SORT O(n log n)</span>
        <?php if ($keyword !== '' || $statusFilter !== 'ALL'): ?>
            <a href="<?= e(url('orders')) ?>" class="text-zinc-700 underline">Reset Filter</a>
        <?php endif; ?>
    </div>
</form>

<!-- Daftar Kartu Riwayat Pesanan -->
<div class="space-y-4">
    <?php if (empty($orders)): ?>
        <div class="bg-white rounded-2xl border border-zinc-200 p-10 text-center">
            <p class="font-editorial-serif italic text-2xl text-zinc-500">Tidak ada pesanan yang cocok.</p>
            <p class="text-xs text-zinc-400 mt-1">Ubah kata kunci pencarian atau buat pesanan baru.</p>
        </div>
    <?php endif; ?>

    <?php foreach ($orders as $order): ?>
    <div class="gallery-card bg-white rounded-2xl border border-zinc-200/90 p-5 sm:p-6">
        <div class="flex flex-col lg:flex-row lg:items-start justify-between gap-4 pb-4 border-b border-zinc-100">
            <div>
                <div class="flex flex-wrap items-center gap-2.5">
                    <span class="font-mono-code text-xs font-bold text-zinc-900 bg-zinc-100 px-2.5 py-1 rounded-lg">
                        <?= e($order['order_code']) ?>
                    </span>
                    <span class="text-xs font-mono-code text-zinc-400">
                        <?= date('d M Y, H:i', strtotime($order['created_at'])) ?>
                    </span>
                </div>
                <h2 class="text-lg font-bold text-zinc-900 mt-2">
                    <?= e($order['customer_name']) ?>
                    <span class="text-xs font-mono-code font-normal text-zinc-500 ml-1.5">(+<?= e($order['customer_phone']) ?>)</span>
                </h2>
                <?php if (!empty($order['notes'])): ?>
                    <p class="text-xs text-zinc-500 mt-1 italic">Catatan: "<?= e($order['notes']) ?>"</p>
                <?php endif; ?>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <form action="<?= e(url('order-status')) ?>" method="POST" class="flex items-center gap-1.5">
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                    <input type="hidden" name="order_id" value="<?= (int) $order['id'] ?>">
                    <select name="status" onchange="this.form.submit()"
                            class="px-3 py-1.5 rounded-xl border border-zinc-300 text-xs font-mono-code bg-white focus:outline-none focus:border-zinc-900">
                        <?php foreach (['Menunggu', 'Diproses', 'Selesai', 'Dibatalkan'] as $st): ?>
                            <option value="<?= e($st) ?>" <?= $order['status'] === $st ? 'selected' : '' ?>><?= e($st) ?></option>
                        <?php endforeach; ?>
                    </select>
                </form>

                <a href="<?= e($order['wa_link']) ?>" target="_blank" rel="noopener noreferrer"
                   class="px-3.5 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-mono-code uppercase tracking-wider transition">
                    Kirim ke WA &nearr;
                </a>

                <?php if ($isAdmin): ?>
                    <form action="<?= e(url('order-delete')) ?>" method="POST"
                          onsubmit="return confirm('Hapus pesanan <?= e($order['order_code']) ?>?');">
                        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                        <input type="hidden" name="order_id" value="<?= (int) $order['id'] ?>">
                        <button type="submit"
                                class="px-3 py-1.5 rounded-xl border border-zinc-200 hover:border-red-600 hover:text-red-600 text-zinc-500 text-xs font-mono-code uppercase transition">
                            Hapus
                        </button>
                    </form>
                <?php endif; ?>
            </div>
        </div>

        <div class="pt-4 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <ul class="space-y-1.5 text-xs text-zinc-600">
                <?php foreach ($order['items'] as $item): ?>
                    <li class="flex items-center gap-2">
                        <span class="w-1.5 h-1.5 rounded-full bg-zinc-400"></span>
                        <span class="font-medium text-zinc-800"><?= e($item['product_name']) ?></span>
                        <span class="font-mono-code text-zinc-400">x<?= (int) $item['quantity'] ?></span>
                        <span class="font-mono-code text-zinc-500">(Rp <?= number_format((float) $item['subtotal'], 0, ',', '.') ?>)</span>
                    </li>
                <?php endforeach; ?>
            </ul>

            <div class="text-left sm:text-right border-t sm:border-t-0 pt-3 sm:pt-0 border-zinc-100">
                <span class="text-[10px] font-mono-code uppercase tracking-widest text-zinc-400 block">Total Tagihan</span>
                <span class="font-mono-code text-base font-extrabold text-zinc-900">
                    Rp <?= number_format((float) $order['total_price'], 0, ',', '.') ?>
                </span>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>