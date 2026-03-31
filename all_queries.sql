/* =========================================================
   BSAMS – ALL DATA QUERIES (REFERENCE SQL FILE)
   Project: Bangladesh Smart Agriculture Monitoring System
   ========================================================= */


/* =========================================================
   1) LOGIN PAGE (index.php)
   ========================================================= */
-- Fetch user by email or phone
SELECT user_id, password, role_id
FROM users
WHERE email = ? OR phone = ?
LIMIT 1;

-- Fetch admin type (SYSTEM / OFFICER)
SELECT admin_type
FROM admins
WHERE user_id = ?;


/* =========================================================
   2) SIGNUP PAGE (signup.php)
   ========================================================= */
-- Fetch all markets for trader registration
SELECT market_id, market_name
FROM markets
ORDER BY market_name ASC;

-- Get role_id by role name
SELECT role_id
FROM roles
WHERE role_name = ?;

-- Insert new user
INSERT INTO users (name, email, password, phone, location, role_id)
VALUES (?, ?, ?, ?, ?, ?);

-- Insert farmer profile
INSERT INTO farmers (user_id, farm_location)
VALUES (?, ?);

-- Insert trader profile
INSERT INTO traders (user_id, business_type, market_id)
VALUES (?, 'Trader', ?);

-- Insert officer/admin profile
INSERT INTO admins (user_id, admin_type)
VALUES (?, 'OFFICER');


/* =========================================================
   3) FARMER DASHBOARD (farmer.php)
   ========================================================= */
-- Fetch farmer profile
SELECT u.name, u.phone, u.location, f.farmer_id
FROM users u
JOIN farmers f ON u.user_id = f.user_id
WHERE u.user_id = ?;

-- Fetch official price for selected crop
SELECT p.price_per_unit
FROM prices p
JOIN price_status s ON p.status_id = s.status_id
WHERE p.crop_id = ?
  AND p.farmer_id IS NULL
  AND s.status_name = 'Approved'
ORDER BY p.price_date DESC
LIMIT 1;

-- Get Pending status_id
SELECT status_id
FROM price_status
WHERE status_name = 'Pending';

-- Insert farmer sell proposal
INSERT INTO prices (
    crop_id, market_id, farmer_id,
    price_per_unit, quantity,
    price_date, status_id
)
VALUES (?, ?, ?, ?, ?, CURDATE(), ?);

-- Fetch farmer’s submitted proposals
SELECT c.crop_name, p.quantity, p.price_per_unit,
       s.status_name, p.price_date
FROM prices p
JOIN crops c ON p.crop_id = c.crop_id
JOIN price_status s ON p.status_id = s.status_id
WHERE p.farmer_id = ?
ORDER BY p.price_date DESC;


/* =========================================================
   4) FAIR PRICE PAGE (fairprice.php)
   ========================================================= */
-- Fetch latest approved government prices
SELECT c.crop_name, p.price_per_unit, p.price_date
FROM prices p
JOIN crops c ON p.crop_id = c.crop_id
WHERE p.status_id = 2
  AND p.farmer_id IS NULL
  AND p.trader_id IS NULL
  AND p.price_date = (
      SELECT MAX(p2.price_date)
      FROM prices p2
      WHERE p2.crop_id = p.crop_id
        AND p2.status_id = 2
        AND p2.farmer_id IS NULL
        AND p2.trader_id IS NULL
  )
ORDER BY c.crop_name;


/* =========================================================
   5) OFFICIAL PRICE API (get_official_price.php)
   ========================================================= */
-- Fetch latest approved official price for crop
SELECT p.price_per_unit
FROM prices p
JOIN price_status s ON p.status_id = s.status_id
WHERE p.crop_id = ?
  AND p.farmer_id IS NULL
  AND s.status_name = 'Approved'
ORDER BY p.price_date DESC
LIMIT 1;


/* =========================================================
   6) TRADER DASHBOARD (trader.php)
   ========================================================= */
-- Fetch trader profile
SELECT u.name, t.trader_id, t.business_type,
       m.market_name, m.market_id
FROM users u
JOIN traders t ON u.user_id = t.user_id
JOIN markets m ON t.market_id = m.market_id
WHERE u.user_id = ?;

-- Fetch official price for buying
SELECT price_per_unit
FROM prices
WHERE crop_id = ?
  AND price_type = 'OFFICIAL'
  AND status_id = 2
ORDER BY price_date DESC
LIMIT 1;

-- Insert trader purchase (official buy)
INSERT INTO prices (
    crop_id, market_id, trader_id,
    price_type, price_per_unit,
    quantity, price_date, status_id
)
VALUES (?, ?, ?, 'TRADER', ?, ?, CURDATE(), 2);

-- Trader purchase history
SELECT c.crop_name, p.quantity,
       p.price_per_unit, p.price_date
FROM prices p
JOIN crops c ON p.crop_id = c.crop_id
WHERE p.trader_id = ?
  AND p.price_type = 'TRADER'
ORDER BY p.price_date DESC;


/* =========================================================
   7) TRADER SELL PANEL (trader_sell.php)
   ========================================================= */
-- Fetch trader market info
SELECT t.trader_id, t.market_id, m.market_name
FROM traders t
JOIN markets m ON t.market_id = m.market_id
WHERE t.user_id = ?;

-- Fetch govt price before sell
SELECT price_per_unit
FROM prices
WHERE crop_id = ?
  AND price_type = 'OFFICIAL'
  AND status_id = 2
ORDER BY price_date DESC
LIMIT 1;

-- Insert trader sell record
INSERT INTO prices (
    crop_id, market_id, trader_id,
    price_type, price_per_unit,
    quantity, price_date, status_id
)
VALUES (?, ?, ?, 'TRADER', ?, ?, CURDATE(), 2);

-- Insert price violation if exceeded limit
INSERT INTO price_violation (
    trader_id, crop_id,
    govt_price, sold_price,
    deviation_percent, violation_date
)
VALUES (?, ?, ?, ?, ?, CURDATE());


/* =========================================================
   8) OFFICER PANEL (officer.php)
   ========================================================= */
-- Fetch officer profile
SELECT u.name, u.location
FROM users u
JOIN admins a ON u.user_id = a.user_id
WHERE u.user_id = ?;

-- Pending farmer price proposals
SELECT p.price_id, u.name AS farmer_name,
       c.crop_name, p.price_per_unit, p.quantity
FROM prices p
JOIN farmers f ON p.farmer_id = f.farmer_id
JOIN users u ON f.user_id = u.user_id
JOIN crops c ON p.crop_id = c.crop_id
WHERE p.status_id = 1;

-- Approve price
UPDATE prices SET status_id = 2 WHERE price_id = ?;

-- Reject price
UPDATE prices SET status_id = 3 WHERE price_id = ?;

-- Hoarding detection
SELECT u.name AS trader_name, c.crop_name,
       SUM(p.quantity) AS stock_qty,
       DATEDIFF(CURDATE(), MAX(p.price_date)) AS inactive_days
FROM prices p
JOIN traders t ON p.trader_id = t.user_id
JOIN users u ON t.user_id = u.user_id
JOIN crops c ON p.crop_id = c.crop_id
WHERE p.status_id = 2
GROUP BY t.user_id, c.crop_id
HAVING inactive_days >= 7;

-- Syndicate detection
SELECT m.market_name, c.crop_name,
       GROUP_CONCAT(u.name SEPARATOR ', ') AS traders,
       ROUND(
         (SUM(p.quantity) /
          (SELECT SUM(p2.quantity)
           FROM prices p2
           WHERE p2.crop_id = p.crop_id
             AND p2.market_id = p.market_id
             AND p2.status_id = 2
             AND p2.price_date >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
          )) * 100, 2
       ) AS market_share
FROM prices p
JOIN traders t ON p.trader_id = t.user_id
JOIN users u ON t.user_id = u.user_id
JOIN crops c ON p.crop_id = c.crop_id
JOIN markets m ON p.market_id = m.market_id
WHERE p.status_id = 2
GROUP BY p.market_id, p.crop_id
HAVING market_share >= 70;

-- Pending public complaints
SELECT c.crop_name, cp.market_name,
       cp.reported_price, cp.description, cp.created_at
FROM complaints cp
JOIN crops c ON cp.crop_id = c.crop_id
WHERE cp.status = 'Pending';


/* =========================================================
   9) NATIONAL STATUS (national_status.php)
   ========================================================= */
-- National supply & demand summary
SELECT 
    c.crop_name,
    IFNULL(SUM(fp.quantity),0) AS farmer_qty,
    IFNULL(SUM(tp.quantity),0) AS market_qty,
    d.demand_quantity
FROM crops c
LEFT JOIN crop_demand d ON c.crop_id = d.crop_id
LEFT JOIN prices fp ON c.crop_id = fp.crop_id
    AND fp.farmer_id IS NOT NULL
    AND fp.status_id = 2
LEFT JOIN prices tp ON c.crop_id = tp.crop_id
    AND tp.trader_id IS NOT NULL
    AND tp.status_id = 2
GROUP BY c.crop_id, c.crop_name, d.demand_quantity
ORDER BY c.crop_name;

CREATE TABLE executives (
    executive_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    designation VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    email VARCHAR(100),
    district VARCHAR(100) NOT NULL,
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (created_by) REFERENCES users(user_id)
);
/* =========================================================
   END OF FILE
   ========================================================= */
