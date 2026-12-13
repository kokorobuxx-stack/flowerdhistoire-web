<?php
$isEdit = $product !== null;
$pageTitle = $isEdit ? 'Edit Produk' : 'Tambah Produk';
require __DIR__ . '/../layouts/header.php';
?>

<div class="max-w-2xl mx-auto">
    <div class="mb-6 flex items-center justify-between">
        <div>
            <p class="text-[11px] font-mono-code uppercase tracking-widest text-zinc-400">CATALOG EDITOR</p>
            <h1 class="text-2xl font-extrabold tracking-tight text-zinc-900 mt-1">
                <?= $isEdit ? 'Perbarui Data Produk' : 'Tambah Produk Baru' ?>
            </h1>
        </div>
        <a href="<?= e(url('products')) ?>"
           class="px-3.5 py-2 border border-zinc-300 text-xs font-mono-code uppercase text-zinc-700 hover:bg-zinc-100">
            &larr; Kembali
        </a>
    </div>

    <form action="<?= e($formAction) ?>" method="POST" enctype="multipart/form-data"
          class="bg-white border border-zinc-300 p-6 sm:p-8 space-y-5">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <label class="block text-[11px] font-mono-code uppercase tracking-wider text-zinc-600 mb-1.5">Kode SKU *</label>
                <input type="text" name="sku" required placeholder="FLW-007"
                       value="<?= e($product['sku'] ?? '') ?>"
                       class="w-full px-3.5 py-2.5 border border-zinc-300 text-sm font-mono-code uppercase focus:outline-none focus:border-zinc-900">
            </div>
            <div>
                <label class="block text-[11px] font-mono-code uppercase tracking-wider text-zinc-600 mb-1.5">Kategori *</label>
                <select name="category" required
                        class="w-full px-3.5 py-2.5 border border-zinc-300 text-sm bg-white focus:outline-none focus:border-zinc-900">
                    <?php
                    $categories = ['Hand Bouquet', 'Bloom Box', 'Standing Flower', 'Dried Flower', 'Custom Arrangement'];
                    $selectedCat = $product['category'] ?? 'Hand Bouquet';
                    foreach ($categories as $cat):
                    ?>
                        <option value="<?= e($cat) ?>" <?= $selectedCat === $cat ? 'selected' : '' ?>><?= e($cat) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div>
            <label class="block text-[11px] font-mono-code uppercase tracking-wider text-zinc-600 mb-1.5">Nama Produk *</label>
            <input type="text" name="name" required placeholder="Contoh: Buket Peony White Velvet"
                   value="<?= e($product['name'] ?? '') ?>"
                   class="w-full px-3.5 py-2.5 border border-zinc-300 text-sm focus:outline-none focus:border-zinc-900">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <label class="block text-[11px] font-mono-code uppercase tracking-wider text-zinc-600 mb-1.5">Harga (Rp) *</label>
                <input type="number" name="price" required min="1" step="500" placeholder="185000"
                       value="<?= e(isset($product['price']) ? (string) (int) $product['price'] : '') ?>"
                       class="w-full px-3.5 py-2.5 border border-zinc-300 text-sm font-mono-code focus:outline-none focus:border-zinc-900">
            </div>
            <div>
                <label class="block text-[11px] font-mono-code uppercase tracking-wider text-zinc-600 mb-1.5">Stok Tersedia *</label>
                <input type="number" name="stock" required min="0" placeholder="10"
                       value="<?= e(isset($product['stock']) ? (string) $product['stock'] : '10') ?>"
                       class="w-full px-3.5 py-2.5 border border-zinc-300 text-sm font-mono-code focus:outline-none focus:border-zinc-900">
            </div>
        </div>

        <div>
            <label class="block text-[11px] font-mono-code uppercase tracking-wider text-zinc-600 mb-1.5">
                Foto Produk (JPG/PNG/WebP, Maks 2MB)
            </label>
            <?php if (!empty($product['image'])): ?>
                <div class="mb-3 flex items-center gap-3 p-2.5 bg-zinc-50 border border-zinc-200">
                    <img src="uploads/<?= e($product['image']) ?>" alt="Preview" class="w-16 h-16 object-cover border border-zinc-300">
                    <span class="text-xs font-mono-code text-zinc-500">Foto saat ini terpasang. Pilih file baru jika ingin mengganti.</span>
                </div>
            <?php endif; ?>
            <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp"
                   class="w-full text-xs text-zinc-600 file:mr-4 file:py-2 file:px-4 file:border-0 file:text-xs file:font-mono-code file:uppercase file:bg-zinc-900 file:text-white hover:file:bg-zinc-800">
        </div>

        <div>
            <label class="block text-[11px] font-mono-code uppercase tracking-wider text-zinc-600 mb-1.5">Deskripsi Singkat</label>
            <textarea name="description" rows="3" placeholder="Detail jumlah tangkai, jenis wrapping, atau catatan produk..."
                      class="w-full px-3.5 py-2.5 border border-zinc-300 text-sm focus:outline-none focus:border-zinc-900"><?= e($product['description'] ?? '') ?></textarea>
        </div>

        <div class="pt-2">
            <button type="submit"
                    class="w-full py-3 bg-zinc-900 hover:bg-zinc-800 text-white text-xs font-mono-code uppercase tracking-widest transition">
                <?= $isEdit ? 'Simpan Perubahan' : 'Simpan ke Katalog' ?>
            </button>
        </div>
    </form>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>