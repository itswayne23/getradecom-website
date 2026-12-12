-- Remove SMB / Education / consumer positioning and "Apple India Store"
-- references from product copy so the catalogue stays General Trade focused.
-- Run this inside the target database (do not hardcode a database name).

UPDATE products SET
    description = 'Entry configuration for Assam''s Apple General Trade channel, available through authorised GE Tradecom retail partners.',
    key_specs   = 'Essential Lineup | General Trade Channel'
WHERE slug = 'iphone-17e';

UPDATE products SET
    key_specs = 'Proven Generation | General Trade Channel'
WHERE slug = 'iphone-16';

UPDATE products SET
    description = 'Apple Silicon MacBook Air family suited to Assam''s retail channel and mobile professional workflows.'
WHERE slug = 'macbook-air';

UPDATE products SET
    description = 'Sleek all-in-one iMac for creative work, retail counters, and home offices across Assam.'
WHERE slug = 'imac';

UPDATE products SET
    description = 'Small-footprint Mac mini suited to office deployments and developer workflows.'
WHERE slug = 'mac-mini';

UPDATE products SET
    description = '11-inch & 13-inch iPad Air (M4) for mobile business and retail teams across Assam.'
WHERE slug = 'ipad-air';

UPDATE products SET
    description = 'All-screen iPad powered by A16 in four bright finishes for retail counters and everyday use.'
WHERE slug = 'ipad-a16';

UPDATE products SET
    key_specs = 'Smart Home Display | General Trade Channel'
WHERE slug = 'apple-homeview';
