<?php
$pageTitle = 'Buat Pesanan';
require __DIR__ . '/../layouts/header.php';
?>

<div class="max-w-3xl mx-auto">
    <div class="mb-6 flex items-center justify-between">
        <div>
            <p class="text-[11px] font-mono-code uppercase tracking-widest text-zinc-400">NEW CLIENT ORDER</p>
            <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-zinc-900 mt-1">
                Buat <span class="font-editorial-serif italic font-normal text-3xl sm:text-4xl text-zinc-500">Pesanan Baru.</span>
            </h1>
        </div>
        <a href="<?= e(url('orders')) ?>"
           class="px-3.5 py-2 rounded-xl border border-zinc-200 hover:border-zinc-900 text-xs font-mono-code uppercase text-zinc-700 bg-white transition">
            &larr; Kembali
        </a>
    </div>

    <form action="<?= e(url('order-store')) ?>" method="POST"
          class="bg-white rounded-2xl border border-zinc-200/90 p-6 sm:p-8 space-y-6">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <label class="block text-[11px] font-mono-code uppercase tracking-wider text-zinc-600 mb-1.5">Nama Pelanggan *</label>
                <input type="text" name="customer_name" required placeholder="Contoh: Alya Rahma"
                       class="w-full px-3.5 py-2.5 rounded-xl border border-zinc-200 text-sm focus:outline-none focus:border-zinc-900">
            </div>
            <div>
                <label class="block text-[11px] font-mono-code uppercase tracking-wider text-zinc-600 mb-1.5">Nomor WhatsApp *</label>
                <input type="text" name="customer_phone" required placeholder="081234567890"
                       class="w-full px-3.5 py-2.5 rounded-xl border border-zinc-200 text-sm font-mono-code focus:outline-none focus:border-zinc-900">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <label class="block text-[11px] font-mono-code uppercase tracking-wider text-zinc-600 mb-1.5">Status Awal</label>
                <select name="status" class="w-full px-3.5 py-2.5 rounded-xl border border-zinc-200 text-sm bg-white focus:outline-none focus:border-zinc-900">
                    <option value="Menunggu">Menunggu</option>
                    <option value="Diproses">Diproses</option>
                    <option value="Selesai">Selesai</option>
                </select>
            </div>
            <div>
                <label class="block text-[11px] font-mono-code uppercase tracking-wider text-zinc-600 mb-1.5">Catatan / Kartu Ucapan</label>
                <input type="text" name="notes" placeholder="Contoh: Pita krem, kirim jam 3 sore"
                       class="w-full px-3.5 py-2.5 rounded-xl border border-zinc-200 text-sm focus:outline-none focus:border-zinc-900">
            </div>
        </div>

        <div class="pt-4 border-t border-zinc-100">
            <div class="flex items-center justify-between mb-3">
                <label class="text-[11px] font-mono-code uppercase tracking-wider text-zinc-700 font-bold">Item Rangkaian Bunga *</label>
                <button type="button" id="add-item-btn"
                        class="px-3 py-1.5 rounded-lg bg-zinc-100 hover:bg-zinc-900 hover:text-white text-[11px] font-mono-code uppercase transition">
                    + Tambah Baris
                </button>
            </div>

            <div id="order-items-container" class="space-y-3">
                <div class="item-row grid grid-cols-1 sm:grid-cols-12 gap-2.5 items-center bg-zinc-50/70 p-3 rounded-xl border border-zinc-200/80">
                    <div class="sm:col-span-7">
                        <select name="product_id[]" required class="product-select w-full px-3 py-2 rounded-lg border border-zinc-200 text-xs bg-white">
                            <option value="" data-price="0">-- Pilih Produk Buket --</option>
                            <?php foreach ($products as $prod): ?>
                                <option value="<?= (int) $prod['id'] ?>" data-price="<?= (float) $prod['price'] ?>" <?= (int) $prod['stock'] <= 0 ? 'disabled' : '' ?>>
                                    <?= e($prod['name']) ?> — Rp <?= number_format((float) $prod['price'], 0, ',', '.') ?> (Stok: <?= (int) $prod['stock'] ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="sm:col-span-2">
                        <input type="number" name="quantity[]" value="1" min="1" required
                               class="qty-input w-full px-3 py-2 rounded-lg border border-zinc-200 text-xs font-mono-code text-center bg-white">
                    </div>
                    <div class="sm:col-span-2 text-right font-mono-code text-xs font-semibold text-zinc-700 row-subtotal">
                        Rp 0
                    </div>
                    <div class="sm:col-span-1 text-right">
                        <button type="button" class="remove-row-btn text-xs font-mono-code text-zinc-400 hover:text-red-600 px-2 py-1" title="Hapus baris">
                            &times;
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="gallery-mist-banner rounded-xl border border-zinc-200 p-5 flex items-center justify-between">
            <div>
                <p class="text-[11px] font-mono-code uppercase tracking-widest text-zinc-500">Estimasi Total Otomatis</p>
                <p class="text-[11px] text-zinc-400 mt-0.5">Total akhir diverifikasi ulang dari harga database di server.</p>
            </div>
            <p id="grand-total" class="text-2xl font-extrabold font-mono-code text-zinc-900">Rp 0</p>
        </div>

        <button type="submit"
                class="w-full py-3 rounded-xl bg-zinc-900 hover:bg-zinc-800 text-white text-xs font-mono-code uppercase tracking-widest transition">
            Simpan Pesanan &rarr;
        </button>
    </form>
</div>

<script>
const container = document.getElementById('order-items-container');
const addBtn = document.getElementById('add-item-btn');
const grandTotalEl = document.getElementById('grand-total');

function formatRupiah(num) {
    return 'Rp ' + Math.round(num).toLocaleString('id-ID');
}

function recalculateTotal() {
    let grandTotal = 0;
    container.querySelectorAll('.item-row').forEach(row => {
        const select = row.querySelector('.product-select');
        const qtyInput = row.querySelector('.qty-input');
        const subtotalEl = row.querySelector('.row-subtotal');

        const selectedOption = select.options[select.selectedIndex];
        const price = parseFloat(selectedOption?.dataset?.price || 0);
        const qty = Math.max(0, parseInt(qtyInput.value || 0, 10));
        const sub = price * qty;

        subtotalEl.textContent = formatRupiah(sub);
        grandTotal += sub;
    });
    grandTotalEl.textContent = formatRupiah(grandTotal);
}

addBtn.addEventListener('click', () => {
    const firstRow = container.querySelector('.item-row');
    const newRow = firstRow.cloneNode(true);
    newRow.querySelector('.product-select').selectedIndex = 0;
    newRow.querySelector('.qty-input').value = 1;
    newRow.querySelector('.row-subtotal').textContent = 'Rp 0';
    container.appendChild(newRow);
});

container.addEventListener('change', recalculateTotal);
container.addEventListener('input', recalculateTotal);

container.addEventListener('click', (e) => {
    if (e.target.classList.contains('remove-row-btn')) {
        const rows = container.querySelectorAll('.item-row');
        if (rows.length > 1) {
            e.target.closest('.item-row').remove();
            recalculateTotal();
        }
    }
});
</script>

<?php require __DIR__ . '/../layouts/footer.php'; ?>