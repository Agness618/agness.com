-- Create database (run in phpMyAdmin / MySQL client)
CREATE DATABASE IF NOT EXISTS agness_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE agness_db;

-- Contacts (saved messages)
CREATE TABLE IF NOT EXISTS contacts (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL,
  message TEXT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Blog posts
CREATE TABLE IF NOT EXISTS blog_posts (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  slug VARCHAR(255) UNIQUE,
  content MEDIUMTEXT NOT NULL,
  cover_image VARCHAR(255) DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Portfolio projects
CREATE TABLE IF NOT EXISTS projects (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  description TEXT NOT NULL,
  image VARCHAR(255) DEFAULT NULL,
  live_url VARCHAR(255) DEFAULT NULL,
  tags VARCHAR(255) DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Seed sample blog posts
INSERT INTO blog_posts (title, slug, content, cover_image) VALUES
('5 Keys to Launching a Startup Website', 'startup-website-keys',
 'Practical steps for idea validation, MVP scope, content planning, and launch metrics...',
 NULL),
('Local SEO Wins for Zambian SMEs', 'local-seo-wins-zambia',
 'How small businesses in Lusaka can improve discoverability with Google Business Profile...',
 NULL);

-- Seed sample projects
INSERT INTO projects (title, description, image, live_url, tags) 
VALUES
(
  'ZedMarket - E-commerce Website',
  'An e-commerce platform for local businesses to sell online in Zambia.',
  'assets/images/eclothes.jpg',
  'https://example.com/zedmarket',
  'E-commerce, PHP, MySQL'
),
(
  'Lusaka Eats - Food Delivery',
  'A modern food delivery system with real-time tracking.',
  'assets/images/efood.jpg',
  'https://example.com/lusakaeats',
  'Delivery, Web App, JavaScript'
);
