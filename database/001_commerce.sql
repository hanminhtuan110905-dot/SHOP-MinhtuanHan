-- Apply once AFTER base schema / account_upgrade. Backup first. MySQL 8 / MariaDB 10.6+.
ALTER TABLE products ADD is_active TINYINT NOT NULL DEFAULT 1, ADD sale_price DECIMAL(12,2) NULL;
CREATE TABLE product_variants (
 id INT AUTO_INCREMENT PRIMARY KEY, product_id INT NOT NULL, size VARCHAR(20) NOT NULL,
 stock INT NOT NULL DEFAULT 0, UNIQUE KEY uq_product_size(product_id,size),
 FOREIGN KEY(product_id) REFERENCES products(id), CHECK(stock>=0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
ALTER TABLE orders ADD checkout_key CHAR(64) NULL, ADD stock_state VARCHAR(20) NOT NULL DEFAULT 'legacy', ADD expires_at DATETIME NULL,
 ADD UNIQUE KEY uq_checkout(checkout_key), ADD UNIQUE KEY uq_vnp_transaction(vnpay_transaction_no), ADD INDEX idx_order_status(order_status,created_at);
ALTER TABLE order_details ADD variant_id INT NULL, ADD product_name VARCHAR(255) NULL, ADD size VARCHAR(20) NULL,
 ADD FOREIGN KEY(variant_id) REFERENCES product_variants(id);
UPDATE order_details d JOIN products p ON p.id=d.product_id SET d.product_name=p.name WHERE d.product_name IS NULL;
CREATE TABLE order_history (
 id INT AUTO_INCREMENT PRIMARY KEY, order_id INT NOT NULL, actor_id INT NULL, status VARCHAR(50) NOT NULL,
 note VARCHAR(500) NOT NULL, created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(order_id) REFERENCES orders(id), FOREIGN KEY(actor_id) REFERENCES users(id) ON DELETE SET NULL,
 INDEX(order_id,created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE payment_events (
 id INT AUTO_INCREMENT PRIMARY KEY, order_id INT NOT NULL, transaction_no VARCHAR(100) NOT NULL,
 response_code VARCHAR(10) NOT NULL, amount DECIMAL(14,0) NOT NULL, created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
 UNIQUE KEY uq_event(order_id,transaction_no,response_code), FOREIGN KEY(order_id) REFERENCES orders(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
