-- Schema alignment migrations for inventory_system
SET FOREIGN_KEY_CHECKS=0;

-- Recreate inventory table if legacy product_id schema exists
SET @has_sku = (SELECT COUNT(*) FROM information_schema.COLUMNS 
    WHERE TABLE_SCHEMA = 'inventory_system' AND TABLE_NAME = 'inventory' AND COLUMN_NAME = 'sku');

SET @sql = IF(@has_sku = 0,
    'DROP TABLE IF EXISTS inventory',
    'SELECT 1');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

CREATE TABLE IF NOT EXISTS inventory (
    id INT AUTO_INCREMENT PRIMARY KEY,
    sku VARCHAR(100) NOT NULL UNIQUE,
    product_name VARCHAR(255) NOT NULL,
    description TEXT,
    category VARCHAR(100),
    quantity INT NOT NULL DEFAULT 0,
    unit_price DECIMAL(10, 2) NOT NULL,
    reorder_level INT DEFAULT 10,
    warehouse_id INT,
    location_in_warehouse VARCHAR(100),
    supplier_id INT,
    last_restocked DATE,
    expiry_date DATE,
    status ENUM('in_stock', 'low_stock', 'out_of_stock', 'discontinued') DEFAULT 'in_stock',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (warehouse_id) REFERENCES warehouses(id) ON DELETE SET NULL,
    FOREIGN KEY (supplier_id) REFERENCES suppliers(id) ON DELETE SET NULL
);

-- Purchase orders column alignment
SET @has_expected_delivery = (SELECT COUNT(*) FROM information_schema.COLUMNS 
    WHERE TABLE_SCHEMA = 'inventory_system' AND TABLE_NAME = 'purchase_orders' AND COLUMN_NAME = 'expected_delivery');
SET @has_expected_delivery_date = (SELECT COUNT(*) FROM information_schema.COLUMNS 
    WHERE TABLE_SCHEMA = 'inventory_system' AND TABLE_NAME = 'purchase_orders' AND COLUMN_NAME = 'expected_delivery_date');

SET @sql = IF(@has_expected_delivery = 0 AND @has_expected_delivery_date > 0,
    'ALTER TABLE purchase_orders CHANGE expected_delivery_date expected_delivery DATE NULL',
    'SELECT 1');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @has_actual_delivery = (SELECT COUNT(*) FROM information_schema.COLUMNS 
    WHERE TABLE_SCHEMA = 'inventory_system' AND TABLE_NAME = 'purchase_orders' AND COLUMN_NAME = 'actual_delivery');
SET @has_actual_delivery_date = (SELECT COUNT(*) FROM information_schema.COLUMNS 
    WHERE TABLE_SCHEMA = 'inventory_system' AND TABLE_NAME = 'purchase_orders' AND COLUMN_NAME = 'actual_delivery_date');

SET @sql = IF(@has_actual_delivery = 0 AND @has_actual_delivery_date > 0,
    'ALTER TABLE purchase_orders CHANGE actual_delivery_date actual_delivery DATE NULL',
    'SELECT 1');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @has_warehouse_id = (SELECT COUNT(*) FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = 'inventory_system' AND TABLE_NAME = 'purchase_orders' AND COLUMN_NAME = 'warehouse_id');
SET @sql = IF(@has_warehouse_id = 0,
    'ALTER TABLE purchase_orders ADD COLUMN warehouse_id INT NULL AFTER supplier_id',
    'SELECT 1');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @has_subtotal = (SELECT COUNT(*) FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = 'inventory_system' AND TABLE_NAME = 'purchase_orders' AND COLUMN_NAME = 'subtotal');
SET @sql = IF(@has_subtotal = 0,
    'ALTER TABLE purchase_orders ADD COLUMN subtotal DECIMAL(12,2) NOT NULL DEFAULT 0 AFTER actual_delivery',
    'SELECT 1');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @sql = IF(@has_warehouse_id > 0,
    'ALTER TABLE purchase_orders MODIFY warehouse_id INT NULL',
    'SELECT 1');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Purchase order items alignment
SET @has_product_name = (SELECT COUNT(*) FROM information_schema.COLUMNS 
    WHERE TABLE_SCHEMA = 'inventory_system' AND TABLE_NAME = 'purchase_order_items' AND COLUMN_NAME = 'product_name');
SET @sql = IF(@has_product_name = 0,
    'ALTER TABLE purchase_order_items ADD COLUMN product_name VARCHAR(255) NULL AFTER product_id',
    'SELECT 1');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @has_inventory_id = (SELECT COUNT(*) FROM information_schema.COLUMNS 
    WHERE TABLE_SCHEMA = 'inventory_system' AND TABLE_NAME = 'purchase_order_items' AND COLUMN_NAME = 'inventory_id');
SET @sql = IF(@has_inventory_id = 0,
    'ALTER TABLE purchase_order_items ADD COLUMN inventory_id INT NULL AFTER purchase_order_id',
    'SELECT 1');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @has_po_id = (SELECT COUNT(*) FROM information_schema.COLUMNS 
    WHERE TABLE_SCHEMA = 'inventory_system' AND TABLE_NAME = 'purchase_order_items' AND COLUMN_NAME = 'po_id');
SET @has_purchase_order_id = (SELECT COUNT(*) FROM information_schema.COLUMNS 
    WHERE TABLE_SCHEMA = 'inventory_system' AND TABLE_NAME = 'purchase_order_items' AND COLUMN_NAME = 'purchase_order_id');
SET @sql = IF(@has_po_id = 0 AND @has_purchase_order_id > 0,
    'ALTER TABLE purchase_order_items CHANGE purchase_order_id po_id INT NOT NULL',
    'SELECT 1');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @has_total_price = (SELECT COUNT(*) FROM information_schema.COLUMNS 
    WHERE TABLE_SCHEMA = 'inventory_system' AND TABLE_NAME = 'purchase_order_items' AND COLUMN_NAME = 'total_price');
SET @has_line_total = (SELECT COUNT(*) FROM information_schema.COLUMNS 
    WHERE TABLE_SCHEMA = 'inventory_system' AND TABLE_NAME = 'purchase_order_items' AND COLUMN_NAME = 'line_total');
SET @sql = IF(@has_total_price = 0 AND @has_line_total > 0,
    'ALTER TABLE purchase_order_items CHANGE line_total total_price DECIMAL(12,2) NOT NULL',
    'SELECT 1');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @has_product_id = (SELECT COUNT(*) FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = 'inventory_system' AND TABLE_NAME = 'purchase_order_items' AND COLUMN_NAME = 'product_id');
SET @sql = IF(@has_product_id > 0,
    'ALTER TABLE purchase_order_items MODIFY product_id INT NULL',
    'SELECT 1');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Notifications tables
CREATE TABLE IF NOT EXISTS notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    notification_type ENUM('stock_low', 'stock_out', 'stock_restocked', 'po_created', 'po_received', 'warehouse_alert', 'system') NOT NULL,
    title VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    related_inventory_id INT,
    related_warehouse_id INT,
    related_po_id INT,
    priority ENUM('low', 'medium', 'high', 'critical') DEFAULT 'medium',
    is_read BOOLEAN DEFAULT FALSE,
    voice_announced BOOLEAN DEFAULT FALSE,
    announcement_text TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (related_inventory_id) REFERENCES inventory(id) ON DELETE SET NULL,
    FOREIGN KEY (related_warehouse_id) REFERENCES warehouses(id) ON DELETE SET NULL,
    FOREIGN KEY (related_po_id) REFERENCES purchase_orders(id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS notification_settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    voice_enabled BOOLEAN DEFAULT TRUE,
    voice_volume DECIMAL(3, 2) DEFAULT 1.00,
    voice_rate DECIMAL(3, 2) DEFAULT 1.00,
    voice_pitch DECIMAL(3, 2) DEFAULT 1.00,
    voice_language VARCHAR(10) DEFAULT 'en-US',
    notify_stock_low BOOLEAN DEFAULT TRUE,
    notify_stock_out BOOLEAN DEFAULT TRUE,
    notify_stock_restocked BOOLEAN DEFAULT TRUE,
    notify_po_created BOOLEAN DEFAULT TRUE,
    notify_po_received BOOLEAN DEFAULT TRUE,
    notify_warehouse_alert BOOLEAN DEFAULT TRUE,
    auto_announce BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

INSERT IGNORE INTO notification_settings (user_id, voice_enabled, auto_announce) VALUES (1, TRUE, TRUE);

SET FOREIGN_KEY_CHECKS=1;
