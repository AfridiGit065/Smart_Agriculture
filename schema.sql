CREATE DATABASE IF NOT EXISTS smart_agriculture CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE smart_agriculture;

-- 1. Roles
CREATE TABLE roles (
    role_id INT AUTO_INCREMENT PRIMARY KEY,
    role_name VARCHAR(50) UNIQUE NOT NULL
);

-- 2. Users (Common attributes)
CREATE TABLE users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20) UNIQUE,
    location VARCHAR(100),
    role_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (role_id) REFERENCES roles(role_id) ON DELETE CASCADE
);

-- 3. Markets
CREATE TABLE markets (
    market_id INT AUTO_INCREMENT PRIMARY KEY,
    market_name VARCHAR(100) NOT NULL UNIQUE,
    location VARCHAR(100)
);

CREATE TABLE farmers (
    farmer_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNIQUE NOT NULL,
    farm_location VARCHAR(100),
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
);

CREATE TABLE traders (
    trader_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNIQUE NOT NULL,
    visit_card VARCHAR(100),
    business_type VARCHAR(100) DEFAULT 'Trader',
    market_id INT NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (market_id) REFERENCES markets(market_id)
);

CREATE TABLE admins (
    admin_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNIQUE NOT NULL,
    admin_type ENUM('SYSTEM', 'OFFICER') NOT NULL DEFAULT 'SYSTEM',
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
);

-- 5. Crops
CREATE TABLE crops (
    crop_id INT AUTO_INCREMENT PRIMARY KEY,
    crop_name VARCHAR(100) NOT NULL,
    category VARCHAR(50),
    season VARCHAR(50)
);

-- 6. Price Status
CREATE TABLE price_status (
    status_id INT AUTO_INCREMENT PRIMARY KEY,
    status_name VARCHAR(50) UNIQUE NOT NULL
);

-- 7. Prices (Central Transaction Table)
CREATE TABLE prices (
    price_id INT AUTO_INCREMENT PRIMARY KEY,
    crop_id INT NOT NULL,
    market_id INT NOT NULL,
    
    -- Who set this price/qty?
    farmer_id INT NULL, 
    trader_id INT NULL,
    
    price_type VARCHAR(50) DEFAULT 'FARMER', -- 'OFFICIAL', 'TRADER', 'FARMER'
    
    price_per_unit DECIMAL(10,2) NOT NULL,
    quantity INT NULL,
    price_date DATE NOT NULL,
    status_id INT NOT NULL,
    
    FOREIGN KEY (crop_id) REFERENCES crops(crop_id),
    FOREIGN KEY (market_id) REFERENCES markets(market_id),
    FOREIGN KEY (farmer_id) REFERENCES farmers(farmer_id),
    FOREIGN KEY (status_id) REFERENCES price_status(status_id)
   
);



CREATE TABLE complaints (
    id INT AUTO_INCREMENT PRIMARY KEY,
    crop_id INT NOT NULL,
    market_name VARCHAR(100),
    reported_price DECIMAL(10,2),
    description TEXT,
    status VARCHAR(50) DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (crop_id) REFERENCES crops(crop_id)
);


CREATE TABLE weather (
    weather_id INT AUTO_INCREMENT PRIMARY KEY,
    district VARCHAR(100) NOT NULL,
    temperature DECIMAL(5,2),
    `condition` VARCHAR(50),
    advice TEXT,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE seasonal_advisory (
    id INT AUTO_INCREMENT PRIMARY KEY,
    district VARCHAR(100) NOT NULL,
    season VARCHAR(50),
    advisory_text TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE district_recommendation (
    id INT AUTO_INCREMENT PRIMARY KEY,
    district VARCHAR(100) NOT NULL,
    recommendation_text TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);




CREATE TABLE crop_demand (
    demand_id INT AUTO_INCREMENT PRIMARY KEY,
    crop_id INT NOT NULL,
    demand_quantity INT NOT NULL,
    FOREIGN KEY (crop_id) REFERENCES crops(crop_id)
);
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
CREATE TABLE seasonal_advisory (
    advisory_id INT AUTO_INCREMENT PRIMARY KEY,
    district VARCHAR(100) NOT NULL,
    season VARCHAR(50) NOT NULL,
    advisory_text TEXT NOT NULL
);
CREATE TABLE district_recommendation (
    recommendation_id INT AUTO_INCREMENT PRIMARY KEY,
    district VARCHAR(100) NOT NULL,
    recommendation_text TEXT NOT NULL
);
CREATE TABLE bills (
    bill_id INT AUTO_INCREMENT PRIMARY KEY,
    trader_id INT,
    crop_id INT,
    transaction_type ENUM('OFFICIAL_BUY','SELL'),
    quantity INT,
    unit_price DECIMAL(10,2),
    total_amount DECIMAL(12,2),
    bill_date DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE trader_stock (
    stock_id INT AUTO_INCREMENT PRIMARY KEY,
    trader_id INT,
    crop_id INT,
    quantity INT DEFAULT 0,
    UNIQUE(trader_id, crop_id)
);
ALTER TABLE complaints 
ADD official_price DECIMAL(10,2) NULL,
ADD price_difference DECIMAL(10,2) NULL;
ALTER TABLE markets ADD COLUMN is_frozen TINYINT DEFAULT 0;
ALTER TABLE traders ADD COLUMN investigation_status VARCHAR(50) DEFAULT 'Normal';
