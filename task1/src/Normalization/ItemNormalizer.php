<?php

namespace src\Normalization;

class ItemNormalizer
{
    public function normalize(array $items): array
    {
        $normalized = [];

        foreach ($items as $item) {
            $sku = isset($item['sku']) ? (string)$item['sku'] : '';
            $title = isset($item['title']) ? (string)$item['title'] : 'Unknown';

            $qty = isset($item['qty']) ? (int)$item['qty'] : 1;
            if ($qty < 1) {
                $qty = 1;
            }

            $price = isset($item['price']) ? (float)$item['price'] : 0.0;
            if ($price < 0) {
                $price = 0;
            }

            $normalized[] = [
                'sku' => $sku,
                'title' => $title,
                'qty' => $qty,
                'price' => $price,
            ];
        }

        return $normalized;
    }
}