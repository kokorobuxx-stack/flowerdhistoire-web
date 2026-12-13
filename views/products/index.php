<?php
$pageTitle = 'Katalog Produk';
$isAdmin = ($user['role'] ?? '') === 'admin';
$categories = array_unique(array_column($products, 'category'));
require __DIR__ . '/../layouts/header.php';
?>

<!-- Header Galeri Katalog -->
<div class="gallery-mist-banner rounded-2xl border border-zinc-200/90 p-7 sm:p-9 mb-6 relative overflow-hidden">
    <svg class="hidden sm:block absolute right-4 top-0 h-full w-64 text-zinc-300/60 pointer-events-none" viewBox="0 0 260 180" fill="none">
        <path d="M180 180 C180 110, 220 60, 250 20" stroke="currentColor" stroke-width="1"/>
        <path d="M180 130 C150 110, 130 85, 135 55 C160 65, 175 95, 180 130 Z" stroke="currentColor" stroke-width="0.9"/>
        <path d="M205 95 C230 85, 248 65, 245 40 C222 48, 208 70, 205 95 Z" stroke="currentColor" stroke-width="0.9"/>
    </svg>

    <div class="relative z-10 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div>
            <div class="flex items-center gap-2.5 mb-2.5">
                <span class="studio-seal text-[9px] font-bold px-1.5 py-0.5">02</span>
                <span class="text-[11px] font-mono-code uppercase tracking-widest text-zinc-400">
                    FLORAL CATALOG &bull; <?= count($products) ?> ITEMS
                </span>
            </div>
            <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-zinc-900">
                Koleksi <span class="font-editorial-serif italic font-normal text-4xl sm:text-5xl text-zinc-500">Rangkaian.</span>
            </h1>
            <p class="text-xs text-zinc-500 mt-1.5">
                <?= $isAdmin ? 'Kelola kurasi buket, ketersediaan stok, dan foto produk.' : 'Tampilan katalog produk (login Admin untuk menambah/mengubah).' ?>
            </p>
        </div>

        <?php if ($isAdmin): ?>
            <a href="<?= e(url('product-create')) ?>"
               class="px-5 py-2.5 rounded-xl bg-zinc-900 hover:bg-zinc-800 text-white text-xs font-mono-code uppercase tracking-wider transition self-start sm:self-auto">
                + Tambah Produk
            </a>
        <?php endif; ?>
    </div>
</div>

<!-- Filter Pill Kategori -->
<div class="flex flex-wrap items-center justify-between gap-3 mb-7">
    <div class="flex flex-wrap items-center gap-1.5" id="category-filters">
        <button type="button" data-filter="ALL"
                class="filter-btn px-3.5 py-1.5 rounded-full text-[11px] font-mono-code uppercase tracking-wider bg-zinc-900 text-white border border-zinc-900 transition">
            Semua (<?= count($products) ?>)
        </button>
        <?php foreach ($categories as $cat): ?>
            <button type="button" data-filter="<?= e($cat) ?>"
                    class="filter-btn px-3.5 py-1.5 rounded-full text-[11px] font-mono-code uppercase tracking-wider bg-white text-zinc-600 border border-zinc-200 hover:border-zinc-900 transition">
                <?= e($cat) ?>
            </button>
        <?php endforeach; ?>
    </div>
</div>

<!-- Grid Kartu Produk Airy -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
    <?php foreach ($products as $index => $item): ?>
    <article class="lookbook-card gallery-card bg-white rounded-2xl border border-zinc-200/90 overflow-hidden flex flex-col justify-between group"
             data-category="<?= e($item['category']) ?>">
        <div>
            <!-- Frame Foto -->
            <div class="aspect-[4/3] bg-zinc-100 border-b border-zinc-100 overflow-hidden relative">
                <?php if (!empty($item['image'])): ?>
                    <img src="uploads/<?= e($item['image']) ?>" alt="<?= e($item['name']) ?>"
                         class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                <?php else: ?>
                    <div class="w-full h-full gallery-card-placeholder flex flex-col justify-between p-5 relative">
                        <!-- Ilustrasi Botani Halus -->
                        <svg class="absolute right-3 bottom-2 w-28 h-28 text-zinc-400/40 pointer-events-none" viewBox="0 0 120 120" fill="none">
                            <path d="M60 110 C60 70, 75 40, 95 15" stroke="currentColor" stroke-width="1.2"/>
                            <path d="M63 75 C42 65, 32 48, 38 30 C52 38, 60 55, 63 75 Z" stroke="currentColor" stroke-width="1"/>
                            <path d="M75 52 C92 46, 102 32, 98 16 C84 22, 76 36, 75 52 Z" stroke="currentColor" stroke-width="1"/>
                        </svg>

                        <span class="text-[10px] font-mono-code text-zinc-400">NO. <?= str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) ?></span>
                        <div>
                            <p class="font-editorial-serif italic text-2xl text-zinc-700"><?= e($item['category']) ?></p>
                            <p class="text-[10px] font-mono-code uppercase tracking-widest text-zinc-400 mt-0.5">Belum ada foto</p>
                        </div>
                    </div>
                <?php endif; ?>

                <span class="absolute top-3 left-3 px-2.5 py-1 rounded-lg bg-white/95 backdrop-blur-xs border border-zinc-200 text-[10px] font-mono-code uppercase text-zinc-800">
                    <?= e($item['sku']) ?>
                </span>
                <span class="absolute top-3 right-3 px-2.5 py-1 rounded-lg bg-zinc-900/90 text-white text-[10px] font-mono-code">
                    Stok <?= (int) $item['stock'] ?>
                </span>
            </div>

            <!-- Konten Teks -->
            <div class="p-5">
                <div class="flex items-center gap-2">
                    <span class="w-1.5 h-1.5 rounded-full bg-zinc-300"></span>
                    <p class="text-[10px] font-mono-code uppercase tracking-widest text-zinc-400"><?= e($item['category']) ?></p>
                </div>
                <h2 class="text-base font-bold text-zinc-900 mt-1.5 leading-snug"><?= e($item['name']) ?></h2>
                <p class="text-xs text-zinc-500 mt-2 line-clamp-2 leading-relaxed">
                    <?= e($item['description'] ?: 'Rangkaian bunga kurasi eksklusif flowerdhistoire.ktb.') ?>
                </p>
            </div>
        </div>

        <!-- Harga & Tombol -->
        <div class="px-5 py-3.5 border-t border-zinc-100 flex items-center justify-between bg-zinc-50/50">
            <span class="font-mono-code text-sm font-bold text-zinc-900">
                Rp <?= number_format((float) $item['price'], 0, ',', '.') ?>
            </span>

            <?php if ($isAdmin): ?>
                <div class="flex items-center gap-1.5">
                    <a href="<?= e(url('product-edit', ['id' => $item['id']])) ?>"
                       class="px-3 py-1.5 rounded-lg bg-white border border-zinc-200 hover:border-zinc-900 text-[11px] font-mono-code uppercase text-zinc-700 transition">
                        Edit
                    </a>
                    <form action="<?= e(url('product-delete')) ?>" method="POST"
                          onsubmit="return confirm('Hapus produk <?= e($item['name']) ?>?');">
                        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                        <input type="hidden" name="id" value="<?= (int) $item['id'] ?>">
                        <button type="submit"
                                class="px-3 py-1.5 rounded-lg bg-zinc-900 hover:bg-red-700 text-white text-[11px] font-mono-code uppercase transition">
                            Hapus
                        </button>
                    </form>
                </div>
            <?php else: ?>
                <span class="text-[10px] font-mono-code uppercase text-zinc-400">Read Only</span>
            <?php endif; ?>
        </div>
    </article>
    <?php endforeach; ?>
</div>

<script>
document.querySelectorAll('.filter-btn').forEach(btn => {
    btn.addEventListener('click', () => {
        const filter = btn.dataset.filter;
        document.querySelectorAll('.filter-btn').forEach(b => {
            b.classList.remove('bg-zinc-900', 'text-white', 'border-zinc-900');
            b.classList.add('bg-white', 'text-zinc-600', 'border-zinc-200');
        });
        btn.classList.remove('bg-white', 'text-zinc-600', 'border-zinc-200');
        btn.classList.add('bg-zinc-900', 'text-white', 'border-zinc-900');

        document.querySelectorAll('.lookbook-card').forEach(card => {
            card.style.display = (filter === 'ALL' || card.dataset.category === filter) ? 'flex' : 'none';
        });
    });
});
</script>

<?php require __DIR__ . '/../layouts/footer.php'; ?>