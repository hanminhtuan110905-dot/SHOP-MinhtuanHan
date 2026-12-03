-- READ ONLY. Select the target database first. Resolve all abnormal rows before migration.
SELECT VERSION() version, DATABASE() selected_database;
SELECT TABLE_NAME,ENGINE FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE();
SELECT vnpay_transaction_no,COUNT(*) count FROM orders WHERE vnpay_transaction_no IS NOT NULL GROUP BY vnpay_transaction_no HAVING COUNT(*)>1;
SELECT id,quantity,price FROM products WHERE quantity<0 OR price<=0;
SELECT d.id FROM order_details d LEFT JOIN orders o ON o.id=d.order_id LEFT JOIN products p ON p.id=d.product_id WHERE o.id IS NULL OR p.id IS NULL;
SELECT o.id FROM orders o LEFT JOIN users u ON u.id=o.user_id WHERE o.user_id IS NOT NULL AND u.id IS NULL;
SELECT TABLE_NAME,COLUMN_NAME,COLUMN_TYPE FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME IN ('orders','order_details','products','users') ORDER BY TABLE_NAME,ORDINAL_POSITION;
