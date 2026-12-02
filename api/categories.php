<?php
require_once __DIR__ . '/../config/db.php';

$pdo = getDBConnection(true);

if ($pdo) {
    try {
        $stmt = $pdo->query("
            SELECT c.*, COUNT(p.id) as product_count 
            FROM categories c
            LEFT JOIN products p ON c.id = p.category_id
            GROUP BY c.id
            ORDER BY c.id ASC
        ");
        $categories = $stmt->fetchAll();

        sendJsonResponse([
            'status' => 'success',
            'source' => 'mysql',
            'data' => $categories
        ]);
    } catch (PDOException $e) {
        // Fall back below
    }
}

// Fallback category catalog if MySQL is not yet connected
$fallbackCategories = [
    [
        'id' => 1,
        'name' => 'Horology & Timepieces',
        'slug' => 'timepieces',
        'description' => 'Masterfully crafted automatic chronographs and minimalist wristwatches.',
        'image_url' => 'https://images.unsplash.com/photo-1522335789203-aabd1fc54bc9?auto=format&fit=crop&w=800&q=80',
        'product_count' => 2
    ],
    [
        'id' => 2,
        'name' => 'Leather Goods & Bags',
        'slug' => 'leather-goods',
        'description' => 'Hand-stitched Tuscan leather weekenders, totes, and slender cardholders.',
        'image_url' => 'https://images.unsplash.com/photo-1548036328-c9fa89d128fa?auto=format&fit=crop&w=800&q=80',
        'product_count' => 2
    ],
    [
        'id' => 3,
        'name' => 'Haute Fragrance',
        'slug' => 'fragrance',
        'description' => 'Artisanal perfumes blended with rare botanical essences and amber accords.',
        'image_url' => 'https://images.unsplash.com/photo-1592945403244-b3fbafd7f539?auto=format&fit=crop&w=800&q=80',
        'product_count' => 2
    ],
    [
        'id' => 4,
        'name' => 'Modern Living & Decor',
        'slug' => 'modern-living',
        'description' => 'Sculptural ceramics, ambient alabaster lamps, and organic linen accents.',
        'image_url' => 'https://images.unsplash.com/photo-1513519245088-0e12902e5a38?auto=format&fit=crop&w=800&q=80',
        'product_count' => 2
    ],
    [
        'id' => 5,
        'name' => 'Fine Jewelry',
        'slug' => 'fine-jewelry',
        'description' => 'Subtle 18k solid gold bands, freshwater baroque pearls, and diamond pendants.',
        'image_url' => 'https://images.unsplash.com/photo-1599643478518-a784e5dc4c8f?auto=format&fit=crop&w=800&q=80',
        'product_count' => 2
    ],
    [
        'id' => 6,
        'name' => 'Cashmere & Eyewear',
        'slug' => 'cashmere-eyewear',
        'description' => 'Featherweight Mongolian cashmere knitwear and handcrafted titanium frames.',
        'image_url' => 'https://images.unsplash.com/photo-1511499767150-a48a237f0083?auto=format&fit=crop&w=800&q=80',
        'product_count' => 2
    ]
];

sendJsonResponse([
    'status' => 'fallback',
    'source' => 'mock',
    'note' => 'Connected in demo mode. Start XAMPP MySQL and run setup_db.php for live database.',
    'data' => $fallbackCategories
]);
