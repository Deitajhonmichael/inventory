-- Supply Chain and Inventory Management System Database Schema
-- Create database if not exists
CREATE DATABASE IF NOT EXISTS inventory_system;
USE inventory_system;

-- Warehouses Table (Smart Warehouse System)
CREATE TABLE IF NOT EXISTS warehouses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    location VARCHAR(255) NOT NULL,
    capacity DECIMAL(10, 2) NOT NULL,
    current_usage DECIMAL(10, 2) DEFAULT 0,
    manager_name VARCHAR(255),
    manager_contact VARCHAR(50),
    status ENUM('active', 'inactive', 'maintenance') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Suppliers Table (Supplier and Vendor Management)
CREATE TABLE IF NOT EXISTS suppliers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    company_name VARCHAR(255) NOT NULL,
    contact_person VARCHAR(255),
    email VARCHAR(255),
    phone VARCHAR(50),
    address TEXT,
    city VARCHAR(100),
    country VARCHAR(100),
    tax_id VARCHAR(50),
    payment_terms VARCHAR(100),
    rating DECIMAL(3, 2) DEFAULT 5.00,
    status ENUM('active', 'inactive', 'blacklisted') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Inventory Table (Inventory Management System)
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

-- Purchase Orders Table (Purchase Order Management)
CREATE TABLE IF NOT EXISTS purchase_orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    po_number VARCHAR(50) NOT NULL UNIQUE,
    supplier_id INT NOT NULL,
    warehouse_id INT,
    order_date DATE NOT NULL,
    expected_delivery DATE,
    actual_delivery DATE,
    subtotal DECIMAL(12, 2) NOT NULL DEFAULT 0,
    total_amount DECIMAL(12, 2) NOT NULL,
    status ENUM('draft', 'pending', 'approved', 'ordered', 'received', 'cancelled') DEFAULT 'draft',
    notes TEXT,
    created_by VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (supplier_id) REFERENCES suppliers(id) ON DELETE RESTRICT,
    FOREIGN KEY (warehouse_id) REFERENCES warehouses(id) ON DELETE SET NULL
);

-- Purchase Order Items Table
CREATE TABLE IF NOT EXISTS purchase_order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    po_id INT NOT NULL,
    inventory_id INT,
    product_name VARCHAR(255) NOT NULL,
    quantity INT NOT NULL,
    unit_price DECIMAL(10, 2) NOT NULL,
    total_price DECIMAL(10, 2) NOT NULL,
    received_quantity INT DEFAULT 0,
    FOREIGN KEY (po_id) REFERENCES purchase_orders(id) ON DELETE CASCADE,
    FOREIGN KEY (inventory_id) REFERENCES inventory(id) ON DELETE SET NULL
);

-- Procurement Requests Table (Procurement and Sourcing Management)
CREATE TABLE IF NOT EXISTS procurement_requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    request_number VARCHAR(50) NOT NULL UNIQUE,
    requested_by VARCHAR(255) NOT NULL,
    department VARCHAR(100),
    item_name VARCHAR(255) NOT NULL,
    quantity INT NOT NULL,
    urgency ENUM('low', 'medium', 'high', 'critical') DEFAULT 'medium',
    justification TEXT,
    estimated_cost DECIMAL(10, 2),
    status ENUM('pending', 'approved', 'rejected', 'processed') DEFAULT 'pending',
    approved_by VARCHAR(255),
    approval_date DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Documents Table (Document Tracking System)
CREATE TABLE IF NOT EXISTS documents (
    id INT AUTO_INCREMENT PRIMARY KEY,
    document_number VARCHAR(50) NOT NULL UNIQUE,
    document_type ENUM('invoice', 'receipt', 'delivery_note', 'quotation', 'contract', 'other') NOT NULL,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    file_path VARCHAR(500),
    related_po_id INT,
    related_supplier_id INT,
    upload_date DATE NOT NULL,
    expiry_date DATE,
    status ENUM('active', 'expired', 'archived') DEFAULT 'active',
    uploaded_by VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (related_po_id) REFERENCES purchase_orders(id) ON DELETE SET NULL,
    FOREIGN KEY (related_supplier_id) REFERENCES suppliers(id) ON DELETE SET NULL
);

-- Logistics Records Table (Logistics Records System)
CREATE TABLE IF NOT EXISTS logistics (
    id INT AUTO_INCREMENT PRIMARY KEY,
    shipment_number VARCHAR(50) NOT NULL UNIQUE,
    po_id INT,
    carrier VARCHAR(255),
    tracking_number VARCHAR(100),
    origin VARCHAR(255),
    destination VARCHAR(255),
    shipment_date DATE,
    estimated_arrival DATE,
    actual_arrival DATE,
    shipping_cost DECIMAL(10, 2),
    status ENUM('pending', 'in_transit', 'delivered', 'delayed', 'cancelled') DEFAULT 'pending',
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (po_id) REFERENCES purchase_orders(id) ON DELETE SET NULL
);

-- Stock Movements Table (Inventory Tracking)
CREATE TABLE IF NOT EXISTS stock_movements (
    id INT AUTO_INCREMENT PRIMARY KEY,
    inventory_id INT NOT NULL,
    movement_type ENUM('in', 'out', 'transfer', 'adjustment') NOT NULL,
    quantity INT NOT NULL,
    reference_type VARCHAR(50),
    reference_id INT,
    from_warehouse_id INT,
    to_warehouse_id INT,
    notes TEXT,
    performed_by VARCHAR(255),
    movement_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (inventory_id) REFERENCES inventory(id) ON DELETE RESTRICT,
    FOREIGN KEY (from_warehouse_id) REFERENCES warehouses(id) ON DELETE SET NULL,
    FOREIGN KEY (to_warehouse_id) REFERENCES warehouses(id) ON DELETE SET NULL
);

-- Users Table (System Users)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    role ENUM('admin', 'manager', 'staff', 'viewer') DEFAULT 'staff',
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Insert default admin user (password: admin123)
INSERT INTO users (username, password, full_name, email, role) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'System Administrator', 'admin@inventory.com', 'admin');

-- Insert sample warehouse data
INSERT INTO warehouses (name, location, capacity, manager_name, manager_contact) VALUES
('Main Warehouse', '123 Industrial Park, New York', 10000.00, 'John Smith', '+1-555-0101'),
('Secondary Warehouse', '456 Commerce Ave, Los Angeles', 5000.00, 'Jane Doe', '+1-555-0102'),
('Distribution Center', '789 Logistics Blvd, Chicago', 15000.00, 'Mike Johnson', '+1-555-0103');

-- Insert sample supplier data
INSERT INTO suppliers (company_name, contact_person, email, phone, address, city, country, rating) VALUES
('Tech Supplies Inc.', 'Robert Wilson', 'robert@techsupplies.com', '+1-555-0201', '100 Tech Street', 'San Francisco', 'USA', 4.50),
('Global Logistics Ltd.', 'Sarah Brown', 'sarah@globallogistics.com', '+1-555-0202', '200 Shipping Lane', 'Miami', 'USA', 4.80),
('Quality Materials Co.', 'David Lee', 'david@qualitymaterials.com', '+1-555-0203', '300 Industrial Road', 'Houston', 'USA', 4.20);

-- Insert additional supplier and vendor sample data
INSERT INTO suppliers (company_name, contact_person, email, phone, address, city, country, tax_id, payment_terms, rating, status)
SELECT 'Office Essentials Depot', 'Emily Carter', 'emily@officeessentials.com', '+1-555-0204', '410 Market Street', 'Dallas', 'USA', 'TX-884421', 'Net 30', 4.60, 'active'
WHERE NOT EXISTS (SELECT 1 FROM suppliers WHERE company_name = 'Office Essentials Depot');

INSERT INTO suppliers (company_name, contact_person, email, phone, address, city, country, tax_id, payment_terms, rating, status)
SELECT 'Warehouse Solutions Group', 'Marcus Reed', 'marcus@warehousesolutions.com', '+1-555-0205', '725 Storage Park', 'Atlanta', 'USA', 'GA-672210', 'Net 45', 4.70, 'active'
WHERE NOT EXISTS (SELECT 1 FROM suppliers WHERE company_name = 'Warehouse Solutions Group');

INSERT INTO suppliers (company_name, contact_person, email, phone, address, city, country, tax_id, payment_terms, rating, status)
SELECT 'Pacific Components Hub', 'Nina Patel', 'nina@pacificcomponents.com', '+1-555-0206', '98 Harbor Drive', 'Seattle', 'USA', 'WA-229871', 'Prepaid', 4.10, 'inactive'
WHERE NOT EXISTS (SELECT 1 FROM suppliers WHERE company_name = 'Pacific Components Hub');

-- Notifications Table (AI Notification System)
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

-- Notification Settings Table (User Preferences for AI Voice)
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

-- Insert sample inventory data
INSERT INTO inventory (sku, product_name, description, category, quantity, unit_price, reorder_level, warehouse_id, supplier_id) VALUES
('SKU-001', 'Laptop Computer', 'High-performance laptop for business use', 'Electronics', 50, 899.99, 10, 1, 1),
('SKU-002', 'Office Chair', 'Ergonomic office chair with lumbar support', 'Furniture', 100, 249.99, 20, 1, 2),
('SKU-003', 'Printer Paper', 'A4 size printer paper, 500 sheets per ream', 'Supplies', 500, 12.99, 100, 2, 3),
('SKU-004', 'Wireless Mouse', 'Ergonomic wireless mouse', 'Electronics', 200, 29.99, 30, 1, 1),
('SKU-005', 'Desk Lamp', 'LED desk lamp with adjustable brightness', 'Furniture', 75, 45.99, 15, 2, 2);

-- Insert additional inventory management sample data
INSERT INTO inventory (sku, product_name, description, category, quantity, unit_price, reorder_level, warehouse_id, supplier_id, location_in_warehouse, status)
SELECT
    'SKU-006',
    'Industrial Shelving Unit',
    'Heavy-duty steel shelving for warehouse organization',
    'Warehouse Equipment',
    25,
    329.99,
    5,
    (SELECT id FROM warehouses WHERE name = 'Distribution Center' LIMIT 1),
    (SELECT id FROM suppliers WHERE company_name = 'Warehouse Solutions Group' LIMIT 1),
    'Aisle D-04',
    'in_stock'
WHERE NOT EXISTS (SELECT 1 FROM inventory WHERE sku = 'SKU-006');

INSERT INTO inventory (sku, product_name, description, category, quantity, unit_price, reorder_level, warehouse_id, supplier_id, location_in_warehouse, status)
SELECT
    'SKU-007',
    'Network Switch 24-Port',
    'Managed 24-port gigabit switch for office network expansion',
    'Electronics',
    18,
    189.50,
    6,
    (SELECT id FROM warehouses WHERE name = 'Main Warehouse' LIMIT 1),
    (SELECT id FROM suppliers WHERE company_name = 'Tech Supplies Inc.' LIMIT 1),
    'Aisle B-02',
    'in_stock'
WHERE NOT EXISTS (SELECT 1 FROM inventory WHERE sku = 'SKU-007');

INSERT INTO inventory (sku, product_name, description, category, quantity, unit_price, reorder_level, warehouse_id, supplier_id, location_in_warehouse, status)
SELECT
    'SKU-008',
    'Safety Gloves Pack',
    'Protective gloves pack for warehouse and handling operations',
    'Safety',
    250,
    8.75,
    50,
    (SELECT id FROM warehouses WHERE name = 'Secondary Warehouse' LIMIT 1),
    (SELECT id FROM suppliers WHERE company_name = 'Quality Materials Co.' LIMIT 1),
    'Aisle C-01',
    'in_stock'
WHERE NOT EXISTS (SELECT 1 FROM inventory WHERE sku = 'SKU-008');

-- Insert sample purchase orders
INSERT INTO purchase_orders (po_number, supplier_id, warehouse_id, order_date, expected_delivery, actual_delivery, subtotal, total_amount, status, notes, created_by)
SELECT
    'PO-20260627-001',
    (SELECT id FROM suppliers WHERE company_name = 'Tech Supplies Inc.' LIMIT 1),
    (SELECT id FROM warehouses WHERE name = 'Main Warehouse' LIMIT 1),
    '2026-06-10',
    '2026-06-15',
    '2026-06-15',
    5399.65,
    5399.65,
    'received',
    'Technology restocking order for laptops and wireless accessories.',
    'admin'
WHERE NOT EXISTS (SELECT 1 FROM purchase_orders WHERE po_number = 'PO-20260627-001');

INSERT INTO purchase_orders (po_number, supplier_id, warehouse_id, order_date, expected_delivery, subtotal, total_amount, status, notes, created_by)
SELECT
    'PO-20260627-002',
    (SELECT id FROM suppliers WHERE company_name = 'Office Essentials Depot' LIMIT 1),
    (SELECT id FROM warehouses WHERE name = 'Secondary Warehouse' LIMIT 1),
    '2026-06-18',
    '2026-06-25',
    10459.50,
    10459.50,
    'ordered',
    'Furniture replenishment order for branch office expansion.',
    'admin'
WHERE NOT EXISTS (SELECT 1 FROM purchase_orders WHERE po_number = 'PO-20260627-002');

INSERT INTO purchase_orders (po_number, supplier_id, warehouse_id, order_date, expected_delivery, subtotal, total_amount, status, notes, created_by)
SELECT
    'PO-20260627-003',
    (SELECT id FROM suppliers WHERE company_name = 'Warehouse Solutions Group' LIMIT 1),
    (SELECT id FROM warehouses WHERE name = 'Distribution Center' LIMIT 1),
    '2026-06-22',
    '2026-06-30',
    3514.92,
    3514.92,
    'approved',
    'Approved warehouse equipment and safety supplies order.',
    'admin'
WHERE NOT EXISTS (SELECT 1 FROM purchase_orders WHERE po_number = 'PO-20260627-003');

-- Insert sample purchase order items
INSERT INTO purchase_order_items (po_id, inventory_id, product_name, quantity, unit_price, total_price, received_quantity)
SELECT
    (SELECT id FROM purchase_orders WHERE po_number = 'PO-20260627-001' LIMIT 1),
    (SELECT id FROM inventory WHERE sku = 'SKU-001' LIMIT 1),
    'Laptop Computer',
    5,
    899.99,
    4499.95,
    5
WHERE NOT EXISTS (
    SELECT 1 FROM purchase_order_items
    WHERE po_id = (SELECT id FROM purchase_orders WHERE po_number = 'PO-20260627-001' LIMIT 1)
      AND product_name = 'Laptop Computer'
);

INSERT INTO purchase_order_items (po_id, inventory_id, product_name, quantity, unit_price, total_price, received_quantity)
SELECT
    (SELECT id FROM purchase_orders WHERE po_number = 'PO-20260627-001' LIMIT 1),
    (SELECT id FROM inventory WHERE sku = 'SKU-004' LIMIT 1),
    'Wireless Mouse',
    30,
    29.99,
    899.70,
    30
WHERE NOT EXISTS (
    SELECT 1 FROM purchase_order_items
    WHERE po_id = (SELECT id FROM purchase_orders WHERE po_number = 'PO-20260627-001' LIMIT 1)
      AND product_name = 'Wireless Mouse'
);

INSERT INTO purchase_order_items (po_id, inventory_id, product_name, quantity, unit_price, total_price, received_quantity)
SELECT
    (SELECT id FROM purchase_orders WHERE po_number = 'PO-20260627-002' LIMIT 1),
    (SELECT id FROM inventory WHERE sku = 'SKU-002' LIMIT 1),
    'Office Chair',
    40,
    249.99,
    9999.60,
    0
WHERE NOT EXISTS (
    SELECT 1 FROM purchase_order_items
    WHERE po_id = (SELECT id FROM purchase_orders WHERE po_number = 'PO-20260627-002' LIMIT 1)
      AND product_name = 'Office Chair'
);

INSERT INTO purchase_order_items (po_id, inventory_id, product_name, quantity, unit_price, total_price, received_quantity)
SELECT
    (SELECT id FROM purchase_orders WHERE po_number = 'PO-20260627-002' LIMIT 1),
    (SELECT id FROM inventory WHERE sku = 'SKU-005' LIMIT 1),
    'Desk Lamp',
    10,
    45.99,
    459.90,
    0
WHERE NOT EXISTS (
    SELECT 1 FROM purchase_order_items
    WHERE po_id = (SELECT id FROM purchase_orders WHERE po_number = 'PO-20260627-002' LIMIT 1)
      AND product_name = 'Desk Lamp'
);

INSERT INTO purchase_order_items (po_id, inventory_id, product_name, quantity, unit_price, total_price, received_quantity)
SELECT
    (SELECT id FROM purchase_orders WHERE po_number = 'PO-20260627-003' LIMIT 1),
    (SELECT id FROM inventory WHERE sku = 'SKU-006' LIMIT 1),
    'Industrial Shelving Unit',
    8,
    329.99,
    2639.92,
    0
WHERE NOT EXISTS (
    SELECT 1 FROM purchase_order_items
    WHERE po_id = (SELECT id FROM purchase_orders WHERE po_number = 'PO-20260627-003' LIMIT 1)
      AND product_name = 'Industrial Shelving Unit'
);

INSERT INTO purchase_order_items (po_id, inventory_id, product_name, quantity, unit_price, total_price, received_quantity)
SELECT
    (SELECT id FROM purchase_orders WHERE po_number = 'PO-20260627-003' LIMIT 1),
    (SELECT id FROM inventory WHERE sku = 'SKU-008' LIMIT 1),
    'Safety Gloves Pack',
    100,
    8.75,
    875.00,
    0
WHERE NOT EXISTS (
    SELECT 1 FROM purchase_order_items
    WHERE po_id = (SELECT id FROM purchase_orders WHERE po_number = 'PO-20260627-003' LIMIT 1)
      AND product_name = 'Safety Gloves Pack'
);

-- Insert sample procurement and sourcing requests
INSERT INTO procurement_requests (request_number, requested_by, department, item_name, quantity, urgency, justification, estimated_cost, status, approved_by, approval_date)
SELECT
    'PR-20260627-001',
    'Alice Green',
    'IT',
    'Network Switch 24-Port',
    6,
    'high',
    'Required for network expansion in the new office wing.',
    1137.00,
    'approved',
    'admin',
    '2026-06-21'
WHERE NOT EXISTS (SELECT 1 FROM procurement_requests WHERE request_number = 'PR-20260627-001');

INSERT INTO procurement_requests (request_number, requested_by, department, item_name, quantity, urgency, justification, estimated_cost, status)
SELECT
    'PR-20260627-002',
    'Brian Foster',
    'Facilities',
    'Industrial Shelving Unit',
    8,
    'critical',
    'Additional storage racks are needed before the next inbound shipment arrives.',
    2639.92,
    'pending'
WHERE NOT EXISTS (SELECT 1 FROM procurement_requests WHERE request_number = 'PR-20260627-002');

INSERT INTO procurement_requests (request_number, requested_by, department, item_name, quantity, urgency, justification, estimated_cost, status, approved_by, approval_date)
SELECT
    'PR-20260627-003',
    'Carla Diaz',
    'Warehouse Operations',
    'Safety Gloves Pack',
    100,
    'medium',
    'Monthly PPE replenishment for receiving and dispatch teams.',
    875.00,
    'processed',
    'admin',
    '2026-06-23'
WHERE NOT EXISTS (SELECT 1 FROM procurement_requests WHERE request_number = 'PR-20260627-003');

-- Insert sample document tracking records
INSERT INTO documents (document_number, document_type, title, description, file_path, related_po_id, related_supplier_id, upload_date, expiry_date, status, uploaded_by)
SELECT
    'DOC-20260627-001',
    'invoice',
    'Purchase Invoice - PO-20260627-001',
    'Invoice received from Tech Supplies for the completed laptop and accessory order.',
    'uploads/sample-invoice-po-20260627-001.pdf',
    (SELECT id FROM purchase_orders WHERE po_number = 'PO-20260627-001' LIMIT 1),
    (SELECT id FROM suppliers WHERE company_name = 'Tech Supplies Inc.' LIMIT 1),
    '2026-06-15',
    NULL,
    'active',
    'admin'
WHERE NOT EXISTS (SELECT 1 FROM documents WHERE document_number = 'DOC-20260627-001');

INSERT INTO documents (document_number, document_type, title, description, file_path, related_po_id, related_supplier_id, upload_date, expiry_date, status, uploaded_by)
SELECT
    'DOC-20260627-002',
    'delivery_note',
    'Delivery Note - PO-20260627-001',
    'Signed delivery confirmation for the main warehouse technology replenishment.',
    'uploads/sample-delivery-note-po-20260627-001.pdf',
    (SELECT id FROM purchase_orders WHERE po_number = 'PO-20260627-001' LIMIT 1),
    (SELECT id FROM suppliers WHERE company_name = 'Tech Supplies Inc.' LIMIT 1),
    '2026-06-15',
    NULL,
    'active',
    'admin'
WHERE NOT EXISTS (SELECT 1 FROM documents WHERE document_number = 'DOC-20260627-002');

INSERT INTO documents (document_number, document_type, title, description, file_path, related_po_id, related_supplier_id, upload_date, expiry_date, status, uploaded_by)
SELECT
    'DOC-20260627-003',
    'quotation',
    'Quotation - Office Expansion Furniture',
    'Approved quotation from Office Essentials Depot for chairs and lighting.',
    'uploads/sample-quotation-office-expansion.pdf',
    (SELECT id FROM purchase_orders WHERE po_number = 'PO-20260627-002' LIMIT 1),
    (SELECT id FROM suppliers WHERE company_name = 'Office Essentials Depot' LIMIT 1),
    '2026-06-18',
    '2026-07-31',
    'active',
    'admin'
WHERE NOT EXISTS (SELECT 1 FROM documents WHERE document_number = 'DOC-20260627-003');

INSERT INTO documents (document_number, document_type, title, description, file_path, related_po_id, related_supplier_id, upload_date, expiry_date, status, uploaded_by)
SELECT
    'DOC-20260627-004',
    'contract',
    'Warehouse Equipment Supply Contract',
    'Annual contract covering storage systems and warehouse equipment supply.',
    'uploads/sample-contract-warehouse-equipment.pdf',
    NULL,
    (SELECT id FROM suppliers WHERE company_name = 'Warehouse Solutions Group' LIMIT 1),
    '2026-06-20',
    '2027-06-20',
    'active',
    'admin'
WHERE NOT EXISTS (SELECT 1 FROM documents WHERE document_number = 'DOC-20260627-004');

-- Insert sample logistics records
INSERT INTO logistics (shipment_number, po_id, carrier, tracking_number, origin, destination, shipment_date, estimated_arrival, actual_arrival, shipping_cost, status, notes)
SELECT
    'SHP-20260627-001',
    (SELECT id FROM purchase_orders WHERE po_number = 'PO-20260627-001' LIMIT 1),
    'Global Logistics Ltd.',
    'GL-20260615-1001',
    'San Francisco, USA',
    'New York, USA',
    '2026-06-12',
    '2026-06-15',
    '2026-06-15',
    275.00,
    'delivered',
    'Shipment delivered on time to the main warehouse receiving dock.'
WHERE NOT EXISTS (SELECT 1 FROM logistics WHERE shipment_number = 'SHP-20260627-001');

INSERT INTO logistics (shipment_number, po_id, carrier, tracking_number, origin, destination, shipment_date, estimated_arrival, shipping_cost, status, notes)
SELECT
    'SHP-20260627-002',
    (SELECT id FROM purchase_orders WHERE po_number = 'PO-20260627-002' LIMIT 1),
    'FreightFast',
    'FF-20260619-2048',
    'Dallas, USA',
    'Los Angeles, USA',
    '2026-06-19',
    '2026-06-25',
    420.50,
    'in_transit',
    'Furniture shipment is currently moving through the western distribution route.'
WHERE NOT EXISTS (SELECT 1 FROM logistics WHERE shipment_number = 'SHP-20260627-002');

INSERT INTO logistics (shipment_number, po_id, carrier, tracking_number, origin, destination, shipment_date, estimated_arrival, shipping_cost, status, notes)
SELECT
    'SHP-20260627-003',
    (SELECT id FROM purchase_orders WHERE po_number = 'PO-20260627-003' LIMIT 1),
    'Warehouse Express',
    'WE-20260624-8890',
    'Atlanta, USA',
    'Chicago, USA',
    '2026-06-24',
    '2026-06-30',
    315.75,
    'pending',
    'Carrier booking confirmed; shipment awaiting pickup from supplier warehouse.'
WHERE NOT EXISTS (SELECT 1 FROM logistics WHERE shipment_number = 'SHP-20260627-003');

-- Insert default notification settings for admin
INSERT INTO notification_settings (user_id, voice_enabled, auto_announce) VALUES
(1, TRUE, TRUE);
