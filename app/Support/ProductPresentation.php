<?php

namespace App\Support;

use App\Models\Product;

final class ProductPresentation
{
    const INTERIOR = 'interior';
    const ENTRY = 'entry';
    const TECHNICAL = 'technical';

    public static function kind(Product $product)
    {
        $kinds = [];
        foreach ($product->categories as $category) {
            if ($category->published) {
                $kind = self::kindFromText($category->title)
                    ?: self::kindFromText($category->type->title ?? null);
                if ($kind) {
                    $kinds[$kind] = true;
                }
            }
        }

        if (count($kinds) === 1) {
            return key($kinds);
        }

        // Some older records have no typed category. Use an explicit product
        // description of the type, never a blanket entrance-door default.
        $extra = SeoContent::decodedList($product->extra_fields);
        $explicit = $extra['door_type'] ?? $extra['specs']['Тип дверей'] ?? null;
        return self::kindFromText($explicit)
            ?: self::kindFromText($product->title . ' ' . $product->alias);
    }

    private static function kindFromText($value)
    {
        if (preg_match('/міжкімнатн|mizhkimnatn/iu', (string) $value)) {
            return self::INTERIOR;
        }
        if (preg_match('/технічн|протипожежн|tekhnichn|tehnichn|protypozhezh/iu', (string) $value)) {
            return self::TECHNICAL;
        }
        if (preg_match('/вхідн|вуличн|броньован|vkhidn|vhidn/iu', (string) $value)) {
            return self::ENTRY;
        }
        return null;
    }

    public static function label($kind)
    {
        return [
            self::INTERIOR => 'Міжкімнатні двері',
            self::ENTRY => 'Вхідні двері',
            self::TECHNICAL => 'Технічні двері',
        ][$kind] ?? null;
    }
}
