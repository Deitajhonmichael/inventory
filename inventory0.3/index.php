<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Supply Chain & Inventory Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root {
            --primary-color: #2563eb;
            --secondary-color: #64748b;
            --success-color: #10b981;
            --warning-color: #f59e0b;
            --danger-color: #ef4444;
            --dark-color: #1e293b;
            --light-bg: #f8fafc;
        }
        
        body {
            background-color: var(--light-bg);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .sidebar {
            background: linear-gradient(180deg, var(--dark-color) 0%, #334155 100%);
            min-height: 100vh;
            color: white;
            position: fixed;
            left: 0;
            top: 0;
            width: 280px;
            z-index: 1000;
            overflow-y: auto;
        }
        
        .sidebar-header {
            padding: 20px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        
        .sidebar-header h4 {
            margin: 0;
            font-size: 1.2rem;
            font-weight: 600;
        }
        
        .sidebar-menu {
            padding: 20px 0;
        }
        
        .sidebar-menu a {
            display: flex;
            align-items: center;
            padding: 12px 20px;
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            transition: all 0.3s;
            border-left: 3px solid transparent;
        }
        
        .sidebar-menu a:hover,
        .sidebar-menu a.active {
            background: rgba(255,255,255,0.1);
            color: white;
            border-left-color: var(--primary-color);
        }
        
        .sidebar-menu a i {
            margin-right: 12px;
            font-size: 1.1rem;
        }
        
        .main-content {
            margin-left: 280px;
            padding: 30px;
        }
        
        .stat-card {
            background: white;
            border-radius: 12px;
            padding: 24px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
            transition: transform 0.3s, box-shadow 0.3s;
            height: 100%;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 16px rgba(0,0,0,0.1);
        }
        
        .stat-card .icon {
            width: 50px;
            height: 50px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-bottom: 15px;
        }
        
        .stat-card .icon.blue { background: #dbeafe; color: var(--primary-color); }
        .stat-card .icon.green { background: #d1fae5; color: var(--success-color); }
        .stat-card .icon.yellow { background: #fef3c7; color: var(--warning-color); }
        .stat-card .icon.red { background: #fee2e2; color: var(--danger-color); }
        .stat-card .icon.purple { background: #ede9fe; color: #8b5cf6; }
        .stat-card .icon.cyan { background: #cffafe; color: #06b6d4; }
        
        .stat-card h3 {
            font-size: 2rem;
            font-weight: 700;
            margin: 0;
            color: var(--dark-color);
        }
        
        .stat-card p {
            margin: 5px 0 0;
            color: var(--secondary-color);
            font-size: 0.9rem;
        }
        
        .chart-card {
            background: white;
            border-radius: 12px;
            padding: 24px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
            margin-bottom: 24px;
        }
        
        .chart-card h5 {
            font-weight: 600;
            color: var(--dark-color);
            margin-bottom: 20px;
        }
        
        .content-card {
            background: white;
            border-radius: 12px;
            padding: 24px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
            margin-bottom: 24px;
        }
        
        .content-card h5 {
            font-weight: 600;
            color: var(--dark-color);
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .table {
            margin-bottom: 0;
        }
        
        .table th {
            font-weight: 600;
            color: var(--secondary-color);
            border-bottom: 2px solid #e2e8f0;
            padding: 12px;
        }
        
        .table td {
            padding: 12px;
            vertical-align: middle;
        }
        
        .badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
        }
        
        .badge-success { background: #d1fae5; color: #065f46; }
        .badge-warning { background: #fef3c7; color: #92400e; }
        .badge-danger { background: #fee2e2; color: #991b1b; }
        .badge-info { background: #dbeafe; color: #1e40af; }
        .badge-primary { background: #e0e7ff; color: #3730a3; }
        
        .btn {
            padding: 8px 16px;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.3s;
        }
        
        .btn-primary {
            background: var(--primary-color);
            border: none;
        }
        
        .btn-primary:hover {
            background: #1d4ed8;
        }
        
        .btn-sm {
            padding: 5px 10px;
            font-size: 0.85rem;
        }
        
        .page-header {
            margin-bottom: 30px;
        }
        
        .page-header h2 {
            font-weight: 700;
            color: var(--dark-color);
            margin: 0;
        }
        
        .page-header p {
            color: var(--secondary-color);
            margin: 5px 0 0;
        }
        
        .modal-header {
            background: var(--dark-color);
            color: white;
        }
        
        .modal-header .btn-close {
            filter: brightness(0) invert(1);
        }
        
        .form-label {
            font-weight: 500;
            color: var(--dark-color);
        }
        
        .form-control, .form-select {
            border-radius: 8px;
            border: 1px solid #e2e8f0;
            padding: 10px 14px;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }
        
        .loading {
            display: none;
            text-align: center;
            padding: 40px;
        }
        
        .loading-spinner {
            width: 40px;
            height: 40px;
            border: 4px solid #e2e8f0;
            border-top-color: var(--primary-color);
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin: 0 auto;
        }
        
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
        
        .section {
            display: none;
        }
        
        .section.active {
            display: block;
        }
        
        .notification-bell {
            position: relative;
            cursor: pointer;
            padding: 8px;
            border-radius: 50%;
            transition: background 0.3s;
        }
        
        .notification-bell:hover {
            background: rgba(255,255,255,0.1);
        }
        
        .notification-badge {
            position: absolute;
            top: 0;
            right: 0;
            background: var(--danger-color);
            color: white;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            font-size: 0.7rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
        }
        
        .notification-panel {
            position: fixed;
            top: 0;
            right: -400px;
            width: 400px;
            height: 100vh;
            background: white;
            box-shadow: -4px 0 16px rgba(0,0,0,0.1);
            z-index: 2000;
            transition: right 0.3s;
            overflow-y: auto;
        }
        
        .notification-panel.open {
            right: 0;
        }
        
        .notification-panel-header {
            padding: 20px;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: var(--dark-color);
            color: white;
        }
        
        .notification-item {
            padding: 16px 20px;
            border-bottom: 1px solid #e2e8f0;
            cursor: pointer;
            transition: background 0.3s;
        }
        
        .notification-item:hover {
            background: #f8fafc;
        }
        
        .notification-item.unread {
            background: #eff6ff;
            border-left: 4px solid var(--primary-color);
        }
        
        .notification-item.critical {
            border-left-color: var(--danger-color);
        }
        
        .notification-item.high {
            border-left-color: var(--warning-color);
        }
        
        .notification-title {
            font-weight: 600;
            color: var(--dark-color);
            margin-bottom: 4px;
        }
        
        .notification-message {
            color: var(--secondary-color);
            font-size: 0.9rem;
            margin-bottom: 8px;
        }
        
        .notification-time {
            color: #94a3b8;
            font-size: 0.8rem;
        }
        
        .notification-actions {
            display: flex;
            gap: 8px;
            margin-top: 8px;
        }
        
        .voice-indicator {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 8px 16px;
            background: rgba(255,255,255,0.1);
            border-radius: 20px;
            font-size: 0.85rem;
        }
        
        .voice-indicator.speaking {
            background: var(--success-color);
            animation: pulse 1.5s infinite;
        }
        
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
        }
        
        .voice-wave {
            display: flex;
            gap: 2px;
            align-items: center;
        }
        
        .voice-wave span {
            width: 3px;
            height: 10px;
            background: white;
            border-radius: 2px;
            animation: wave 0.5s infinite;
        }
        
        .voice-wave span:nth-child(2) { animation-delay: 0.1s; }
        .voice-wave span:nth-child(3) { animation-delay: 0.2s; }
        
        @keyframes wave {
            0%, 100% { height: 10px; }
            50% { height: 20px; }
        }
        
        .warehouse-usage-bar {
            height: 8px;
            background: #e2e8f0;
            border-radius: 4px;
            overflow: hidden;
            margin-top: 8px;
        }
        
        .warehouse-usage-fill {
            height: 100%;
            border-radius: 4px;
            transition: width 0.3s;
        }
        
        .warehouse-usage-fill.low { background: var(--success-color); }
        .warehouse-usage-fill.medium { background: var(--warning-color); }
        .warehouse-usage-fill.high { background: var(--danger-color); }
        
        @media (max-width: 992px) {
            .sidebar {
                width: 100%;
                position: relative;
                min-height: auto;
            }
            
            .main-content {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-header">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <h4><i class="bi bi-box-seam"></i> Inventory System</h4>
                <div style="display: flex; gap: 10px; align-items: center;">
                    <div class="voice-indicator" id="voiceIndicator">
                        <i class="bi bi-mic"></i>
                        <div class="voice-wave" id="voiceWave" style="display: none;">
                            <span></span><span></span><span></span>
                        </div>
                    </div>
                    <div class="notification-bell" id="notificationBell" onclick="toggleNotificationPanel()">
                        <i class="bi bi-bell"></i>
                        <span class="notification-badge" id="notificationBadge" style="display: none;">0</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="sidebar-menu">
            <a href="#" class="active" data-section="dashboard">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
            <a href="#" data-section="warehouses">
                <i class="bi bi-building"></i> Smart Warehouse
            </a>
            <a href="#" data-section="inventory">
                <i class="bi bi-boxes"></i> Inventory
            </a>
            <a href="#" data-section="suppliers">
                <i class="bi bi-people"></i> Suppliers
            </a>
            <a href="#" data-section="purchase-orders">
                <i class="bi bi-cart-check"></i> Purchase Orders
            </a>
            <a href="#" data-section="procurement">
                <i class="bi bi-clipboard-check"></i> Procurement
            </a>
            <a href="#" data-section="documents">
                <i class="bi bi-file-earmark"></i> Documents
            </a>
            <a href="#" data-section="logistics">
                <i class="bi bi-truck"></i> Logistics
            </a>
            <a href="#" data-section="voice-settings">
                <i class="bi bi-gear"></i> Voice Settings
            </a>
        </div>
    </div>

    <!-- Notification Panel -->
    <div class="notification-panel" id="notificationPanel">
        <div class="notification-panel-header">
            <h5 style="margin: 0;"><i class="bi bi-bell"></i> Notifications</h5>
            <div>
                <button class="btn btn-sm btn-light" onclick="markAllAsRead()">Mark All Read</button>
                <button class="btn btn-sm btn-light" onclick="toggleNotificationPanel()"><i class="bi bi-x"></i></button>
            </div>
        </div>
        <div id="notificationList">
            <div style="padding: 40px; text-align: center; color: #94a3b8;">
                <i class="bi bi-bell-slash" style="font-size: 2rem;"></i>
                <p style="margin-top: 10px;">No notifications</p>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Dashboard Section -->
        <div id="dashboard" class="section active">
            <div class="page-header">
                <h2>Dashboard</h2>
                <p>Overview of your supply chain and inventory</p>
            </div>
            
            <div class="row g-4 mb-4">
                <div class="col-md-3">
                    <div class="stat-card">
                        <div class="icon blue">
                            <i class="bi bi-currency-dollar"></i>
                        </div>
                        <h3 id="total-value">$0</h3>
                        <p>Total Inventory Value</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card">
                        <div class="icon green">
                            <i class="bi bi-box-seam"></i>
                        </div>
                        <h3 id="total-items">0</h3>
                        <p>Total Items</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card">
                        <div class="icon yellow">
                            <i class="bi bi-exclamation-triangle"></i>
                        </div>
                        <h3 id="low-stock">0</h3>
                        <p>Low Stock Items</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card">
                        <div class="icon red">
                            <i class="bi bi-x-circle"></i>
                        </div>
                        <h3 id="out-of-stock">0</h3>
                        <p>Out of Stock</p>
                    </div>
                </div>
            </div>
            
            <div class="row g-4 mb-4">
                <div class="col-md-3">
                    <div class="stat-card">
                        <div class="icon purple">
                            <i class="bi bi-building"></i>
                        </div>
                        <h3 id="total-warehouses">0</h3>
                        <p>Warehouses</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card">
                        <div class="icon cyan">
                            <i class="bi bi-people"></i>
                        </div>
                        <h3 id="total-suppliers">0</h3>
                        <p>Suppliers</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card">
                        <div class="icon blue">
                            <i class="bi bi-cart"></i>
                        </div>
                        <h3 id="active-po">0</h3>
                        <p>Active POs</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card">
                        <div class="icon yellow">
                            <i class="bi bi-truck"></i>
                        </div>
                        <h3 id="in-transit">0</h3>
                        <p>In Transit</p>
                    </div>
                </div>
            </div>
            
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="chart-card">
                        <h5>Inventory by Category</h5>
                        <canvas id="categoryChart"></canvas>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="chart-card">
                        <h5>Warehouse Usage</h5>
                        <canvas id="warehouseChart"></canvas>
                    </div>
                </div>
            </div>
            
            <div class="row g-4 mt-4">
                <div class="col-md-6">
                    <div class="chart-card">
                        <h5>Purchase Order Status</h5>
                        <canvas id="poStatusChart"></canvas>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="content-card">
                        <h5>Recent Stock Movements</h5>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Product</th>
                                        <th>Type</th>
                                        <th>Qty</th>
                                        <th>Date</th>
                                    </tr>
                                </thead>
                                <tbody id="recent-movements">
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Warehouses Section -->
        <div id="warehouses" class="section">
            <div class="page-header">
                <h2>Smart Warehouse Management</h2>
                <p>Manage your warehouse locations and capacity</p>
            </div>
            
            <div class="content-card">
                <h5>
                    Warehouses
                    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#warehouseModal">
                        <i class="bi bi-plus"></i> Add Warehouse
                    </button>
                </h5>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Location</th>
                                <th>Capacity</th>
                                <th>Usage</th>
                                <th>Manager</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="warehouses-table">
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Inventory Section -->
        <div id="inventory" class="section">
            <div class="page-header">
                <h2>Inventory Management</h2>
                <p>Track and manage your inventory items</p>
            </div>
            
            <div class="content-card">
                <h5>
                    Inventory Items
                    <button class="btn btn-primary btn-sm" type="button" onclick="openCreateInventoryModal()">
                        <i class="bi bi-plus"></i> Add Item
                    </button>
                </h5>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>SKU</th>
                                <th>Product</th>
                                <th>Category</th>
                                <th>Quantity</th>
                                <th>Unit Price</th>
                                <th>Warehouse</th>
                                <th>Supplier</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="inventory-table">
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Suppliers Section -->
        <div id="suppliers" class="section">
            <div class="page-header">
                <h2>Supplier & Vendor Management</h2>
                <p>Manage your suppliers and vendors</p>
            </div>
            
            <div class="content-card">
                <h5>
                    Suppliers
                    <button class="btn btn-primary btn-sm" type="button" onclick="openCreateSupplierModal()">
                        <i class="bi bi-plus"></i> Add Supplier
                    </button>
                </h5>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Company</th>
                                <th>Contact Person</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Location</th>
                                <th>Rating</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="suppliers-table">
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Purchase Orders Section -->
        <div id="purchase-orders" class="section">
            <div class="page-header">
                <h2>Purchase Order Management</h2>
                <p>Create and manage purchase orders</p>
            </div>
            
            <div class="content-card">
                <h5>
                    Purchase Orders
                    <button class="btn btn-primary btn-sm" type="button" onclick="openCreatePOModal()">
                        <i class="bi bi-plus"></i> Create PO
                    </button>
                </h5>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>PO Number</th>
                                <th>Supplier</th>
                                <th>Order Date</th>
                                <th>Expected Delivery</th>
                                <th>Total Amount</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="po-table">
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Procurement Section -->
        <div id="procurement" class="section">
            <div class="page-header">
                <h2>Procurement & Sourcing</h2>
                <p>Manage procurement requests and sourcing</p>
            </div>
            
            <div class="content-card">
                <h5>
                    Procurement Requests
                    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#procurementModal">
                        <i class="bi bi-plus"></i> New Request
                    </button>
                </h5>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Request #</th>
                                <th>Item</th>
                                <th>Quantity</th>
                                <th>Requested By</th>
                                <th>Urgency</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="procurement-table">
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Documents Section -->
        <div id="documents" class="section">
            <div class="page-header">
                <h2>Document Tracking</h2>
                <p>Track and manage documents</p>
            </div>
            
            <div class="content-card">
                <h5>
                    Documents
                    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#documentModal">
                        <i class="bi bi-plus"></i> Add Document
                    </button>
                </h5>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Document #</th>
                                <th>Type</th>
                                <th>Title</th>
                                <th>Related PO</th>
                                <th>Upload Date</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="documents-table">
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Logistics Section -->
        <div id="logistics" class="section">
            <div class="page-header">
                <h2>Logistics Records</h2>
                <p>Track shipments and logistics</p>
            </div>
            
            <div class="content-card">
                <h5>
                    Shipments
                    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#logisticsModal">
                        <i class="bi bi-plus"></i> Add Shipment
                    </button>
                </h5>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Shipment #</th>
                                <th>Carrier</th>
                                <th>Tracking #</th>
                                <th>Origin</th>
                                <th>Destination</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="logistics-table">
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Voice Settings Section -->
        <div id="voice-settings" class="section">
            <div class="page-header">
                <h2>AI Voice Settings</h2>
                <p>Configure voice announcement preferences</p>
            </div>
            
            <div class="content-card">
                <h5>Voice Settings</h5>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Enable Voice Announcements</label>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="voiceEnabled" checked>
                            <label class="form-check-label" for="voiceEnabled">Enable AI voice notifications</label>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Auto-Announce</label>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="autoAnnounce" checked>
                            <label class="form-check-label" for="autoAnnounce">Automatically announce new notifications</label>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Volume</label>
                        <input type="range" class="form-range" id="voiceVolume" min="0" max="1" step="0.1" value="1">
                        <small>Current: <span id="volumeValue">1.0</span></small>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Speech Rate</label>
                        <input type="range" class="form-range" id="voiceRate" min="0.5" max="2" step="0.1" value="1">
                        <small>Current: <span id="rateValue">1.0</span></small>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Pitch</label>
                        <input type="range" class="form-range" id="voicePitch" min="0.5" max="2" step="0.1" value="1">
                        <small>Current: <span id="pitchValue">1.0</span></small>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Language</label>
                        <select class="form-select" id="voiceLanguage">
                            <option value="en-US">English (US)</option>
                            <option value="en-GB">English (UK)</option>
                            <option value="en-AU">English (Australia)</option>
                            <option value="en-CA">English (Canada)</option>
                            <option value="en-IN">English (India)</option>
                        </select>
                    </div>
                </div>
                
                <hr>
                
                <h5>Notification Types</h5>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="notifyStockLow" checked>
                            <label class="form-check-label" for="notifyStockLow">Low Stock Alerts</label>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="notifyStockOut" checked>
                            <label class="form-check-label" for="notifyStockOut">Out of Stock Alerts</label>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="notifyStockRestocked" checked>
                            <label class="form-check-label" for="notifyStockRestocked">Stock Restocked</label>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="notifyPOCreated" checked>
                            <label class="form-check-label" for="notifyPOCreated">PO Created</label>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="notifyPOReceived" checked>
                            <label class="form-check-label" for="notifyPOReceived">PO Received</label>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="notifyWarehouseAlert" checked>
                            <label class="form-check-label" for="notifyWarehouseAlert">Warehouse Alerts</label>
                        </div>
                    </div>
                </div>
                
                <hr>
                
                <div class="d-flex gap-2">
                    <button class="btn btn-primary" onclick="saveVoiceSettings()">
                        <i class="bi bi-save"></i> Save Settings
                    </button>
                    <button class="btn btn-secondary" onclick="testVoice()">
                        <i class="bi bi-mic"></i> Test Voice
                    </button>
                    <button class="btn btn-danger" onclick="stopVoice()">
                        <i class="bi bi-stop-circle"></i> Stop Speaking
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Warehouse Modal -->
    <div class="modal fade" id="warehouseModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add/Edit Warehouse</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="warehouseForm">
                        <input type="hidden" id="warehouseId">
                        <div class="mb-3">
                            <label class="form-label">Name</label>
                            <input type="text" class="form-control" id="warehouseName" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Location</label>
                            <input type="text" class="form-control" id="warehouseLocation" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Capacity</label>
                            <input type="number" class="form-control" id="warehouseCapacity" min="1" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Manager Name</label>
                            <input type="text" class="form-control" id="warehouseManager">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Manager Contact</label>
                            <input type="text" class="form-control" id="warehouseContact">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Status</label>
                            <select class="form-select" id="warehouseStatus">
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                                <option value="maintenance">Maintenance</option>
                            </select>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" onclick="saveWarehouse()">Save</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Inventory Modal -->
    <div class="modal fade" id="inventoryModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add/Edit Inventory Item</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="inventoryForm">
                        <input type="hidden" id="inventoryId">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">SKU</label>
                                <input type="text" class="form-control" id="inventorySku" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Product Name</label>
                                <input type="text" class="form-control" id="inventoryProduct" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea class="form-control" id="inventoryDescription" rows="2"></textarea>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Category</label>
                                <input type="text" class="form-control" id="inventoryCategory">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Quantity</label>
                                <input type="number" class="form-control" id="inventoryQuantity" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Unit Price</label>
                                <input type="number" step="0.01" class="form-control" id="inventoryPrice" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Reorder Level</label>
                                <input type="number" class="form-control" id="inventoryReorder" value="10">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Warehouse</label>
                                <select class="form-select" id="inventoryWarehouse">
                                    <option value="">Select Warehouse</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Supplier</label>
                                <select class="form-select" id="inventorySupplier">
                                    <option value="">Select Supplier</option>
                                </select>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Location in Warehouse</label>
                            <input type="text" class="form-control" id="inventoryLocation">
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" onclick="saveInventory()">Save</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Supplier Modal -->
    <div class="modal fade" id="supplierModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add/Edit Supplier</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="supplierForm">
                        <input type="hidden" id="supplierId">
                        <div class="mb-3">
                            <label class="form-label">Company Name</label>
                            <input type="text" class="form-control" id="supplierCompany" required>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Contact Person</label>
                                <input type="text" class="form-control" id="supplierContact">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control" id="supplierEmail">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Phone</label>
                                <input type="text" class="form-control" id="supplierPhone">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Rating</label>
                                <input type="number" step="0.1" min="0" max="5" class="form-control" id="supplierRating" value="5.0">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Address</label>
                            <textarea class="form-control" id="supplierAddress" rows="2"></textarea>
                        </div>
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label">City</label>
                                <input type="text" class="form-control" id="supplierCity">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Country</label>
                                <input type="text" class="form-control" id="supplierCountry">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Status</label>
                                <select class="form-select" id="supplierStatus">
                                    <option value="active">Active</option>
                                    <option value="inactive">Inactive</option>
                                    <option value="blacklisted">Blacklisted</option>
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Tax ID</label>
                                <input type="text" class="form-control" id="supplierTaxId">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Payment Terms</label>
                                <input type="text" class="form-control" id="supplierPaymentTerms" placeholder="e.g. Net 30">
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" onclick="saveSupplier()">Save</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Purchase Order Modal -->
    <div class="modal fade" id="poModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Create Purchase Order</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="poForm">
                        <input type="hidden" id="poId">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Supplier</label>
                                <select class="form-select" id="poSupplier" required>
                                    <option value="">Select Supplier</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Order Date</label>
                                <input type="date" class="form-control" id="poOrderDate" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Expected Delivery</label>
                                <input type="date" class="form-control" id="poExpectedDelivery">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Status</label>
                                <select class="form-select" id="poStatus">
                                    <option value="draft">Draft</option>
                                    <option value="pending">Pending</option>
                                    <option value="approved">Approved</option>
                                    <option value="ordered">Ordered</option>
                                    <option value="received">Received</option>
                                    <option value="cancelled">Cancelled</option>
                                </select>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Notes</label>
                            <textarea class="form-control" id="poNotes" rows="2"></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Items</label>
                            <div id="poItems">
                                <div class="row mb-2 po-item">
                                    <div class="col-md-4">
                                        <input type="text" class="form-control po-item-name" placeholder="Product Name" required>
                                    </div>
                                    <div class="col-md-2">
                                        <input type="number" class="form-control po-item-qty" placeholder="Qty" required oninput="calculatePOTotal()">
                                    </div>
                                    <div class="col-md-3">
                                        <input type="number" step="0.01" class="form-control po-item-price" placeholder="Unit Price" required oninput="calculatePOTotal()">
                                    </div>
                                    <div class="col-md-2">
                                        <input type="number" step="0.01" class="form-control po-item-total" placeholder="Total" readonly>
                                    </div>
                                    <div class="col-md-1">
                                        <button type="button" class="btn btn-danger btn-sm" onclick="removePoItem(this)">×</button>
                                    </div>
                                </div>
                            </div>
                            <button type="button" class="btn btn-sm btn-secondary mt-2" onclick="addPoItem()">+ Add Item</button>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Total Amount</label>
                            <input type="number" step="0.01" class="form-control" id="poTotal" readonly>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" onclick="savePO()">Save</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Procurement Modal -->
    <div class="modal fade" id="procurementModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">New Procurement Request</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="procurementForm">
                        <input type="hidden" id="procurementId">
                        <div class="mb-3">
                            <label class="form-label">Requested By</label>
                            <input type="text" class="form-control" id="procurementRequestedBy" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Department</label>
                            <input type="text" class="form-control" id="procurementDepartment">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Item Name</label>
                            <input type="text" class="form-control" id="procurementItem" required>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Quantity</label>
                                <input type="number" class="form-control" id="procurementQuantity" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Estimated Cost</label>
                                <input type="number" step="0.01" class="form-control" id="procurementCost">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Urgency</label>
                                <select class="form-select" id="procurementUrgency">
                                    <option value="low">Low</option>
                                    <option value="medium">Medium</option>
                                    <option value="high">High</option>
                                    <option value="critical">Critical</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Status</label>
                                <select class="form-select" id="procurementStatus">
                                    <option value="pending">Pending</option>
                                    <option value="approved">Approved</option>
                                    <option value="rejected">Rejected</option>
                                    <option value="processed">Processed</option>
                                </select>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Justification</label>
                            <textarea class="form-control" id="procurementJustification" rows="3"></textarea>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" onclick="saveProcurement()">Save</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Document Modal -->
    <div class="modal fade" id="documentModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add/Edit Document</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="documentForm">
                        <input type="hidden" id="documentId">
                        <div class="mb-3">
                            <label class="form-label">Document Type</label>
                            <select class="form-select" id="documentType" required>
                                <option value="invoice">Invoice</option>
                                <option value="receipt">Receipt</option>
                                <option value="delivery_note">Delivery Note</option>
                                <option value="quotation">Quotation</option>
                                <option value="contract">Contract</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Title</label>
                            <input type="text" class="form-control" id="documentTitle" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea class="form-control" id="documentDescription" rows="2"></textarea>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Related PO</label>
                                <select class="form-select" id="documentPO">
                                    <option value="">Select PO</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Related Supplier</label>
                                <select class="form-select" id="documentSupplier">
                                    <option value="">Select Supplier</option>
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Upload Date</label>
                                <input type="date" class="form-control" id="documentUploadДата" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Expiry Date</label>
                                <input type="date" class="form-control" id="documentExpiry">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Status</label>
                            <select class="form-select" id="documentStatus">
                                <option value="active">Active</option>
                                <option value="expired">Expired</option>
                                <option value="archived">Archived</option>
                            </select>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" onclick="saveDocument()">Save</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Logistics Modal -->
    <div class="modal fade" id="logisticsModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add/Edit Shipment</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="logisticsForm">
                        <input type="hidden" id="logisticsId">
                        <div class="mb-3">
                            <label class="form-label">Related PO</label>
                            <select class="form-select" id="logisticsPO">
                                <option value="">Select PO</option>
                            </select>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Carrier</label>
                                <input type="text" class="form-control" id="logisticsCarrier">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Tracking Number</label>
                                <input type="text" class="form-control" id="logisticsTracking">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Origin</label>
                                <input type="text" class="form-control" id="logisticsOrigin">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Destination</label>
                                <input type="text" class="form-control" id="logisticsDestination">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Shipment Date</label>
                                <input type="date" class="form-control" id="logisticsShipmentDate">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Estimated Arrival</label>
                                <input type="date" class="form-control" id="logisticsEstimatedArrival">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Shipping Cost</label>
                                <input type="number" step="0.01" class="form-control" id="logisticsCost">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Status</label>
                                <select class="form-select" id="logisticsStatus">
                                    <option value="pending">Pending</option>
                                    <option value="in_transit">In Transit</option>
                                    <option value="delivered">Delivered</option>
                                    <option value="delayed">Delayed</option>
                                    <option value="cancelled">Cancelled</option>
                                </select>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Notes</label>
                            <textarea class="form-control" id="logisticsNotes" rows="2"></textarea>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" onclick="saveLogistics()">Save</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="ai-voice.js"></script>
    <script src="app.js"></script>
</body>
</html>
