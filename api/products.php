<?php
require_once __DIR__ . '/../config/db.php';

$pdo = getDBConnection(true);

// Handle POST to create a product (Admin or Image API save)
if (isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    if (!$input) {
        $input = $_POST;
    }

    if (empty($input['name']) || empty($input['price']) || empty($input['category_id'])) {
        sendJsonResponse(['status' => 'error', 'message' => 'Name, price, and category_id are required'], 400);
    }

    if (!$pdo) {
        sendJsonResponse(['status' => 'error', 'message' => 'MySQL database is not connected in XAMPP.'], 500);
    }

    try {
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $input['name']), '-')) . '-' . rand(100, 999);
        $stmt = $pdo->prepare("
            INSERT INTO products 
            (category_id, name, slug, tagline, description, price, original_price, stock, rating, reviews_count, image_url, is_featured, is_trending, badge)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");

        $stmt->execute([
            (int)$input['category_id'],
            trim($input['name']),
            $slug,
            $input['tagline'] ?? '',
            $input['description'] ?? 'Exclusive premium collection piece.',
            (float)$input['price'],
            !empty($input['original_price']) ? (float)$input['original_price'] : null,
            isset($input['stock']) ? (int)$input['stock'] : 25,
            4.9,
            1,
            $input['image_url'] ?? 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?auto=format&fit=crop&w=900&q=80',
            !empty($input['is_featured']) ? 1 : 0,
            !empty($input['is_trending']) ? 1 : 0,
            $input['badge'] ?? 'New Arrival'
        ]);

        $newId = $pdo->lastInsertId();
        sendJsonResponse([
            'status' => 'success',
            'message' => 'Product successfully added to database!',
            'product_id' => $newId,
            'slug' => $slug
        ], 201);
    } catch (PDOException $e) {
        sendJsonResponse(['status' => 'error', 'message' => $e->getMessage()], 500);
    }
}

// Single product lookup
if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    if ($pdo) {
        try {
            $stmt = $pdo->prepare("
                SELECT p.*, c.name as category_name, c.slug as category_slug
                FROM products p
                JOIN categories c ON p.category_id = c.id
                WHERE p.id = ?
            ");
            $stmt->execute([$id]);
            $product = $stmt->fetch();

            if ($product) {
                // Fetch reviews
                $revStmt = $pdo->prepare("SELECT * FROM reviews WHERE product_id = ? ORDER BY created_at DESC");
                $revStmt->execute([$id]);
                $product['reviews'] = $revStmt->fetchAll();

                sendJsonResponse(['status' => 'success', 'data' => $product]);
            } else {
                sendJsonResponse(['status' => 'error', 'message' => 'Product not found'], 404);
            }
        } catch (PDOException $e) {
            // fall back
        }
    }
}

// Multiple products query
$category = $_GET['category'] ?? null;
$search = $_GET['search'] ?? null;
$sort = $_GET['sort'] ?? 'newest';
$featured = isset($_GET['featured']) ? 1 : null;
$trending = isset($_GET['trending']) ? 1 : null;
$minPrice = isset($_GET['min_price']) ? (float)$_GET['min_price'] : null;
$maxPrice = isset($_GET['max_price']) ? (float)$_GET['max_price'] : null;
$limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 50;

if ($pdo) {
    try {
        $sql = "
            SELECT p.*, c.name as category_name, c.slug as category_slug
            FROM products p
            JOIN categories c ON p.category_id = c.id
            WHERE 1=1
        ";
        $params = [];

        if ($category && $category !== 'all') {
            if (is_numeric($category)) {
                $sql .= " AND p.category_id = ?";
                $params[] = (int)$category;
            } else {
                $sql .= " AND (c.slug = ? OR c.name LIKE ?)";
                $params[] = $category;
                $params[] = "%$category%";
            }
        }

        if ($search) {
            $tokens = preg_split('/\s+/', trim($search), -1, PREG_SPLIT_NO_EMPTY);
            foreach ($tokens as $token) {
                $sql .= " AND (p.name LIKE ? OR p.tagline LIKE ? OR p.description LIKE ? OR p.badge LIKE ? OR c.name LIKE ? OR c.description LIKE ?)";
                $like = "%$token%";
                $params[] = $like;
                $params[] = $like;
                $params[] = $like;
                $params[] = $like;
                $params[] = $like;
                $params[] = $like;
            }
        }

        if ($minPrice !== null) {
            $sql .= " AND p.price >= ?";
            $params[] = $minPrice;
        }

        if ($maxPrice !== null) {
            $sql .= " AND p.price <= ?";
            $params[] = $maxPrice;
        }

        if ($featured !== null) {
            $sql .= " AND p.is_featured = 1";
        }

        if ($trending !== null) {
            $sql .= " AND p.is_trending = 1";
        }

        // Sorting
        switch ($sort) {
            case 'price_asc':
                $sql .= " ORDER BY p.price ASC";
                break;
            case 'price_desc':
                $sql .= " ORDER BY p.price DESC";
                break;
            case 'rating':
                $sql .= " ORDER BY p.rating DESC, p.reviews_count DESC";
                break;
            case 'popular':
                $sql .= " ORDER BY p.reviews_count DESC";
                break;
            case 'newest':
            default:
                $sql .= " ORDER BY p.id DESC";
                break;
        }

        $sql .= " LIMIT " . (int)$limit;

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $products = $stmt->fetchAll();

        sendJsonResponse([
            'status' => 'success',
            'source' => 'mysql',
            'count' => count($products),
            'data' => $products
        ]);
    } catch (PDOException $e) {
        // Fall back below
    }
}

// Fallback Product Dataset
$fallbackProducts = [
    [
        'id' => 1,
        'category_id' => 1,
        'category_name' => 'Horology & Timepieces',
        'category_slug' => 'timepieces',
        'name' => 'Kronos Minimalist Bauhaus Chronometer',
        'slug' => 'kronos-minimalist-bauhaus-chronometer',
        'tagline' => 'Sapphire crystal with brushed 316L steel case and Italian calfskin strap.',
        'description' => 'The Kronos Chronometer honors mid-century modernist principles. Powered by a high-precision automatic movement, it features an anti-reflective double-domed sapphire crystal, date aperture at 6 oclock, and an interchangeable full-grain vegetable-tanned strap. Water resistant up to 50 meters.',
        'price' => 385.00,
        'original_price' => 450.00,
        'stock' => 18,
        'rating' => 4.9,
        'reviews_count' => 48,
        'image_url' => 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?auto=format&fit=crop&w=900&q=80',
        'is_featured' => 1,
        'is_trending' => 1,
        'badge' => 'Bestseller'
    ],
    [
        'id' => 2,
        'category_id' => 2,
        'category_name' => 'Leather Goods & Bags',
        'category_slug' => 'leather-goods',
        'name' => 'Atelier No. 4 Full-Grain Leather Weekender',
        'slug' => 'atelier-no4-leather-weekender',
        'tagline' => 'Handcrafted in Florence from vegetable-tanned heritage saddle leather.',
        'description' => 'An heirloom travel companion built to acquire a rich patina over decades of voyage. Features solid brass YKK Excella zippers, reinforced hand-rolled handles, a dedicated padded laptop sleeve, and an adjustable canvas shoulder harness.',
        'price' => 520.00,
        'original_price' => 595.00,
        'stock' => 12,
        'rating' => 5.0,
        'reviews_count' => 34,
        'image_url' => 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?auto=format&fit=crop&w=900&q=80',
        'is_featured' => 1,
        'is_trending' => 1,
        'badge' => 'Signature'
    ],
    [
        'id' => 3,
        'category_id' => 3,
        'category_name' => 'Haute Fragrance',
        'category_slug' => 'fragrance',
        'name' => 'Ambre Sombre Eau De Parfum (100ml)',
        'slug' => 'ambre-sombre-eau-de-parfum',
        'tagline' => 'Notes of Moroccan cedarwood, smoky amber, cardamom, and tonka bean.',
        'description' => 'Ambre Sombre evokes dusk in an old library warmed by cedar hearths. A deeply intoxicating unisex fragrance composed with natural plant absolutes. Features an enduring sillage with subtle undertones of bergamot and dry vetiver.',
        'price' => 165.00,
        'original_price' => 195.00,
        'stock' => 40,
        'rating' => 4.8,
        'reviews_count' => 62,
        'image_url' => 'https://images.unsplash.com/photo-1594035910387-fea47794261f?auto=format&fit=crop&w=900&q=80',
        'is_featured' => 1,
        'is_trending' => 0,
        'badge' => 'Staff Pick'
    ],
    [
        'id' => 4,
        'category_id' => 4,
        'category_name' => 'Modern Living & Decor',
        'category_slug' => 'modern-living',
        'name' => 'Nordic Dune Sculptural Ceramic Vessel',
        'slug' => 'nordic-dune-sculptural-ceramic-vessel',
        'tagline' => 'Wheel-thrown stoneware vase with matte sand textured volcanic glaze.',
        'description' => 'Each Nordic Dune vessel is organically hand-shaped by Scandinavian potters. The tactile, volcanic texture catches natural daylight, creating an architectural centerpiece whether filled with dry botanical stems or displayed as a standalone art piece.',
        'price' => 95.00,
        'original_price' => 120.00,
        'stock' => 25,
        'rating' => 4.7,
        'reviews_count' => 19,
        'image_url' => 'https://images.unsplash.com/photo-1578749556568-bc2c40e68b61?auto=format&fit=crop&w=900&q=80',
        'is_featured' => 0,
        'is_trending' => 1,
        'badge' => 'New Season'
    ],
    [
        'id' => 5,
        'category_id' => 5,
        'category_name' => 'Fine Jewelry',
        'category_slug' => 'fine-jewelry',
        'name' => 'Solstice 18K Solid Gold Signet Ring',
        'slug' => 'solstice-18k-gold-signet-ring',
        'tagline' => 'Subtle mirror-polished oval face cast from recycled 18-karat gold.',
        'description' => 'A modern interpretation of the classic heirloom signet ring. Designed with a weighted comfort-fit band and a luminous planar face that catches the light with subtle elegance. Tarnish-proof and hypoallergenic.',
        'price' => 310.00,
        'original_price' => 360.00,
        'stock' => 15,
        'rating' => 4.9,
        'reviews_count' => 27,
        'image_url' => 'https://images.unsplash.com/photo-1605100804763-247f67b3557e?auto=format&fit=crop&w=900&q=80',
        'is_featured' => 1,
        'is_trending' => 0,
        'badge' => 'Limited Edition'
    ],
    [
        'id' => 6,
        'category_id' => 6,
        'category_name' => 'Cashmere & Eyewear',
        'category_slug' => 'cashmere-eyewear',
        'name' => 'Aura Brushed Titanium Aviator Sunglasses',
        'slug' => 'aura-brushed-titanium-aviators',
        'tagline' => 'Ultralight Japanese titanium frame with polarized Carl Zeiss lenses.',
        'description' => 'Engineered for seamless weightlessness (just 18 grams). Equipped with custom titanium nose pads, 100% UVA/UVB protection, and anti-reflective inner coating that delivers optical clarity in all lighting conditions.',
        'price' => 240.00,
        'original_price' => 280.00,
        'stock' => 30,
        'rating' => 4.9,
        'reviews_count' => 53,
        'image_url' => 'https://images.unsplash.com/photo-1511499767150-a48a237f0083?auto=format&fit=crop&w=900&q=80',
        'is_featured' => 0,
        'is_trending' => 1,
        'badge' => 'Trending'
    ],
    [
        'id' => 7,
        'category_id' => 2,
        'category_name' => 'Leather Goods & Bags',
        'category_slug' => 'leather-goods',
        'name' => 'Palermo Slim Leather Card Case',
        'slug' => 'palermo-slim-leather-card-case',
        'tagline' => 'Ultra-slim profile crafted from French box calf leather with hand-painted edges.',
        'description' => 'Featuring six dedicated credit card slots and a lined central cash compartment. Slips effortlessly into fitted tailored trousers without creating bulk. Embossed with subtle gold foil monogramming.',
        'price' => 78.00,
        'original_price' => 95.00,
        'stock' => 45,
        'rating' => 4.8,
        'reviews_count' => 41,
        'image_url' => 'https://images.unsplash.com/photo-1627123424574-724758594e93?auto=format&fit=crop&w=900&q=80',
        'is_featured' => 0,
        'is_trending' => 0,
        'badge' => 'Essential'
    ],
    [
        'id' => 8,
        'category_id' => 4,
        'category_name' => 'Modern Living & Decor',
        'category_slug' => 'modern-living',
        'name' => 'Lumière Travertine & Frosted Glass Table Lamp',
        'slug' => 'lumiere-travertine-glass-lamp',
        'tagline' => 'Raw Roman travertine marble pedestal paired with blown milk glass globe.',
        'description' => 'The Lumière lamp casts a serene, diffusion-softened ambient glow. Features an integrated rotary brass dimmer switch and a hand-knotted braided silk power cord. Designed to elevate bedside tables and executive desks alike.',
        'price' => 225.00,
        'original_price' => 270.00,
        'stock' => 14,
        'rating' => 4.9,
        'reviews_count' => 22,
        'image_url' => 'https://images.unsplash.com/photo-1507473885765-e6ed057f782c?auto=format&fit=crop&w=900&q=80',
        'is_featured' => 1,
        'is_trending' => 1,
        'badge' => 'Editor Choice'
    ],
    [
        'id' => 9,
        'category_id' => 3,
        'category_name' => 'Haute Fragrance',
        'category_slug' => 'fragrance',
        'category_description' => 'Artisanal perfumes blended with rare botanical essences and amber accords.',
        'name' => 'Fleur Blanche Botanical Room & Body Mist',
        'slug' => 'fleur-blanche-botanical-mist',
        'tagline' => 'Distilled orange blossom, white jasmine, neroli, and sparkling green tea.',
        'description' => 'An uplifting fine mist crafted with distilled floral waters. Formulated without synthetic preservatives, designed to freshen delicate linens or be misted over the collarbones throughout warm afternoons.',
        'price' => 62.00,
        'original_price' => 75.00,
        'stock' => 60,
        'rating' => 4.6,
        'reviews_count' => 38,
        'image_url' => 'https://images.unsplash.com/photo-1616949755610-8c9bbc08f138?auto=format&fit=crop&w=900&q=80',
        'is_featured' => 0,
        'is_trending' => 0,
        'badge' => 'Eco Luxury'
    ],
    [
        'id' => 10,
        'category_id' => 6,
        'category_name' => 'Cashmere & Eyewear',
        'category_slug' => 'cashmere-eyewear',
        'category_description' => 'Featherweight Mongolian cashmere knitwear and handcrafted titanium frames.',
        'name' => 'Pure Cashmere Mockneck Knit Sweater',
        'slug' => 'pure-cashmere-mockneck-sweater',
        'tagline' => '100% Grade-A Mongolian cashmere with ribbed cuffs in oatmeal cream.',
        'description' => 'Spun from exceptionally fine 15-micron cashmere fibres, yielding an extraordinarily soft hand feel that resists pilling. The relaxed mock-neck collar frames the jawline gracefully with tailored drape.',
        'price' => 295.00,
        'original_price' => 340.00,
        'stock' => 20,
        'rating' => 5.0,
        'reviews_count' => 19,
        'image_url' => 'https://images.unsplash.com/photo-1576566588028-4147f3842f27?auto=format&fit=crop&w=900&q=80',
        'is_featured' => 1,
        'is_trending' => 0,
        'badge' => 'New Arrival'
    ],
    [
        'id' => 11,
        'category_id' => 1,
        'category_name' => 'Horology & Timepieces',
        'category_slug' => 'timepieces',
        'category_description' => 'Masterfully crafted automatic chronographs and minimalist wristwatches.',
        'name' => 'Eclipse Automatic Diver Watch 200M',
        'slug' => 'eclipse-automatic-diver-watch-200m',
        'tagline' => 'Ceramic unidirectional bezel, luminous Swiss Super-LumiNova markers.',
        'description' => 'Built for uncompromising precision under oceanic depths or black-tie attire. Features a 41mm aerospace grade titanium case, helium escape valve, and 72-hour power reserve.',
        'price' => 460.00,
        'original_price' => 520.00,
        'stock' => 11,
        'rating' => 4.8,
        'reviews_count' => 17,
        'image_url' => 'https://images.unsplash.com/photo-1539185441755-769473a23570?auto=format&fit=crop&w=900&q=80',
        'is_featured' => 0,
        'is_trending' => 1,
        'badge' => 'Diver Series'
    ],
    [
        'id' => 12,
        'category_id' => 5,
        'category_name' => 'Fine Jewelry',
        'category_slug' => 'fine-jewelry',
        'category_description' => 'Subtle 18k solid gold bands, freshwater baroque pearls, and diamond pendants.',
        'name' => 'Lumi Freshwater Baroque Pearl Drop Earrings',
        'slug' => 'lumi-freshwater-baroque-pearl-earrings',
        'tagline' => 'Naturally irregular high-luster pearls suspended on 18K gold vermeil hoops.',
        'description' => 'No two baroque pearls are identical, lending every pair a completely singular silhouette. Their organic iridescent surface captures light from every angle with ethereal sophistication.',
        'price' => 145.00,
        'original_price' => 175.00,
        'stock' => 32,
        'rating' => 4.9,
        'reviews_count' => 29,
        'image_url' => 'https://images.unsplash.com/photo-1535632066927-ab7c9ab60908?auto=format&fit=crop&w=900&q=80',
        'is_featured' => 0,
        'is_trending' => 0,
        'badge' => 'Handmade'
    ]
];

function normalizeSearchStr($str) {
    $str = function_exists('mb_strtolower') ? mb_strtolower($str, 'UTF-8') : strtolower($str);
    $replacements = [
        'à'=>'a','á'=>'a','â'=>'a','ã'=>'a','ä'=>'a',
        'è'=>'e','é'=>'e','ê'=>'e','ë'=>'e',
        'ì'=>'i','í'=>'i','î'=>'i','ï'=>'i',
        'ò'=>'o','ó'=>'o','ô'=>'o','õ'=>'o','ö'=>'o',
        'ù'=>'u','ú'=>'u','û'=>'u','ü'=>'u',
        'ç'=>'c','ñ'=>'n'
    ];
    return strtr($str, $replacements);
}

$categoryDescriptions = [
    1 => 'Masterfully crafted automatic chronographs and minimalist wristwatches.',
    2 => 'Hand-stitched Tuscan leather weekenders, totes, and slender cardholders.',
    3 => 'Artisanal perfumes blended with rare botanical essences and amber accords.',
    4 => 'Sculptural ceramics, ambient alabaster lamps, and organic linen accents.',
    5 => 'Subtle 18k solid gold bands, freshwater baroque pearls, and diamond pendants.',
    6 => 'Featherweight Mongolian cashmere knitwear and handcrafted titanium frames.'
];

// Fallback single product lookup if DB is offline
if (isset($_GET['id'])) {
    $lookupId = (int)$_GET['id'];
    foreach ($fallbackProducts as $fp) {
        if ($fp['id'] === $lookupId) {
            sendJsonResponse(['status' => 'fallback', 'source' => 'mock', 'data' => $fp]);
        }
    }
    sendJsonResponse(['status' => 'error', 'message' => 'Product not found'], 404);
}

// In-memory filter on fallback dataset if DB is not live
$filtered = $fallbackProducts;

if ($category && $category !== 'all') {
    $filtered = array_filter($filtered, function($item) use ($category) {
        return $item['category_slug'] === $category || $item['category_id'] == $category;
    });
}

if ($search) {
    $tokens = preg_split('/\s+/', normalizeSearchStr(trim($search)), -1, PREG_SPLIT_NO_EMPTY);
    $filtered = array_filter($filtered, function($item) use ($tokens, $categoryDescriptions) {
        $catDesc = $item['category_description'] ?? ($categoryDescriptions[$item['category_id']] ?? '');
        $haystack = normalizeSearchStr(
            ($item['name'] ?? '') . ' ' .
            ($item['tagline'] ?? '') . ' ' .
            ($item['description'] ?? '') . ' ' .
            ($item['badge'] ?? '') . ' ' .
            ($item['category_name'] ?? '') . ' ' .
            $catDesc
        );
        foreach ($tokens as $token) {
            if (!str_contains($haystack, $token)) {
                return false;
            }
        }
        return true;
    });
}

if ($featured !== null) {
    $filtered = array_filter($filtered, fn($item) => $item['is_featured'] == 1);
}

if ($sort === 'price_asc') {
    usort($filtered, fn($a, $b) => $a['price'] <=> $b['price']);
} elseif ($sort === 'price_desc') {
    usort($filtered, fn($a, $b) => $b['price'] <=> $a['price']);
} elseif ($sort === 'rating') {
    usort($filtered, fn($a, $b) => $b['rating'] <=> $a['rating']);
} elseif ($sort === 'popular') {
    usort($filtered, fn($a, $b) => $b['reviews_count'] <=> $a['reviews_count']);
} else {
    usort($filtered, fn($a, $b) => $b['id'] <=> $a['id']);
}

sendJsonResponse([
    'status' => 'fallback',
    'source' => 'mock',
    'count' => count($filtered),
    'data' => array_values($filtered)
]);
