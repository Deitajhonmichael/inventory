<?php
require_once 'config.php';

header('Content-Type: application/json');

$action = $_GET['action'] ?? '';
$method = $_SERVER['REQUEST_METHOD'];

// Warehouse API
if ($action === 'warehouses') {
    if ($method === 'GET') {
        $result = $conn->query("SELECT * FROM warehouses ORDER BY created_at DESC");
        $warehouses = [];
        while ($row = $result->fetch_assoc()) {
            $usage = floatval($row['current_usage'] ?? $row['current_capacity'] ?? 0);
            $capacity = floatval($row['capacity']);
            $row['usage_percentage'] = $capacity > 0 ? ($usage / $capacity) * 100 : 0;
            $warehouses[] = $row;
        }
        send_json_response(true, 'Warehouses retrieved successfully', $warehouses);
    }
    
    if ($method === 'POST') {
        $data = json_decode(file_get_contents('php://input'), true);
        if (!is_array($data)) {
            send_json_response(false, 'Invalid request data');
        }
        $name = sanitize_input($data['name'] ?? '');
        $location = sanitize_input($data['location'] ?? '');
        $capacity = floatval($data['capacity'] ?? 0);
        if ($name === '' || $location === '') {
            send_json_response(false, 'Name and location are required');
        }
        if ($capacity <= 0) {
            send_json_response(false, 'Capacity must be greater than zero');
        }
        $manager_name = sanitize_input($data['manager_name'] ?? '');
        $manager_contact = sanitize_input($data['manager_contact'] ?? '');
        $status = sanitize_input($data['status'] ?? 'active');
        
        $sql = "INSERT INTO warehouses (name, location, capacity, manager_name, manager_contact, status) 
                VALUES ('$name', '$location', $capacity, '$manager_name', '$manager_contact', '$status')";
        
        if ($conn->query($sql)) {
            send_json_response(true, 'Warehouse created successfully', ['id' => $conn->insert_id]);
        } else {
            send_json_response(false, 'Error creating warehouse: ' . $conn->error);
        }
    }
    
    if ($method === 'PUT') {
        $data = json_decode(file_get_contents('php://input'), true);
        if (!is_array($data)) {
            send_json_response(false, 'Invalid request data');
        }
        $id = intval($data['id'] ?? 0);
        $name = sanitize_input($data['name'] ?? '');
        $location = sanitize_input($data['location'] ?? '');
        $capacity = floatval($data['capacity'] ?? 0);
        if ($id <= 0 || $name === '' || $location === '') {
            send_json_response(false, 'Valid id, name, and location are required');
        }
        if ($capacity <= 0) {
            send_json_response(false, 'Capacity must be greater than zero');
        }
        $manager_name = sanitize_input($data['manager_name'] ?? '');
        $manager_contact = sanitize_input($data['manager_contact'] ?? '');
        $status = sanitize_input($data['status'] ?? 'active');
        
        $sql = "UPDATE warehouses SET name='$name', location='$location', capacity=$capacity, 
                manager_name='$manager_name', manager_contact='$manager_contact', status='$status' 
                WHERE id=$id";
        
        if ($conn->query($sql)) {
            send_json_response(true, 'Warehouse updated successfully');
        } else {
            send_json_response(false, 'Error updating warehouse: ' . $conn->error);
        }
    }
    
    if ($method === 'DELETE') {
        $id = intval($_GET['id']);
        $sql = "DELETE FROM warehouses WHERE id=$id";
        if ($conn->query($sql)) {
            send_json_response(true, 'Warehouse deleted successfully');
        } else {
            send_json_response(false, 'Error deleting warehouse: ' . $conn->error);
        }
    }
}

// Inventory API
if ($action === 'inventory') {
    if ($method === 'GET') {
        $sql = "SELECT i.*, w.name as warehouse_name, s.company_name as supplier_name 
                FROM inventory i 
                LEFT JOIN warehouses w ON i.warehouse_id = w.id 
                LEFT JOIN suppliers s ON i.supplier_id = s.id 
                ORDER BY i.created_at DESC";
        $result = $conn->query($sql);
        $inventory = [];
        while ($row = $result->fetch_assoc()) {
            // Update status based on quantity
            if ($row['quantity'] <= 0) {
                $row['status'] = 'out_of_stock';
            } elseif ($row['quantity'] <= $row['reorder_level']) {
                $row['status'] = 'low_stock';
            } else {
                $row['status'] = 'in_stock';
            }
            $inventory[] = $row;
        }
        send_json_response(true, 'Inventory retrieved successfully', $inventory);
    }
    
    if ($method === 'POST') {
        $data = json_decode(file_get_contents('php://input'), true);
        if (!is_array($data)) {
            send_json_response(false, 'Invalid request data');
        }
        $sku = sanitize_input($data['sku'] ?? '');
        $product_name = sanitize_input($data['product_name'] ?? '');
        $description = sanitize_input($data['description'] ?? '');
        $category = sanitize_input($data['category'] ?? '');
        $quantity = intval($data['quantity'] ?? 0);
        $unit_price = floatval($data['unit_price'] ?? 0);
        $reorder_level = intval($data['reorder_level'] ?? 10);
        $warehouse_id = intval($data['warehouse_id'] ?? 0);
        $supplier_id = intval($data['supplier_id'] ?? 0);
        $location_in_warehouse = sanitize_input($data['location_in_warehouse'] ?? '');
        
        if ($sku === '' || $product_name === '') {
            send_json_response(false, 'SKU and product name are required');
        }
        if ($quantity < 0) {
            send_json_response(false, 'Quantity cannot be negative');
        }
        if ($unit_price < 0) {
            send_json_response(false, 'Unit price cannot be negative');
        }
        if ($reorder_level < 0) {
            send_json_response(false, 'Reorder level cannot be negative');
        }
        $existing_sku = $conn->query("SELECT id FROM inventory WHERE sku = '$sku' LIMIT 1");
        if ($existing_sku && $existing_sku->num_rows > 0) {
            send_json_response(false, 'SKU already exists');
        }
        
        $warehouse_sql = $warehouse_id > 0 ? $warehouse_id : 'NULL';
        $supplier_sql = $supplier_id > 0 ? $supplier_id : 'NULL';
        $status = $quantity <= 0 ? 'out_of_stock' : ($quantity <= $reorder_level ? 'low_stock' : 'in_stock');
        
        $sql = "INSERT INTO inventory (sku, product_name, description, category, quantity, unit_price, 
                reorder_level, warehouse_id, supplier_id, location_in_warehouse, status) 
                VALUES ('$sku', '$product_name', '$description', '$category', $quantity, $unit_price, 
                $reorder_level, $warehouse_sql, $supplier_sql, '$location_in_warehouse', '$status')";
        
        if ($conn->query($sql)) {
            // Record stock movement
            $inventory_id = $conn->insert_id;
            if ($quantity > 0) {
                $movement_sql = "INSERT INTO stock_movements (inventory_id, movement_type, quantity, notes, performed_by) 
                                VALUES ($inventory_id, 'in', $quantity, 'Initial stock', 'system')";
                $conn->query($movement_sql);
            }
            
            send_json_response(true, 'Inventory item created successfully', ['id' => $inventory_id]);
        } else {
            send_json_response(false, 'Error creating inventory item: ' . $conn->error);
        }
    }
    
    if ($method === 'PUT') {
        $data = json_decode(file_get_contents('php://input'), true);
        if (!is_array($data)) {
            send_json_response(false, 'Invalid request data');
        }
        $id = intval($data['id'] ?? 0);
        $sku = sanitize_input($data['sku'] ?? '');
        $product_name = sanitize_input($data['product_name'] ?? '');
        $description = sanitize_input($data['description'] ?? '');
        $category = sanitize_input($data['category'] ?? '');
        $quantity = intval($data['quantity'] ?? 0);
        $unit_price = floatval($data['unit_price'] ?? 0);
        $reorder_level = intval($data['reorder_level'] ?? 10);
        $warehouse_id = intval($data['warehouse_id'] ?? 0);
        $supplier_id = intval($data['supplier_id'] ?? 0);
        $location_in_warehouse = sanitize_input($data['location_in_warehouse'] ?? '');
        
        if ($id <= 0 || $sku === '' || $product_name === '') {
            send_json_response(false, 'Valid id, SKU, and product name are required');
        }
        if ($quantity < 0) {
            send_json_response(false, 'Quantity cannot be negative');
        }
        if ($unit_price < 0) {
            send_json_response(false, 'Unit price cannot be negative');
        }
        if ($reorder_level < 0) {
            send_json_response(false, 'Reorder level cannot be negative');
        }
        $existing_sku = $conn->query("SELECT id FROM inventory WHERE sku = '$sku' AND id != $id LIMIT 1");
        if ($existing_sku && $existing_sku->num_rows > 0) {
            send_json_response(false, 'SKU already exists');
        }
        
        $warehouse_sql = $warehouse_id > 0 ? $warehouse_id : 'NULL';
        $supplier_sql = $supplier_id > 0 ? $supplier_id : 'NULL';
        $status = $quantity <= 0 ? 'out_of_stock' : ($quantity <= $reorder_level ? 'low_stock' : 'in_stock');
        
        // Get previous quantity before updating
        $result = $conn->query("SELECT quantity, product_name FROM inventory WHERE id = $id");
        $old_item = $result ? $result->fetch_assoc() : null;
        if (!$old_item) {
            send_json_response(false, 'Inventory item not found');
        }
        $old_quantity = intval($old_item['quantity']);
        
        $sql = "UPDATE inventory SET sku='$sku', product_name='$product_name', description='$description', 
                category='$category', quantity=$quantity, unit_price=$unit_price, reorder_level=$reorder_level, 
                warehouse_id=$warehouse_sql, supplier_id=$supplier_sql, location_in_warehouse='$location_in_warehouse', 
                status='$status' WHERE id=$id";
        
        if ($conn->query($sql)) {
            $quantity_delta = $quantity - $old_quantity;
            if ($quantity_delta !== 0) {
                $movement_type = $quantity_delta > 0 ? 'in' : 'out';
                $movement_quantity = abs($quantity_delta);
                $movement_note = $quantity_delta > 0 ? 'Inventory quantity increased from item edit' : 'Inventory quantity reduced from item edit';
                $movement_sql = "INSERT INTO stock_movements (inventory_id, movement_type, quantity, notes, performed_by) 
                                VALUES ($id, '$movement_type', $movement_quantity, '$movement_note', 'system')";
                $conn->query($movement_sql);
            }
            
            // Create notifications based on stock changes
            if ($old_quantity > 0 && $quantity == 0) {
                // Item just went out of stock
                create_notification('stock_out', 'Out of Stock Alert', 
                    "$product_name is now out of stock. Please restock immediately.", 
                    $id, $warehouse_id, 0, 'critical', 
                    "Attention: $product_name is now out of stock. Immediate restocking required.");
            } elseif ($old_quantity > $reorder_level && $quantity <= $reorder_level && $quantity > 0) {
                // Item just reached low stock level
                create_notification('stock_low', 'Low Stock Warning', 
                    "$product_name has reached low stock level ($quantity units). Reorder level is $reorder_level.", 
                    $id, $warehouse_id, 0, 'high',
                    "Warning: $product_name is running low. Only $quantity units remaining.");
            } elseif ($old_quantity <= $reorder_level && $quantity > $reorder_level) {
                // Item was restocked above reorder level
                create_notification('stock_restocked', 'Stock Restocked', 
                    "$product_name has been restocked to $quantity units.", 
                    $id, $warehouse_id, 0, 'low',
                    "Good news: $product_name has been restocked. Current quantity is $quantity units.");
            }
            
            send_json_response(true, 'Inventory item updated successfully');
        } else {
            send_json_response(false, 'Error updating inventory item: ' . $conn->error);
        }
    }
    
    if ($method === 'DELETE') {
        $id = intval($_GET['id']);
        $sql = "DELETE FROM inventory WHERE id=$id";
        if ($conn->query($sql)) {
            send_json_response(true, 'Inventory item deleted successfully');
        } else {
            send_json_response(false, 'Error deleting inventory item: ' . $conn->error);
        }
    }
}

// Suppliers API
if ($action === 'suppliers') {
    if ($method === 'GET') {
        $result = $conn->query("SELECT * FROM suppliers ORDER BY created_at DESC");
        $suppliers = [];
        while ($row = $result->fetch_assoc()) {
            $suppliers[] = $row;
        }
        send_json_response(true, 'Suppliers retrieved successfully', $suppliers);
    }
    
    if ($method === 'POST') {
        $data = json_decode(file_get_contents('php://input'), true);
        if (!is_array($data)) {
            send_json_response(false, 'Invalid request data');
        }
        $company_name = sanitize_input($data['company_name'] ?? '');
        if ($company_name === '') {
            send_json_response(false, 'Company name is required');
        }
        $contact_person = sanitize_input($data['contact_person'] ?? '');
        $email = sanitize_input($data['email'] ?? '');
        $phone = sanitize_input($data['phone'] ?? '');
        $address = sanitize_input($data['address'] ?? '');
        $city = sanitize_input($data['city'] ?? '');
        $country = sanitize_input($data['country'] ?? '');
        $tax_id = sanitize_input($data['tax_id'] ?? '');
        $payment_terms = sanitize_input($data['payment_terms'] ?? '');
        $rating = floatval($data['rating'] ?? 5.00);
        $status = sanitize_input($data['status'] ?? 'active');
        if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            send_json_response(false, 'Email address is invalid');
        }
        if ($rating < 0 || $rating > 5) {
            send_json_response(false, 'Rating must be between 0 and 5');
        }
        
        $sql = "INSERT INTO suppliers (company_name, contact_person, email, phone, address, city, country, 
                tax_id, payment_terms, rating, status) 
                VALUES ('$company_name', '$contact_person', '$email', '$phone', '$address', '$city', '$country', 
                '$tax_id', '$payment_terms', $rating, '$status')";
        
        if ($conn->query($sql)) {
            send_json_response(true, 'Supplier created successfully', ['id' => $conn->insert_id]);
        } else {
            send_json_response(false, 'Error creating supplier: ' . $conn->error);
        }
    }
    
    if ($method === 'PUT') {
        $data = json_decode(file_get_contents('php://input'), true);
        if (!is_array($data)) {
            send_json_response(false, 'Invalid request data');
        }
        $id = intval($data['id'] ?? 0);
        $company_name = sanitize_input($data['company_name'] ?? '');
        if ($id <= 0 || $company_name === '') {
            send_json_response(false, 'Valid id and company name are required');
        }
        $contact_person = sanitize_input($data['contact_person'] ?? '');
        $email = sanitize_input($data['email'] ?? '');
        $phone = sanitize_input($data['phone'] ?? '');
        $address = sanitize_input($data['address'] ?? '');
        $city = sanitize_input($data['city'] ?? '');
        $country = sanitize_input($data['country'] ?? '');
        $tax_id = sanitize_input($data['tax_id'] ?? '');
        $payment_terms = sanitize_input($data['payment_terms'] ?? '');
        $rating = floatval($data['rating'] ?? 5.00);
        $status = sanitize_input($data['status'] ?? 'active');
        if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            send_json_response(false, 'Email address is invalid');
        }
        if ($rating < 0 || $rating > 5) {
            send_json_response(false, 'Rating must be between 0 and 5');
        }
        
        $sql = "UPDATE suppliers SET company_name='$company_name', contact_person='$contact_person', 
                email='$email', phone='$phone', address='$address', city='$city', country='$country', 
                tax_id='$tax_id', payment_terms='$payment_terms', rating=$rating, status='$status' 
                WHERE id=$id";
        
        if ($conn->query($sql)) {
            send_json_response(true, 'Supplier updated successfully');
        } else {
            send_json_response(false, 'Error updating supplier: ' . $conn->error);
        }
    }
    
    if ($method === 'DELETE') {
        $id = intval($_GET['id']);
        $sql = "DELETE FROM suppliers WHERE id=$id";
        if ($conn->query($sql)) {
            send_json_response(true, 'Supplier deleted successfully');
        } else {
            send_json_response(false, 'Error deleting supplier: ' . $conn->error);
        }
    }
}

// Purchase Orders API
if ($action === 'purchase_orders') {
    if ($method === 'GET') {
        $sql = "SELECT po.*, s.company_name as supplier_name 
                FROM purchase_orders po 
                LEFT JOIN suppliers s ON po.supplier_id = s.id 
                ORDER BY po.created_at DESC";
        $result = $conn->query($sql);
        $orders = [];
        while ($row = $result->fetch_assoc()) {
            // Get items for this order
            $po_id = $row['id'];
            $items_result = $conn->query("SELECT * FROM purchase_order_items WHERE po_id = $po_id");
            $items = [];
            while ($item = $items_result->fetch_assoc()) {
                $items[] = $item;
            }
            $row['items'] = $items;
            $orders[] = $row;
        }
        send_json_response(true, 'Purchase orders retrieved successfully', $orders);
    }
    
    if ($method === 'POST') {
        $data = json_decode(file_get_contents('php://input'), true);
        if (!is_array($data)) {
            send_json_response(false, 'Invalid request data');
        }
        $po_number = 'PO-' . date('Ymd') . '-' . str_pad(rand(1, 999), 3, '0', STR_PAD_LEFT);
        $supplier_id = intval($data['supplier_id'] ?? 0);
        if ($supplier_id <= 0) {
            send_json_response(false, 'Supplier is required');
        }
        $order_date = sanitize_input($data['order_date'] ?? date('Y-m-d'));
        $expected_delivery = sanitize_input($data['expected_delivery'] ?? '');
        $items = normalize_purchase_order_items($data['items'] ?? []);
        if (count($items) === 0) {
            send_json_response(false, 'At least one valid purchase order item is required');
        }
        $total_amount = calculate_purchase_order_total($items);
        $status = sanitize_input($data['status'] ?? 'draft');
        $notes = sanitize_input($data['notes'] ?? '');
        $warehouse_id = intval($data['warehouse_id'] ?? 0);
        
        $expected_delivery_sql = $expected_delivery !== '' ? "'$expected_delivery'" : 'NULL';
        $warehouse_sql = $warehouse_id > 0 ? $warehouse_id : 'NULL';
        
        $sql = "INSERT INTO purchase_orders (po_number, supplier_id, warehouse_id, order_date, expected_delivery, 
                subtotal, total_amount, status, notes) 
                VALUES ('$po_number', $supplier_id, $warehouse_sql, '$order_date', $expected_delivery_sql, 
                $total_amount, $total_amount, '$status', '$notes')";
        
        if ($conn->query($sql)) {
            $po_id = $conn->insert_id;
            replace_purchase_order_items($po_id, $items);
            
            send_json_response(true, 'Purchase order created successfully', ['id' => $po_id, 'po_number' => $po_number]);
        } else {
            send_json_response(false, 'Error creating purchase order: ' . $conn->error);
        }
    }
    
    if ($method === 'PUT') {
        $data = json_decode(file_get_contents('php://input'), true);
        if (!is_array($data)) {
            send_json_response(false, 'Invalid request data');
        }
        $id = intval($data['id'] ?? 0);
        $supplier_id = intval($data['supplier_id'] ?? 0);
        $order_date = sanitize_input($data['order_date'] ?? '');
        $expected_delivery = sanitize_input($data['expected_delivery'] ?? '');
        $actual_delivery = sanitize_input($data['actual_delivery'] ?? '');
        $items = normalize_purchase_order_items($data['items'] ?? []);
        if (count($items) === 0) {
            send_json_response(false, 'At least one valid purchase order item is required');
        }
        $total_amount = calculate_purchase_order_total($items);
        $status = sanitize_input($data['status'] ?? 'draft');
        $notes = sanitize_input($data['notes'] ?? '');
        
        if ($id <= 0 || $supplier_id <= 0) {
            send_json_response(false, 'Valid id and supplier are required');
        }

        $existing_result = $conn->query("SELECT status FROM purchase_orders WHERE id = $id");
        if (!$existing_result || $existing_result->num_rows === 0) {
            send_json_response(false, 'Purchase order not found');
        }
        $existing_order = $existing_result->fetch_assoc();
        $previous_status = $existing_order['status'];

        if ($status === 'received' && $actual_delivery === '') {
            $actual_delivery = date('Y-m-d');
        }
        
        $expected_delivery_sql = $expected_delivery !== '' ? "'$expected_delivery'" : 'NULL';
        $actual_delivery_sql = $actual_delivery !== '' ? ", actual_delivery='$actual_delivery'" : '';
        
        $sql = "UPDATE purchase_orders SET supplier_id=$supplier_id, order_date='$order_date', 
                expected_delivery=$expected_delivery_sql$actual_delivery_sql, subtotal=$total_amount, 
                total_amount=$total_amount, status='$status', notes='$notes' WHERE id=$id";
        
        if ($conn->query($sql)) {
            replace_purchase_order_items($id, $items);

            // Apply inventory only once when a PO first becomes received.
            if ($status === 'received' && $previous_status !== 'received') {
                $items_result = $conn->query("SELECT * FROM purchase_order_items WHERE po_id = $id");
                while ($item = $items_result->fetch_assoc()) {
                    $inventory_id = intval($item['inventory_id'] ?? 0);
                    $quantity = intval($item['quantity'] ?? 0);
                    if ($inventory_id > 0) {
                        $conn->query("UPDATE inventory SET quantity = quantity + $quantity WHERE id = $inventory_id");
                        $conn->query("INSERT INTO stock_movements (inventory_id, movement_type, quantity, reference_type, reference_id, notes, performed_by) 
                                    VALUES ($inventory_id, 'in', $quantity, 'purchase_order', $id, 'PO received', 'system')");
                        $conn->query("UPDATE purchase_order_items SET received_quantity = quantity WHERE id = " . intval($item['id']));
                    }
                }

                create_notification(
                    'po_received',
                    'Purchase Order Received',
                    "Purchase order #$id has been marked as received.",
                    0,
                    0,
                    $id,
                    'medium',
                    "Purchase order number $id has been marked as received."
                );
            }
            
            send_json_response(true, 'Purchase order updated successfully');
        } else {
            send_json_response(false, 'Error updating purchase order: ' . $conn->error);
        }
    }
    
    if ($method === 'DELETE') {
        $id = intval($_GET['id']);
        $sql = "DELETE FROM purchase_orders WHERE id=$id";
        if ($conn->query($sql)) {
            send_json_response(true, 'Purchase order deleted successfully');
        } else {
            send_json_response(false, 'Error deleting purchase order: ' . $conn->error);
        }
    }
}

// Procurement Requests API
if ($action === 'procurement') {
    if ($method === 'GET') {
        $result = $conn->query("SELECT * FROM procurement_requests ORDER BY created_at DESC");
        $requests = [];
        while ($row = $result->fetch_assoc()) {
            $requests[] = $row;
        }
        send_json_response(true, 'Procurement requests retrieved successfully', $requests);
    }
    
    if ($method === 'POST') {
        $data = json_decode(file_get_contents('php://input'), true);
        if (!is_array($data)) {
            send_json_response(false, 'Invalid request data');
        }
        $request_number = 'PR-' . date('Ymd') . '-' . str_pad(rand(1, 999), 3, '0', STR_PAD_LEFT);
        $requested_by = sanitize_input($data['requested_by'] ?? '');
        $department = sanitize_input($data['department'] ?? '');
        $item_name = sanitize_input($data['item_name'] ?? '');
        $quantity = intval($data['quantity'] ?? 0);
        $urgency = sanitize_input($data['urgency'] ?? 'medium');
        $justification = sanitize_input($data['justification'] ?? '');
        $estimated_cost = floatval($data['estimated_cost'] ?? 0);
        $status = sanitize_input($data['status'] ?? 'pending');
        
        if ($requested_by === '' || $item_name === '') {
            send_json_response(false, 'Requested by and item name are required');
        }
        if ($quantity <= 0) {
            send_json_response(false, 'Quantity must be greater than zero');
        }
        
        $sql = "INSERT INTO procurement_requests (request_number, requested_by, department, item_name, 
                quantity, urgency, justification, estimated_cost, status) 
                VALUES ('$request_number', '$requested_by', '$department', '$item_name', $quantity, 
                '$urgency', '$justification', $estimated_cost, '$status')";
        
        if ($conn->query($sql)) {
            send_json_response(true, 'Procurement request created successfully', ['id' => $conn->insert_id]);
        } else {
            send_json_response(false, 'Error creating procurement request: ' . $conn->error);
        }
    }
    
    if ($method === 'PUT') {
        $data = json_decode(file_get_contents('php://input'), true);
        if (!is_array($data)) {
            send_json_response(false, 'Invalid request data');
        }
        $id = intval($data['id'] ?? 0);
        $requested_by = sanitize_input($data['requested_by'] ?? '');
        $department = sanitize_input($data['department'] ?? '');
        $item_name = sanitize_input($data['item_name'] ?? '');
        $quantity = intval($data['quantity'] ?? 0);
        $urgency = sanitize_input($data['urgency'] ?? 'medium');
        $justification = sanitize_input($data['justification'] ?? '');
        $estimated_cost = floatval($data['estimated_cost'] ?? 0);
        $status = sanitize_input($data['status'] ?? 'pending');
        $approved_by = sanitize_input($data['approved_by'] ?? '');
        $approval_date = $status === 'approved' ? date('Y-m-d') : null;
        
        if ($id <= 0) {
            send_json_response(false, 'Valid id is required');
        }
        
        $sql = "UPDATE procurement_requests SET requested_by='$requested_by', department='$department', 
                item_name='$item_name', quantity=$quantity, urgency='$urgency', justification='$justification', 
                estimated_cost=$estimated_cost, status='$status', approved_by='$approved_by'";
        if ($approval_date) {
            $sql .= ", approval_date='$approval_date'";
        }
        $sql .= " WHERE id=$id";
        
        if ($conn->query($sql)) {
            send_json_response(true, 'Procurement request updated successfully');
        } else {
            send_json_response(false, 'Error updating procurement request: ' . $conn->error);
        }
    }
    
    if ($method === 'DELETE') {
        $id = intval($_GET['id']);
        $sql = "DELETE FROM procurement_requests WHERE id=$id";
        if ($conn->query($sql)) {
            send_json_response(true, 'Procurement request deleted successfully');
        } else {
            send_json_response(false, 'Error deleting procurement request: ' . $conn->error);
        }
    }
}

// Documents API
if ($action === 'documents') {
    if ($method === 'GET') {
        $sql = "SELECT d.*, po.po_number, s.company_name as supplier_name 
                FROM documents d 
                LEFT JOIN purchase_orders po ON d.related_po_id = po.id 
                LEFT JOIN suppliers s ON d.related_supplier_id = s.id 
                ORDER BY d.created_at DESC";
        $result = $conn->query($sql);
        $documents = [];
        while ($row = $result->fetch_assoc()) {
            $documents[] = $row;
        }
        send_json_response(true, 'Documents retrieved successfully', $documents);
    }
    
    if ($method === 'POST') {
        $data = json_decode(file_get_contents('php://input'), true);
        if (!is_array($data)) {
            send_json_response(false, 'Invalid request data');
        }
        $document_number = 'DOC-' . date('Ymd') . '-' . str_pad(rand(1, 999), 3, '0', STR_PAD_LEFT);
        $document_type = sanitize_input($data['document_type'] ?? '');
        $title = sanitize_input($data['title'] ?? '');
        $description = sanitize_input($data['description'] ?? '');
        $related_po_id = intval($data['related_po_id'] ?? 0);
        $related_supplier_id = intval($data['related_supplier_id'] ?? 0);
        $upload_date = sanitize_input($data['upload_date'] ?? date('Y-m-d'));
        $expiry_date = sanitize_input($data['expiry_date'] ?? '');
        $uploaded_by = sanitize_input($data['uploaded_by'] ?? 'system');
        
        if ($document_type === '' || $title === '') {
            send_json_response(false, 'Document type and title are required');
        }
        
        $related_po_sql = $related_po_id > 0 ? $related_po_id : 'NULL';
        $related_supplier_sql = $related_supplier_id > 0 ? $related_supplier_id : 'NULL';
        $expiry_date_sql = $expiry_date !== '' ? "'$expiry_date'" : 'NULL';
        
        $sql = "INSERT INTO documents (document_number, document_type, title, description, related_po_id, 
                related_supplier_id, upload_date, expiry_date, uploaded_by) 
                VALUES ('$document_number', '$document_type', '$title', '$description', $related_po_sql, 
                $related_supplier_sql, '$upload_date', $expiry_date_sql, '$uploaded_by')";
        
        if ($conn->query($sql)) {
            send_json_response(true, 'Document created successfully', ['id' => $conn->insert_id]);
        } else {
            send_json_response(false, 'Error creating document: ' . $conn->error);
        }
    }
    
    if ($method === 'PUT') {
        $data = json_decode(file_get_contents('php://input'), true);
        if (!is_array($data)) {
            send_json_response(false, 'Invalid request data');
        }
        $id = intval($data['id'] ?? 0);
        $document_type = sanitize_input($data['document_type'] ?? '');
        $title = sanitize_input($data['title'] ?? '');
        $description = sanitize_input($data['description'] ?? '');
        $related_po_id = intval($data['related_po_id'] ?? 0);
        $related_supplier_id = intval($data['related_supplier_id'] ?? 0);
        $expiry_date = sanitize_input($data['expiry_date'] ?? '');
        $status = sanitize_input($data['status'] ?? 'active');
        
        if ($id <= 0) {
            send_json_response(false, 'Valid id is required');
        }
        
        $related_po_sql = $related_po_id > 0 ? $related_po_id : 'NULL';
        $related_supplier_sql = $related_supplier_id > 0 ? $related_supplier_id : 'NULL';
        $expiry_date_sql = $expiry_date !== '' ? "'$expiry_date'" : 'NULL';
        
        $sql = "UPDATE documents SET document_type='$document_type', title='$title', description='$description', 
                related_po_id=$related_po_sql, related_supplier_id=$related_supplier_sql,
                expiry_date=$expiry_date_sql, status='$status' WHERE id=$id";
        
        if ($conn->query($sql)) {
            send_json_response(true, 'Document updated successfully');
        } else {
            send_json_response(false, 'Error updating document: ' . $conn->error);
        }
    }
    
    if ($method === 'DELETE') {
        $id = intval($_GET['id']);
        $sql = "DELETE FROM documents WHERE id=$id";
        if ($conn->query($sql)) {
            send_json_response(true, 'Document deleted successfully');
        } else {
            send_json_response(false, 'Error deleting document: ' . $conn->error);
        }
    }
}

// Logistics API
if ($action === 'logistics') {
    if ($method === 'GET') {
        $sql = "SELECT l.*, po.po_number 
                FROM logistics l 
                LEFT JOIN purchase_orders po ON l.po_id = po.id 
                ORDER BY l.created_at DESC";
        $result = $conn->query($sql);
        $logistics = [];
        while ($row = $result->fetch_assoc()) {
            $logistics[] = $row;
        }
        send_json_response(true, 'Logistics records retrieved successfully', $logistics);
    }
    
    if ($method === 'POST') {
        $data = json_decode(file_get_contents('php://input'), true);
        if (!is_array($data)) {
            send_json_response(false, 'Invalid request data');
        }
        $shipment_number = 'SHP-' . date('Ymd') . '-' . str_pad(rand(1, 999), 3, '0', STR_PAD_LEFT);
        $po_id = intval($data['po_id'] ?? 0);
        $carrier = sanitize_input($data['carrier'] ?? '');
        $tracking_number = sanitize_input($data['tracking_number'] ?? '');
        $origin = sanitize_input($data['origin'] ?? '');
        $destination = sanitize_input($data['destination'] ?? '');
        $shipment_date = sanitize_input($data['shipment_date'] ?? date('Y-m-d'));
        $estimated_arrival = sanitize_input($data['estimated_arrival'] ?? '');
        $shipping_cost = floatval($data['shipping_cost'] ?? 0);
        $status = sanitize_input($data['status'] ?? 'pending');
        $notes = sanitize_input($data['notes'] ?? '');
        
        $po_sql = $po_id > 0 ? $po_id : 'NULL';
        $estimated_arrival_sql = $estimated_arrival !== '' ? "'$estimated_arrival'" : 'NULL';
        
        $sql = "INSERT INTO logistics (shipment_number, po_id, carrier, tracking_number, origin, destination, 
                shipment_date, estimated_arrival, shipping_cost, status, notes) 
                VALUES ('$shipment_number', $po_sql, '$carrier', '$tracking_number', '$origin', '$destination', 
                '$shipment_date', $estimated_arrival_sql, $shipping_cost, '$status', '$notes')";
        
        if ($conn->query($sql)) {
            send_json_response(true, 'Logistics record created successfully', ['id' => $conn->insert_id]);
        } else {
            send_json_response(false, 'Error creating logistics record: ' . $conn->error);
        }
    }
    
    if ($method === 'PUT') {
        $data = json_decode(file_get_contents('php://input'), true);
        $id = intval($data['id']);
        $carrier = sanitize_input($data['carrier'] ?? '');
        $tracking_number = sanitize_input($data['tracking_number'] ?? '');
        $destination = sanitize_input($data['destination'] ?? '');
        $estimated_arrival = sanitize_input($data['estimated_arrival'] ?? '');
        $actual_arrival = sanitize_input($data['actual_arrival'] ?? null);
        $shipping_cost = floatval($data['shipping_cost'] ?? 0);
        $status = sanitize_input($data['status']);
        $notes = sanitize_input($data['notes'] ?? '');
        
        $estimated_arrival_sql = $estimated_arrival ? "'$estimated_arrival'" : "NULL";
        $actual_arrival_sql = $actual_arrival ? "'$actual_arrival'" : "NULL";
        
        $sql = "UPDATE logistics SET carrier='$carrier', tracking_number='$tracking_number', 
                destination='$destination', estimated_arrival=$estimated_arrival_sql, 
                actual_arrival=$actual_arrival_sql, shipping_cost=$shipping_cost, status='$status', 
                notes='$notes' WHERE id=$id";
        
        if ($conn->query($sql)) {
            send_json_response(true, 'Logistics record updated successfully');
        } else {
            send_json_response(false, 'Error updating logistics record: ' . $conn->error);
        }
    }
    
    if ($method === 'DELETE') {
        $id = intval($_GET['id']);
        $sql = "DELETE FROM logistics WHERE id=$id";
        if ($conn->query($sql)) {
            send_json_response(true, 'Logistics record deleted successfully');
        } else {
            send_json_response(false, 'Error deleting logistics record: ' . $conn->error);
        }
    }
}

// Dashboard Statistics API
if ($action === 'dashboard') {
    $stats = [];
    
    // Total inventory value
    $result = $conn->query("SELECT SUM(quantity * unit_price) as total_value FROM inventory");
    $stats['total_inventory_value'] = $result->fetch_assoc()['total_value'] ?? 0;
    
    // Total items
    $result = $conn->query("SELECT COUNT(*) as count FROM inventory");
    $stats['total_items'] = $result->fetch_assoc()['count'];
    
    // Low stock items
    $result = $conn->query("SELECT COUNT(*) as count FROM inventory WHERE quantity > 0 AND quantity <= reorder_level");
    $stats['low_stock_items'] = $result->fetch_assoc()['count'];
    
    // Out of stock items
    $result = $conn->query("SELECT COUNT(*) as count FROM inventory WHERE quantity = 0");
    $stats['out_of_stock_items'] = $result->fetch_assoc()['count'];
    
    // Total warehouses
    $result = $conn->query("SELECT COUNT(*) as count FROM warehouses");
    $stats['total_warehouses'] = $result->fetch_assoc()['count'];
    
    // Total suppliers
    $result = $conn->query("SELECT COUNT(*) as count FROM suppliers");
    $stats['total_suppliers'] = $result->fetch_assoc()['count'];
    
    // Active purchase orders
    $result = $conn->query("SELECT COUNT(*) as count FROM purchase_orders WHERE status IN ('pending', 'approved', 'ordered')");
    $stats['active_purchase_orders'] = $result->fetch_assoc()['count'];
    
    // Pending procurement requests
    $result = $conn->query("SELECT COUNT(*) as count FROM procurement_requests WHERE status = 'pending'");
    $stats['pending_procurement'] = $result->fetch_assoc()['count'];
    
    // In-transit shipments
    $result = $conn->query("SELECT COUNT(*) as count FROM logistics WHERE status = 'in_transit'");
    $stats['in_transit_shipments'] = $result->fetch_assoc()['count'];
    
    // Inventory by category
    $result = $conn->query("SELECT category, COUNT(*) as count, SUM(quantity) as total_quantity, SUM(quantity * unit_price) as total_value FROM inventory GROUP BY category");
    $stats['inventory_by_category'] = [];
    while ($row = $result->fetch_assoc()) {
        $stats['inventory_by_category'][] = $row;
    }
    
    // Warehouse usage
    $result = $conn->query("SELECT name, capacity, COALESCE(current_usage, 0) as current_usage, 
        CASE WHEN capacity > 0 THEN (COALESCE(current_usage, 0) / capacity * 100) ELSE 0 END as usage_percentage 
        FROM warehouses");
    $stats['warehouse_usage'] = [];
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $stats['warehouse_usage'][] = $row;
        }
    }
    
    // Recent stock movements
    $result = $conn->query("SELECT sm.*, i.product_name, i.sku FROM stock_movements sm LEFT JOIN inventory i ON sm.inventory_id = i.id ORDER BY sm.movement_date DESC LIMIT 10");
    $stats['recent_movements'] = [];
    while ($row = $result->fetch_assoc()) {
        $stats['recent_movements'][] = $row;
    }
    
    // Purchase order status breakdown
    $result = $conn->query("SELECT status, COUNT(*) as count FROM purchase_orders GROUP BY status");
    $stats['po_status_breakdown'] = [];
    while ($row = $result->fetch_assoc()) {
        $stats['po_status_breakdown'][] = $row;
    }
    
    send_json_response(true, 'Dashboard statistics retrieved successfully', $stats);
}

// Stock Movement API
if ($action === 'stock_movement') {
    if ($method === 'POST') {
        $data = json_decode(file_get_contents('php://input'), true);
        if (!is_array($data)) {
            send_json_response(false, 'Invalid request data');
        }

        $inventory_id = intval($data['inventory_id'] ?? 0);
        $movement_type = sanitize_input($data['movement_type'] ?? '');
        $quantity = intval($data['quantity'] ?? 0);
        $reference_type = sanitize_input($data['reference_type'] ?? '');
        $reference_id = intval($data['reference_id'] ?? 0);
        $notes = sanitize_input($data['notes'] ?? '');
        $performed_by = sanitize_input($data['performed_by'] ?? 'system');

        if ($inventory_id <= 0) {
            send_json_response(false, 'A valid inventory item is required');
        }

        if (!in_array($movement_type, ['in', 'out', 'adjustment'], true)) {
            send_json_response(false, 'Invalid stock movement type');
        }

        if ($quantity < 0 || ($movement_type !== 'adjustment' && $quantity === 0)) {
            send_json_response(false, 'Quantity must be greater than zero');
        }

        $inventory_result = $conn->query("SELECT quantity FROM inventory WHERE id = $inventory_id");
        if (!$inventory_result || $inventory_result->num_rows === 0) {
            send_json_response(false, 'Inventory item not found');
        }
        $inventory = $inventory_result->fetch_assoc();
        $current_quantity = intval($inventory['quantity'] ?? 0);
        $movement_quantity = $quantity;
        
        // Update inventory quantity
        if ($movement_type === 'in') {
            $sql = "UPDATE inventory SET quantity = quantity + $quantity WHERE id = $inventory_id";
        } elseif ($movement_type === 'out') {
            if ($current_quantity < $quantity) {
                send_json_response(false, 'Cannot remove more stock than is available');
            }
            $sql = "UPDATE inventory SET quantity = quantity - $quantity WHERE id = $inventory_id";
        } elseif ($movement_type === 'adjustment') {
            $movement_quantity = $quantity - $current_quantity;
            $sql = "UPDATE inventory SET quantity = $quantity WHERE id = $inventory_id";
        }
        
        if ($conn->query($sql)) {
            // Record movement
            $movement_sql = "INSERT INTO stock_movements (inventory_id, movement_type, quantity, reference_type, 
                            reference_id, notes, performed_by) 
                            VALUES ($inventory_id, '$movement_type', $movement_quantity, '$reference_type', $reference_id, 
                            '$notes', '$performed_by')";
            
            if ($conn->query($movement_sql)) {
                send_json_response(true, 'Stock movement recorded successfully');
            } else {
                send_json_response(false, 'Error recording stock movement: ' . $conn->error);
            }
        } else {
            send_json_response(false, 'Error updating inventory: ' . $conn->error);
        }
    }
}

// Notifications API
if ($action === 'notifications') {
    if ($method === 'GET') {
        $unread_only = isset($_GET['unread']) && $_GET['unread'] === 'true';
        $sql = "SELECT n.*, i.product_name, i.sku, w.name as warehouse_name, po.po_number 
                FROM notifications n 
                LEFT JOIN inventory i ON n.related_inventory_id = i.id 
                LEFT JOIN warehouses w ON n.related_warehouse_id = w.id 
                LEFT JOIN purchase_orders po ON n.related_po_id = po.id ";
        if ($unread_only) {
            $sql .= "WHERE n.is_read = FALSE ";
        }
        $sql .= "ORDER BY n.created_at DESC";
        
        $result = $conn->query($sql);
        $notifications = [];
        while ($row = $result->fetch_assoc()) {
            $notifications[] = $row;
        }
        send_json_response(true, 'Notifications retrieved successfully', $notifications);
    }
    
    if ($method === 'POST') {
        $data = json_decode(file_get_contents('php://input'), true);
        $notification_type = sanitize_input($data['notification_type']);
        $title = sanitize_input($data['title']);
        $message = sanitize_input($data['message']);
        $related_inventory_id = intval($data['related_inventory_id'] ?? 0);
        $related_warehouse_id = intval($data['related_warehouse_id'] ?? 0);
        $related_po_id = intval($data['related_po_id'] ?? 0);
        $priority = sanitize_input($data['priority'] ?? 'medium');
        $announcement_text = sanitize_input($data['announcement_text'] ?? $message);
        
        $sql = "INSERT INTO notifications (notification_type, title, message, related_inventory_id, 
                related_warehouse_id, related_po_id, priority, announcement_text) 
                VALUES ('$notification_type', '$title', '$message', $related_inventory_id, 
                $related_warehouse_id, $related_po_id, '$priority', '$announcement_text')";
        
        if ($conn->query($sql)) {
            send_json_response(true, 'Notification created successfully', ['id' => $conn->insert_id]);
        } else {
            send_json_response(false, 'Error creating notification: ' . $conn->error);
        }
    }
    
    if ($method === 'PUT') {
        $data = json_decode(file_get_contents('php://input'), true);
        if (!is_array($data)) {
            send_json_response(false, 'Invalid request data');
        }

        $id = intval($data['id'] ?? 0);
        if ($id <= 0) {
            send_json_response(false, 'A valid notification id is required');
        }

        $updates = [];
        if (array_key_exists('is_read', $data)) {
            $updates[] = 'is_read = ' . ($data['is_read'] ? 'TRUE' : 'FALSE');
        }
        if (array_key_exists('voice_announced', $data)) {
            $updates[] = 'voice_announced = ' . ($data['voice_announced'] ? 'TRUE' : 'FALSE');
        }

        if (count($updates) === 0) {
            send_json_response(false, 'No notification fields were provided to update');
        }

        $sql = "UPDATE notifications SET " . implode(', ', $updates) . " WHERE id = $id";
        
        if ($conn->query($sql)) {
            send_json_response(true, 'Notification updated successfully');
        } else {
            send_json_response(false, 'Error updating notification: ' . $conn->error);
        }
    }
    
    if ($method === 'DELETE') {
        $id = intval($_GET['id']);
        $sql = "DELETE FROM notifications WHERE id = $id";
        if ($conn->query($sql)) {
            send_json_response(true, 'Notification deleted successfully');
        } else {
            send_json_response(false, 'Error deleting notification: ' . $conn->error);
        }
    }
}

// Notification Settings API
if ($action === 'notification_settings') {
    if ($method === 'GET') {
        $user_id = intval($_GET['user_id'] ?? 1);
        $result = $conn->query("SELECT * FROM notification_settings WHERE user_id = $user_id");
        if ($result->num_rows > 0) {
            send_json_response(true, 'Settings retrieved successfully', $result->fetch_assoc());
        } else {
            // Create default settings
            $sql = "INSERT INTO notification_settings (user_id) VALUES ($user_id)";
            $conn->query($sql);
            $result = $conn->query("SELECT * FROM notification_settings WHERE user_id = $user_id");
            send_json_response(true, 'Settings created and retrieved', $result->fetch_assoc());
        }
    }
    
    if ($method === 'PUT') {
        $data = json_decode(file_get_contents('php://input'), true);
        $user_id = intval($data['user_id'] ?? 1);
        $voice_enabled = isset($data['voice_enabled']) ? ($data['voice_enabled'] ? 'TRUE' : 'FALSE') : 'TRUE';
        $voice_volume = floatval($data['voice_volume'] ?? 1.00);
        $voice_rate = floatval($data['voice_rate'] ?? 1.00);
        $voice_pitch = floatval($data['voice_pitch'] ?? 1.00);
        $voice_language = sanitize_input($data['voice_language'] ?? 'en-US');
        $notify_stock_low = isset($data['notify_stock_low']) ? ($data['notify_stock_low'] ? 'TRUE' : 'FALSE') : 'TRUE';
        $notify_stock_out = isset($data['notify_stock_out']) ? ($data['notify_stock_out'] ? 'TRUE' : 'FALSE') : 'TRUE';
        $notify_stock_restocked = isset($data['notify_stock_restocked']) ? ($data['notify_stock_restocked'] ? 'TRUE' : 'FALSE') : 'TRUE';
        $notify_po_created = isset($data['notify_po_created']) ? ($data['notify_po_created'] ? 'TRUE' : 'FALSE') : 'TRUE';
        $notify_po_received = isset($data['notify_po_received']) ? ($data['notify_po_received'] ? 'TRUE' : 'FALSE') : 'TRUE';
        $notify_warehouse_alert = isset($data['notify_warehouse_alert']) ? ($data['notify_warehouse_alert'] ? 'TRUE' : 'FALSE') : 'TRUE';
        $auto_announce = isset($data['auto_announce']) ? ($data['auto_announce'] ? 'TRUE' : 'FALSE') : 'TRUE';

        $conn->query("INSERT IGNORE INTO notification_settings (user_id) VALUES ($user_id)");
        
        $sql = "UPDATE notification_settings SET voice_enabled = $voice_enabled, voice_volume = $voice_volume, 
                voice_rate = $voice_rate, voice_pitch = $voice_pitch, voice_language = '$voice_language',
                notify_stock_low = $notify_stock_low, notify_stock_out = $notify_stock_out, 
                notify_stock_restocked = $notify_stock_restocked, notify_po_created = $notify_po_created,
                notify_po_received = $notify_po_received, notify_warehouse_alert = $notify_warehouse_alert,
                auto_announce = $auto_announce WHERE user_id = $user_id";
        
        if ($conn->query($sql)) {
            send_json_response(true, 'Settings updated successfully');
        } else {
            send_json_response(false, 'Error updating settings: ' . $conn->error);
        }
    }
}

// Helper function to create notification
function create_notification($type, $title, $message, $inventory_id = 0, $warehouse_id = 0, $po_id = 0, $priority = 'medium', $announcement_text = '') {
    global $conn;
    if (empty($announcement_text)) {
        $announcement_text = $message;
    }
    
    $sql = "INSERT INTO notifications (notification_type, title, message, related_inventory_id, 
            related_warehouse_id, related_po_id, priority, announcement_text) 
            VALUES ('$type', '$title', '$message', $inventory_id, $warehouse_id, $po_id, '$priority', '$announcement_text')";
    $conn->query($sql);
}

function normalize_purchase_order_items($items) {
    if (!is_array($items)) {
        return [];
    }

    $normalized_items = [];
    foreach ($items as $item) {
        if (!is_array($item)) {
            continue;
        }

        $product_name = sanitize_input($item['product_name'] ?? '');
        $quantity = intval($item['quantity'] ?? 0);
        $unit_price = floatval($item['unit_price'] ?? 0);
        $inventory_id = intval($item['inventory_id'] ?? 0);

        if ($product_name === '' || $quantity <= 0 || $unit_price < 0) {
            continue;
        }

        $normalized_items[] = [
            'inventory_id' => $inventory_id,
            'product_name' => $product_name,
            'quantity' => $quantity,
            'unit_price' => $unit_price
        ];
    }

    return $normalized_items;
}

function calculate_purchase_order_total($items) {
    $total = 0;
    foreach ($items as $item) {
        $total += intval($item['quantity']) * floatval($item['unit_price']);
    }
    return $total;
}

function replace_purchase_order_items($po_id, $items) {
    global $conn;

    $po_id = intval($po_id);
    $conn->query("DELETE FROM purchase_order_items WHERE po_id = $po_id");

    foreach ($items as $item) {
        $inventory_id = intval($item['inventory_id'] ?? 0);
        $product_name = sanitize_input($item['product_name'] ?? '');
        $quantity = intval($item['quantity'] ?? 0);
        $unit_price = floatval($item['unit_price'] ?? 0);
        $total_price = $quantity * $unit_price;
        $inventory_sql = $inventory_id > 0 ? $inventory_id : 'NULL';

        $item_sql = "INSERT INTO purchase_order_items (po_id, inventory_id, product_name, quantity, 
                    unit_price, total_price) 
                    VALUES ($po_id, $inventory_sql, '$product_name', $quantity, $unit_price, $total_price)";
        $conn->query($item_sql);
    }
}

send_json_response(false, 'Invalid action or method');
?>
