<?php

require_once __DIR__ . '/../Models/Product.php';
require_once __DIR__ . '/../Middleware/AuthMiddleware.php';

class ProductController
{
    private Product $productModel;

    public function __construct()
    {
        $this->productModel = new Product();
    }

    public function index(): void
    {
        $user = AuthMiddleware::check();
        $products = $this->productModel->all();
        require __DIR__ . '/../../views/products/index.php';
    }

    public function create(): void
    {
        AuthMiddleware::requireAdmin();
        $product = null;
        $formAction = url('product-store');
        require __DIR__ . '/../../views/products/form.php';
    }

    public function store(): void
    {
        AuthMiddleware::requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verify_csrf($_POST['csrf_token'] ?? '')) {
            set_flash('error', 'Permintaan tidak valid.');
            redirect('products');
        }

        $data = $this->validateInput($_POST);
        if (isset($data['error'])) {
            set_flash('error', $data['error']);
            redirect('product-create');
        }

        if ($this->productModel->skuExists($data['sku'])) {
            set_flash('error', 'Kode SKU sudah terdaftar, pakai kode lain.');
            redirect('product-create');
        }

        $uploadResult = $this->handleImageUpload($_FILES['image'] ?? null);
        if (isset($uploadResult['error'])) {
            set_flash('error', $uploadResult['error']);
            redirect('product-create');
        }

        $data['image'] = $uploadResult['filename'];
        $this->productModel->create($data);

        set_flash('success', 'Produk baru berhasil ditambahkan ke katalog.');
        redirect('products');
    }

    public function edit(): void
    {
        AuthMiddleware::requireAdmin();
        $id = (int) ($_GET['id'] ?? 0);
        $product = $this->productModel->find($id);

        if (!$product) {
            set_flash('error', 'Produk tidak ditemukan.');
            redirect('products');
        }

        $formAction = url('product-update', ['id' => $id]);
        require __DIR__ . '/../../views/products/form.php';
    }

    public function update(): void
    {
        AuthMiddleware::requireAdmin();
        $id = (int) ($_GET['id'] ?? 0);
        $existing = $this->productModel->find($id);

        if (!$existing || $_SERVER['REQUEST_METHOD'] !== 'POST' || !verify_csrf($_POST['csrf_token'] ?? '')) {
            set_flash('error', 'Data atau sesi tidak valid.');
            redirect('products');
        }

        $data = $this->validateInput($_POST);
        if (isset($data['error'])) {
            set_flash('error', $data['error']);
            redirect('product-edit', ['id' => $id]);
        }

        if ($this->productModel->skuExists($data['sku'], $id)) {
            set_flash('error', 'Kode SKU sudah dipakai produk lain.');
            redirect('product-edit', ['id' => $id]);
        }

        $data['image'] = $existing['image'];
        if (!empty($_FILES['image']['name'])) {
            $uploadResult = $this->handleImageUpload($_FILES['image']);
            if (isset($uploadResult['error'])) {
                set_flash('error', $uploadResult['error']);
                redirect('product-edit', ['id' => $id]);
            }
            $this->deleteOldImage($existing['image']);
            $data['image'] = $uploadResult['filename'];
        }

        $this->productModel->update($id, $data);
        set_flash('success', 'Data produk berhasil diperbarui.');
        redirect('products');
    }

    public function delete(): void
    {
        AuthMiddleware::requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verify_csrf($_POST['csrf_token'] ?? '')) {
            set_flash('error', 'Aksi hapus tidak sah.');
            redirect('products');
        }

        $id = (int) ($_POST['id'] ?? 0);
        $existing = $this->productModel->find($id);

        if ($existing) {
            $this->deleteOldImage($existing['image']);
            $this->productModel->delete($id);
            set_flash('success', 'Produk berhasil dihapus dari katalog.');
        }

        redirect('products');
    }

    private function validateInput(array $post): array
    {
        $sku         = strtoupper(trim($post['sku'] ?? ''));
        $name        = trim($post['name'] ?? '');
        $category    = trim($post['category'] ?? '');
        $price       = (float) ($post['price'] ?? -1);
        $stock       = (int) ($post['stock'] ?? -1);
        $description = trim($post['description'] ?? '');

        if ($sku === '' || $name === '' || $category === '') {
            return ['error' => 'SKU, nama produk, dan kategori wajib diisi.'];
        }
        if ($price <= 0) {
            return ['error' => 'Harga produk harus lebih dari Rp 0.'];
        }
        if ($stock < 0) {
            return ['error' => 'Stok tidak boleh bernilai negatif.'];
        }

        return [
            'sku'         => $sku,
            'name'        => $name,
            'category'    => $category,
            'price'       => $price,
            'stock'       => $stock,
            'description' => $description,
        ];
    }

    private function handleImageUpload(?array $file): array
    {
        if (!$file || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return ['filename' => null];
        }

        if ($file['error'] !== UPLOAD_ERR_OK) {
            return ['error' => 'Gagal mengunggah gambar. Coba lagi.'];
        }

        if ($file['size'] > 2 * 1024 * 1024) {
            return ['error' => 'Ukuran foto maksimal 2MB.'];
        }

        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);

        $allowedMimes = [
            'image/jpeg' => 'jpg',
            'image/png'  => 'png',
            'image/webp' => 'webp',
        ];

        if (!isset($allowedMimes[$mimeType])) {
            return ['error' => 'Format foto wajib JPG, PNG, atau WebP.'];
        }

        $filename = 'flw_' . bin2hex(random_bytes(12)) . '.' . $allowedMimes[$mimeType];
        $destination = __DIR__ . '/../../public/uploads/' . $filename;

        if (!move_uploaded_file($file['tmp_name'], $destination)) {
            return ['error' => 'Gagal menyimpan file foto ke server.'];
        }

        return ['filename' => $filename];
    }

    private function deleteOldImage(?string $filename): void
    {
        if ($filename) {
            $path = __DIR__ . '/../../public/uploads/' . basename($filename);
            if (is_file($path)) {
                unlink($path);
            }
        }
    }
}