CREATE DATABASE IF NOT EXISTS qj_travels
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;


CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('user', 'admin') DEFAULT 'user',
    status ENUM('active', 'blocked') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    last_login TIMESTAMP NULL,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP


ALTER TABLE users 
ADD COLUMN first_name VARCHAR(100) NULL AFTER username,
ADD COLUMN last_name VARCHAR(100) NULL AFTER first_name,
ADD COLUMN phone VARCHAR(20) NULL AFTER last_name,
ADD COLUMN gender ENUM('male', 'female', 'other') NULL AFTER phone,
ADD COLUMN date_of_birth DATE NULL AFTER gender,
ADD COLUMN profile_picture VARCHAR(255) NULL AFTER date_of_birth;
ADD COLUMN address VARCHAR(255) NULL AFTER phone;

ALTER TABLE users 
ADD COLUMN reset_token VARCHAR(255) DEFAULT NULL,
ADD COLUMN token_expiry DATETIME DEFAULT NULL;

);



-- Trips table
CREATE TABLE IF NOT EXISTS trips (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    city VARCHAR(100) NOT NULL,
    country VARCHAR(100) NOT NULL,
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    budget DECIMAL(10,2) DEFAULT 0.00,
    status ENUM('planning', 'active', 'completed', 'cancelled') DEFAULT 'planning',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_id (user_id),
    INDEX idx_start_date (start_date),
    INDEX idx_status (status)
);

-- Trip members table (for group trips)
CREATE TABLE IF NOT EXISTS trip_members (
    id INT AUTO_INCREMENT PRIMARY KEY,
    trip_id INT NOT NULL,
    user_id INT NOT NULL,
    role ENUM('owner', 'member') DEFAULT 'member',
    joined_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (trip_id) REFERENCES trips(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY unique_trip_user (trip_id, user_id),
    INDEX idx_trip_id (trip_id),
    INDEX idx_user_id (user_id)
);

-- Expenses table
CREATE TABLE IF NOT EXISTS expenses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    trip_id INT NOT NULL,
    user_id INT NOT NULL,
    category ENUM('accommodation', 'transportation', 'food', 'activities', 'shopping', 'emergency', 'other') DEFAULT 'other',
    description VARCHAR(255) NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    currency VARCHAR(3) DEFAULT 'USD',
    expense_date DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (trip_id) REFERENCES trips(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_trip_id (trip_id),
    INDEX idx_user_id (user_id),
    INDEX idx_category (category),
    INDEX idx_expense_date (expense_date)
);

-- Locations table (for recommended locations)
CREATE TABLE IF NOT EXISTS locations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    category ENUM('beach', 'mountain', 'city', 'historical', 'nature', 'adventure', 'cultural', 'religious') NOT NULL,
    city VARCHAR(100) NOT NULL,
    country VARCHAR(100) NOT NULL,
    short_description TEXT,
    full_description TEXT,
    image_path VARCHAR(500),
    place_id VARCHAR(255),
    latitude DECIMAL(10,8),
    longitude DECIMAL(11,8),
    tags TEXT,
    status ENUM('published', 'draft') DEFAULT 'draft',
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_category (category),
    INDEX idx_city (city),
    INDEX idx_status (status)

    ALTER TABLE locations ADD image_url VARCHAR(255) NULL;
ALTER TABLE locations ADD price_range VARCHAR(255) NULL;

);

-- User favorites table
CREATE TABLE IF NOT EXISTS user_favorites (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    location_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (location_id) REFERENCES locations(id) ON DELETE CASCADE,
    UNIQUE KEY unique_user_location (user_id, location_id),
    INDEX idx_user_id (user_id)
);

-- Trip itineraries table
CREATE TABLE IF NOT EXISTS trip_itineraries (
    id INT AUTO_INCREMENT PRIMARY KEY,
    trip_id INT NOT NULL,
    day_number INT NOT NULL,
    date DATE NOT NULL,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    location_id INT,
    start_time TIME,
    end_time TIME,
    estimated_cost DECIMAL(10,2) DEFAULT 0.00,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (trip_id) REFERENCES trips(id) ON DELETE CASCADE,
    FOREIGN KEY (location_id) REFERENCES locations(id) ON DELETE SET NULL,
    INDEX idx_trip_id (trip_id),
    INDEX idx_date (date)
);

-- Sessions table (for active sessions tracking)
CREATE TABLE IF NOT EXISTS sessions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    session_id VARCHAR(255) NOT NULL,
    ip_address VARCHAR(45),
    user_agent TEXT,
    last_activity TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_id (user_id),
    INDEX idx_last_activity (last_activity)
);

-- Audit logs table
CREATE TABLE IF NOT EXISTS audit_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    action VARCHAR(100) NOT NULL,
    target_type VARCHAR(50) NOT NULL,
    target_id INT NOT NULL,
    details TEXT,
    ip_address VARCHAR(45),
    user_agent TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_id (user_id),
    INDEX idx_action (action),
    INDEX idx_created_at (created_at)
);

-- Trip flags table (for admin moderation)
CREATE TABLE IF NOT EXISTS trip_flags (
    id INT AUTO_INCREMENT PRIMARY KEY,
    trip_id INT NOT NULL,
    user_id INT NOT NULL,
    reason TEXT NOT NULL,
    status ENUM('pending', 'resolved') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (trip_id) REFERENCES trips(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_trip_id (trip_id),
    INDEX idx_status (status)
);

-- Table for trip expenses
CREATE TABLE trip_expenses (
    id INT PRIMARY KEY AUTO_INCREMENT,
    trip_id INT NOT NULL,
    date DATE NOT NULL,
    category VARCHAR(50) NOT NULL,
    description VARCHAR(255) NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    currency VARCHAR(10) DEFAULT 'USD',
    payment_method VARCHAR(50) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (trip_id) REFERENCES trips(id) ON DELETE CASCADE,
    INDEX idx_trip_id (trip_id),
    INDEX idx_date (date),
    INDEX idx_category (category)
);

-- Optional: Table for expense budgets
CREATE TABLE trip_budgets (
    id INT PRIMARY KEY AUTO_INCREMENT,
    trip_id INT NOT NULL,
    total_budget DECIMAL(10,2) NOT NULL,
    currency VARCHAR(10) DEFAULT 'USD',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (trip_id) REFERENCES trips(id) ON DELETE CASCADE,
    UNIQUE KEY unique_trip_budget (trip_id)
);

-- Optional: Table for budget categories
CREATE TABLE budget_categories (
    id INT PRIMARY KEY AUTO_INCREMENT,
    trip_id INT NOT NULL,
    category VARCHAR(50) NOT NULL,
    allocated_amount DECIMAL(10,2) NOT NULL,
    spent_amount DECIMAL(10,2) DEFAULT 0.00,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (trip_id) REFERENCES trips(id) ON DELETE CASCADE,
    INDEX idx_trip_category (trip_id, category)
);

CREATE TABLE locations (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(255) NOT NULL,
    city VARCHAR(100) NOT NULL,
    country VARCHAR(100) NOT NULL,
    category ENUM('attraction', 'restaurant', 'hotel', 'landmark', 'nature', 'shopping', 'museum', 'beach', 'park') DEFAULT 'attraction',
    short_description VARCHAR(255),
    description TEXT,
    address TEXT,
    latitude DECIMAL(10, 8),
    longitude DECIMAL(11, 8),
    price_range ENUM('$', '$$', '$$$', '$$$$') DEFAULT '$$',
    opening_hours TEXT,
    contact_phone VARCHAR(20),
    contact_email VARCHAR(100),
    website VARCHAR(255),
    featured_image VARCHAR(255),
    image_gallery JSON,
    tags JSON,
    status ENUM('published', 'draft', 'archived') DEFAULT 'published',
    featured BOOLEAN DEFAULT FALSE,
    rating DECIMAL(3,2) DEFAULT 0.00,
    review_count INT DEFAULT 0,
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_city_country (city, country),
    INDEX idx_category (category),
    INDEX idx_status (status),
    INDEX idx_featured (featured),
    INDEX idx_rating (rating),
    SPATIAL INDEX idx_coordinates (latitude, longitude)
);

-- Insert sample locations
INSERT INTO locations (title, city, country, category, short_description, latitude, longitude, status, featured) VALUES
('Faisal Mosque', 'Islamabad', 'Pakistan', 'landmark', 'Iconic mosque at the foothills of Margalla Hills', 33.72994, 73.03844, 'published', TRUE),    
('Manora Beach', 'Karachi', 'Pakistan', 'nature', 'Scenic beach on Manora Island in Karachi', 24.79895, 66.96667, 'published', TRUE),   
('Naran', 'Kaghan Valley', 'Pakistan', 'nature', 'Alpine town in the high Kaghan Valley, known for its scenic beauty', 34.77778, 73.52528, 'published', TRUE),  
('Kaghan Valley', 'Mansehra', 'Pakistan', 'nature', 'Beautiful valley with rivers, meadows & mountain views', 34.77778, 73.52528, 'published', TRUE),   
('Chitral', 'Chitral', 'Pakistan', 'nature', 'Mountainous region in northern Pakistan, surrounded by peaks', 35.84194, 71.78194, 'published', TRUE),    
('Gilgit', 'Gilgit', 'Pakistan', 'nature', 'Northern city & gateway to Karakoram mountain region', 35.9187, 74.3124, 'published', TRUE),  
('Kashmir Valley', 'Azad Kashmir', 'Pakistan', 'nature', 'Lush green valley surrounded by Himalayan mountains', 34.0, 74.0, 'published', TRUE),   
('Lahore', 'Lahore', 'Pakistan', 'city', 'Cultural & historical heart of Punjab province', 31.558, 74.3507, 'published', TRUE),  
('Balochistan', 'Quetta', 'Pakistan', 'region', 'Vast southwestern province with rugged landscapes', 30.1798, 66.9750, 'published', TRUE),  
('Khyber Pakhtunkhwa', 'Peshawar', 'Pakistan', 'region', 'Province in northern Pakistan known for its valleys and mountains', 34.0151, 71.5250, 'published', TRUE); 
CREATE TABLE trip_itineraries (
    id INT PRIMARY KEY AUTO_INCREMENT,
    trip_id INT NOT NULL,
    day_number INT NOT NULL,
    date DATE NOT NULL,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    start_time TIME,
    end_time TIME,
    location_id INT,
    custom_location VARCHAR(255),
    estimated_cost DECIMAL(10,2) DEFAULT 0.00,
    currency VARCHAR(10) DEFAULT 'USD',
    notes TEXT,
    status ENUM('scheduled', 'completed', 'cancelled') DEFAULT 'scheduled',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (trip_id) REFERENCES trips(id) ON DELETE CASCADE,
    FOREIGN KEY (location_id) REFERENCES locations(id) ON DELETE SET NULL,
    INDEX idx_trip_id (trip_id),
    INDEX idx_date (date),
    INDEX idx_day_number (day_number),
    UNIQUE KEY unique_trip_day_activity (trip_id, day_number, title)
);


CREATE TABLE user_sessions (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    session_id VARCHAR(255) NOT NULL,
    ip_address VARCHAR(45),
    user_agent TEXT,
    page_visited VARCHAR(255),
    referrer VARCHAR(255),
    login_time TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    logout_time TIMESTAMP NULL,
    duration_seconds INT DEFAULT 0,
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_user_id (user_id),
    INDEX idx_session_id (session_id),
    INDEX idx_login_time (login_time),
    INDEX idx_page_visited (page_visited)
);

CREATE TABLE trips (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    city VARCHAR(100) NOT NULL,
    country VARCHAR(100) NOT NULL,
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    budget DECIMAL(12,2) DEFAULT 0.00,
    currency VARCHAR(10) DEFAULT 'USD',
    trip_type ENUM('solo', 'couple', 'family', 'friends', 'business') DEFAULT 'solo',
    privacy ENUM('public', 'private', 'shared') DEFAULT 'public',
    status ENUM('planning', 'active', 'completed', 'cancelled') DEFAULT 'planning',
    cover_image VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_id (user_id),
    INDEX idx_city_country (city, country),
    INDEX idx_dates (start_date, end_date),
    INDEX idx_status (status),
    INDEX idx_created_at (created_at),
    INDEX idx_trip_type (trip_type)
);

CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    first_name VARCHAR(50),
    last_name VARCHAR(50),
    profile_picture VARCHAR(255),
    phone VARCHAR(20),
    date_of_birth DATE,
    bio TEXT,
    role ENUM('user', 'admin', 'moderator') DEFAULT 'user',
    status ENUM('active', 'inactive', 'suspended', 'pending') DEFAULT 'active',
    email_verified BOOLEAN DEFAULT FALSE,
    last_login TIMESTAMP NULL,
    login_attempts INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_username (username),
    INDEX idx_email (email),
    INDEX idx_role (role),
    INDEX idx_status (status),
    INDEX idx_created_at (created_at)
);


CREATE TABLE system_logs (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    action_type VARCHAR(100) NOT NULL,
    table_name VARCHAR(100),
    record_id INT,
    old_values JSON,
    new_values JSON,
    ip_address VARCHAR(45),
    user_agent TEXT,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_user_id (user_id),
    INDEX idx_action_type (action_type),
    INDEX idx_created_at (created_at),
    INDEX idx_table_record (table_name, record_id)
);

CREATE TABLE location_reviews (
    id INT PRIMARY KEY AUTO_INCREMENT,
    location_id INT NOT NULL,
    user_id INT NOT NULL,
    rating INT NOT NULL CHECK (rating >= 1 AND rating <= 5),
    title VARCHAR(255),
    review_text TEXT,
    visit_date DATE,
    helpful_votes INT DEFAULT 0,
    status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (location_id) REFERENCES locations(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY unique_user_location (user_id, location_id),
    INDEX idx_location_id (location_id),
    INDEX idx_user_id (user_id),
    INDEX idx_rating (rating),
    INDEX idx_status (status),
    INDEX idx_created_at (created_at)
);

CREATE TABLE analytics_summary (
    id INT PRIMARY KEY AUTO_INCREMENT,
    date DATE NOT NULL,
    total_users INT DEFAULT 0,
    new_users INT DEFAULT 0,
    active_users INT DEFAULT 0,
    total_trips INT DEFAULT 0,
    new_trips INT DEFAULT 0,
    active_trips INT DEFAULT 0,
    total_locations INT DEFAULT 0,
    page_views INT DEFAULT 0,
    unique_visitors INT DEFAULT 0,
    avg_session_duration INT DEFAULT 0,
    bounce_rate DECIMAL(5,2) DEFAULT 0.00,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    UNIQUE KEY unique_date (date),
    INDEX idx_date (date)
);


CREATE TABLE popular_cities_cache (
    id INT PRIMARY KEY AUTO_INCREMENT,
    city VARCHAR(100) NOT NULL,
    country VARCHAR(100) NOT NULL,
    trip_count INT DEFAULT 0,
    user_count INT DEFAULT 0,
    month_year VARCHAR(7) NOT NULL, -- Format: YYYY-MM
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    UNIQUE KEY unique_city_month (city, country, month_year),
    INDEX idx_month_year (month_year),
    INDEX idx_trip_count (trip_count)
);

CREATE TABLE IF NOT EXISTS employees (
    id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    phone VARCHAR(20),
    position VARCHAR(100) NOT NULL,
    department VARCHAR(100) NOT NULL,
    salary DECIMAL(10,2) NOT NULL,
    hire_date DATE NOT NULL,
    status ENUM('active', 'inactive') DEFAULT 'active',
    address TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);


-- Trip expenses table
CREATE TABLE IF NOT EXISTS trip_expenses (
    id INT PRIMARY KEY AUTO_INCREMENT,
    trip_id INT NOT NULL,
    title VARCHAR(255) NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    paid_by INT NOT NULL,
    split_among JSON NOT NULL,
    expense_date DATE NOT NULL,
    category VARCHAR(100),
    currency VARCHAR(10) DEFAULT 'USD',
    payment_method VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (trip_id) REFERENCES trips(id),
    FOREIGN KEY (paid_by) REFERENCES users(id)
);

-- Trip members table (for group trips)
CREATE TABLE IF NOT EXISTS trip_members (
    id INT PRIMARY KEY AUTO_INCREMENT,
    trip_id INT NOT NULL,
    user_id INT NOT NULL,
    joined_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (trip_id) REFERENCES trips(id),
    FOREIGN KEY (user_id) REFERENCES users(id),
    UNIQUE KEY unique_trip_member (trip_id, user_id)
);

CREATE TABLE IF NOT EXISTS expense_settlements (
    id INT AUTO_INCREMENT PRIMARY KEY,
    trip_id INT NOT NULL,
    from_user INT NOT NULL,
    to_user INT NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    settled_date DATE DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (trip_id) REFERENCES trips(id) ON DELETE CASCADE,
    FOREIGN KEY (from_user) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (to_user) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_trip_id (trip_id),
    INDEX idx_from_user (from_user),
    INDEX idx_to_user (to_user)
);


-- System logs table for user activity tracking
CREATE TABLE IF NOT EXISTS system_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    action_type VARCHAR(100) NOT NULL,
    table_name VARCHAR(100),
    record_id INT,
    old_values JSON,
    new_values JSON,
    ip_address VARCHAR(45),
    user_agent TEXT,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_id (user_id),
    INDEX idx_action_type (action_type),
    INDEX idx_created_at (created_at),
    INDEX idx_table_record (table_name, record_id)
);


-- Create password_resets table
CREATE TABLE IF NOT EXISTS password_resets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) NOT NULL,
    token VARCHAR(255) NOT NULL,
    expires_at DATETIME NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    INDEX idx_email (email),
    INDEX idx_token (token),
    INDEX idx_expires_at (expires_at)
);


CREATE TABLE `password_resets` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `email` VARCHAR(255) NOT NULL,
  `token` VARCHAR(255) NOT NULL,
  `expires_at` DATETIME NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  INDEX (`email`)
);


-- Create recommended_trips table
CREATE TABLE IF NOT EXISTS recommended_trips (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    city VARCHAR(100) NOT NULL,
    country VARCHAR(100) NOT NULL,
    category VARCHAR(50) NOT NULL,
    min_budget DECIMAL(10,2) NOT NULL,
    max_budget DECIMAL(10,2) NOT NULL,
    duration INT NOT NULL,
    season VARCHAR(50) DEFAULT 'all',
    image VARCHAR(255),
    description TEXT,
    itinerary TEXT,
    popularity INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    INDEX idx_category (category),
    INDEX idx_budget (min_budget, max_budget),
    INDEX idx_duration (duration),
    INDEX idx_season (season),
    INDEX idx_popularity (popularity)
);

-- Insert sample recommended trips - All Pakistani Destinations
INSERT INTO recommended_trips (title, city, country, category, min_budget, max_budget, duration, season, image, description, itinerary, popularity) VALUES
('Hunza Valley Adventure', 'Hunza', 'Pakistan', 'mountains', 8000.00, 25000.00, 7, 'summer', 'https://images.unsplash.com/photo-1599156480044-1c47bf077478?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80', 'Experience breathtaking mountain views and rich culture in the spectacular Hunza Valley. Visit ancient forts and enjoy the hospitality of local people.', 'Day 1: Arrival in Karimabad, Altit Fort visit\nDay 2: Baltit Fort exploration\nDay 3: Rakaposhi viewpoint and local villages\nDay 4: Passu Glacier and Attabad Lake\nDay 5: Khunjerab Pass day trip\nDay 6: Local culture and handicrafts\nDay 7: Departure from Hunza', 45),
('Skardu & Shangrila Resort', 'Skardu', 'Pakistan', 'mountains', 10000.00, 30000.00, 6, 'summer', 'https://images.unsplash.com/photo-1567594320061-486ae48d5c43?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80', 'Discover the beauty of Skardu with its stunning lakes and majestic mountains. Perfect for nature lovers and adventure seekers.', 'Day 1: Arrival in Skardu\nDay 2: Shangrila Resort and Lower Kachura Lake\nDay 3: Upper Kachura Lake and boating\nDay 4: Satpara Lake and dam visit\nDay 5: Deosai Plains day trip\nDay 6: Local market and departure', 67),
('Fairy Meadows & Nanga Parbat', 'Fairy Meadows', 'Pakistan', 'mountains', 6000.00, 18000.00, 5, 'summer', 'https://images.unsplash.com/photo-1578662996442-48f60103fc96?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80', 'Witness the killer mountain Nanga Parbat up close. Stay in the magical Fairy Meadows with stunning views.', 'Day 1: Travel to Raikot Bridge and jeep to Fairy Meadows\nDay 2: Nanga Parbat base camp trek\nDay 3: Explore Fairy Meadows and photography\nDay 4: Jungle hiking and local cuisine\nDay 5: Return journey and departure', 34),
('Swat Valley Exploration', 'Swat', 'Pakistan', 'nature', 5000.00, 15000.00, 5, 'spring', 'https://images.unsplash.com/photo-1544551763-46a013bb70d5?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80', 'Explore the Switzerland of Pakistan with its lush green valleys, waterfalls, and rich Buddhist heritage.', 'Day 1: Arrival in Mingora\nDay 2: Malam Jabba skiing resort visit\nDay 3: Mahodand Lake day trip\nDay 4: Buddhist stupas and museum\nDay 5: Local markets and departure', 56),
('Murree & Galyat Hills', 'Murree', 'Pakistan', 'mountains', 3000.00, 12000.00, 4, 'winter', 'https://images.unsplash.com/photo-1578662996442-48f60103fc96?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80', 'Enjoy the scenic beauty of Murree hills with colonial-era architecture and pleasant weather throughout the year.', 'Day 1: Arrival in Murree, Mall Road walk\nDay 2: Patriata chairlift and viewpoints\nDay 3: Nathia Gali and Ayubia visit\nDay 4: Local shopping and departure', 89),
('Neelum Valley Adventure', 'Neelum Valley', 'Pakistan', 'nature', 4000.00, 14000.00, 6, 'summer', 'https://images.unsplash.com/photo-1544551763-46a013bb70d5?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80', 'Discover the paradise of Neelum Valley with its crystal clear rivers, lush forests, and stunning mountain scenery.', 'Day 1: Arrival in Muzaffarabad\nDay 2: Travel to Keran sector\nDay 3: Sharda and Kel visit\nDay 4: Arang Kel trekking\nDay 5: Local culture experience\nDay 6: Return and departure', 42),
('Gwadar Beach Vacation', 'Gwadar', 'Pakistan', 'beaches', 7000.00, 20000.00, 5, 'all', 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80', 'Relax on the pristine beaches of Gwadar with golden sands and clear blue waters of the Arabian Sea.', 'Day 1: Arrival in Gwadar\nDay 2: Gwadar port and beach exploration\nDay 3: Ormara day trip\nDay 4: Deep sea fishing experience\nDay 5: Local seafood and departure', 38),
('Chitral & Kalash Valley', 'Chitral', 'Pakistan', 'cultural', 8000.00, 22000.00, 7, 'spring', 'https://images.unsplash.com/photo-1551632811-561732d1e306?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80', 'Experience the unique culture of Kalash people and explore the beautiful valleys of Chitral.', 'Day 1: Arrival in Chitral\nDay 2: Kalash Valley entry and accommodation\nDay 3: Kalash culture and traditions\nDay 4: Bamburet and Rumbur valleys\nDay 5: Chitral Fort and local market\nDay 6: Tirich Mir views\nDay 7: Departure', 51),
('Kaghan & Naran Valley', 'Naran', 'Pakistan', 'nature', 6000.00, 18000.00, 6, 'summer', 'https://images.unsplash.com/photo-1578662996442-48f60103fc96?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80', 'Journey through the stunning Kaghan Valley with its beautiful lakes, waterfalls, and mountain scenery.', 'Day 1: Arrival in Balakot\nDay 2: Travel to Naran, Lake Saif-ul-Malook\nDay 3: Lalazar and Battakundi\nDay 4: Babusar Top day trip\nDay 5: Local hiking and photography\nDay 6: Return journey', 73),
('Lahore Heritage Tour', 'Lahore', 'Pakistan', 'city', 4000.00, 12000.00, 4, 'all', 'https://images.unsplash.com/photo-1529255484355-cb73c33c04bb?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80', 'Explore the cultural capital of Pakistan with its Mughal architecture, delicious food, and rich history.', 'Day 1: Arrival, Badshahi Mosque and Lahore Fort\nDay 2: Walled City and Food Street\nDay 3: Shalimar Gardens and museums\nDay 4: Anarkali Bazaar and departure', 95),
('Karachi Coastal Experience', 'Karachi', 'Pakistan', 'city', 5000.00, 15000.00, 4, 'winter', 'https://images.unsplash.com/photo-1599156480044-1c47bf077478?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80', 'Experience the vibrant city life of Karachi with its beaches, historical sites, and delicious cuisine.', 'Day 1: Arrival, Clifton Beach and Do Darya\nDay 2: Quaid-e-Azam Mausoleum and museums\nDay 3: Boat Basin and local food tour\nDay 4: Shopping and departure', 68),
('Islamabad & Margalla Hills', 'Islamabad', 'Pakistan', 'city', 3000.00, 10000.00, 3, 'all', 'https://images.unsplash.com/photo-1567594320061-486ae48d5c43?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80', 'Discover the beautiful capital city with its modern architecture, green spaces, and Margalla Hills hiking trails.', 'Day 1: Arrival, Faisal Mosque and Damn-e-Koh\nDay 2: Margalla Hills hiking and Monal\nDay 3: Lok Virsa and departure', 82),
('Ratti Gali Lake Trek', 'Neelum Valley', 'Pakistan', 'adventure', 4500.00, 13000.00, 5, 'summer', 'https://images.unsplash.com/photo-1578662996442-48f60103fc96?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80', 'Trek to the stunning Ratti Gali Lake through beautiful alpine meadows and enjoy the pristine natural beauty.', 'Day 1: Arrival in Muzaffarabad\nDay 2: Travel to Dowarian base camp\nDay 3: Ratti Gali Lake trek\nDay 4: Exploration and photography\nDay 5: Return and departure', 29),
('Shogran & Siri Paye', 'Kaghan Valley', 'Pakistan', 'nature', 5500.00, 16000.00, 4, 'summer', 'https://images.unsplash.com/photo-1544551763-46a013bb70d5?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80', 'Experience the beautiful meadows of Shogran and Siri Paye with panoramic mountain views.', 'Day 1: Arrival in Balakot\nDay 2: Travel to Shogran\nDay 3: Siri Paye meadows day trip\nDay 4: Local exploration and departure', 47),
('Makran Coastal Highway', 'Gwadar to Karachi', 'Pakistan', 'adventure', 12000.00, 35000.00, 8, 'winter', 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80', 'Road trip along the stunning Makran Coastal Highway with beautiful beaches, fishing villages, and unique landscapes.', 'Day 1: Start from Karachi\nDay 2: Ormara beaches\nDay 3: Astola Island visit\nDay 4: Pasni coastal town\nDay 5: Gwadar exploration\nDay 6: Kund Malir beach\nDay 7: Hingol National Park\nDay 8: Return to Karachi', 36);



CREATE TABLE employees (
    id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    phone VARCHAR(50),
    position VARCHAR(100),
    department VARCHAR(100),
    salary DECIMAL(10,2),
    hire_date DATE,
    status ENUM('active','inactive') DEFAULT 'active',
    address TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) NOT NULL UNIQUE,
    value TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
