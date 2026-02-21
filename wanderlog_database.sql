-- ============================================
--  WanderLog Database - Full Setup
--  1. Go to phpMyAdmin
--  2. Select wanderlog_database
--  3. Click SQL tab
--  4. Paste this entire file and click Go
-- ============================================

-- Drop old tables if they exist (clean start)
SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS comments;
DROP TABLE IF EXISTS posts;
DROP TABLE IF EXISTS categories;
DROP TABLE IF EXISTS contact_messages;
DROP TABLE IF EXISTS contacts;
DROP TABLE IF EXISTS users;
DROP TABLE IF EXISTS admins;

SET FOREIGN_KEY_CHECKS = 1;

-- ============================================
-- TABLE: users (admin accounts)
-- ============================================
CREATE TABLE users (
    id       INT AUTO_INCREMENT PRIMARY KEY,
    name     VARCHAR(100) NOT NULL,
    email    VARCHAR(150) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ============================================
-- TABLE: categories
-- ============================================
CREATE TABLE categories (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    category_name VARCHAR(100) NOT NULL,
    created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ============================================
-- TABLE: posts
-- ============================================
CREATE TABLE posts (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    user_id       INT,
    category_id   INT,
    title         VARCHAR(255) NOT NULL,
    description   TEXT NOT NULL,
    image         VARCHAR(255),
    trip_duration VARCHAR(50),
    difficulty    ENUM('Easy','Moderate','Challenging') DEFAULT 'Easy',
    status        ENUM('published','draft') DEFAULT 'draft',
    created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id)     REFERENCES users(id)      ON DELETE SET NULL,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
);

-- ============================================
-- TABLE: comments
-- ============================================
CREATE TABLE comments (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    post_id    INT,
    name       VARCHAR(100) NOT NULL,
    email      VARCHAR(150),
    message    TEXT NOT NULL,
    status     ENUM('pending','approved') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (post_id) REFERENCES posts(id) ON DELETE CASCADE
);

-- ============================================
-- TABLE: contact_messages
-- ============================================
CREATE TABLE contact_messages (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    name       VARCHAR(100) NOT NULL,
    email      VARCHAR(150) NOT NULL,
    message    TEXT NOT NULL,
    reply      TEXT,
    replied_at DATETIME,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ============================================
-- SAMPLE DATA: Categories
-- ============================================
INSERT INTO categories (category_name) VALUES
('Mountain Trekking'),
('Beach & Islands'),
('City Exploration'),
('Camping & Hiking'),
('Water Adventures'),
('Safari & Wildlife'),
('Budget Travel'),
('Backpacking');

-- ============================================
-- SAMPLE DATA: Admin user
-- Password is: 123456
-- ============================================
INSERT INTO users (name, email, password) VALUES
('Admin', 'admin@wanderlog.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');
