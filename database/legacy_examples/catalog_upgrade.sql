USE shop_mvc;

INSERT INTO categories(name) SELECT 'Men Ready-to-Wear' WHERE NOT EXISTS(SELECT 1 FROM categories WHERE name='Men Ready-to-Wear');
INSERT INTO categories(name) SELECT 'Men Shoes' WHERE NOT EXISTS(SELECT 1 FROM categories WHERE name='Men Shoes');
INSERT INTO categories(name) SELECT 'Men Bags' WHERE NOT EXISTS(SELECT 1 FROM categories WHERE name='Men Bags');
INSERT INTO categories(name) SELECT 'Men Accessories' WHERE NOT EXISTS(SELECT 1 FROM categories WHERE name='Men Accessories');
INSERT INTO categories(name) SELECT 'Women Ready-to-Wear' WHERE NOT EXISTS(SELECT 1 FROM categories WHERE name='Women Ready-to-Wear');
INSERT INTO categories(name) SELECT 'Women Shoes' WHERE NOT EXISTS(SELECT 1 FROM categories WHERE name='Women Shoes');
INSERT INTO categories(name) SELECT 'Women Bags' WHERE NOT EXISTS(SELECT 1 FROM categories WHERE name='Women Bags');
INSERT INTO categories(name) SELECT 'Women Accessories' WHERE NOT EXISTS(SELECT 1 FROM categories WHERE name='Women Accessories');

-- MEN / READY-TO-WEAR
INSERT INTO products(category_id,name,price,quantity,image,description)
SELECT id,'Atelier Wool Jacket',15900000,8,'','Áo khoác wool phom hiện đại, cấu trúc gọn và tối giản.' FROM categories WHERE name='Men Ready-to-Wear' AND NOT EXISTS(SELECT 1 FROM products WHERE name='Atelier Wool Jacket') LIMIT 1;
INSERT INTO products(category_id,name,price,quantity,image,description)
SELECT id,'Silk Blend Shirt',6800000,12,'','Áo sơ mi silk blend dành cho nam với bề mặt nhẹ và mềm.' FROM categories WHERE name='Men Ready-to-Wear' AND NOT EXISTS(SELECT 1 FROM products WHERE name='Silk Blend Shirt') LIMIT 1;
INSERT INTO products(category_id,name,price,quantity,image,description)
SELECT id,'Noir Tailored Trousers',8900000,10,'','Quần tailored màu đen, đường cắt thẳng và tinh giản.' FROM categories WHERE name='Men Ready-to-Wear' AND NOT EXISTS(SELECT 1 FROM products WHERE name='Noir Tailored Trousers') LIMIT 1;

-- MEN / SHOES
INSERT INTO products(category_id,name,price,quantity,image,description)
SELECT id,'Élan Derby',14800000,7,'','Derby da dành cho nam với tỷ lệ thanh lịch.' FROM categories WHERE name='Men Shoes' AND NOT EXISTS(SELECT 1 FROM products WHERE name='Élan Derby') LIMIT 1;
INSERT INTO products(category_id,name,price,quantity,image,description)
SELECT id,'Horizon Sneaker',11900000,15,'','Sneaker tối giản, đế thấp và cấu trúc nhẹ.' FROM categories WHERE name='Men Shoes' AND NOT EXISTS(SELECT 1 FROM products WHERE name='Horizon Sneaker') LIMIT 1;
INSERT INTO products(category_id,name,price,quantity,image,description)
SELECT id,'Avenue Loafer',13500000,9,'','Loafer da mềm cho phong cách thành thị.' FROM categories WHERE name='Men Shoes' AND NOT EXISTS(SELECT 1 FROM products WHERE name='Avenue Loafer') LIMIT 1;

-- MEN / BAGS
INSERT INTO products(category_id,name,price,quantity,image,description)
SELECT id,'Avenue Messenger',17900000,6,'','Messenger bag dành cho nam, thiết kế gọn và thực dụng.' FROM categories WHERE name='Men Bags' AND NOT EXISTS(SELECT 1 FROM products WHERE name='Avenue Messenger') LIMIT 1;
INSERT INTO products(category_id,name,price,quantity,image,description)
SELECT id,'Noir City Tote',18500000,5,'','Tote cỡ vừa với cấu trúc vuông và bề mặt tối giản.' FROM categories WHERE name='Men Bags' AND NOT EXISTS(SELECT 1 FROM products WHERE name='Noir City Tote') LIMIT 1;
INSERT INTO products(category_id,name,price,quantity,image,description)
SELECT id,'Ligne Crossbody',12900000,11,'','Crossbody nhỏ gọn cho nhu cầu hàng ngày.' FROM categories WHERE name='Men Bags' AND NOT EXISTS(SELECT 1 FROM products WHERE name='Ligne Crossbody') LIMIT 1;

-- MEN / ACCESSORIES
INSERT INTO products(category_id,name,price,quantity,image,description)
SELECT id,'Signature Belt',6200000,14,'','Thắt lưng da bản gọn với khóa tối giản.' FROM categories WHERE name='Men Accessories' AND NOT EXISTS(SELECT 1 FROM products WHERE name='Signature Belt') LIMIT 1;
INSERT INTO products(category_id,name,price,quantity,image,description)
SELECT id,'Halo Sunglasses',5800000,13,'','Kính râm gọng thanh dành cho nam.' FROM categories WHERE name='Men Accessories' AND NOT EXISTS(SELECT 1 FROM products WHERE name='Halo Sunglasses') LIMIT 1;
INSERT INTO products(category_id,name,price,quantity,image,description)
SELECT id,'Compact Leather Wallet',7400000,10,'','Ví da gập nhỏ gọn với bố cục tối giản.' FROM categories WHERE name='Men Accessories' AND NOT EXISTS(SELECT 1 FROM products WHERE name='Compact Leather Wallet') LIMIT 1;

-- WOMEN / READY-TO-WEAR
INSERT INTO products(category_id,name,price,quantity,image,description)
SELECT id,'Sculpted Blazer',16500000,7,'','Blazer nữ với vai có cấu trúc và eo nhẹ.' FROM categories WHERE name='Women Ready-to-Wear' AND NOT EXISTS(SELECT 1 FROM products WHERE name='Sculpted Blazer') LIMIT 1;
INSERT INTO products(category_id,name,price,quantity,image,description)
SELECT id,'Lumière Midi Dress',13900000,9,'','Váy midi tối giản, đường rơi mềm và thanh lịch.' FROM categories WHERE name='Women Ready-to-Wear' AND NOT EXISTS(SELECT 1 FROM products WHERE name='Lumière Midi Dress') LIMIT 1;
INSERT INTO products(category_id,name,price,quantity,image,description)
SELECT id,'Épure Knit Top',7900000,12,'','Áo knit nữ phom gọn, bề mặt mềm và tối giản.' FROM categories WHERE name='Women Ready-to-Wear' AND NOT EXISTS(SELECT 1 FROM products WHERE name='Épure Knit Top') LIMIT 1;

-- WOMEN / SHOES
INSERT INTO products(category_id,name,price,quantity,image,description)
SELECT id,'Élise Pump',14200000,8,'','Pump mũi thanh, gót vừa dành cho nữ.' FROM categories WHERE name='Women Shoes' AND NOT EXISTS(SELECT 1 FROM products WHERE name='Élise Pump') LIMIT 1;
INSERT INTO products(category_id,name,price,quantity,image,description)
SELECT id,'Lumi Sneaker',12400000,14,'','Sneaker nữ tối giản với cấu trúc nhẹ.' FROM categories WHERE name='Women Shoes' AND NOT EXISTS(SELECT 1 FROM products WHERE name='Lumi Sneaker') LIMIT 1;
INSERT INTO products(category_id,name,price,quantity,image,description)
SELECT id,'Ligne Sandal',10800000,10,'','Sandal quai mảnh, tỷ lệ thanh lịch.' FROM categories WHERE name='Women Shoes' AND NOT EXISTS(SELECT 1 FROM products WHERE name='Ligne Sandal') LIMIT 1;

-- WOMEN / BAGS
INSERT INTO products(category_id,name,price,quantity,image,description)
SELECT id,'Élan Shoulder Bag',18900000,6,'','Shoulder bag nữ với phom cong mềm và quai gọn.' FROM categories WHERE name='Women Bags' AND NOT EXISTS(SELECT 1 FROM products WHERE name='Élan Shoulder Bag') LIMIT 1;
INSERT INTO products(category_id,name,price,quantity,image,description)
SELECT id,'Lumière Mini Tote',16800000,7,'','Mini tote nữ cấu trúc nhỏ gọn, phù hợp hàng ngày.' FROM categories WHERE name='Women Bags' AND NOT EXISTS(SELECT 1 FROM products WHERE name='Lumière Mini Tote') LIMIT 1;
INSERT INTO products(category_id,name,price,quantity,image,description)
SELECT id,'Arc Crossbody',13700000,10,'','Crossbody nữ phom cong tối giản.' FROM categories WHERE name='Women Bags' AND NOT EXISTS(SELECT 1 FROM products WHERE name='Arc Crossbody') LIMIT 1;

-- WOMEN / ACCESSORIES
INSERT INTO products(category_id,name,price,quantity,image,description)
SELECT id,'Atelier Silk Scarf',5900000,16,'','Khăn silk nhẹ với bảng màu trung tính.' FROM categories WHERE name='Women Accessories' AND NOT EXISTS(SELECT 1 FROM products WHERE name='Atelier Silk Scarf') LIMIT 1;
INSERT INTO products(category_id,name,price,quantity,image,description)
SELECT id,'Ligne Belt',6600000,13,'','Thắt lưng nữ bản nhỏ với khóa tối giản.' FROM categories WHERE name='Women Accessories' AND NOT EXISTS(SELECT 1 FROM products WHERE name='Ligne Belt') LIMIT 1;
INSERT INTO products(category_id,name,price,quantity,image,description)
SELECT id,'Éclat Sunglasses',6900000,12,'','Kính râm nữ dáng thanh với gọng nhẹ.' FROM categories WHERE name='Women Accessories' AND NOT EXISTS(SELECT 1 FROM products WHERE name='Éclat Sunglasses') LIMIT 1;
