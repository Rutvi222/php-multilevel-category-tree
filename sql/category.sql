CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    parent_id INT DEFAULT 0,
    name VARCHAR(100) NOT NULL,
    INDEX (parent_id)
);

INSERT INTO categories (id, parent_id, name) VALUES
(1, 0, 'Electronics'),
(2, 1, 'Mobiles'),
(3, 2, 'Android'),
(4, 2, 'iPhone'),
(5, 1, 'Laptops'),
(6, 0, 'Clothing'),
(7, 6, 'Men'),
(8, 6, 'Women');
