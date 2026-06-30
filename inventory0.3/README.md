# Supply Chain & Inventory Management System

A comprehensive supply chain and inventory management system built with PHP, MySQL, and modern web technologies.

## Features

### 1. Smart Warehouse System
- Multiple warehouse management
- Capacity tracking with visual usage indicators
- Warehouse status management (active, inactive, maintenance)
- Manager assignment and contact information

### 2. Inventory Management System
- Complete CRUD operations for inventory items
- SKU-based product tracking
- Automatic stock status (in_stock, low_stock, out_of_stock)
- Reorder level alerts
- Category-based organization
- Warehouse and supplier assignment
- Stock movement tracking

### 3. Procurement and Sourcing Management
- Procurement request creation
- Request approval workflow
- Urgency levels (low, medium, high, critical)
- Department-based requests
- Cost estimation
- Justification tracking

### 4. Supplier and Vendor Management
- Comprehensive supplier profiles
- Contact information management
- Supplier rating system
- Status management (active, inactive, blacklisted)
- Payment terms tracking

### 5. Purchase Order Management
- Purchase order creation with multiple items
- PO number auto-generation
- Supplier assignment
- Order tracking through status workflow
- Delivery date management
- Automatic inventory update on receipt

### 6. Document Tracking System
- Document type categorization (invoice, receipt, delivery note, quotation, contract)
- Document linking to POs and suppliers
- Upload date and expiry date tracking
- Status management (active, expired, archived)

### 7. Logistics Records System
- Shipment tracking
- Carrier and tracking number management
- Origin and destination tracking
- Shipment status workflow (pending, in_transit, delivered, delayed, cancelled)
- Shipping cost tracking

### 8. AI Voice Notification System
- **Text-to-Speech Announcements**: Real-time voice alerts for inventory changes
- **Automatic Stock Alerts**: AI announces when items go out of stock or reach low levels
- **Notification Center**: Centralized panel for all system notifications
- **Voice Settings Panel**: Customize voice parameters (volume, rate, pitch, language)
- **Priority-Based Announcements**: Critical alerts announced first
- **Notification Types**:
  - Low Stock Alerts
  - Out of Stock Alerts
  - Stock Restocked Notifications
  - Purchase Order Created/Received
  - Warehouse Alerts
- **Visual Voice Indicator**: Animated indicator when AI is speaking
- **Per-Notification Controls**: Manually announce any notification via button
- **Auto-Announce Toggle**: Enable/disable automatic voice announcements

### 9. Dashboard with Analytics
- Real-time statistics and KPIs
- Interactive charts using Chart.js:
  - Inventory by category (doughnut chart)
  - Warehouse usage (bar chart)
  - Purchase order status (pie chart)
- Recent stock movements
- Total inventory value calculation
- Low stock and out of stock alerts

## Technology Stack

- **Backend**: PHP 7.4+
- **Database**: MySQL 5.7+
- **Frontend**: HTML5, CSS3, JavaScript
- **UI Framework**: Bootstrap 5.3
- **Icons**: Bootstrap Icons
- **Charts**: Chart.js
- **API**: RESTful JSON API

## Installation Instructions

### Prerequisites
- XAMPP (or WAMP/MAMP) with PHP and MySQL
- Web browser (Chrome, Firefox, Edge, Safari)

### Step 1: Setup Database

1. Start Apache and MySQL from XAMPP Control Panel
2. Open phpMyAdmin: http://localhost/phpmyadmin
3. Create a new database named `inventory_system`
4. Import the database schema:
   - Click on the `inventory_system` database
   - Click "Import" tab
   - Choose the `database_schema.sql` file from the project directory
   - Click "Go"

Alternatively, you can run the SQL commands directly:
```bash
mysql -u root -p < database_schema.sql
```

### Step 2: Configure Application

1. Copy the project folder to your XAMPP htdocs directory:
   ```
   C:\xampp\htdocs\inventory0.3\
   ```

2. The configuration file `config.php` is already set up with default XAMPP settings:
   - Database Host: localhost
   - Database User: root
   - Database Password: (empty)
   - Database Name: inventory_system

If you need to modify these settings, edit `config.php`:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'inventory_system');
```

### Step 3: Set File Permissions

Ensure the `uploads` directory has write permissions for file uploads:
- Windows: Usually no additional permissions needed
- Linux/Mac: `chmod 755 uploads/`

### Step 4: Access the Application

Open your web browser and navigate to:
```
http://localhost/inventory0.3/
```

Or use the automated setup script:
```
http://localhost/inventory0.3/setup_database.php
```

## Using the AI Voice Notification System

### Enabling Voice Announcements

1. Click on the **Voice Settings** link in the sidebar
2. Toggle **Enable Voice Announcements** to ON
3. Toggle **Auto-Announce** to automatically announce new notifications
4. Adjust voice parameters:
   - **Volume**: Control speech volume (0.0 to 1.0)
   - **Speech Rate**: Control speaking speed (0.5 to 2.0)
   - **Pitch**: Control voice pitch (0.5 to 2.0)
   - **Language**: Select voice language (English US/UK/Australia/Canada/India)
5. Select which notification types to announce:
   - Low Stock Alerts
   - Out of Stock Alerts
   - Stock Restocked
   - PO Created
   - PO Received
   - Warehouse Alerts
6. Click **Save Settings**

### Notification Center

- Click the **bell icon** in the sidebar header to open the notification panel
- Unread notifications are highlighted in blue
- Critical notifications have a red left border
- High-priority notifications have a yellow left border
- Click any notification to mark it as read
- Use **Mark All Read** to clear all notifications
- Click the **Announce** button on any notification to hear it spoken
- Click the **trash** button to delete a notification

### Voice Indicator

- The **microphone icon** in the sidebar shows voice status
- When the AI is speaking, the icon animates with a wave effect
- The indicator turns green when announcements are active

### Automatic Stock Alerts

The system automatically creates and announces notifications when:
- **Stock goes out of stock**: "Attention: [Product Name] is now out of stock. Immediate restocking required."
- **Stock reaches low level**: "Warning: [Product Name] is running low. Only [quantity] units remaining."
- **Stock is restocked**: "Good news: [Product Name] has been restocked. Current quantity is [quantity] units."

### Testing Voice

1. Go to **Voice Settings**
2. Click **Test Voice** to hear a sample announcement
3. Click **Stop Speaking** to halt any current announcement

## Default Login

The system comes with a default admin user:
- **Username**: admin
- **Password**: admin123

⚠️ **Important**: Change the default password after first login for security.

## Usage Guide

### Dashboard
- View real-time statistics
- Monitor inventory value, item counts, and stock levels
- Analyze warehouse usage
- Track purchase order status
- View recent stock movements

### Managing Warehouses
1. Navigate to "Smart Warehouse" from the sidebar
2. Click "Add Warehouse" to create a new warehouse
3. Fill in warehouse details (name, location, capacity, manager)
4. Click "Save" to create
5. Edit or delete warehouses using the action buttons

### Managing Inventory
1. Navigate to "Inventory" from the sidebar
2. Click "Add Item" to add new inventory
3. Fill in product details (SKU, name, quantity, price, etc.)
4. Assign to warehouse and supplier
5. Set reorder level for automatic low-stock alerts
6. Click "Save" to add

### Managing Suppliers
1. Navigate to "Suppliers" from the sidebar
2. Click "Add Supplier" to register a new supplier
3. Fill in company and contact details
4. Set supplier rating and status
5. Click "Save" to register

### Creating Purchase Orders
1. Navigate to "Purchase Orders" from the sidebar
2. Click "Create PO"
3. Select supplier and set order dates
4. Add items (product name, quantity, unit price)
5. Total is calculated automatically
6. Click "Save" to create the PO
7. Update status as the order progresses

### Procurement Requests
1. Navigate to "Procurement" from the sidebar
2. Click "New Request"
3. Fill in request details (item, quantity, urgency)
4. Add justification and estimated cost
5. Submit for approval
6. Approve or reject requests based on needs

### Document Tracking
1. Navigate to "Documents" from the sidebar
2. Click "Add Document"
3. Select document type and enter details
4. Link to related PO or supplier if applicable
5. Set upload and expiry dates
6. Click "Save" to track

### Logistics Tracking
1. Navigate to "Logistics" from the sidebar
2. Click "Add Shipment"
3. Link to related purchase order
4. Enter carrier and tracking information
5. Set origin, destination, and dates
6. Update status as shipment progresses

## Database Schema

The system includes the following tables:

- **warehouses** - Warehouse information and capacity
- **inventory** - Product inventory with stock levels
- **suppliers** - Supplier and vendor details
- **purchase_orders** - Purchase order headers
- **purchase_order_items** - Purchase order line items
- **procurement_requests** - Procurement request tracking
- **documents** - Document tracking and metadata
- **logistics** - Shipment and logistics records
- **stock_movements** - Stock movement history
- **users** - System user accounts

## API Endpoints

The system provides RESTful API endpoints:

- `GET api.php?action=warehouses` - List all warehouses
- `POST api.php?action=warehouses` - Create warehouse
- `PUT api.php?action=warehouses` - Update warehouse
- `DELETE api.php?action=warehouses&id={id}` - Delete warehouse

- `GET api.php?action=inventory` - List all inventory
- `POST api.php?action=inventory` - Create inventory item
- `PUT api.php?action=inventory` - Update inventory item
- `DELETE api.php?action=inventory&id={id}` - Delete inventory item

- `GET api.php?action=suppliers` - List all suppliers
- `POST api.php?action=suppliers` - Create supplier
- `PUT api.php?action=suppliers` - Update supplier
- `DELETE api.php?action=suppliers&id={id}` - Delete supplier

- `GET api.php?action=purchase_orders` - List all POs
- `POST api.php?action=purchase_orders` - Create PO
- `PUT api.php?action=purchase_orders` - Update PO
- `DELETE api.php?action=purchase_orders&id={id}` - Delete PO

- `GET api.php?action=procurement` - List procurement requests
- `POST api.php?action=procurement` - Create request
- `PUT api.php?action=procurement` - Update request
- `DELETE api.php?action=procurement&id={id}` - Delete request

- `GET api.php?action=documents` - List documents
- `POST api.php?action=documents` - Create document
- `PUT api.php?action=documents` - Update document
- `DELETE api.php?action=documents&id={id}` - Delete document

- `GET api.php?action=logistics` - List logistics records
- `POST api.php?action=logistics` - Create shipment
- `PUT api.php?action=logistics` - Update shipment
- `DELETE api.php?action=logistics&id={id}` - Delete shipment

- `GET api.php?action=dashboard` - Get dashboard statistics

## Troubleshooting

### Database Connection Error
If you see "Connection failed", check:
1. MySQL is running in XAMPP
2. Database credentials in config.php are correct
3. Database `inventory_system` exists

### Charts Not Displaying
- Ensure you have internet connection (Chart.js loads from CDN)
- Check browser console for JavaScript errors

### API Errors
- Check PHP error logs in XAMPP
- Ensure all PHP files have correct permissions
- Verify JSON API responses in browser network tab

## Security Recommendations

1. Change default admin password immediately
2. Use HTTPS in production
3. Implement user authentication for API endpoints
4. Add CSRF protection for forms
5. Validate and sanitize all user inputs
6. Use prepared statements (already implemented)
7. Restrict file upload types and sizes
8. Implement role-based access control
9. Regular database backups
10. Keep PHP and MySQL updated

## Future Enhancements

- User authentication and authorization
- Barcode/QR code scanning
- Advanced reporting and analytics
- Email notifications for low stock
- Multi-currency support
- Mobile app version
- API rate limiting
- Audit logging
- Advanced search and filtering
- Export to PDF/Excel
- Integration with accounting software

## Support

For issues or questions:
1. Check the troubleshooting section
2. Review database schema in database_schema.sql
3. Check API responses in browser developer tools
4. Verify PHP error logs

## License

This project is provided as-is for educational and commercial use.

## Credits

Built with:
- Bootstrap 5.3
- Chart.js
- Bootstrap Icons
- PHP 7.4+
- MySQL 5.7+
