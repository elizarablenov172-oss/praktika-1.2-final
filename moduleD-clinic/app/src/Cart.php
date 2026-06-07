<?php
declare(strict_types=1);

namespace Medika;

final class Cart
{
    private const KEY = 'cart';

    /** @return array<int,int> service_id → quantity */
    public static function items(): array
    {
        $cart = $_SESSION[self::KEY] ?? [];
        return is_array($cart) ? $cart : [];
    }

    public static function add(int $serviceId, int $qty = 1): void
    {
        if ($serviceId <= 0 || $qty <= 0) return;
        $cart = self::items();
        $cart[$serviceId] = ($cart[$serviceId] ?? 0) + $qty;
        $_SESSION[self::KEY] = $cart;
    }

    public static function setQty(int $serviceId, int $qty): void
    {
        $cart = self::items();
        if ($qty <= 0) {
            unset($cart[$serviceId]);
        } else {
            $cart[$serviceId] = $qty;
        }
        $_SESSION[self::KEY] = $cart;
    }

    public static function remove(int $serviceId): void
    {
        $cart = self::items();
        unset($cart[$serviceId]);
        $_SESSION[self::KEY] = $cart;
    }

    public static function clear(): void
    {
        $_SESSION[self::KEY] = [];
    }

    public static function count(): int
    {
        return array_sum(self::items());
    }

    /** @return array{rows: list<array<string,mixed>>, total: int} */
    public static function snapshot(): array
    {
        $items = self::items();
        if (!$items) {
            return ['rows' => [], 'total' => 0];
        }
        $ids = array_keys($items);
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $stmt = Database::pdo()->prepare(
            "SELECT id, name, price_kopecks, image FROM services WHERE id IN ($placeholders)"
        );
        $stmt->execute($ids);
        $services = $stmt->fetchAll();

        $rows = [];
        $total = 0;
        foreach ($services as $s) {
            $qty = (int)($items[(int)$s['id']] ?? 0);
            if ($qty <= 0) continue;
            $sub = (int)$s['price_kopecks'] * $qty;
            $rows[] = [
                'id'            => (int)$s['id'],
                'name'          => $s['name'],
                'image'         => $s['image'],
                'price_kopecks' => (int)$s['price_kopecks'],
                'quantity'      => $qty,
                'subtotal'      => $sub,
            ];
            $total += $sub;
        }
        return ['rows' => $rows, 'total' => $total];
    }
}
