<?php

require_once __DIR__ . '/../../config/database.php';

class Order
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function allOrders(): array
    {
        $stmt = $this->db->query(
            'SELECT o.*, u.name AS creator_name
             FROM orders o
             LEFT JOIN users u ON o.created_by = u.id
             ORDER BY o.id DESC'
        );
        return $stmt->fetchAll();
    }

    public function allOrderItems(): array
    {
        $stmt = $this->db->query('SELECT * FROM order_items ORDER BY id ASC');
        return $stmt->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM orders WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $id]);
        $order = $stmt->fetch();
        return $order ?: null;
    }

    public function create(array $customerData, array $rawItems, int $userId): array
    {
        // Gabungkan kuantitas jika produk yang sama dipilih lebih dari 1 baris
        $aggregated = [];
        foreach ($rawItems as $item) {
            $productId = (int) ($item['product_id'] ?? 0);
            $qty       = (int) ($item['quantity'] ?? 0);
            if ($productId > 0 && $qty > 0) {
                $aggregated[$productId] = ($aggregated[$productId] ?? 0) + $qty;
            }
        }

        if (empty($aggregated)) {
            return ['error' => 'Pilih minimal 1 produk dengan jumlah valid.'];
        }

        try {
            $this->db->beginTransaction();

            $verifiedItems = [];
            $totalPrice = 0.0;

            $stmtProd = $this->db->prepare('SELECT id, name, price, stock FROM products WHERE id = :id FOR UPDATE');

            foreach ($aggregated as $productId => $qty) {
                $stmtProd->execute([':id' => $productId]);
                $product = $stmtProd->fetch();

                if (!$product) {
                    $this->db->rollBack();
                    return ['error' => 'Produk yang dipilih tidak ditemukan di database.'];
                }

                if ((int) $product['stock'] < $qty) {
                    $this->db->rollBack();
                    return ['error' => "Stok '{$product['name']}' tidak mencukupi (tersisa {$product['stock']})."];
                }

                // Harga selalu diambil dari database (server-side calculation)
                $unitPrice = (float) $product['price'];
                $subtotal  = $unitPrice * $qty;
                $totalPrice += $subtotal;

                $verifiedItems[] = [
                    'product_id'   => (int) $product['id'],
                    'product_name' => $product['name'],
                    'unit_price'   => $unitPrice,
                    'quantity'     => $qty,
                    'subtotal'     => $subtotal,
                ];
            }

            $orderCode = 'FDH-' . date('Ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(2)), 0, 4));
            $phone     = $this->normalizePhone($customerData['customer_phone']);
            $status    = $customerData['status'];

            $stmtOrder = $this->db->prepare(
                'INSERT INTO orders (order_code, customer_name, customer_phone, notes, status, total_price, created_by)
                 VALUES (:code, :name, :phone, :notes, :status, :total, :created_by)'
            );
            $stmtOrder->execute([
                ':code'       => $orderCode,
                ':name'       => $customerData['customer_name'],
                ':phone'      => $phone,
                ':notes'      => $customerData['notes'],
                ':status'     => $status,
                ':total'      => $totalPrice,
                ':created_by' => $userId,
            ]);

            $orderId = (int) $this->db->lastInsertId();

            $stmtItem = $this->db->prepare(
                'INSERT INTO order_items (order_id, product_id, product_name, unit_price, quantity, subtotal)
                 VALUES (:order_id, :product_id, :product_name, :unit_price, :quantity, :subtotal)'
            );
            $stmtStock = $this->db->prepare('UPDATE products SET stock = stock - :qty WHERE id = :id');

            foreach ($verifiedItems as $vItem) {
                $stmtItem->execute([
                    ':order_id'     => $orderId,
                    ':product_id'   => $vItem['product_id'],
                    ':product_name' => $vItem['product_name'],
                    ':unit_price'   => $vItem['unit_price'],
                    ':quantity'     => $vItem['quantity'],
                    ':subtotal'     => $vItem['subtotal'],
                ]);

                if ($status !== 'Dibatalkan') {
                    $stmtStock->execute([
                        ':qty' => $vItem['quantity'],
                        ':id'  => $vItem['product_id'],
                    ]);
                }
            }

            $this->db->commit();
            return ['success' => true, 'order_code' => $orderCode];
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            return ['error' => 'Terjadi kesalahan saat menyimpan pesanan.'];
        }
    }

    public function updateStatus(int $orderId, string $newStatus): array
    {
        $allowed = ['Menunggu', 'Diproses', 'Selesai', 'Dibatalkan'];
        if (!in_array($newStatus, $allowed, true)) {
            return ['error' => 'Status pesanan tidak valid.'];
        }

        $order = $this->find($orderId);
        if (!$order) {
            return ['error' => 'Pesanan tidak ditemukan.'];
        }

        $oldStatus = $order['status'];
        if ($oldStatus === $newStatus) {
            return ['success' => true];
        }

        try {
            $this->db->beginTransaction();

            $stmtItems = $this->db->prepare('SELECT product_id, quantity FROM order_items WHERE order_id = :id');
            $stmtItems->execute([':id' => $orderId]);
            $items = $stmtItems->fetchAll();

            // Kembalikan stok jika pesanan dibatalkan
            if ($oldStatus !== 'Dibatalkan' && $newStatus === 'Dibatalkan') {
                $stmtRestore = $this->db->prepare('UPDATE products SET stock = stock + :qty WHERE id = :id');
                foreach ($items as $item) {
                    if ($item['product_id']) {
                        $stmtRestore->execute([':qty' => $item['quantity'], ':id' => $item['product_id']]);
                    }
                }
            }

            // Kurangi stok kembali jika status batal diaktifkan lagi
            if ($oldStatus === 'Dibatalkan' && $newStatus !== 'Dibatalkan') {
                $stmtDeduct = $this->db->prepare('UPDATE products SET stock = stock - :qty WHERE id = :id AND stock >= :qty_check');
                foreach ($items as $item) {
                    if ($item['product_id']) {
                        $stmtDeduct->execute([
                            ':qty'       => $item['quantity'],
                            ':id'        => $item['product_id'],
                            ':qty_check' => $item['quantity'],
                        ]);
                        if ($stmtDeduct->rowCount() === 0) {
                            $this->db->rollBack();
                            return ['error' => 'Stok produk tidak cukup untuk mengaktifkan kembali pesanan ini.'];
                        }
                    }
                }
            }

            $stmtUpdate = $this->db->prepare('UPDATE orders SET status = :status WHERE id = :id');
            $stmtUpdate->execute([':status' => $newStatus, ':id' => $orderId]);

            $this->db->commit();
            return ['success' => true];
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            return ['error' => 'Gagal memperbarui status pesanan.'];
        }
    }

    public function delete(int $orderId): bool
    {
        $order = $this->find($orderId);
        if (!$order) {
            return false;
        }

        try {
            $this->db->beginTransaction();

            if ($order['status'] !== 'Dibatalkan') {
                $stmtItems = $this->db->prepare('SELECT product_id, quantity FROM order_items WHERE order_id = :id');
                $stmtItems->execute([':id' => $orderId]);
                $stmtRestore = $this->db->prepare('UPDATE products SET stock = stock + :qty WHERE id = :id');

                foreach ($stmtItems->fetchAll() as $item) {
                    if ($item['product_id']) {
                        $stmtRestore->execute([':qty' => $item['quantity'], ':id' => $item['product_id']]);
                    }
                }
            }

            $stmtDel = $this->db->prepare('DELETE FROM orders WHERE id = :id');
            $stmtDel->execute([':id' => $orderId]);

            $this->db->commit();
            return true;
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            return false;
        }
    }

    private function normalizePhone(string $phone): string
    {
        $digits = preg_replace('/\D+/', '', $phone);
        if (str_starts_with($digits, '0')) {
            return '62' . substr($digits, 1);
        }
        return $digits;
    }
}