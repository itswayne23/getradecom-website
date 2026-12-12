-- GE Tradecom Pvt. Ltd. — Apple Authorised General Trade (GT) Distributor (Assam)
-- Clean Production Database Schema & Product Seed (Zero Pricing)

CREATE DATABASE IF NOT EXISTS getradecom_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE getradecom_db;

-- 1. Products Portfolio (Zero Pricing; General Trade Distribution Catalogue)
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category ENUM('iPhone','Mac','iPad','Watch','AirPods','TV & Home','Accessories') NOT NULL,
    name VARCHAR(150) NOT NULL,
    slug VARCHAR(150) NOT NULL UNIQUE,
    tagline VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    key_specs TEXT NOT NULL,
    colors VARCHAR(255) DEFAULT NULL,
    image_url VARCHAR(255) DEFAULT 'assets/images/placeholder-product.png',
    badge VARCHAR(40) DEFAULT NULL,
    is_featured TINYINT(1) DEFAULT 0,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 2. Enquiries Table (General Trade, Channel Partner, Product Offers, Distribution, Stock Notify, Career)
CREATE TABLE IF NOT EXISTS enquiries (
    id INT AUTO_INCREMENT PRIMARY KEY,
    enquiry_type ENUM(
        'retail_trade','channel_partner','product_offers','distribution_network',
        'stock_notify','career','general',
        'product','specialist','business','trade_in','workshop','dealer_onboarding','education'
    ) NOT NULL DEFAULT 'general',
    full_name VARCHAR(120) NOT NULL,
    phone VARCHAR(30) NOT NULL,
    email VARCHAR(120) NOT NULL,
    company_name VARCHAR(150) DEFAULT NULL,
    district VARCHAR(100) DEFAULT NULL,
    product_interest VARCHAR(150) DEFAULT NULL,
    quantity INT DEFAULT 1,
    message TEXT,
    consent_given TINYINT(1) NOT NULL DEFAULT 1,
    status ENUM('new','contacted','routed','closed') DEFAULT 'new',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 3. Marketing / Launch Subscribers (With Explicit Consent)
CREATE TABLE IF NOT EXISTS subscribers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(120) NOT NULL UNIQUE,
    consent_given TINYINT(1) NOT NULL DEFAULT 1,
    subscribed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Seed Current Active Products (Synced from data/products.json, Zero Pricing)
INSERT INTO products (category, name, slug, tagline, description, key_specs, colors, image_url, badge, is_featured, is_active) VALUES
('iPhone', 'iPhone Duo', 'iphone-duo', 'Foldable iPhone. Twice the canvas.', 'Foldable flagship iPhone listed on Apple India with 256GB to 2TB configurations. Available for Assam channel enquiries through GE Tradecom.', '256GB / 512GB / 1TB / 2TB | Foldable Form Factor', 'Star White, Night Sky', 'assets/images/placeholder-product.png', 'NEW', 1, 1),
('iPhone', 'iPhone 18 Pro Max', 'iphone-18-pro-max', 'Pro performance. Maximum canvas.', 'Flagship 6.9-inch iPhone 18 Pro Max with configurations up to 2TB in four finishes across Assam.', '256GB / 512GB / 1TB / 2TB | Pro Camera System', 'Burgundy, Glacier, Silver, Black', 'assets/images/products/iphone-18-pro-max/iphone-18-pro-max-burgundy.png', 'PRO', 1, 1),
('iPhone', 'iPhone 18 Pro', 'iphone-18-pro', 'Pro performance. Elevated to 2TB.', 'Pro iPhone lineup with capacities up to 2TB and four finishes. Fulfilled across Assam via verified GE Tradecom partners.', '256GB / 512GB / 1TB / 2TB | Pro Camera System', 'Burgundy, Glacier, Silver, Black', 'assets/images/placeholder-product.png', 'PRO', 1, 1),
('iPhone', 'iPhone Air', 'iphone-air', 'Remarkably thin. Built to move.', 'Ultra-light iPhone Air in four signature finishes, distributed across Assam partner outlets.', 'Ultra-Thin Design | Apple India Lineup', 'Sky Blue, Light Gold, Cloud White, Space Black', 'assets/images/placeholder-product.png', 'NEW', 0, 1),
('iPhone', 'iPhone 17', 'iphone-17', 'Everyday brilliance in five finishes.', 'Core iPhone 17 lineup with vibrant colour options and dependable all-day capability.', 'Five Colour Finishes | Apple India Lineup', 'Lavender, Sage, Mist Blue, White, Black', 'assets/images/placeholder-product.png', 'POPULAR', 0, 1),
('iPhone', 'iPhone 17e', 'iphone-17e', 'Essential iPhone. Smart value.', 'Entry configuration for Assam''s Apple General Trade channel, available through authorised GE Tradecom retail partners.', 'Essential Lineup | General Trade Channel', 'Soft Pink, White, Black', 'assets/images/placeholder-product.png', NULL, 0, 1),
('iPhone', 'iPhone 16', 'iphone-16', 'Proven performance for daily workflows.', 'Dependable iPhone 16 family available through verified GE Tradecom Assam channel partners.', 'Proven Generation | General Trade Channel', 'Black, Pink, White, Teal, Ultramarine', 'assets/images/placeholder-product.png', NULL, 0, 1),
('Mac', 'MacBook Neo', 'macbook-neo', 'The magic of Mac in a compact everyday design.', 'Compact MacBook Neo in 256GB and 512GB configurations with four expressive finishes.', 'Apple Silicon | Everyday Mac', 'Silver, Blush, Citrus, Indigo', 'assets/images/products/macbook-neo/macbook-neo-silver.png', NULL, 1, 1),
('Mac', 'MacBook Air 13" and 15"', 'macbook-air', 'Thin. Fast. Powerful and portable.', 'Apple Silicon MacBook Air family suited to Assam''s retail channel and mobile professional workflows.', '13" & 15" | All-Day Battery', 'Sky Blue, Starlight, Midnight, Silver', 'assets/images/products/macbook-air/macbook-air-sky-blue.png', NULL, 0, 1),
('Mac', 'MacBook Pro 14" and 16"', 'macbook-pro', 'A powerful laptop for every kind of pro.', 'Workstation-class MacBook Pro featuring M6 on the 14-inch model for creators and engineers.', 'New 14" with M6 | 14" & 16"', 'Space Black, Silver', 'assets/images/products/macbook-pro/macbook-pro-space-black.png', 'NEW', 0, 1),
('Mac', 'MacBook Pro 14" and 16" PROLED XDR Display', 'macbook-pro-proled-xdr', 'The most advanced MacBook Pro with the world''s best laptop display.', 'Flagship 14-inch & 16-inch MacBook Pro featuring PROLED XDR display technology for colour-critical workflows.', 'PROLED XDR Display | 14" & 16"', 'Space Black, Silver', 'assets/images/products/macbook-pro-proled-xdr/macbook-pro-proled-xdr-space-black.png', 'NEW', 0, 1),
('Mac', 'iMac', 'imac', 'An all-in-one desktop for creativity and productivity.', 'Sleek all-in-one iMac for creative work, retail counters, and home offices across Assam.', '24" 4.5K Retina | All-in-One', 'Blue, Purple, Pink, Orange, Yellow, Green, Silver', 'assets/images/products/imac/imac-blue.png', 'NEW', 1, 1),
('Mac', 'Mac mini', 'mac-mini', 'The mini-est, most affordable Mac desktop.', 'Small-footprint Mac mini suited to office deployments and developer workflows.', 'Compact Desktop | Apple Silicon', 'Silver', 'assets/images/products/mac-mini/mac-mini.png', 'NEW', 0, 1),
('Mac', 'Mac Studio', 'mac-studio', 'Powerful performance and connectivity for pros.', 'High-throughput Mac Studio engineered for 3D, video, audio, and software build pipelines.', 'Pro Workstation | High-Speed I/O', 'Silver', 'assets/images/products/mac-studio/mac-studio.png', 'NEW', 0, 1),
('Mac', 'Studio Display', 'studio-display', 'A 5K Retina display that''s perfect for Mac.', 'Apple Studio Display with multiple glass, stand, and mount configurations for Mac desks.', '27" 5K Retina | Studio Camera & Audio', 'Silver', 'assets/images/products/studio-display/studio-display.png', NULL, 0, 1),
('Mac', 'Studio Display XDR', 'studio-display-xdr', 'The ultimate 5K Retina XDR display for creative and pro workflows.', 'Studio Display XDR offering multiple glass, stand, and VESA mount configurations.', '5K Retina XDR | Pro Workflows', 'Silver', 'assets/images/products/studio-display-xdr/studio-display-xdr.png', NULL, 0, 1),
('iPad', 'iPad Pro', 'ipad-pro', 'The ultimate iPad experience with the most advanced technology.', '11-inch & 13-inch iPad Pro (M5) with Wi-Fi and Wi-Fi + Cellular options, plus nano-texture glass on 1TB/2TB.', 'Apple M5 | 11" & 13" | 256GB–2TB', 'Space Black, Silver', 'assets/images/products/ipad-pro/ipad-pro-space-black.png', 'PRO', 1, 1),
('iPad', 'iPad Air', 'ipad-air', 'Serious performance in a thin and light design.', '11-inch & 13-inch iPad Air (M4) for mobile business and retail teams across Assam.', 'Apple M4 | 11" & 13" Display', 'Space Grey, Blue, Purple, Starlight', 'assets/images/products/ipad-air/ipad-air-space-grey.png', 'POPULAR', 0, 1),
('iPad', 'iPad', 'ipad-a16', 'The colourful, all-screen iPad for the things you do every day.', 'All-screen iPad powered by A16 in four bright finishes for retail counters and everyday use.', 'A16 Chip | All-Screen Design', 'Blue, Pink, Yellow, Silver', 'assets/images/products/ipad-a16/ipad-blue.png', NULL, 0, 1),
('iPad', 'iPad mini', 'ipad-mini', 'The full iPad experience in an ultra-portable design.', 'Compact iPad mini powered by A20 Pro for field teams, healthcare, aviation, and note-taking.', 'A20 Pro Chip | Ultra-Portable', 'Space Grey, Starlight', 'assets/images/products/ipad-mini/ipad-mini-space-grey.png', 'NEW', 0, 1),
('Watch', 'Apple Watch Series 12', 'apple-watch-series-12', 'The ultimate way to watch your health.', 'Latest Apple Watch Series 12 across aluminium and premium case finishes with varied band pairings.', 'Aluminium & Premium Cases | Multi-Size', 'Dark Bronze, Light Gold, Black, Space Grey, Radiant Gold, Natural, Pearl White, Night Blue', 'assets/images/placeholder-product.png', 'NEW', 0, 1),
('Watch', 'Apple Watch Ultra 4', 'apple-watch-ultra-4', 'The ultimate sports and adventure watch.', 'Built for outdoor endurance, adventure, and demanding conditions in Natural and Black titanium.', 'Rugged Titanium Case | Ultra Lineup', 'Natural, Black', 'assets/images/placeholder-product.png', 'NEW', 1, 1),
('Watch', 'Apple Watch SE 3', 'apple-watch-se-3', 'Essential health features at a great value.', 'Accessible Apple Watch SE 3 with core safety, fitness, and notification features.', 'Midnight & Starlight | Essential Watch', 'Midnight, Starlight', 'assets/images/placeholder-product.png', NULL, 0, 1),
('AirPods', 'AirPods 5', 'airpods-5', 'Discover the magic of Active Noise Cancellation.', 'AirPods 5 featuring Active Noise Cancellation on Apple India.', 'Active Noise Cancellation | Open-Fit Design', 'White', 'assets/images/products/airpods-5/airpods-5.png', 'NEW', 1, 1),
('AirPods', 'AirPods 5 with Wireless Charging Case', 'airpods-5-wireless-case', 'Active Noise Cancellation, volume swipe and longer battery life.', 'AirPods 5 paired with a Wireless Charging Case for seamless desk and travel top-ups.', 'Wireless Charging Case | Volume Swipe', 'White', 'assets/images/products/airpods-5-wireless-case/airpods-5-wireless-case.png', 'NEW', 0, 1),
('AirPods', 'AirPods Pro 3', 'airpods-pro-3', 'The world''s best in-ear Active Noise Cancellation, with heart rate sensing during workouts.', 'AirPods Pro 3 with MagSafe Charging Case (USB-C) and workout heart-rate sensing.', 'Heart-Rate Sensing | MagSafe USB-C Case', 'White', 'assets/images/products/airpods-pro-3/airpods-pro-3.png', 'POPULAR', 0, 1),
('AirPods', 'AirPods Max 2', 'airpods-max-2', 'The ultimate over-ear personal listening experience.', 'AirPods Max 2 over-ear headphones listed on Apple India with spatial audio.', 'Over-Ear Headphones | Spatial Audio', 'Midnight, Starlight, Blue, Purple, Orange', 'assets/images/products/airpods-max-2/airpods-max-2-midnight.png', 'PRO', 0, 1),
('TV & Home', 'Apple TV 4K', 'apple-tv-4k', 'The ultimate cinematic experience.', 'Apple TV 4K with Siri Remote for living rooms, executive lounges, and boardroom AirPlay.', '4K HDR | Siri Remote', 'Black', 'assets/images/products/apple-tv-4k/apple-tv-4k-black.png', 'NEW', 0, 1),
('TV & Home', 'HomePod mini 2', 'homepod-mini-2', 'Room-filling sound in a compact design.', 'HomePod mini 2 delivering room-filling 360-degree audio and smart home control in five finishes.', '5 Finishes | Smart Home & Audio', 'Dark Green, White, Dark Blue, Light Pink, Midnight', 'assets/images/products/homepod-mini-2/homepod-mini-2-dark-green.png', 'NEW', 0, 1),
('TV & Home', 'Apple HomeView', 'apple-homeview', 'Keep the whole home connected, entertained and in the know.', 'Apple HomeView smart home display for seamless home control, calls, and entertainment across Assam.', 'Smart Home Display | General Trade Channel', 'Silver, Light Pink, Starlight, Natural', 'assets/images/products/apple-homeview/apple-homeview-silver.png', 'NEW', 1, 1),
('TV & Home', 'HomePod', 'homepod', 'Immersive, high-fidelity audio. Profound sound.', 'Full-size HomePod engineered for room-sensing computational audio and spatial sound.', 'Spatial Audio | Room Sensing', 'Midnight, White', 'assets/images/products/homepod/homepod-midnight.png', NULL, 0, 1)
ON DUPLICATE KEY UPDATE
  category = VALUES(category),
  name = VALUES(name),
  tagline = VALUES(tagline),
  description = VALUES(description),
  key_specs = VALUES(key_specs),
  colors = VALUES(colors),
  image_url = VALUES(image_url),
  badge = VALUES(badge),
  is_featured = VALUES(is_featured),
  is_active = VALUES(is_active);
