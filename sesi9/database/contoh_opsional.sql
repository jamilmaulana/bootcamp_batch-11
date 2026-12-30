USE ecommerce_db;
INSERT INTO products(name,description,image,price,quantity,category_id)
SELECT 'Studio Air','Headphone nirkabel dengan bantalan lembut.','1.jpg',499000,15,1
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name='Studio Air');
INSERT INTO products(name,description,image,price,quantity,category_id)
SELECT 'Mono Watch','Jam minimalis dengan tali putih.','2.jpg',359000,12,5
WHERE NOT EXISTS (SELECT 1 FROM products WHERE name='Mono Watch');
