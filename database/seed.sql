USE `ecommerce_store`;

-- Seed Categories
INSERT INTO `categories` (`id`, `name`, `slug`, `description`, `image_url`) VALUES
(1, 'Horology & Timepieces', 'timepieces', 'Masterfully crafted automatic chronographs and minimalist wristwatches.', 'https://images.unsplash.com/photo-1522335789203-aabd1fc54bc9?auto=format&fit=crop&w=800&q=80'),
(2, 'Leather Goods & Bags', 'leather-goods', 'Hand-stitched Tuscan leather weekenders, totes, and slender cardholders.', 'https://images.unsplash.com/photo-1548036328-c9fa89d128fa?auto=format&fit=crop&w=800&q=80'),
(3, 'Haute Fragrance', 'fragrance', 'Artisanal perfumes blended with rare botanical essences and amber accords.', 'https://images.unsplash.com/photo-1592945403244-b3fbafd7f539?auto=format&fit=crop&w=800&q=80'),
(4, 'Modern Living & Decor', 'modern-living', 'Sculptural ceramics, ambient alabaster lamps, and organic linen accents.', 'https://images.unsplash.com/photo-1513519245088-0e12902e5a38?auto=format&fit=crop&w=800&q=80'),
(5, 'Fine Jewelry', 'fine-jewelry', 'Subtle 18k solid gold bands, freshwater baroque pearls, and diamond pendants.', 'https://images.unsplash.com/photo-1599643478518-a784e5dc4c8f?auto=format&fit=crop&w=800&q=80'),
(6, 'Cashmere & Eyewear', 'cashmere-eyewear', 'Featherweight Mongolian cashmere knitwear and handcrafted titanium frames.', 'https://images.unsplash.com/photo-1511499767150-a48a237f0083?auto=format&fit=crop&w=800&q=80');

-- Seed Coupons
INSERT INTO `coupons` (`code`, `discount_percent`, `min_spend`, `active`) VALUES
('WELCOME10', 10, 50.00, 1),
('LUXURY20', 20, 200.00, 1),
('VIP30', 30, 500.00, 1);

-- Seed Products
INSERT INTO `products` (`id`, `category_id`, `name`, `slug`, `tagline`, `description`, `price`, `original_price`, `stock`, `rating`, `reviews_count`, `image_url`, `is_featured`, `is_trending`, `badge`) VALUES
(1, 1, 'Kronos Minimalist Bauhaus Chronometer', 'kronos-minimalist-bauhaus-chronometer', 'Sapphire crystal with brushed 316L steel case and Italian calfskin strap.', 'The Kronos Chronometer honors mid-century modernist principles. Powered by a high-precision automatic movement, it features an anti-reflective double-domed sapphire crystal, date aperture at 6 oclock, and an interchangeable full-grain vegetable-tanned strap. Water resistant up to 50 meters.', 385.00, 450.00, 18, 4.9, 48, 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?auto=format&fit=crop&w=900&q=80', 1, 1, 'Bestseller'),

(2, 2, 'Atelier No. 4 Full-Grain Leather Weekender', 'atelier-no4-leather-weekender', 'Handcrafted in Florence from vegetable-tanned heritage saddle leather.', 'An heirloom travel companion built to acquire a rich patina over decades of voyage. Features solid brass YKK Excella zippers, reinforced hand-rolled handles, a dedicated padded laptop sleeve, and an adjustable canvas shoulder harness.', 520.00, 595.00, 12, 5.0, 34, 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?auto=format&fit=crop&w=900&q=80', 1, 1, 'Signature'),

(3, 3, 'Ambre Sombre Eau De Parfum (100ml)', 'ambre-sombre-eau-de-parfum', 'Notes of Moroccan cedarwood, smoky amber, cardamom, and tonka bean.', 'Ambre Sombre evokes dusk in an old library warmed by cedar hearths. A deeply intoxicating unisex fragrance composed with natural plant absolutes. Features an enduring sillage with subtle undertones of bergamot and dry vetiver.', 165.00, 195.00, 40, 4.8, 62, 'https://images.unsplash.com/photo-1594035910387-fea47794261f?auto=format&fit=crop&w=900&q=80', 1, 0, 'Staff Pick'),

(4, 4, 'Nordic Dune Sculptural Ceramic Vessel', 'nordic-dune-sculptural-ceramic-vessel', 'Wheel-thrown stoneware vase with matte sand textured volcanic glaze.', 'Each Nordic Dune vessel is organically hand-shaped by Scandinavian potters. The tactile, volcanic texture catches natural daylight, creating an architectural centerpiece whether filled with dry botanical stems or displayed as a standalone art piece.', 95.00, 120.00, 25, 4.7, 19, 'https://images.unsplash.com/photo-1578749556568-bc2c40e68b61?auto=format&fit=crop&w=900&q=80', 0, 1, 'New Season'),

(5, 5, 'Solstice 18K Solid Gold Signet Ring', 'solstice-18k-gold-signet-ring', 'Subtle mirror-polished oval face cast from recycled 18-karat gold.', 'A modern interpretation of the classic heirloom signet ring. Designed with a weighted comfort-fit band and a luminous planar face that catches the light with subtle elegance. Tarnish-proof and hypoallergenic.', 310.00, 360.00, 15, 4.9, 27, 'https://images.unsplash.com/photo-1605100804763-247f67b3557e?auto=format&fit=crop&w=900&q=80', 1, 0, 'Limited Edition'),

(6, 6, 'Aura Brushed Titanium Aviator Sunglasses', 'aura-brushed-titanium-aviators', 'Ultralight Japanese titanium frame with polarized Carl Zeiss lenses.', 'Engineered for seamless weightlessness (just 18 grams). Equipped with custom titanium nose pads, 100% UVA/UVB protection, and anti-reflective inner coating that delivers optical clarity in all lighting conditions.', 240.00, 280.00, 30, 4.9, 53, 'https://images.unsplash.com/photo-1511499767150-a48a237f0083?auto=format&fit=crop&w=900&q=80', 0, 1, 'Trending'),

(7, 2, 'Palermo Slim Leather Card Case', 'palermo-slim-leather-card-case', 'Ultra-slim profile crafted from French box calf leather with hand-painted edges.', 'Featuring six dedicated credit card slots and a lined central cash compartment. Slips effortlessly into fitted tailored trousers without creating bulk. Embossed with subtle gold foil foil monogramming.', 78.00, 95.00, 45, 4.8, 41, 'https://images.unsplash.com/photo-1627123424574-724758594e93?auto=format&fit=crop&w=900&q=80', 0, 0, 'Essential'),

(8, 4, 'Lumière Travertine & Frosted Glass Table Lamp', 'lumiere-travertine-glass-lamp', 'Raw Roman travertine marble pedestal paired with blown milk glass globe.', 'The Lumière lamp casts a serene, diffusion-softened ambient glow. Features an integrated rotary brass dimmer switch and a hand-knotted braided silk power cord. Designed to elevate bedside tables and executive desks alike.', 225.00, 270.00, 14, 4.9, 22, 'https://images.unsplash.com/photo-1507473885765-e6ed057f782c?auto=format&fit=crop&w=900&q=80', 1, 1, 'Editor Choice'),

(9, 3, 'Fleur Blanche Botanical Room & Body Mist', 'fleur-blanche-botanical-mist', 'Distilled orange blossom, white jasmine, neroli, and sparkling green tea.', 'An uplifting fine mist crafted with distilled floral waters. Formulated without synthetic preservatives, designed to freshen delicate linens or be misted over the collarbones throughout warm afternoons.', 62.00, 75.00, 60, 4.6, 38, 'https://images.unsplash.com/photo-1616949755610-8c9bbc08f138?auto=format&fit=crop&w=900&q=80', 0, 0, 'Eco Luxury'),

(10, 6, 'Pure Cashmere Mockneck Knit Sweater', 'pure-cashmere-mockneck-sweater', '100% Grade-A Mongolian cashmere with ribbed cuffs in oatmeal cream.', 'Spun from exceptionally fine 15-micron cashmere fibres, yielding an extraordinarily soft hand feel that resists pilling. The relaxed mock-neck collar frames the jawline gracefully with tailored drape.', 295.00, 340.00, 20, 5.0, 19, 'https://images.unsplash.com/photo-1576566588028-4147f3842f27?auto=format&fit=crop&w=900&q=80', 1, 0, 'New Arrival'),

(11, 1, 'Eclipse Automatic Diver Watch 200M', 'eclipse-automatic-diver-watch-200m', 'Ceramic unidirectional bezel, luminous Swiss Super-LumiNova markers.', 'Built for uncompromising precision under oceanic depths or black-tie attire. Features a 41mm aerospace grade titanium case, helium escape valve, and 72-hour power reserve.', 460.00, 520.00, 11, 4.8, 17, 'https://images.unsplash.com/photo-1539185441755-769473a23570?auto=format&fit=crop&w=900&q=80', 0, 1, 'Diver Series'),

(12, 5, 'Lumi Freshwater Baroque Pearl Drop Earrings', 'lumi-freshwater-baroque-pearl-earrings', 'Naturally irregular high-luster pearls suspended on 18K gold vermeil hoops.', 'No two baroque pearls are identical, lending every pair a completely singular silhouette. Their organic iridescent surface captures light from every angle with ethereal sophistication.', 145.00, 175.00, 32, 4.9, 29, 'https://images.unsplash.com/photo-1535632066927-ab7c9ab60908?auto=format&fit=crop&w=900&q=80', 0, 0, 'Handmade');

-- Seed Sample Reviews
INSERT INTO `reviews` (`product_id`, `author`, `rating`, `comment`) VALUES
(1, 'Julian Vance', 5, 'The Bauhaus proportions on this watch are sublime. It sits flat on the wrist and the sapphire glass has zero glare.'),
(1, 'Claire D.', 5, 'Bought this for my anniversary. The leather strap is extremely supple and the ticking is completely silent.'),
(2, 'Marcus Sterling', 5, 'The leather smell straight out of the dustbag is intoxicating. Fits easily into overhead airplane compartments.'),
(3, 'Elena Rostova', 5, 'Warm, spicy, and intimately luxurious. I receive compliments every single day I wear Ambre Sombre.'),
(8, 'David K.', 5, 'The travertine stone base is heavy, solid and genuine marble. The dimming light creates an immediate sanctuary in my bedroom.');
