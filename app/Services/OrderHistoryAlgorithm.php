<?php

class OrderHistoryAlgorithm
{
    /**
     * 1. Struktur Data Hash Map (Associative Array)
     * Mengelompokkan item pesanan berdasarkan order_id dengan lookup O(1)
     */
    public static function attachItemsWithHashMap(array $orders, array $allItems): array
    {
        $itemsHashMap = [];
        foreach ($allItems as $item) {
            $orderId = (int) $item['order_id'];
            $itemsHashMap[$orderId][] = $item;
        }

        foreach ($orders as &$order) {
            $id = (int) $order['id'];
            $order['items'] = $itemsHashMap[$id] ?? [];
        }
        unset($order);

        return $orders;
    }

    /**
     * 2. Algoritma Linear Search & Filter Status — Kompleksitas O(n)
     */
    public static function linearSearchAndFilter(array $orders, string $keyword = '', string $statusFilter = 'ALL'): array
    {
        $keyword = mb_strtolower(trim($keyword));
        $result = [];

        foreach ($orders as $order) {
            if ($statusFilter !== 'ALL' && $order['status'] !== $statusFilter) {
                continue;
            }

            if ($keyword === '') {
                $result[] = $order;
                continue;
            }

            $itemNames = implode(' ', array_column($order['items'] ?? [], 'product_name'));
            $haystack = mb_strtolower(
                $order['order_code'] . ' ' .
                $order['customer_name'] . ' ' .
                $order['customer_phone'] . ' ' .
                $itemNames
            );

            if (str_contains($haystack, $keyword)) {
                $result[] = $order;
            }
        }

        return $result;
    }

    /**
     * 3. Algoritma Merge Sort (Divide & Conquer) — Kompleksitas O(n log n)
     */
    public static function mergeSort(array $orders, string $sortBy = 'date_desc'): array
    {
        $count = count($orders);
        if ($count <= 1) {
            return $orders;
        }

        $mid   = intdiv($count, 2);
        $left  = self::mergeSort(array_slice($orders, 0, $mid), $sortBy);
        $right = self::mergeSort(array_slice($orders, $mid), $sortBy);

        return self::merge($left, $right, $sortBy);
    }

    private static function merge(array $left, array $right, string $sortBy): array
    {
        $sorted = [];
        $i = 0;
        $j = 0;
        $leftCount  = count($left);
        $rightCount = count($right);

        while ($i < $leftCount && $j < $rightCount) {
            if (self::compare($left[$i], $right[$j], $sortBy) <= 0) {
                $sorted[] = $left[$i++];
            } else {
                $sorted[] = $right[$j++];
            }
        }

        while ($i < $leftCount) {
            $sorted[] = $left[$i++];
        }

        while ($j < $rightCount) {
            $sorted[] = $right[$j++];
        }

        return $sorted;
    }

    private static function compare(array $a, array $b, string $sortBy): int
    {
        return match ($sortBy) {
            'date_asc'   => strtotime($a['created_at']) <=> strtotime($b['created_at']),
            'total_desc' => (float) $b['total_price'] <=> (float) $a['total_price'],
            'total_asc'  => (float) $a['total_price'] <=> (float) $b['total_price'],
            'name_asc'   => strcasecmp($a['customer_name'], $b['customer_name']),
            default      => strtotime($b['created_at']) <=> strtotime($a['created_at']),
        };
    }
}