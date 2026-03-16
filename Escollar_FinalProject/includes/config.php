<?php

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'realestate_db');

define('SITE_NAME', 'Real Estate Management');
define('SITE_URL', 'http://localhost/realestate');
define('UPLOAD_DIR', __DIR__ . '/../uploads/properties/');
define('UPLOAD_URL', SITE_URL . '/uploads/properties/');

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS);
if ($conn->connect_error) {
    die('<div style="font-family:Arial;padding:30px;color:red;">
        <h2>MySQL Connection Failed</h2>
        <p>' . $conn->connect_error . '</p>
        <p>Make sure XAMPP MySQL is running.</p>
    </div>');
}
$conn->set_charset("utf8mb4");

$conn->query("CREATE DATABASE IF NOT EXISTS `" . DB_NAME . "` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci");
$conn->select_db(DB_NAME);

$already_setup = $conn->query("SHOW TABLES LIKE 'users'")->num_rows > 0;

if (!$already_setup) {

    $conn->query("SET FOREIGN_KEY_CHECKS = 0");

    $conn->query("CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        full_name VARCHAR(100) NOT NULL,
        email VARCHAR(100) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");

    $conn->query("CREATE TABLE IF NOT EXISTS property_types (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(50) NOT NULL
    )");

    $conn->query("CREATE TABLE IF NOT EXISTS properties (
        id INT AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(150) NOT NULL,
        description TEXT,
        type_id INT,
        status ENUM('For Sale','For Rent','Sold','Rented') DEFAULT 'For Sale',
        price DECIMAL(15,2) NOT NULL,
        bedrooms INT DEFAULT 0,
        bathrooms INT DEFAULT 0,
        area_sqft DECIMAL(10,2),
        address VARCHAR(255),
        city VARCHAR(100),
        image VARCHAR(255),
        featured TINYINT(1) DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        FOREIGN KEY (type_id) REFERENCES property_types(id) ON DELETE SET NULL
    )");

    $conn->query("CREATE TABLE IF NOT EXISTS agents (
        id INT AUTO_INCREMENT PRIMARY KEY,
        full_name VARCHAR(100) NOT NULL,
        email VARCHAR(100) NOT NULL,
        phone VARCHAR(30),
        bio TEXT,
        photo VARCHAR(255),
        specialization VARCHAR(100),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");

    $conn->query("CREATE TABLE IF NOT EXISTS skills (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        category ENUM('Technical','Soft Skill','Tool','Other') DEFAULT 'Technical',
        proficiency ENUM('Beginner','Intermediate','Advanced','Expert') DEFAULT 'Intermediate',
        sort_order INT DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");

    $conn->query("CREATE TABLE IF NOT EXISTS experiences (
        id INT AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(150) NOT NULL,
        company VARCHAR(150),
        location VARCHAR(100),
        start_date DATE,
        end_date DATE,
        is_current TINYINT(1) DEFAULT 0,
        description TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");

    $conn->query("CREATE TABLE IF NOT EXISTS inquiries (
        id INT AUTO_INCREMENT PRIMARY KEY,
        property_id INT,
        name VARCHAR(100) NOT NULL,
        email VARCHAR(100) NOT NULL,
        phone VARCHAR(30),
        message TEXT,
        status ENUM('New','Read','Replied') DEFAULT 'New',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (property_id) REFERENCES properties(id) ON DELETE SET NULL
    )");

    $conn->query("SET FOREIGN_KEY_CHECKS = 1");

    $conn->query("INSERT INTO users (username, password, full_name, email) VALUES
        ('admin', '\$2y\$10\$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'System Administrator', 'admin@realestate.com')");

    $conn->query("INSERT INTO property_types (name) VALUES
        ('House'), ('Condo'), ('Apartment'), ('Commercial'), ('Land'), ('Villa')");

    $conn->query("INSERT INTO properties (title, description, type_id, status, price, bedrooms, bathrooms, area_sqft, address, city, featured) VALUES
        ('Modern Family Home in Uptown', 'Spacious 4-bedroom home with open floor plan, modern kitchen, and large backyard. Perfect for growing families.', 1, 'For Sale', 5500000.00, 4, 3, 220.00, '123 Mango St., Uptown', 'Davao City', 1),
        ('City Center Condo Unit', 'Fully furnished studio condo with stunning city views. Ideal for young professionals.', 2, 'For Rent', 18000.00, 1, 1, 42.00, '88 Torres St., CBD', 'Davao City', 1),
        ('2BR Apartment Near University', 'Clean and affordable 2-bedroom apartment close to ADDU and USEP.', 3, 'For Rent', 12000.00, 2, 1, 75.00, '45 Jacinto Ext.', 'Davao City', 0),
        ('Commercial Space - Buhangin', 'Ground floor commercial space ideal for a restaurant, clinic, or office.', 4, 'For Sale', 8200000.00, 0, 1, 180.00, '12 National Hwy, Buhangin', 'Davao City', 1),
        ('Residential Lot in Communal', 'Prime residential lot in a gated subdivision. Ready for construction.', 5, 'For Sale', 2800000.00, 0, 0, 300.00, 'Greenfield Subdivision', 'Davao City', 0),
        ('Beach Villa - Samal Island', 'Exclusive 3-bedroom beachfront villa with private pool and panoramic sea views.', 6, 'For Sale', 18500000.00, 3, 3, 320.00, 'White Beach Area', 'Samal Island', 1)");

    $conn->query("INSERT INTO skills (name, category, proficiency, sort_order) VALUES
        ('Property Valuation', 'Technical', 'Expert', 1),
        ('Market Analysis', 'Technical', 'Expert', 2),
        ('Contract Negotiation', 'Soft Skill', 'Advanced', 3),
        ('CRM Software', 'Tool', 'Advanced', 4),
        ('Client Relations', 'Soft Skill', 'Expert', 5),
        ('Real Estate Law', 'Technical', 'Intermediate', 6),
        ('Social Media Marketing', 'Tool', 'Advanced', 7),
        ('Property Photography', 'Tool', 'Intermediate', 8)");

    $conn->query("INSERT INTO experiences (title, company, location, start_date, end_date, is_current, description) VALUES
        ('Senior Real Estate Broker', 'Real Estate Management', 'Davao City', '2020-01-01', NULL, 1, 'Lead broker handling residential and commercial transactions across Davao Region. Closed over 200 deals worth P500M+ in total value.'),
        ('Real Estate Agent', 'Visayas Properties Inc.', 'Cebu City', '2016-06-01', '2019-12-31', 0, 'Specialized in mid-range residential properties. Consistently ranked top 5 agent each quarter.'),
        ('Property Appraiser', 'National Housing Authority', 'Davao City', '2014-03-01', '2016-05-31', 0, 'Conducted formal property valuations and appraisals for government housing projects.')");

    $conn->query("INSERT INTO agents (full_name, email, phone, bio, specialization) VALUES
        ('Maria Santos', 'maria@realestate.com', '09171234567', 'Licensed real estate broker with 10+ years of experience in residential properties.', 'Residential'),
        ('Juan dela Cruz', 'juan@realestate.com', '09289876543', 'Specialist in commercial real estate and investment properties.', 'Commercial'),
        ('Ana Reyes', 'ana@realestate.com', '09352223344', 'Expert in luxury properties and high-end residential developments.', 'Luxury & Villas')");

    $conn->query("INSERT INTO inquiries (property_id, name, email, phone, message, status) VALUES
        (1, 'Pedro Penduko', 'pedro@email.com', '09171112222', 'Is the property still available? I would like to schedule a viewing this weekend.', 'New'),
        (2, 'Rosa Gomez', 'rosa@email.com', '09283334444', 'What floor is the condo on? Is parking included?', 'Read'),
        (4, 'Tomas Bato', 'tomas@email.com', '09175556666', 'Can you provide the TCT and tax declaration for this property?', 'New')");
}
?>
