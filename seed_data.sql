USE smart_agriculture;

INSERT INTO roles (role_id, role_name) VALUES 
(1, 'Farmer'), 
(2, 'Trader'), 
(3, 'Admin'); 

-- 2. Insert Price Statuses
INSERT INTO price_status (status_id, status_name) VALUES 
(1, 'Pending'), 
(2, 'Approved'), 
(3, 'Rejected');

-- 3. Insert Markets (All Divisions of Bangladesh)
INSERT INTO markets (market_name, location) VALUES
-- Dhaka Division
('Kawran Bazar', 'Dhaka'),
('Sadarghat', 'Dhaka'),
('Mohammadpur Krishi Market', 'Dhaka'),
('Rayer Bazar', 'Dhaka'),
('Jatrabari Arats', 'Dhaka'),
('Savar Bazar', 'Savar'),
('Manikganj Sadar', 'Manikganj'),
('Gazipur Chowrasta', 'Gazipur'),
('Narayanganj Terminal Market', 'Narayanganj'),
-- Chattogram Division
('Reazuddin Bazar', 'Chattogram'),
('Khatunganj', 'Chattogram'),
('Pahartali Bazar', 'Chattogram'),
('Cumilla Town Hall', 'Cumilla'),
('Noakhali Maijdee Bazar', 'Noakhali'),
('Cox\'s Bazar Main Market', 'Cox\'s Bazar'),
-- Rajshahi Division
('Rajshahi Shaheb Bazar', 'Rajshahi'),
('Bogura Hat', 'Bogura'),
('Mahasthangarh Market', 'Bogura'),
('Naogaon Sadar', 'Naogaon'),
('Pabna Bazar', 'Pabna'),
('Sirajganj Bazar', 'Sirajganj'),
-- Khulna Division
('Khulna Boro Bazar', 'Khulna'),
('Sonadanga Truck Terminal', 'Khulna'),
('Jashore Boro Bazar', 'Jashore'),
('Kushtia Poura Bazar', 'Kushtia'),
('Satkhira Sadar', 'Satkhira'),
-- Barishal Division
('Barishal Port Road', 'Barishal'),
('Notun Bazar', 'Barishal'),
('Patuakhali Sadar', 'Patuakhali'),
('Bhola Sadar', 'Bhola'),
-- Sylhet Division
('Sylhet Sobhanigahat', 'Sylhet'),
('Kazir Bazar', 'Sylhet'),
('Moulvibazar Sadar', 'Moulvibazar'),
('Habiganj Sadar', 'Habiganj'),
-- Rangpur Division
('Rangpur City Bazar', 'Rangpur'),
('Dinajpur Rail Bazar', 'Dinajpur'),
('Thakurgaon Road', 'Thakurgaon'),
-- Mymensingh Division
('Mymensingh Mechua Bazar', 'Mymensingh'),
('Jamalpur Sadar', 'Jamalpur'),
('Sherpur Sadar', 'Sherpur');

-- 4. Insert Crops (Comprehensive List)
INSERT INTO crops (crop_name, category, season) VALUES
-- Cereals
('ধান (Rice)', 'Cereal', 'All Year'),
('গম (Wheat)', 'Cereal', 'Winter'),
('ভুট্টা (Maize)', 'Cereal', 'Summer'),
-- Vegetables (Winter)
('আলু (Potato)', 'Vegetable', 'Winter'),
('ফুলকপি (Cauliflower)', 'Vegetable', 'Winter'),
('বাঁধাকপি (Cabbage)', 'Vegetable', 'Winter'),
('মুলা (Radish)', 'Vegetable', 'Winter'),
('গাজর (Carrot)', 'Vegetable', 'Winter'),
('শিম (Bean)', 'Vegetable', 'Winter'),
('লাউ (Bottle Gourd)', 'Vegetable', 'Winter'),
('ব্রোকলি (Broccoli)', 'Vegetable', 'Winter'),
-- Vegetables (Summer/All Year)
('বেগুন (Brinjal)', 'Vegetable', 'All Year'),
('টমেটো (Tomato)', 'Vegetable', 'Winter'),
('ঢেঁড়স (Okra)', 'Vegetable', 'Summer'),
('পটল (Pointed Gourd)', 'Vegetable', 'Summer'),
('করলা (Bitter Gourd)', 'Vegetable', 'Summer'),
('মিষ্টিকুমড়া (Sweet Pumpkin)', 'Vegetable', 'All Year'),
('শসা (Cucumber)', 'Vegetable', 'Summer'),
('কাঁচ কলা (Green Banana)', 'Vegetable', 'All Year'),
('pepe (Green Papaya)', 'Vegetable', 'All Year'),
-- Spices
('পেঁয়াজ (Onion)', 'Spice', 'Winter'),
('রসুন (Garlic)', 'Spice', 'Winter'),
('আদা (Ginger)', 'Spice', 'All Year'),
('মরিচ (Chili)', 'Spice', 'All Year'),
('হলুদ (Turmeric)', 'Spice', 'All Year'),
('ধনে পাতা (Coriander Leaf)', 'Spice', 'Winter'),
-- Fruits
('আম (Mango)', 'Fruit', 'Summer'),
('কাঁঠাল (Jackfruit)', 'Fruit', 'Summer'),
('লিচু (Lychee)', 'Fruit', 'Summer'),
('কলা (Banana)', 'Fruit', 'All Year'),
('পেয়ারা (Guava)', 'Fruit', 'All Year'),
('তরমুজ (Watermelon)', 'Fruit', 'Summer'),
('আনারস (Pineapple)', 'Fruit', 'Summer'),
('নারকেল (Coconut)', 'Fruit', 'All Year'),
-- Fiber/Cash Crops
('পাট (Jute)', 'Fiber', 'Summer'),
('চা (Tea)', 'Cash Crop', 'All Year'),
('সুপারি (Betel Nut)', 'Cash Crop', 'All Year'),
('পান (Betel Leaf)', 'Cash Crop', 'All Year');

-- 5. Insert Users & Role Specific Data

-- System Admin
INSERT INTO users (name, email, password, phone, location, role_id) VALUES 
('System Admin', 'admin@gov.bd', 'admin123', '01700000001', 'Dhaka', 3);
INSERT INTO admins (user_id, admin_type) VALUES (LAST_INSERT_ID(), 'SYSTEM');

-- Market Officers (One per major division for demo)
INSERT INTO users (name, email, password, phone, location, role_id) VALUES 
('Rahim Khan', 'officer.dhaka@gov.bd', '1234', '01711111111', 'Dhaka', 3),
('Selim Reza', 'officer.manikganj@gov.bd', '1234', '01711111112', 'Manikganj', 3),
('Abdul Malek', 'officer.chat@gov.bd', '1234', '01811111111', 'Chattogram', 3),
('Boshir Ahmed', 'officer.raj@gov.bd', '1234', '01722222222', 'Rajshahi', 3);

INSERT INTO admins (user_id, admin_type) VALUES 
((SELECT user_id FROM users WHERE email='officer.dhaka@gov.bd'), 'OFFICER'),
((SELECT user_id FROM users WHERE email='officer.manikganj@gov.bd'), 'OFFICER'),
((SELECT user_id FROM users WHERE email='officer.chat@gov.bd'), 'OFFICER'),
((SELECT user_id FROM users WHERE email='officer.raj@gov.bd'), 'OFFICER');

-- Farmers
INSERT INTO users (name, email, password, phone, location, role_id) VALUES 
('Abdul Karim', 'karim@gmail.com', '1234', '01911111111', 'Manikganj', 1),
('Jamal Uddin', 'jamal@gmail.com', '1234', '01911111112', 'Bogura', 1),
('Hafizur Rahman', 'hafiz@gmail.com', '1234', '01911111113', 'Cumilla', 1),
('Sokina Begum', 'sokina@gmail.com', '1234', '01911111114', 'Jashore', 1);

INSERT INTO farmers (user_id, farm_location) VALUES 
((SELECT user_id FROM users WHERE email='karim@gmail.com'), 'Manikganj'),
((SELECT user_id FROM users WHERE email='jamal@gmail.com'), 'Bogura'),
((SELECT user_id FROM users WHERE email='hafiz@gmail.com'), 'Cumilla'),
((SELECT user_id FROM users WHERE email='sokina@gmail.com'), 'Jashore');

-- Traders
INSERT INTO users (name, email, password, phone, location, role_id) VALUES 
('Rafiqul Islam', 'rafiq@trader.com', '1234', '01833333331', 'Dhaka', 2),
('Sultan Ahmed', 'sultan@trader.com', '1234', '01833333332', 'Savar', 2),
('Borhan Uddin', 'borhan@trader.com', '1234', '01833333333', 'Chattogram', 2);

INSERT INTO traders (user_id, business_type, market_id) VALUES 
((SELECT user_id FROM users WHERE email='rafiq@trader.com'), 'Wholesaler', 1), -- Kawran Bazar
((SELECT user_id FROM users WHERE email='sultan@trader.com'), 'Retailer', 6), -- Savar Bazar
((SELECT user_id FROM users WHERE email='borhan@trader.com'), 'Wholesaler', 11); -- Khatunganj

-- 6. Insert Prices (Demo Data)

-- Official Prices (For all 38 crops)
INSERT INTO prices (crop_id, market_id, price_type, price_per_unit, price_date, status_id) VALUES
-- Cereals
(1, 1, 'OFFICIAL', 65.00, CURDATE(), 2), -- Rice
(2, 1, 'OFFICIAL', 45.00, CURDATE(), 2), -- Wheat
(3, 1, 'OFFICIAL', 35.00, CURDATE(), 2), -- Maize
-- Vegetables (Winter)
(4, 1, 'OFFICIAL', 40.00, CURDATE(), 2), -- Potato
(5, 1, 'OFFICIAL', 35.00, CURDATE(), 2), -- Cauliflower
(6, 1, 'OFFICIAL', 30.00, CURDATE(), 2), -- Cabbage
(7, 1, 'OFFICIAL', 25.00, CURDATE(), 2), -- Radish
(8, 1, 'OFFICIAL', 55.00, CURDATE(), 2), -- Carrot
(9, 1, 'OFFICIAL', 60.00, CURDATE(), 2), -- Bean
(10, 1, 'OFFICIAL', 45.00, CURDATE(), 2), -- Bottle Gourd
(11, 1, 'OFFICIAL', 50.00, CURDATE(), 2), -- Broccoli
-- Vegetables (Summer/All Year)
(12, 1, 'OFFICIAL', 60.00, CURDATE(), 2), -- Brinjal
(13, 1, 'OFFICIAL', 50.00, CURDATE(), 2), -- Tomato
(14, 1, 'OFFICIAL', 55.00, CURDATE(), 2), -- Okra
(15, 1, 'OFFICIAL', 60.00, CURDATE(), 2), -- Pointed Gourd
(16, 1, 'OFFICIAL', 75.00, CURDATE(), 2), -- Bitter Gourd
(17, 1, 'OFFICIAL', 35.00, CURDATE(), 2), -- Sweet Pumpkin
(18, 1, 'OFFICIAL', 45.00, CURDATE(), 2), -- Cucumber
(19, 1, 'OFFICIAL', 30.00, CURDATE(), 2), -- Green Banana
(20, 1, 'OFFICIAL', 35.00, CURDATE(), 2), -- Green Papaya
-- Spices
(21, 1, 'OFFICIAL', 90.00, CURDATE(), 2), -- Onion
(22, 1, 'OFFICIAL', 180.00, CURDATE(), 2), -- Garlic
(23, 1, 'OFFICIAL', 220.00, CURDATE(), 2), -- Ginger
(24, 1, 'OFFICIAL', 160.00, CURDATE(), 2), -- Chili
(25, 1, 'OFFICIAL', 190.00, CURDATE(), 2), -- Turmeric
(26, 1, 'OFFICIAL', 120.00, CURDATE(), 2), -- Coriander Leaf
-- Fruits
(27, 1, 'OFFICIAL', 110.00, CURDATE(), 2), -- Mango
(28, 1, 'OFFICIAL', 60.00, CURDATE(), 2), -- Jackfruit
(29, 1, 'OFFICIAL', 250.00, CURDATE(), 2), -- Lychee
(30, 1, 'OFFICIAL', 45.00, CURDATE(), 2), -- Banana
(31, 1, 'OFFICIAL', 70.00, CURDATE(), 2), -- Guava
(32, 1, 'OFFICIAL', 40.00, CURDATE(), 2), -- Watermelon
(33, 1, 'OFFICIAL', 50.00, CURDATE(), 2), -- Pineapple
(34, 1, 'OFFICIAL', 90.00, CURDATE(), 2), -- Coconut
-- Fiber/Cash Crops
(35, 1, 'OFFICIAL', 65.00, CURDATE(), 2), -- Jute
(36, 1, 'OFFICIAL', 450.00, CURDATE(), 2), -- Tea
(37, 1, 'OFFICIAL', 320.00, CURDATE(), 2), -- Betel Nut
(38, 1, 'OFFICIAL', 250.00, CURDATE(), 2); -- Betel Leaf

-- Farmer Proposals
INSERT INTO prices (crop_id, market_id, farmer_id, price_per_unit, quantity, price_date, status_id) VALUES
(1, 5, (SELECT farmer_id FROM farmers LIMIT 1), 62.00, 500, CURDATE(), 1),
(4, 5, (SELECT farmer_id FROM farmers LIMIT 1), 38.00, 1000, CURDATE(), 1);

-- Syndication Simulation Data
-- Multiple traders buying Rice at high price in Kawran Bazar
INSERT INTO prices (crop_id, market_id, trader_id, price_type, price_per_unit, quantity, price_date, status_id) VALUES
(1, 1, (SELECT user_id FROM users WHERE email='rafiq@trader.com'), 'TRADER', 72.00, 5000, CURDATE(), 2),
(1, 1, (SELECT user_id FROM users WHERE email='borhan@trader.com'), 'TRADER', 73.50, 4000, CURDATE(), 2);

-- Hoarding Simulation Data
-- Trader holding stock for > 7 days
INSERT INTO prices (crop_id, market_id, trader_id, price_type, price_per_unit, quantity, price_date, status_id) VALUES
(4, 1, (SELECT user_id FROM users WHERE email='rafiq@trader.com'), 'TRADER', 48.00, 10000, DATE_SUB(CURDATE(), INTERVAL 10 DAY), 2);

-- 7. Insert Complaints
INSERT INTO complaints (crop_id, market_name, reported_price, description, status) VALUES
(4, 'Kawran Bazar', 75.00, 'Price is too high compared to govt rate!', 'Pending'),
(21, 'Savar Bazar', 130.00, 'Onion price manipulated by sindicate.', 'Pending'),
(1, 'Bogura Hat', 70.00, 'Rice quality is poor but price is high', 'Investigating');

-- 8. Crop Demand
INSERT INTO crop_demand (crop_id, demand_quantity) VALUES
(1, 1000000), -- Rice
(2, 500000), -- Wheat
(3, 300000), -- Maize
(4, 800000), -- Potato
(5, 200000), -- Cauliflower
(6, 200000), -- Cabbage
(7, 150000), -- Radish
(8, 180000), -- Carrot
(9, 120000), -- Bean
(10, 140000), -- Bottle Gourd
(11, 50000),  -- Broccoli
(12, 350000), -- Brinjal
(13, 400000), -- Tomato
(14, 160000), -- Okra
(15, 130000), -- Pointed Gourd
(16, 110000), -- Bitter Gourd
(17, 220000), -- Sweet Pumpkin
(18, 190000), -- Cucumber
(19, 210000), -- Green Banana
(20, 100000), -- Green Papaya
(21, 600000), -- Onion
(22, 250000), -- Garlic
(23, 200000), -- Ginger
(24, 300000), -- Chili
(25, 180000), -- Turmeric
(26, 80000),  -- Coriander Leaf
(27, 900000), -- Mango
(28, 500000), -- Jackfruit
(29, 200000), -- Lychee
(30, 700000), -- Banana
(31, 300000), -- Guava
(32, 400000), -- Watermelon
(33, 150000), -- Pineapple
(34, 250000), -- Coconut
(35, 600000), -- Jute
(36, 120000), -- Tea
(37, 90000),  -- Betel Nut
(38, 300000); -- Betel Leaf


-- 9 Executives (Ensuring coverage for all demo farmers)
-- Farmers are in: Manikganj, Bogura, Cumilla, Jashore
INSERT INTO executives 
(name, designation, phone, email, district, created_by)
VALUES
('Md. Rahim Uddin', 'Upazila Agriculture Officer', '01711111111', 'rahim.m@gov.bd', 'Manikganj', 1),
('Shamima Akter', 'District Agriculture Officer', '01722222222', 'shamima.b@gov.bd', 'Bogura', 1),
('Abdul Karim', 'Agriculture Extension Officer', '01733333333', 'karim.c@gov.bd', 'Cumilla', 1),
('Sokina Begum', 'Sub-Assistant Agriculture Officer', '01744444444', 'sokina.j@gov.bd', 'Jashore', 1),
('Rafiqul Islam', 'Upazila Agriculture Officer', '01755555555', 'rafiq.d@gov.bd', 'Dhaka', 1),
('Nasrin Jahan', 'District Agriculture Officer', '01766666666', 'nasrin.r@gov.bd', 'Rajshahi', 1);

-- 10. Seasonal Advisory Data
INSERT INTO seasonal_advisory (district, season, advisory_text) VALUES
('Manikganj', 'Winter', 'Suitable crops: Potato, Mustard. Irrigation required every 7 days.'),
('Bogura', 'Winter', 'Apply zinc fertilizer for better potato yield. Watch out for late blight.'),
('Cumilla', 'Winter', 'Ideal time for winter vegetables like Cauliflower and Cabbage.'),
('Jashore', 'Winter', 'Date juice collection season. Protect seedlings from cold fog.'),
('Dhaka', 'Winter', 'Urban rooftop gardening advisory: Water plants in the morning.'),

('Rajshahi', 'Winter', 'Mango trees need special care against hopping insects.'),
('Barishal', 'Winter', 'Prepare land for water-melon cultivation. Check soil salinity.'),
('Sylhet', 'Winter', 'Tea garden pruning time. Protect vegetable beds from heavy fog.'),
('Rangpur', 'Winter', 'Tobacco and corn cultivation season. Monitor for cutworms.');

-- 11. District Recommendation Data
INSERT INTO district_recommendation (district, recommendation_text) VALUES
('Manikganj', 'Rice and vegetables are highly suitable due to fertile soil and irrigation support.'),
('Bogura', 'High potential for Potato and Spice cultivation using modern cold storage.'),
('Cumilla', 'Famous for vegetables and rice. Consider high-yield rice varieties this season.'),
('Jashore', 'Flower cultivation and date palm are profitable here. Focus on organic methods.'),
('Dhaka', 'Focus on high-value short-duration crops like Lettuce and Capsicum.'),
('Rajshahi', 'Mango capital. Inter-cropping with turmoil and ginger is recommended.'),
('Barishal', 'Floating agriculture is traditional here. Good for leafy vegetables.'),
('Sylhet', 'Tea and Citrus fruits (Shatkora, Orange) grow best in this acidic soil.'),
('Rangpur', 'Tobacco is a major cash crop, but Maize is gaining popularity for better ROI.');
ALTER TABLE markets
ADD COLUMN latitude DECIMAL(10,8) NULL,
ADD COLUMN longitude DECIMAL(11,8) NULL;


UPDATE markets SET latitude=23.8647, longitude=90.0047 WHERE market_name='Manikganj Sadar';
UPDATE markets SET latitude=23.8380, longitude=90.2573 WHERE market_name='Savar Bazar';
UPDATE markets SET latitude=23.9999, longitude=90.4203 WHERE market_name='Gazipur Chowrasta';

UPDATE markets SET latitude=23.7806, longitude=90.4070 WHERE market_name='Kawran Bazar';
UPDATE markets SET latitude=23.7099, longitude=90.4071 WHERE market_name='Sadarghat';
UPDATE markets SET latitude=23.7639, longitude=90.3587 WHERE market_name='Mohammadpur Krishi Market';
UPDATE markets SET latitude=23.7250, longitude=90.3660 WHERE market_name='Rayer Bazar';
UPDATE markets SET latitude=23.7114, longitude=90.4287 WHERE market_name='Jatrabari Arats';

UPDATE markets SET latitude=24.3745, longitude=88.6042 WHERE market_name='Rajshahi Shaheb Bazar';
UPDATE markets SET latitude=24.8481, longitude=89.3716 WHERE market_name='Bogra Hat';
UPDATE markets SET latitude=22.8456, longitude=89.5403 WHERE market_name='Khulna Boro Bazar';
UPDATE markets SET latitude=22.3569, longitude=91.7832 WHERE market_name='Reazuddin Bazar';
UPDATE markets SET latitude=24.8949, longitude=91.8687 WHERE market_name='Sylhet Town Hall';
UPDATE markets SET latitude=25.7439, longitude=89.2752 WHERE market_name='Rangpur Sadar';
UPDATE markets SET latitude=22.7010, longitude=90.3535 WHERE market_name='Barishal Bazar';
UPDATE markets SET latitude=24.7471, longitude=90.4203 WHERE market_name='Mymensingh Sadar';
UPDATE markets SET latitude=23.6238, longitude=90.5000 
WHERE market_name='Narayanganj Terminal Market';

UPDATE markets SET latitude=22.3300, longitude=91.8250 
WHERE market_name='Khatunganj';

UPDATE markets SET latitude=22.3200, longitude=91.8000 
WHERE market_name='Pahartali Bazar';

UPDATE markets SET latitude=23.4607, longitude=91.1809 
WHERE market_name='Cumilla Town Hall';

UPDATE markets SET latitude=22.8696, longitude=91.0995 
WHERE market_name='Noakhali Maijdee Bazar';

UPDATE markets SET latitude=21.4272, longitude=92.0058 
WHERE market_name='Cox''s Bazar Main Market';

UPDATE markets SET latitude=24.8481, longitude=89.3716 
WHERE market_name='Bogura Hat';

UPDATE markets SET latitude=24.8310, longitude=89.3410 
WHERE market_name='Mahasthangarh Market';

UPDATE markets SET latitude=24.7936, longitude=88.9318 
WHERE market_name='Naogaon Sadar';

UPDATE markets SET latitude=24.0064, longitude=89.2372 
WHERE market_name='Pabna Bazar';

UPDATE markets SET latitude=24.4534, longitude=89.7007 
WHERE market_name='Sirajganj Bazar';

UPDATE markets SET latitude=22.8300, longitude=89.5200 
WHERE market_name='Sonadanga Truck Terminal';

UPDATE markets SET latitude=23.1692, longitude=89.2130 
WHERE market_name='Jashore Boro Bazar';

UPDATE markets SET latitude=23.9088, longitude=89.1220 
WHERE market_name='Kushtia Poura Bazar';

INSERT INTO markets (market_name, location, latitude, longitude) VALUES

-- Dhaka Division
('Demra Staff Quarter Bazar', 'Dhaka', 23.7205, 90.4818),
('Keraniganj Bazar', 'Dhaka', 23.6866, 90.3400),
('Nawabganj Bazar', 'Dhaka', 23.5640, 90.1580),
('Tangail Sadar Bazar', 'Tangail', 24.2513, 89.9167),
('Kishoreganj Bazar', 'Kishoreganj', 24.4449, 90.7766),

-- Chattogram Division
('Agrabad Access Road Market', 'Chattogram', 22.3258, 91.8151),
('Feni Sadar Bazar', 'Feni', 23.0231, 91.3976),
('Lakshmipur Bazar', 'Lakshmipur', 22.9425, 90.8410),
('Brahmanbaria Sadar Bazar', 'Brahmanbaria', 23.9571, 91.1117),

-- Rajshahi Division
('Chapainawabganj Bazar', 'Chapainawabganj', 24.5965, 88.2775),
('Joypurhat Sadar Bazar', 'Joypurhat', 25.0968, 89.0238),
('Natore Bazar', 'Natore', 24.4206, 89.0003),

-- Khulna Division
('Satkhira Bazar', 'Satkhira', 22.7085, 89.0715),
('Bagerhat Sadar Bazar', 'Bagerhat', 22.6602, 89.7895),
('Jhenaidah Bazar', 'Jhenaidah', 23.5448, 89.1726),

-- Barishal Division
('Patuakhali Sadar Bazar', 'Patuakhali', 22.3596, 90.3293),
('Bhola Sadar Bazar', 'Bhola', 22.6859, 90.6482),

-- Sylhet Division
('Moulvibazar Sadar Bazar', 'Moulvibazar', 24.4829, 91.7774),
('Habiganj Bazar', 'Habiganj', 24.3740, 91.4150),

-- Rangpur Division
('Dinajpur Bazar', 'Dinajpur', 25.6279, 88.6332),
('Gaibandha Bazar', 'Gaibandha', 25.3288, 89.5287),
('Thakurgaon Bazar', 'Thakurgaon', 26.0337, 88.4694),

-- Mymensingh Division
('Netrokona Sadar Bazar', 'Netrokona', 24.8833, 90.7270),
('Jamalpur Bazar', 'Jamalpur', 24.9167, 89.9333);

