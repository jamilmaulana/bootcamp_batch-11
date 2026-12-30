USE ecommerce_db;
CREATE TABLE IF NOT EXISTS checkout_demo (
 order_id INT PRIMARY KEY,
 customer VARCHAR(100) NOT NULL,
 address TEXT NOT NULL,
 method VARCHAR(30) NOT NULL,
 FOREIGN KEY(order_id) REFERENCES orders(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
