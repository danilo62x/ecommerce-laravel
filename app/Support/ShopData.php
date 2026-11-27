<?php

namespace App\Support;

/**
 * Canonical mock data for the storefront — mirrors ecommerce/react src/data.
 *
 * Display strings (category name/desc, common UI) come from the JS i18n bundle;
 * this class is the canonical data source (slugs, prices, variants, specs…).
 * The fully-resolved arrays are also serialized into the page so the Alpine
 * stores (cart/wishlist) can read the same product catalog client-side.
 */
class ShopData
{
    /** Variant color palette (mirrors COLORS in products.ts). */
    public const COLORS = ['#101828', '#465fff', '#f04438', '#12b76a', '#fdb022', '#ffffff'];

    private const SIZES_CLOTHES = ['PP', 'P', 'M', 'G', 'GG'];
    private const SIZES_SHOES = ['38', '39', '40', '41', '42', '43'];
    private const SIZES_NONE = [];

    /** Demo coupons (mirrors COUPONS in stores/cart.ts). */
    public const COUPONS = [
        'DEMO10' => ['code' => 'DEMO10', 'percent' => 0.1],
        'LOJA20' => ['code' => 'LOJA20', 'percent' => 0.2],
    ];

    public const FREE_SHIPPING_THRESHOLD = 299;
    public const FLAT_SHIPPING = 24.9;

    /** @return list<array<string,mixed>> */
    public static function categories(): array
    {
        return [
            ['id' => 1, 'slug' => 'eletronicos', 'name' => 'Eletrônicos', 'icon' => 'package', 'description' => 'Gadgets e dispositivos'],
            ['id' => 2, 'slug' => 'moda', 'name' => 'Moda', 'icon' => 'tag', 'description' => 'Roupas e acessórios'],
            ['id' => 3, 'slug' => 'casa', 'name' => 'Casa & Decoração', 'icon' => 'home', 'description' => 'Tudo para o seu lar'],
            ['id' => 4, 'slug' => 'esportes', 'name' => 'Esportes', 'icon' => 'zap', 'description' => 'Fitness e ar livre'],
            ['id' => 5, 'slug' => 'beleza', 'name' => 'Beleza', 'icon' => 'star', 'description' => 'Cuidados e cosméticos'],
            ['id' => 6, 'slug' => 'acessorios', 'name' => 'Acessórios', 'icon' => 'gift', 'description' => 'Complementos e mais'],
        ];
    }

    public static function findCategory(string $slug): ?array
    {
        foreach (self::categories() as $c) {
            if ($c['slug'] === $slug) {
                return $c;
            }
        }
        return null;
    }

    /** Curated Unsplash set — produtos variados (eletrônicos, moda, acessórios, casa). IDs verificados. */
    private const IMG_PRODUCTS = [
        '1523275335684-37898b6baf30', '1491553895911-0055eca6402d', '1542291026-7eec264c27ff',
        '1585386959984-a4155224a1ad', '1560769629-975ec94e6a86', '1608231387042-66d1773070a5',
        '1441986300917-64674bd600d8', '1526170375885-4d8ecf77b99f', '1572635196237-14b3f281503f',
        '1503341504253-dff4815485f1', '1504204267155-aaad8e81290d',
    ];

    private static function imgHash(string $s): int
    {
        $h = 0;
        for ($k = 0; $k < strlen($s); $k++) {
            $h = ($h * 31 + ord($s[$k])) & 0xFFFFFFFF;
        }
        return $h;
    }

    private static function unsplash(string $id, int $w, int $h): string
    {
        return "https://images.unsplash.com/photo-{$id}?w={$w}&h={$h}&fit=crop&q=70&auto=format";
    }

    /** Curated product photo gallery (determinístico por slug + índice). */
    public static function productImages(string $slug, int $count = 4): array
    {
        $ids = self::IMG_PRODUCTS;
        $out = [];
        for ($i = 0; $i < $count; $i++) {
            $out[] = self::unsplash($ids[self::imgHash("{$slug}-{$i}") % count($ids)], 600, 600);
        }
        return $out;
    }

    /** @return list<array<string,mixed>> */
    private static function seeds(): array
    {
        $C = self::SIZES_CLOTHES;
        $S = self::SIZES_SHOES;
        $N = self::SIZES_NONE;

        return [
            // Eletrônicos
            ['name' => 'Fone Bluetooth NovaSound Pro', 'slug' => 'fone-novasound-pro', 'price' => 349.9, 'priceOld' => 499.9, 'category' => 'eletronicos', 'brand' => 'NovaSound', 'rating' => 4.7, 'reviewsCount' => 214, 'stock' => 32, 'sizes' => $N, 'flags' => ['featured' => true, 'bestseller' => true]],
            ['name' => 'Smartwatch Pulse X2', 'slug' => 'smartwatch-pulse-x2', 'price' => 599.0, 'priceOld' => 799.0, 'category' => 'eletronicos', 'brand' => 'Pulse', 'rating' => 4.5, 'reviewsCount' => 158, 'stock' => 18, 'sizes' => $N, 'flags' => ['featured' => true, 'isNew' => true]],
            ['name' => 'Caixa de Som Portátil BoomGo', 'slug' => 'caixa-som-boomgo', 'price' => 229.9, 'priceOld' => null, 'category' => 'eletronicos', 'brand' => 'BoomGo', 'rating' => 4.3, 'reviewsCount' => 96, 'stock' => 54, 'sizes' => $N, 'flags' => ['bestseller' => true]],
            ['name' => 'Teclado Mecânico KeyForge RGB', 'slug' => 'teclado-keyforge-rgb', 'price' => 419.0, 'priceOld' => 489.0, 'category' => 'eletronicos', 'brand' => 'KeyForge', 'rating' => 4.8, 'reviewsCount' => 312, 'stock' => 7, 'sizes' => $N, 'flags' => ['featured' => true]],
            ['name' => 'Webcam StreamCam 4K', 'slug' => 'webcam-streamcam-4k', 'price' => 389.9, 'priceOld' => null, 'category' => 'eletronicos', 'brand' => 'StreamCam', 'rating' => 4.2, 'reviewsCount' => 44, 'stock' => 0, 'sizes' => $N, 'flags' => []],

            // Moda
            ['name' => 'Camiseta Essential Algodão', 'slug' => 'camiseta-essential', 'price' => 79.9, 'priceOld' => 99.9, 'category' => 'moda', 'brand' => 'Essential', 'rating' => 4.6, 'reviewsCount' => 187, 'stock' => 120, 'sizes' => $C, 'flags' => ['bestseller' => true]],
            ['name' => 'Jaqueta Corta-Vento UrbanFlow', 'slug' => 'jaqueta-urbanflow', 'price' => 259.9, 'priceOld' => 349.9, 'category' => 'moda', 'brand' => 'UrbanFlow', 'rating' => 4.4, 'reviewsCount' => 72, 'stock' => 23, 'sizes' => $C, 'flags' => ['featured' => true]],
            ['name' => 'Calça Jeans Slim Denim Co.', 'slug' => 'calca-jeans-denim', 'price' => 189.9, 'priceOld' => null, 'category' => 'moda', 'brand' => 'Denim Co.', 'rating' => 4.1, 'reviewsCount' => 58, 'stock' => 41, 'sizes' => $C, 'flags' => []],
            ['name' => 'Vestido Floral Primavera', 'slug' => 'vestido-floral', 'price' => 219.9, 'priceOld' => 279.9, 'category' => 'moda', 'brand' => 'Primavera', 'rating' => 4.7, 'reviewsCount' => 134, 'stock' => 16, 'sizes' => $C, 'flags' => ['isNew' => true]],

            // Casa
            ['name' => 'Luminária de Mesa Aurora', 'slug' => 'luminaria-aurora', 'price' => 159.9, 'priceOld' => null, 'category' => 'casa', 'brand' => 'Aurora', 'rating' => 4.5, 'reviewsCount' => 89, 'stock' => 38, 'sizes' => $N, 'flags' => ['featured' => true]],
            ['name' => 'Jogo de Panelas Chef Master', 'slug' => 'panelas-chef-master', 'price' => 489.0, 'priceOld' => 649.0, 'category' => 'casa', 'brand' => 'Chef Master', 'rating' => 4.8, 'reviewsCount' => 203, 'stock' => 12, 'sizes' => $N, 'flags' => ['bestseller' => true]],
            ['name' => 'Manta Aconchego Soft', 'slug' => 'manta-aconchego', 'price' => 119.9, 'priceOld' => 149.9, 'category' => 'casa', 'brand' => 'Aconchego', 'rating' => 4.6, 'reviewsCount' => 67, 'stock' => 75, 'sizes' => $N, 'flags' => []],
            ['name' => 'Difusor de Aromas ZenAir', 'slug' => 'difusor-zenair', 'price' => 99.9, 'priceOld' => null, 'category' => 'casa', 'brand' => 'ZenAir', 'rating' => 4.3, 'reviewsCount' => 51, 'stock' => 60, 'sizes' => $N, 'flags' => ['isNew' => true]],

            // Esportes
            ['name' => 'Tênis de Corrida SpeedRun', 'slug' => 'tenis-speedrun', 'price' => 399.9, 'priceOld' => 529.9, 'category' => 'esportes', 'brand' => 'SpeedRun', 'rating' => 4.7, 'reviewsCount' => 298, 'stock' => 26, 'sizes' => $S, 'flags' => ['featured' => true, 'bestseller' => true]],
            ['name' => 'Garrafa Térmica HydroFit 1L', 'slug' => 'garrafa-hydrofit', 'price' => 89.9, 'priceOld' => null, 'category' => 'esportes', 'brand' => 'HydroFit', 'rating' => 4.5, 'reviewsCount' => 142, 'stock' => 88, 'sizes' => $N, 'flags' => []],
            ['name' => 'Kit Halteres Ajustáveis PowerLift', 'slug' => 'halteres-powerlift', 'price' => 549.0, 'priceOld' => 699.0, 'category' => 'esportes', 'brand' => 'PowerLift', 'rating' => 4.8, 'reviewsCount' => 76, 'stock' => 9, 'sizes' => $N, 'flags' => ['featured' => true]],
            ['name' => 'Mochila Trail Adventure 30L', 'slug' => 'mochila-trail-30l', 'price' => 279.9, 'priceOld' => null, 'category' => 'esportes', 'brand' => 'Adventure', 'rating' => 4.4, 'reviewsCount' => 63, 'stock' => 34, 'sizes' => $N, 'flags' => ['isNew' => true]],

            // Beleza
            ['name' => 'Sérum Facial Glow Vitamina C', 'slug' => 'serum-glow-vitc', 'price' => 129.9, 'priceOld' => 169.9, 'category' => 'beleza', 'brand' => 'Glow', 'rating' => 4.6, 'reviewsCount' => 221, 'stock' => 47, 'sizes' => $N, 'flags' => ['bestseller' => true]],
            ['name' => 'Kit Skincare Pure Routine', 'slug' => 'kit-pure-routine', 'price' => 299.9, 'priceOld' => 399.9, 'category' => 'beleza', 'brand' => 'Pure', 'rating' => 4.7, 'reviewsCount' => 95, 'stock' => 21, 'sizes' => $N, 'flags' => ['featured' => true]],
            ['name' => 'Perfume Essência Noir 100ml', 'slug' => 'perfume-noir', 'price' => 359.0, 'priceOld' => null, 'category' => 'beleza', 'brand' => 'Essência', 'rating' => 4.5, 'reviewsCount' => 118, 'stock' => 15, 'sizes' => $N, 'flags' => []],
            ['name' => 'Secador Profissional IonDry', 'slug' => 'secador-iondry', 'price' => 269.9, 'priceOld' => 329.9, 'category' => 'beleza', 'brand' => 'IonDry', 'rating' => 4.3, 'reviewsCount' => 54, 'stock' => 28, 'sizes' => $N, 'flags' => ['isNew' => true]],

            // Acessórios
            ['name' => 'Óculos de Sol Horizon UV400', 'slug' => 'oculos-horizon', 'price' => 199.9, 'priceOld' => 259.9, 'category' => 'acessorios', 'brand' => 'Horizon', 'rating' => 4.4, 'reviewsCount' => 87, 'stock' => 43, 'sizes' => $N, 'flags' => ['featured' => true]],
            ['name' => 'Carteira de Couro Heritage', 'slug' => 'carteira-heritage', 'price' => 149.9, 'priceOld' => null, 'category' => 'acessorios', 'brand' => 'Heritage', 'rating' => 4.6, 'reviewsCount' => 109, 'stock' => 56, 'sizes' => $N, 'flags' => ['bestseller' => true]],
            ['name' => 'Mochila Notebook Metro 15"', 'slug' => 'mochila-metro-15', 'price' => 229.9, 'priceOld' => 289.9, 'category' => 'acessorios', 'brand' => 'Metro', 'rating' => 4.5, 'reviewsCount' => 132, 'stock' => 30, 'sizes' => $N, 'flags' => []],
        ];
    }

    private static array $cache = [];

    /** @return list<array<string,mixed>> */
    public static function products(): array
    {
        if (!empty(self::$cache)) {
            return self::$cache;
        }

        $out = [];
        foreach (self::seeds() as $i => $s) {
            $reviews = [
                ['author' => 'Marina S.', 'rating' => min(5, (int) round($s['rating'])), 'date' => '2026-04-12', 'comment' => 'Produto excelente, superou minhas expectativas. Recomendo!'],
                ['author' => 'Carlos M.', 'rating' => max(3, (int) round($s['rating']) - 1), 'date' => '2026-03-28', 'comment' => 'Boa qualidade pelo preço. Entrega foi rápida.'],
                ['author' => 'Ana P.', 'rating' => 5, 'date' => '2026-03-02', 'comment' => 'Amei! Chegou bem embalado e funciona perfeitamente.'],
            ];

            $out[] = [
                'id' => $i + 1,
                'name' => $s['name'],
                'slug' => $s['slug'],
                'price' => $s['price'],
                'priceOld' => $s['priceOld'],
                'category' => $s['category'],
                'brand' => $s['brand'],
                'rating' => $s['rating'],
                'reviewsCount' => $s['reviewsCount'],
                'stock' => $s['stock'],
                'description' => "{$s['name']} da marca {$s['brand']}. Produto de alta qualidade, ideal para o dia a dia, "
                    . 'com acabamento premium e garantia de satisfação. Este é um texto de demonstração para o template de e-commerce.',
                'variants' => [
                    'colors' => array_slice(self::COLORS, 0, 4),
                    'sizes' => $s['sizes'],
                ],
                'specs' => [
                    ['label' => 'Marca', 'value' => $s['brand']],
                    ['label' => 'Garantia', 'value' => '12 meses'],
                    ['label' => 'Origem', 'value' => 'Nacional'],
                    ['label' => 'SKU', 'value' => 'SKU-' . (1000 + $i)],
                ],
                'reviews' => $reviews,
                'featured' => $s['flags']['featured'] ?? false,
                'bestseller' => $s['flags']['bestseller'] ?? false,
                'isNew' => $s['flags']['isNew'] ?? false,
                'createdAt' => self::createdAt($i),
            ];
        }

        return self::$cache = $out;
    }

    private static function createdAt(int $i): string
    {
        // new Date(2026, 0, 1 + i*3).toISOString() — month 0 = January
        $day = 1 + $i * 3;
        $ts = mktime(0, 0, 0, 1, $day, 2026);
        return gmdate('Y-m-d\TH:i:s.000\Z', $ts);
    }

    public static function findProduct(string $slug): ?array
    {
        foreach (self::products() as $p) {
            if ($p['slug'] === $slug) {
                return $p;
            }
        }
        return null;
    }

    /** @return list<array<string,mixed>> */
    public static function related(array $product, int $limit = 4): array
    {
        $out = [];
        foreach (self::products() as $p) {
            if ($p['category'] === $product['category'] && $p['id'] !== $product['id']) {
                $out[] = $p;
                if (count($out) >= $limit) {
                    break;
                }
            }
        }
        return $out;
    }

    /** @return list<string> sorted unique brands */
    public static function brands(): array
    {
        $brands = array_values(array_unique(array_map(fn ($p) => $p['brand'], self::products())));
        sort($brands);
        return $brands;
    }

    /** @return array{min:int,max:int} */
    public static function priceBounds(): array
    {
        $prices = array_map(fn ($p) => $p['price'], self::products());
        return [
            'min' => (int) floor(min($prices)),
            'max' => (int) ceil(max($prices)),
        ];
    }
}
