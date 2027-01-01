TABLE 4: SERVICES
-- Used by Home, Services and Booking Page
-- ==========================================

CREATE TABLE services (
    service_id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT,
    service_name VARCHAR(150) NOT NULL,
    description TEXT,
    target_conditions TEXT,
    duration INT NOT NULL,
    price DECIMAL(10,2) DEFAULT 0.00,
    status ENUM('Active', 'Inactive') DEFAULT 'Active',

    FOREIGN KEY (category_id)
        REFERENCES service_categories(category_id)
        ON DELETE SET NULL
);
