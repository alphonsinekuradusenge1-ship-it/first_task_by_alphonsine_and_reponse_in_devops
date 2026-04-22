CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    quantity INT DEFAULT 0
);

CREATE TABLE stock (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT,
    type ENUM('IN','OUT'),
    quantity INT,
    date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);