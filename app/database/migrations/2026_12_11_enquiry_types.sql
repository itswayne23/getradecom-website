-- Align the enquiries.enquiry_type ENUM with the current General Trade enquiry set.
-- Legacy values are retained so historical rows remain valid.
-- Run this inside the target database (do not hardcode a database name).

ALTER TABLE enquiries
    MODIFY COLUMN enquiry_type ENUM(
        'retail_trade',
        'channel_partner',
        'product_offers',
        'distribution_network',
        'stock_notify',
        'career',
        'general',
        'product',
        'specialist',
        'business',
        'trade_in',
        'workshop',
        'dealer_onboarding',
        'education'
    ) NOT NULL DEFAULT 'general';
