<?php

require_once __DIR__ . '/../Models/Order.php';
require_once __DIR__ . '/../Models/Product.php';
require_once __DIR__ . '/../Services/OrderHistoryAlgorithm.php';
require_once __DIR__ . '/../Services/CsvExporter.php';
require_once __DIR__ . '/../Middleware/AuthMiddleware.php';

class OrderController
{
    private Order $orderModel;
    private Product $productModel;

    public function __construct()
    {
        $this->orderModel   = new Order();
        $this->productModel = new Product();
    }

    public function index(): void
    {
        $user = AuthMiddleware::check();

        $keyword      = trim($_GET['q'] ?? '');
        $statusFilter = $_GET['status'] ?? 'ALL';
        $sortBy       = $_GET['sort'] ?? 'date_desc';

        $orders   = $this->orderModel->allOrders();
        $allItems = $this->orderModel->allOrderItems();

        $orders = OrderHistoryAlgorithm::attachItemsWithHashMap($orders, $allItems);
        $orders = OrderHistoryAlgorithm::linearSearchAndFilter($orders, $keyword, $statusFilter);
        $orders = OrderHistoryAlgorithm::mergeSort($orders, $sortBy);

        foreach ($orders as &$order) {
            $order['wa_link'] = $this->buildWhatsAppUrl($order);
        }
        unset($order);

        require __DIR__ . '/../../views/orders/index.php';
    }

    public function exportCsv(): void
    {
        AuthMiddleware::check();

        $keyword      = trim($_GET['q'] ?? '');
        $statusFilter = $_GET['status'] ?? 'ALL';
        $sortBy       = $_GET['sort'] ?? 'date_desc';

        $orders   = $this->orderModel->allOrders();
        $allItems = $this->orderModel->allOrderItems();

        $orders = OrderHistoryAlgorithm::attachItemsWithHashMap($orders, $allItems);
        $orders = OrderHistoryAlgorithm::linearSearchAndFilter($orders, $keyword, $statusFilter);
        $orders = OrderHistoryAlgorithm::mergeSort($orders, $sortBy);

        CsvExporter::downloadOrdersCsv($orders);
    }

    public function create(): void
    {
        $user = AuthMiddleware::check();
        $products = $this->productModel->all();
        require __DIR__ . '/../../views/orders/create.php';
    }

    public function store(): void
    {
        $user = AuthMiddleware::check();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verify_csrf($_POST['csrf_token'] ?? '')) {
            set_flash('error', 'Sesi formulir tidak valid.');
            redirect('orders');
        }

        $customerName  = trim($_POST['customer_name'] ?? '');
        $customerPhone = preg_replace('/\D+/', '', $_POST['customer_phone'] ?? '');
        $notes         = trim($_POST['notes'] ?? '');
        $status        = $_POST['status'] ?? 'Menunggu';

        $allowedStatuses = ['Menunggu', 'Diproses', 'Selesai'];
        if (!in_array($status, $allowedStatuses, true)) {
            set_flash('error', 'Status awal pesanan tidak valid.');
            redirect('order-create');
        }

        if ($customerName === '' || strlen($customerPhone) < 10 || strlen($customerPhone) > 15) {
            set_flash('error', 'Nama pelanggan wajib diisi dan nomor WhatsApp harus 10–15 digit angka.');
            redirect('order-create');
        }
        
        $productIds = $_POST['product_id'] ?? [];
        $quantities = $_POST['quantity'] ?? [];
        $rawItems   = [];

        foreach ($productIds as $idx => $pid) {
            $rawItems[] = [
                'product_id' => $pid,
                'quantity'   => $quantities[$idx] ?? 0,
            ];
        }

        $result = $this->orderModel->create([
            'customer_name'  => $customerName,
            'customer_phone' => $customerPhone,
            'notes'          => $notes,
            'status'         => $status,
        ], $rawItems, (int) $user['id']);

        if (isset($result['error'])) {
            set_flash('error', $result['error']);
            redirect('order-create');
        }

        set_flash('success', "Pesanan {$result['order_code']} berhasil dibuat dan total dihitung otomatis.");
        redirect('orders');
    }

    public function updateStatus(): void
    {
        AuthMiddleware::check();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verify_csrf($_POST['csrf_token'] ?? '')) {
            set_flash('error', 'Permintaan tidak valid.');
            redirect('orders');
        }

        $orderId   = (int) ($_POST['order_id'] ?? 0);
        $newStatus = $_POST['status'] ?? '';

        $result = $this->orderModel->updateStatus($orderId, $newStatus);
        if (isset($result['error'])) {
            set_flash('error', $result['error']);
        } else {
            set_flash('success', 'Status pesanan berhasil diperbarui.');
        }

        redirect('orders');
    }

    public function delete(): void
    {
        AuthMiddleware::requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verify_csrf($_POST['csrf_token'] ?? '')) {
            set_flash('error', 'Aksi hapus tidak sah.');
            redirect('orders');
        }

        $orderId = (int) ($_POST['order_id'] ?? 0);
        if ($this->orderModel->delete($orderId)) {
            set_flash('success', 'Pesanan berhasil dihapus dan stok dikembalikan.');
        } else {
            set_flash('error', 'Gagal menghapus pesanan.');
        }

        redirect('orders');
    }

    private function buildWhatsAppUrl(array $order): string
    {
        $lines = [
            "Halo Kak *{$order['customer_name']}*, terima kasih telah memesan di *flowerdhistoire.ktb*",
            "",
            "*Kode Pesanan:* {$order['order_code']}",
            "*Status:* {$order['status']}",
            "",
            "*Rincian Buket:*",
        ];

        foreach ($order['items'] ?? [] as $item) {
            $sub = number_format((float) $item['subtotal'], 0, ',', '.');
            $lines[] = "• {$item['product_name']} x{$item['quantity']} — Rp {$sub}";
        }

        if (!empty($order['notes'])) {
            $lines[] = "";
            $lines[] = "*Catatan:* {$order['notes']}";
        }

        $totalFormatted = number_format((float) $order['total_price'], 0, ',', '.');
        $lines[] = "";
        $lines[] = "*Total Pembayaran:* *Rp {$totalFormatted}*";
        $lines[] = "";
        $lines[] = "Mohon konfirmasinya ya Kak. Terima kasih!";

        $message = implode("\n", $lines);
        return 'https://wa.me/' . $order['customer_phone'] . '?text=' . rawurlencode($message);
    }
}