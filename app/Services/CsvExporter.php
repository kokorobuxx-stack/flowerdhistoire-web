<?php

class CsvExporter
{
    public static function downloadOrdersCsv(array $orders): void
    {
        $filename = 'flowerdhistoire_orders_' . date('Ymd_His') . '.csv';

        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Pragma: no-cache');
        header('Expires: 0');

        $output = fopen('php://output', 'w');

        // UTF-8 BOM agar Excel membaca kolom dengan rapi
        fwrite($output, "\xEF\xBB\xBF");

        fputcsv($output, [
            'Kode Pesanan',
            'Tanggal',
            'Nama Pelanggan',
            'No WhatsApp',
            'Item Pesanan',
            'Catatan',
            'Status',
            'Total Harga (Rp)',
        ]);

        foreach ($orders as $order) {
            $itemsSummary = [];
            foreach ($order['items'] ?? [] as $item) {
                $itemsSummary[] = $item['product_name'] . ' (x' . $item['quantity'] . ')';
            }

            fputcsv($output, [
                $order['order_code'],
                $order['created_at'],
                $order['customer_name'],
                $order['customer_phone'],
                implode('; ', $itemsSummary),
                $order['notes'] ?? '-',
                $order['status'],
                (int) $order['total_price'],
            ]);
        }

        fclose($output);
        exit;
    }
}