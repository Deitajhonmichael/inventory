// API Base URL
const API_URL = 'api.php';

// Global variables
let categoryChart, warehouseChart, poStatusChart;

// Initialize application
document.addEventListener('DOMContentLoaded', function() {
    initNavigation();
    initCharts();
    loadDashboard();
    loadWarehouses();
    loadInventory();
    loadSuppliers();
    loadPurchaseOrders();
    loadProcurement();
    loadDocuments();
    loadLogistics();
    initNotifications();
    initVoiceSettings();
    
    // Set default dates
    document.getElementById('poOrderDate').valueAsDate = new Date();
    document.getElementById('documentUploadДата').valueAsDate = new Date();
    document.getElementById('logisticsShipmentDate').valueAsDate = new Date();
});

// Navigation
function initNavigation() {
    const navLinks = document.querySelectorAll('.sidebar-menu a');
    navLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const section = this.dataset.section;
            
            // Update active link
            navLinks.forEach(l => l.classList.remove('active'));
            this.classList.add('active');
            
            // Show section
            document.querySelectorAll('.section').forEach(s => s.classList.remove('active'));
            document.getElementById(section).classList.add('active');
            
            // Reload data for section
            switch(section) {
                case 'dashboard': loadDashboard(); break;
                case 'warehouses': loadWarehouses(); break;
                case 'inventory': loadInventory(); break;
                case 'suppliers': loadSuppliers(); break;
                case 'purchase-orders': loadPurchaseOrders(); break;
                case 'procurement': loadProcurement(); break;
                case 'documents': loadDocuments(); break;
                case 'logistics': loadLogistics(); break;
            }
        });
    });
}

// API Helper
async function apiCall(action, method = 'GET', data = null, id = null, query = '') {
    let url = `${API_URL}?action=${action}`;
    if (id) url += `&id=${id}`;
    if (query) url += `&${query}`;
    
    const options = {
        method: method,
        headers: {
            'Content-Type': 'application/json'
        }
    };
    
    if (data && method !== 'GET') {
        options.body = JSON.stringify(data);
    }
    
    try {
        const response = await fetch(url, options);
        const text = await response.text();
        try {
            return JSON.parse(text);
        } catch (parseError) {
            console.error('Invalid JSON response:', text);
            return { success: false, message: 'Server returned an invalid response' };
        }
    } catch (error) {
        console.error('API Error:', error);
        return { success: false, message: 'Network error' };
    }
}

// Dashboard
async function loadDashboard() {
    const result = await apiCall('dashboard');
    if (result.success) {
        const stats = result.data;
        const totalInventoryValue = Number(stats.total_inventory_value || 0);
        
        document.getElementById('total-value').textContent = '$' + totalInventoryValue.toLocaleString(undefined, {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
        document.getElementById('total-items').textContent = stats.total_items || 0;
        document.getElementById('low-stock').textContent = stats.low_stock_items || 0;
        document.getElementById('out-of-stock').textContent = stats.out_of_stock_items || 0;
        document.getElementById('total-warehouses').textContent = stats.total_warehouses || 0;
        document.getElementById('total-suppliers').textContent = stats.total_suppliers || 0;
        document.getElementById('active-po').textContent = stats.active_purchase_orders || 0;
        document.getElementById('in-transit').textContent = stats.in_transit_shipments || 0;
        
        // Update charts
        updateCharts(stats);
        
        // Recent movements
        const movementsTable = document.getElementById('recent-movements');
        movementsTable.innerHTML = '';
        if ((stats.recent_movements || []).length === 0) {
            movementsTable.innerHTML = '<tr><td colspan="4" class="text-center text-muted">No stock movements found</td></tr>';
        } else {
            (stats.recent_movements || []).forEach(movement => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>${movement.product_name || 'N/A'}</td>
                    <td><span class="badge ${movement.movement_type === 'in' ? 'badge-success' : 'badge-warning'}">${movement.movement_type}</span></td>
                    <td>${movement.quantity}</td>
                    <td>${new Date(movement.movement_date).toLocaleDateString()}</td>
                `;
                movementsTable.appendChild(row);
            });
        }
    }
}

// Charts
function initCharts() {
    const categoryCtx = document.getElementById('categoryChart').getContext('2d');
    categoryChart = new Chart(categoryCtx, {
        type: 'doughnut',
        data: {
            labels: [],
            datasets: [{
                data: [],
                backgroundColor: ['#2563eb', '#10b981', '#f59e0b', '#ef4444', '#8b5cf6', '#06b6d4']
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });
    
    const warehouseCtx = document.getElementById('warehouseChart').getContext('2d');
    warehouseChart = new Chart(warehouseCtx, {
        type: 'bar',
        data: {
            labels: [],
            datasets: [{
                label: 'Usage %',
                data: [],
                backgroundColor: '#2563eb'
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    max: 100
                }
            }
        }
    });
    
    const poStatusCtx = document.getElementById('poStatusChart').getContext('2d');
    poStatusChart = new Chart(poStatusCtx, {
        type: 'pie',
        data: {
            labels: [],
            datasets: [{
                data: [],
                backgroundColor: ['#10b981', '#f59e0b', '#2563eb', '#ef4444', '#64748b']
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });
}

function updateCharts(stats) {
    if (!categoryChart || !warehouseChart || !poStatusChart) {
        return;
    }

    // Category chart
    if (stats.inventory_by_category) {
        categoryChart.data.labels = stats.inventory_by_category.map(c => c.category || 'Uncategorized');
        categoryChart.data.datasets[0].data = stats.inventory_by_category.map(c => Number(c.total_quantity || 0));
        categoryChart.update();
    }
    
    // Warehouse chart
    if (stats.warehouse_usage) {
        warehouseChart.data.labels = stats.warehouse_usage.map(w => w.name);
        warehouseChart.data.datasets[0].data = stats.warehouse_usage.map(w => Number(w.usage_percentage || 0));
        warehouseChart.update();
    }
    
    // PO Status chart
    if (stats.po_status_breakdown) {
        poStatusChart.data.labels = stats.po_status_breakdown.map(s => s.status);
        poStatusChart.data.datasets[0].data = stats.po_status_breakdown.map(s => Number(s.count || 0));
        poStatusChart.update();
    }
}

// Warehouses
async function loadWarehouses() {
    const result = await apiCall('warehouses');
    if (result.success) {
        const table = document.getElementById('warehouses-table');
        table.innerHTML = '';
        result.data.forEach(warehouse => {
            const usagePercent = warehouse.usage_percentage || 0;
            let usageClass = 'low';
            if (usagePercent > 70) usageClass = 'high';
            else if (usagePercent > 40) usageClass = 'medium';
            
            const row = document.createElement('tr');
            row.innerHTML = `
                <td>${warehouse.name}</td>
                <td>${warehouse.location}</td>
                <td>${warehouse.capacity.toLocaleString()}</td>
                <td>
                    <div class="warehouse-usage-bar">
                        <div class="warehouse-usage-fill ${usageClass}" style="width: ${usagePercent}%"></div>
                    </div>
                    <small>${usagePercent.toFixed(1)}%</small>
                </td>
                <td>${warehouse.manager_name || 'N/A'}</td>
                <td><span class="badge badge-${warehouse.status === 'active' ? 'success' : 'warning'}">${warehouse.status}</span></td>
                <td>
                    <button class="btn btn-sm btn-primary" onclick="editWarehouse(${warehouse.id})"><i class="bi bi-pencil"></i></button>
                    <button class="btn btn-sm btn-danger" onclick="deleteWarehouse(${warehouse.id})"><i class="bi bi-trash"></i></button>
                </td>
            `;
            table.appendChild(row);
        });
    }
}

function editWarehouse(id) {
    apiCall('warehouses').then(result => {
        if (result.success) {
            const warehouse = result.data.find(w => w.id === id);
            if (warehouse) {
                document.getElementById('warehouseId').value = warehouse.id;
                document.getElementById('warehouseName').value = warehouse.name;
                document.getElementById('warehouseLocation').value = warehouse.location;
                document.getElementById('warehouseCapacity').value = warehouse.capacity;
                document.getElementById('warehouseManager').value = warehouse.manager_name || '';
                document.getElementById('warehouseContact').value = warehouse.manager_contact || '';
                document.getElementById('warehouseStatus').value = warehouse.status;
                new bootstrap.Modal(document.getElementById('warehouseModal')).show();
            }
        }
    });
}

async function saveWarehouse() {
    const id = document.getElementById('warehouseId').value;
    const capacity = parseFloat(document.getElementById('warehouseCapacity').value);
    if (!capacity || capacity <= 0) {
        alert('Error: Capacity must be greater than zero');
        return;
    }
    const data = {
        id: id || null,
        name: document.getElementById('warehouseName').value,
        location: document.getElementById('warehouseLocation').value,
        capacity: capacity,
        manager_name: document.getElementById('warehouseManager').value,
        manager_contact: document.getElementById('warehouseContact').value,
        status: document.getElementById('warehouseStatus').value
    };
    
    const result = await apiCall('warehouses', id ? 'PUT' : 'POST', data);
    if (result.success) {
        bootstrap.Modal.getInstance(document.getElementById('warehouseModal')).hide();
        loadWarehouses();
        alert('Warehouse saved successfully!');
    } else {
        alert('Error: ' + result.message);
    }
}

async function deleteWarehouse(id) {
    if (confirm('Are you sure you want to delete this warehouse?')) {
        const result = await apiCall('warehouses', 'DELETE', null, id);
        if (result.success) {
            loadWarehouses();
            alert('Warehouse deleted successfully!');
        } else {
            alert('Error: ' + result.message);
        }
    }
}

// Inventory
async function loadInventory() {
    const result = await apiCall('inventory');
    if (result.success) {
        const table = document.getElementById('inventory-table');
        table.innerHTML = '';
        result.data.forEach(item => {
            let statusClass = 'success';
            if (item.status === 'low_stock') statusClass = 'warning';
            if (item.status === 'out_of_stock') statusClass = 'danger';
            const unitPrice = Number(item.unit_price || 0);
            
            const row = document.createElement('tr');
            row.innerHTML = `
                <td>${item.sku}</td>
                <td>${item.product_name}</td>
                <td>${item.category || 'N/A'}</td>
                <td>${item.quantity}</td>
                <td>$${unitPrice.toFixed(2)}</td>
                <td>${item.warehouse_name || 'N/A'}</td>
                <td>${item.supplier_name || 'N/A'}</td>
                <td><span class="badge badge-${statusClass}">${item.status.replace('_', ' ')}</span></td>
                <td>
                    <button class="btn btn-sm btn-primary" onclick="editInventory(${item.id})"><i class="bi bi-pencil"></i></button>
                    <button class="btn btn-sm btn-danger" onclick="deleteInventory(${item.id})"><i class="bi bi-trash"></i></button>
                </td>
            `;
            table.appendChild(row);
        });
        
        // Populate dropdowns
        populateWarehouseDropdown();
        populateSupplierDropdown();
    }
}

async function populateWarehouseDropdown() {
    const result = await apiCall('warehouses');
    if (result.success) {
        const select = document.getElementById('inventoryWarehouse');
        select.innerHTML = '<option value="">Select Warehouse</option>';
        result.data.forEach(w => {
            select.innerHTML += `<option value="${w.id}">${w.name}</option>`;
        });
    }
}

async function populateSupplierDropdown() {
    const result = await apiCall('suppliers');
    if (result.success) {
        const select = document.getElementById('inventorySupplier');
        select.innerHTML = '<option value="">Select Supplier</option>';
        result.data.forEach(s => {
            select.innerHTML += `<option value="${s.id}">${s.company_name}</option>`;
        });
    }
}

function resetInventoryForm() {
    document.getElementById('inventoryForm').reset();
    document.getElementById('inventoryId').value = '';
    document.getElementById('inventoryReorder').value = 10;
}

async function openCreateInventoryModal() {
    await Promise.all([populateWarehouseDropdown(), populateSupplierDropdown()]);
    resetInventoryForm();
    new bootstrap.Modal(document.getElementById('inventoryModal')).show();
}

async function editInventory(id) {
    await Promise.all([populateWarehouseDropdown(), populateSupplierDropdown()]);
    const result = await apiCall('inventory');
    if (result.success) {
        const item = result.data.find(i => i.id === id);
        if (item) {
            document.getElementById('inventoryId').value = item.id;
            document.getElementById('inventorySku').value = item.sku;
            document.getElementById('inventoryProduct').value = item.product_name;
            document.getElementById('inventoryDescription').value = item.description || '';
            document.getElementById('inventoryCategory').value = item.category || '';
            document.getElementById('inventoryQuantity').value = item.quantity;
            document.getElementById('inventoryPrice').value = item.unit_price;
            document.getElementById('inventoryReorder').value = item.reorder_level;
            document.getElementById('inventoryWarehouse').value = item.warehouse_id || '';
            document.getElementById('inventorySupplier').value = item.supplier_id || '';
            document.getElementById('inventoryLocation').value = item.location_in_warehouse || '';
            new bootstrap.Modal(document.getElementById('inventoryModal')).show();
        }
    }
}

async function saveInventory() {
    const id = document.getElementById('inventoryId').value;
    const data = {
        id: id || null,
        sku: document.getElementById('inventorySku').value,
        product_name: document.getElementById('inventoryProduct').value,
        description: document.getElementById('inventoryDescription').value,
        category: document.getElementById('inventoryCategory').value,
        quantity: document.getElementById('inventoryQuantity').value,
        unit_price: document.getElementById('inventoryPrice').value,
        reorder_level: document.getElementById('inventoryReorder').value,
        warehouse_id: document.getElementById('inventoryWarehouse').value,
        supplier_id: document.getElementById('inventorySupplier').value,
        location_in_warehouse: document.getElementById('inventoryLocation').value
    };
    
    const result = await apiCall('inventory', id ? 'PUT' : 'POST', data);
    if (result.success) {
        bootstrap.Modal.getInstance(document.getElementById('inventoryModal')).hide();
        resetInventoryForm();
        loadInventory();
        alert('Inventory item saved successfully!');
    } else {
        alert('Error: ' + result.message);
    }
}

async function deleteInventory(id) {
    if (confirm('Are you sure you want to delete this item?')) {
        const result = await apiCall('inventory', 'DELETE', null, id);
        if (result.success) {
            loadInventory();
            alert('Item deleted successfully!');
        } else {
            alert('Error: ' + result.message);
        }
    }
}

// Suppliers
async function loadSuppliers() {
    const result = await apiCall('suppliers');
    if (result.success) {
        const table = document.getElementById('suppliers-table');
        table.innerHTML = '';
        result.data.forEach(supplier => {
            let statusClass = 'success';
            if (supplier.status === 'inactive') statusClass = 'warning';
            if (supplier.status === 'blacklisted') statusClass = 'danger';
            const rating = Number(supplier.rating || 0);
            
            const row = document.createElement('tr');
            row.innerHTML = `
                <td>${supplier.company_name}</td>
                <td>${supplier.contact_person || 'N/A'}</td>
                <td>${supplier.email || 'N/A'}</td>
                <td>${supplier.phone || 'N/A'}</td>
                <td>${supplier.city ? supplier.city + ', ' + supplier.country : 'N/A'}</td>
                <td>${rating.toFixed(1)} ⭐</td>
                <td><span class="badge badge-${statusClass}">${supplier.status}</span></td>
                <td>
                    <button class="btn btn-sm btn-primary" onclick="editSupplier(${supplier.id})"><i class="bi bi-pencil"></i></button>
                    <button class="btn btn-sm btn-danger" onclick="deleteSupplier(${supplier.id})"><i class="bi bi-trash"></i></button>
                </td>
            `;
            table.appendChild(row);
        });
    }
}

function resetSupplierForm() {
    document.getElementById('supplierForm').reset();
    document.getElementById('supplierId').value = '';
    document.getElementById('supplierRating').value = '5.0';
    document.getElementById('supplierStatus').value = 'active';
}

function openCreateSupplierModal() {
    resetSupplierForm();
    new bootstrap.Modal(document.getElementById('supplierModal')).show();
}

async function editSupplier(id) {
    const result = await apiCall('suppliers');
    if (result.success) {
        const supplier = result.data.find(s => s.id === id);
        if (supplier) {
            document.getElementById('supplierId').value = supplier.id;
            document.getElementById('supplierCompany').value = supplier.company_name;
            document.getElementById('supplierContact').value = supplier.contact_person || '';
            document.getElementById('supplierEmail').value = supplier.email || '';
            document.getElementById('supplierPhone').value = supplier.phone || '';
            document.getElementById('supplierAddress').value = supplier.address || '';
            document.getElementById('supplierCity').value = supplier.city || '';
            document.getElementById('supplierCountry').value = supplier.country || '';
            document.getElementById('supplierTaxId').value = supplier.tax_id || '';
            document.getElementById('supplierPaymentTerms').value = supplier.payment_terms || '';
            document.getElementById('supplierRating').value = supplier.rating;
            document.getElementById('supplierStatus').value = supplier.status;
            new bootstrap.Modal(document.getElementById('supplierModal')).show();
        }
    }
}

async function saveSupplier() {
    const id = document.getElementById('supplierId').value;
    const data = {
        id: id || null,
        company_name: document.getElementById('supplierCompany').value,
        contact_person: document.getElementById('supplierContact').value,
        email: document.getElementById('supplierEmail').value,
        phone: document.getElementById('supplierPhone').value,
        address: document.getElementById('supplierAddress').value,
        city: document.getElementById('supplierCity').value,
        country: document.getElementById('supplierCountry').value,
        tax_id: document.getElementById('supplierTaxId').value,
        payment_terms: document.getElementById('supplierPaymentTerms').value,
        rating: document.getElementById('supplierRating').value,
        status: document.getElementById('supplierStatus').value
    };
    
    const result = await apiCall('suppliers', id ? 'PUT' : 'POST', data);
    if (result.success) {
        bootstrap.Modal.getInstance(document.getElementById('supplierModal')).hide();
        resetSupplierForm();
        loadSuppliers();
        alert('Supplier saved successfully!');
    } else {
        alert('Error: ' + result.message);
    }
}

async function deleteSupplier(id) {
    if (confirm('Are you sure you want to delete this supplier?')) {
        const result = await apiCall('suppliers', 'DELETE', null, id);
        if (result.success) {
            loadSuppliers();
            alert('Supplier deleted successfully!');
        } else {
            alert('Error: ' + result.message);
        }
    }
}

// Purchase Orders
async function loadPurchaseOrders() {
    const result = await apiCall('purchase_orders');
    if (result.success) {
        const table = document.getElementById('po-table');
        table.innerHTML = '';
        result.data.forEach(po => {
            let statusClass = 'info';
            if (po.status === 'approved') statusClass = 'success';
            if (po.status === 'cancelled') statusClass = 'danger';
            if (po.status === 'received') statusClass = 'primary';
            const totalAmount = Number(po.total_amount || 0);
            
            const row = document.createElement('tr');
            row.innerHTML = `
                <td>${po.po_number}</td>
                <td>${po.supplier_name || 'N/A'}</td>
                <td>${new Date(po.order_date).toLocaleDateString()}</td>
                <td>${po.expected_delivery ? new Date(po.expected_delivery).toLocaleDateString() : 'N/A'}</td>
                <td>$${totalAmount.toFixed(2)}</td>
                <td><span class="badge badge-${statusClass}">${po.status}</span></td>
                <td>
                    <button class="btn btn-sm btn-primary" onclick="editPO(${po.id})"><i class="bi bi-pencil"></i></button>
                    <button class="btn btn-sm btn-danger" onclick="deletePO(${po.id})"><i class="bi bi-trash"></i></button>
                </td>
            `;
            table.appendChild(row);
        });
        
        // Populate supplier dropdown
        populatePOSupplierDropdown();
    }
}

async function populatePOSupplierDropdown() {
    const result = await apiCall('suppliers');
    if (result.success) {
        const select = document.getElementById('poSupplier');
        select.innerHTML = '<option value="">Select Supplier</option>';
        result.data.forEach(s => {
            select.innerHTML += `<option value="${s.id}">${s.company_name}</option>`;
        });
    }
}

function createPoItemRow(item = {}) {
    const itemRow = document.createElement('div');
    itemRow.className = 'row mb-2 po-item';
    itemRow.dataset.inventoryId = item.inventory_id || '';
    itemRow.innerHTML = `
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
    `;
    itemRow.querySelector('.po-item-name').value = item.product_name || '';
    itemRow.querySelector('.po-item-qty').value = item.quantity || '';
    itemRow.querySelector('.po-item-price').value = item.unit_price || '';
    itemRow.querySelector('.po-item-total').value = item.total_price || '';
    return itemRow;
}

function renderPoItems(items = []) {
    const container = document.getElementById('poItems');
    container.innerHTML = '';
    const rows = items.length > 0 ? items : [{}];
    rows.forEach(item => {
        container.appendChild(createPoItemRow(item));
    });
    calculatePOTotal();
}

function addPoItem(item = {}) {
    document.getElementById('poItems').appendChild(createPoItemRow(item));
    calculatePOTotal();
}

function getPoItemData(itemRow) {
    const inventoryId = parseInt(itemRow.dataset.inventoryId || '0', 10);
    const productName = itemRow.querySelector('.po-item-name').value.trim();
    const quantity = parseInt(itemRow.querySelector('.po-item-qty').value, 10) || 0;
    const unitPrice = parseFloat(itemRow.querySelector('.po-item-price').value) || 0;

    return {
        inventory_id: inventoryId > 0 ? inventoryId : null,
        product_name: productName,
        quantity: quantity,
        unit_price: unitPrice
    };
}

function resetPOForm() {
    document.getElementById('poForm').reset();
    document.getElementById('poId').value = '';
    document.getElementById('poOrderDate').valueAsDate = new Date();
    document.getElementById('poTotal').value = '0.00';
    renderPoItems();
}

async function openCreatePOModal() {
    await populatePOSupplierDropdown();
    resetPOForm();
    new bootstrap.Modal(document.getElementById('poModal')).show();
}

function removePoItem(button) {
    button.closest('.po-item').remove();
    if (document.querySelectorAll('#poItems .po-item').length === 0) {
        addPoItem();
        return;
    }
    calculatePOTotal();
}

function calculatePOTotal() {
    let total = 0;
    document.querySelectorAll('#poItems .po-item').forEach(item => {
        const qty = parseFloat(item.querySelector('.po-item-qty').value) || 0;
        const price = parseFloat(item.querySelector('.po-item-price').value) || 0;
        const itemTotal = qty * price;
        item.querySelector('.po-item-total').value = itemTotal.toFixed(2);
        total += itemTotal;
    });
    document.getElementById('poTotal').value = total.toFixed(2);
}

async function editPO(id) {
    await populatePOSupplierDropdown();
    const result = await apiCall('purchase_orders');
    if (result.success) {
        const po = result.data.find(p => p.id === id);
        if (po) {
            document.getElementById('poId').value = po.id;
            document.getElementById('poSupplier').value = po.supplier_id;
            document.getElementById('poOrderDate').value = po.order_date;
            document.getElementById('poExpectedDelivery').value = po.expected_delivery || '';
            document.getElementById('poStatus').value = po.status;
            document.getElementById('poNotes').value = po.notes || '';
            renderPoItems(po.items || []);
            document.getElementById('poTotal').value = (parseFloat(po.total_amount) || 0).toFixed(2);
            new bootstrap.Modal(document.getElementById('poModal')).show();
        }
    }
}

async function savePO() {
    const id = document.getElementById('poId').value;
    const items = Array.from(document.querySelectorAll('#poItems .po-item'))
        .map(getPoItemData)
        .filter(item => item.product_name && item.quantity > 0 && item.unit_price >= 0);

    if (!document.getElementById('poSupplier').value) {
        alert('Please select a supplier.');
        return;
    }

    if (items.length === 0) {
        alert('Please add at least one valid purchase order item.');
        return;
    }

    calculatePOTotal();

    const data = {
        id: id || null,
        supplier_id: document.getElementById('poSupplier').value,
        order_date: document.getElementById('poOrderDate').value,
        expected_delivery: document.getElementById('poExpectedDelivery').value,
        status: document.getElementById('poStatus').value,
        notes: document.getElementById('poNotes').value,
        total_amount: parseFloat(document.getElementById('poTotal').value) || 0,
        items: items
    };

    const result = await apiCall('purchase_orders', id ? 'PUT' : 'POST', data);
    if (result.success) {
        bootstrap.Modal.getInstance(document.getElementById('poModal')).hide();
        resetPOForm();
        loadPurchaseOrders();
        alert('Purchase order saved successfully!');
    } else {
        alert('Error: ' + result.message);
    }
}

async function deletePO(id) {
    if (confirm('Are you sure you want to delete this purchase order?')) {
        const result = await apiCall('purchase_orders', 'DELETE', null, id);
        if (result.success) {
            loadPurchaseOrders();
            alert('Purchase order deleted successfully!');
        } else {
            alert('Error: ' + result.message);
        }
    }
}

// Procurement
async function loadProcurement() {
    const result = await apiCall('procurement');
    if (result.success) {
        const table = document.getElementById('procurement-table');
        table.innerHTML = '';
        result.data.forEach(req => {
            let urgencyClass = 'info';
            if (req.urgency === 'high') urgencyClass = 'warning';
            if (req.urgency === 'critical') urgencyClass = 'danger';
            
            let statusClass = 'info';
            if (req.status === 'approved') statusClass = 'success';
            if (req.status === 'rejected') statusClass = 'danger';
            
            const row = document.createElement('tr');
            row.innerHTML = `
                <td>${req.request_number}</td>
                <td>${req.item_name}</td>
                <td>${req.quantity}</td>
                <td>${req.requested_by}</td>
                <td><span class="badge badge-${urgencyClass}">${req.urgency}</span></td>
                <td><span class="badge badge-${statusClass}">${req.status}</span></td>
                <td>
                    <button class="btn btn-sm btn-primary" onclick="editProcurement(${req.id})"><i class="bi bi-pencil"></i></button>
                    <button class="btn btn-sm btn-danger" onclick="deleteProcurement(${req.id})"><i class="bi bi-trash"></i></button>
                </td>
            `;
            table.appendChild(row);
        });
    }
}

function editProcurement(id) {
    apiCall('procurement').then(result => {
        if (result.success) {
            const req = result.data.find(r => r.id === id);
            if (req) {
                document.getElementById('procurementId').value = req.id;
                document.getElementById('procurementRequestedBy').value = req.requested_by;
                document.getElementById('procurementDepartment').value = req.department || '';
                document.getElementById('procurementItem').value = req.item_name;
                document.getElementById('procurementQuantity').value = req.quantity;
                document.getElementById('procurementCost').value = req.estimated_cost || '';
                document.getElementById('procurementUrgency').value = req.urgency;
                document.getElementById('procurementStatus').value = req.status;
                document.getElementById('procurementJustification').value = req.justification || '';
                new bootstrap.Modal(document.getElementById('procurementModal')).show();
            }
        }
    });
}

async function saveProcurement() {
    const id = document.getElementById('procurementId').value;
    const data = {
        id: id || null,
        requested_by: document.getElementById('procurementRequestedBy').value,
        department: document.getElementById('procurementDepartment').value,
        item_name: document.getElementById('procurementItem').value,
        quantity: document.getElementById('procurementQuantity').value,
        estimated_cost: document.getElementById('procurementCost').value,
        urgency: document.getElementById('procurementUrgency').value,
        status: document.getElementById('procurementStatus').value,
        justification: document.getElementById('procurementJustification').value
    };
    
    const result = await apiCall('procurement', id ? 'PUT' : 'POST', data);
    if (result.success) {
        bootstrap.Modal.getInstance(document.getElementById('procurementModal')).hide();
        loadProcurement();
        alert('Procurement request saved successfully!');
    } else {
        alert('Error: ' + result.message);
    }
}

async function deleteProcurement(id) {
    if (confirm('Are you sure you want to delete this request?')) {
        const result = await apiCall('procurement', 'DELETE', null, id);
        if (result.success) {
            loadProcurement();
            alert('Request deleted successfully!');
        } else {
            alert('Error: ' + result.message);
        }
    }
}

// Documents
async function loadDocuments() {
    const result = await apiCall('documents');
    if (result.success) {
        const table = document.getElementById('documents-table');
        table.innerHTML = '';
        result.data.forEach(doc => {
            let statusClass = 'success';
            if (doc.status === 'expired') statusClass = 'danger';
            if (doc.status === 'archived') statusClass = 'info';
            
            const row = document.createElement('tr');
            row.innerHTML = `
                <td>${doc.document_number}</td>
                <td>${doc.document_type}</td>
                <td>${doc.title}</td>
                <td>${doc.po_number || 'N/A'}</td>
                <td>${new Date(doc.upload_date).toLocaleDateString()}</td>
                <td><span class="badge badge-${statusClass}">${doc.status}</span></td>
                <td>
                    <button class="btn btn-sm btn-primary" onclick="editDocument(${doc.id})"><i class="bi bi-pencil"></i></button>
                    <button class="btn btn-sm btn-danger" onclick="deleteDocument(${doc.id})"><i class="bi bi-trash"></i></button>
                </td>
            `;
            table.appendChild(row);
        });
        
        // Populate dropdowns
        populateDocumentDropdowns();
    }
}

function populateDocumentDropdowns() {
    apiCall('purchase_orders').then(result => {
        if (result.success) {
            const select = document.getElementById('documentPO');
            select.innerHTML = '<option value="">Select PO</option>';
            result.data.forEach(po => {
                select.innerHTML += `<option value="${po.id}">${po.po_number}</option>`;
            });
        }
    });
    
    apiCall('suppliers').then(result => {
        if (result.success) {
            const select = document.getElementById('documentSupplier');
            select.innerHTML = '<option value="">Select Supplier</option>';
            result.data.forEach(s => {
                select.innerHTML += `<option value="${s.id}">${s.company_name}</option>`;
            });
        }
    });
}

function editDocument(id) {
    apiCall('documents').then(result => {
        if (result.success) {
            const doc = result.data.find(d => d.id === id);
            if (doc) {
                document.getElementById('documentId').value = doc.id;
                document.getElementById('documentType').value = doc.document_type;
                document.getElementById('documentTitle').value = doc.title;
                document.getElementById('documentDescription').value = doc.description || '';
                document.getElementById('documentPO').value = doc.related_po_id || '';
                document.getElementById('documentSupplier').value = doc.related_supplier_id || '';
                document.getElementById('documentUploadДата').value = doc.upload_date;
                document.getElementById('documentExpiry').value = doc.expiry_date || '';
                document.getElementById('documentStatus').value = doc.status;
                new bootstrap.Modal(document.getElementById('documentModal')).show();
            }
        }
    });
}

async function saveDocument() {
    const id = document.getElementById('documentId').value;
    const data = {
        id: id || null,
        document_type: document.getElementById('documentType').value,
        title: document.getElementById('documentTitle').value,
        description: document.getElementById('documentDescription').value,
        related_po_id: document.getElementById('documentPO').value,
        related_supplier_id: document.getElementById('documentSupplier').value,
        upload_date: document.getElementById('documentUploadДата').value,
        expiry_date: document.getElementById('documentExpiry').value,
        status: document.getElementById('documentStatus').value
    };
    
    const result = await apiCall('documents', id ? 'PUT' : 'POST', data);
    if (result.success) {
        bootstrap.Modal.getInstance(document.getElementById('documentModal')).hide();
        loadDocuments();
        alert('Document saved successfully!');
    } else {
        alert('Error: ' + result.message);
    }
}

async function deleteDocument(id) {
    if (confirm('Are you sure you want to delete this document?')) {
        const result = await apiCall('documents', 'DELETE', null, id);
        if (result.success) {
            loadDocuments();
            alert('Document deleted successfully!');
        } else {
            alert('Error: ' + result.message);
        }
    }
}

// Logistics
async function loadLogistics() {
    const result = await apiCall('logistics');
    if (result.success) {
        const table = document.getElementById('logistics-table');
        table.innerHTML = '';
        result.data.forEach(log => {
            let statusClass = 'info';
            if (log.status === 'in_transit') statusClass = 'warning';
            if (log.status === 'delivered') statusClass = 'success';
            if (log.status === 'delayed') statusClass = 'danger';
            if (log.status === 'cancelled') statusClass = 'secondary';
            
            const row = document.createElement('tr');
            row.innerHTML = `
                <td>${log.shipment_number}</td>
                <td>${log.carrier || 'N/A'}</td>
                <td>${log.tracking_number || 'N/A'}</td>
                <td>${log.origin || 'N/A'}</td>
                <td>${log.destination || 'N/A'}</td>
                <td><span class="badge badge-${statusClass}">${log.status.replace('_', ' ')}</span></td>
                <td>
                    <button class="btn btn-sm btn-primary" onclick="editLogistics(${log.id})"><i class="bi bi-pencil"></i></button>
                    <button class="btn btn-sm btn-danger" onclick="deleteLogistics(${log.id})"><i class="bi bi-trash"></i></button>
                </td>
            `;
            table.appendChild(row);
        });
        
        // Populate PO dropdown
        populateLogisticsDropdown();
    }
}

function populateLogisticsDropdown() {
    apiCall('purchase_orders').then(result => {
        if (result.success) {
            const select = document.getElementById('logisticsPO');
            select.innerHTML = '<option value="">Select PO</option>';
            result.data.forEach(po => {
                select.innerHTML += `<option value="${po.id}">${po.po_number}</option>`;
            });
        }
    });
}

function editLogistics(id) {
    apiCall('logistics').then(result => {
        if (result.success) {
            const log = result.data.find(l => l.id === id);
            if (log) {
                document.getElementById('logisticsId').value = log.id;
                document.getElementById('logisticsPO').value = log.po_id || '';
                document.getElementById('logisticsCarrier').value = log.carrier || '';
                document.getElementById('logisticsTracking').value = log.tracking_number || '';
                document.getElementById('logisticsOrigin').value = log.origin || '';
                document.getElementById('logisticsDestination').value = log.destination || '';
                document.getElementById('logisticsShipmentDate').value = log.shipment_date || '';
                document.getElementById('logisticsEstimatedArrival').value = log.estimated_arrival || '';
                document.getElementById('logisticsCost').value = log.shipping_cost || '';
                document.getElementById('logisticsStatus').value = log.status;
                document.getElementById('logisticsNotes').value = log.notes || '';
                new bootstrap.Modal(document.getElementById('logisticsModal')).show();
            }
        }
    });
}

async function saveLogistics() {
    const id = document.getElementById('logisticsId').value;
    const data = {
        id: id || null,
        po_id: document.getElementById('logisticsPO').value,
        carrier: document.getElementById('logisticsCarrier').value,
        tracking_number: document.getElementById('logisticsTracking').value,
        origin: document.getElementById('logisticsOrigin').value,
        destination: document.getElementById('logisticsDestination').value,
        shipment_date: document.getElementById('logisticsShipmentDate').value,
        estimated_arrival: document.getElementById('logisticsEstimatedArrival').value,
        shipping_cost: document.getElementById('logisticsCost').value,
        status: document.getElementById('logisticsStatus').value,
        notes: document.getElementById('logisticsNotes').value
    };
    
    const result = await apiCall('logistics', id ? 'PUT' : 'POST', data);
    if (result.success) {
        bootstrap.Modal.getInstance(document.getElementById('logisticsModal')).hide();
        loadLogistics();
        alert('Shipment saved successfully!');
    } else {
        alert('Error: ' + result.message);
    }
}

async function deleteLogistics(id) {
    if (confirm('Are you sure you want to delete this shipment?')) {
        const result = await apiCall('logistics', 'DELETE', null, id);
        if (result.success) {
            loadLogistics();
            alert('Shipment deleted successfully!');
        } else {
            alert('Error: ' + result.message);
        }
    }
}

// Notifications System
let notificationInterval;

function initNotifications() {
    loadNotifications();
    // Check for new notifications every 30 seconds
    notificationInterval = setInterval(loadNotifications, 30000);
    
    // Update voice indicator when AI is speaking
    setInterval(updateVoiceIndicator, 100);
}

async function loadNotifications() {
    try {
        const result = await apiCall('notifications', 'GET', null, null, 'unread=true');
        if (result.success) {
            const unreadCount = result.data.length;
            const badge = document.getElementById('notificationBadge');
            if (unreadCount > 0) {
                badge.textContent = unreadCount > 99 ? '99+' : unreadCount;
                badge.style.display = 'flex';
            } else {
                badge.style.display = 'none';
            }
            
            // Load all notifications for panel
            const allResult = await apiCall('notifications');
            if (allResult.success) {
                renderNotifications(allResult.data);
            }
        }
    } catch (error) {
        console.error('Error loading notifications:', error);
    }
}

function renderNotifications(notifications) {
    const list = document.getElementById('notificationList');
    if (notifications.length === 0) {
        list.innerHTML = `
            <div style="padding: 40px; text-align: center; color: #94a3b8;">
                <i class="bi bi-bell-slash" style="font-size: 2rem;"></i>
                <p style="margin-top: 10px;">No notifications</p>
            </div>
        `;
        return;
    }
    
    list.innerHTML = '';
    notifications.forEach(notification => {
        const item = document.createElement('div');
        item.className = `notification-item ${!notification.is_read ? 'unread' : ''} ${notification.priority}`;
        
        const timeAgo = getTimeAgo(notification.created_at);
        
        item.innerHTML = `
            <div class="notification-title">${notification.title}</div>
            <div class="notification-message">${notification.message}</div>
            <div class="notification-time">${timeAgo}</div>
            <div class="notification-actions">
                ${!notification.is_read ? `<button class="btn btn-sm btn-primary" onclick="markAsRead(${notification.id})">Mark Read</button>` : ''}
                <button class="btn btn-sm btn-secondary" onclick="announceNotification(${notification.id})">
                    <i class="bi bi-megaphone"></i> Announce
                </button>
                <button class="btn btn-sm btn-danger" onclick="deleteNotification(${notification.id})">
                    <i class="bi bi-trash"></i>
                </button>
            </div>
        `;
        
        item.addEventListener('click', (e) => {
            if (!e.target.closest('button')) {
                markAsRead(notification.id);
            }
        });
        
        list.appendChild(item);
    });
}

function getTimeAgo(dateString) {
    const date = new Date(dateString);
    const now = new Date();
    const seconds = Math.floor((now - date) / 1000);
    
    if (seconds < 60) return 'Just now';
    if (seconds < 3600) return Math.floor(seconds / 60) + ' minutes ago';
    if (seconds < 86400) return Math.floor(seconds / 3600) + ' hours ago';
    if (seconds < 604800) return Math.floor(seconds / 86400) + ' days ago';
    return date.toLocaleDateString();
}

function toggleNotificationPanel() {
    const panel = document.getElementById('notificationPanel');
    panel.classList.toggle('open');
}

async function markAsRead(id) {
    const result = await apiCall('notifications', 'PUT', { id: id, is_read: true });
    if (result.success) {
        loadNotifications();
    }
}

async function markAllAsRead() {
    const result = await apiCall('notifications');
    if (result.success) {
        for (const notification of result.data) {
            if (!notification.is_read) {
                await apiCall('notifications', 'PUT', { id: notification.id, is_read: true });
            }
        }
        loadNotifications();
    }
}

async function deleteNotification(id) {
    if (confirm('Delete this notification?')) {
        const result = await apiCall('notifications', 'DELETE', null, id);
        if (result.success) {
            loadNotifications();
        }
    }
}

async function announceNotification(id) {
    const result = await apiCall('notifications');
    if (result.success) {
        const notification = result.data.find(n => n.id === id);
        if (notification && notification.announcement_text) {
            aiVoice.speak(notification.announcement_text, notification.priority);
        }
    }
}

function updateVoiceIndicator() {
    const indicator = document.getElementById('voiceIndicator');
    const wave = document.getElementById('voiceWave');
    
    if (aiVoice.getIsSpeaking()) {
        indicator.classList.add('speaking');
        wave.style.display = 'flex';
    } else {
        indicator.classList.remove('speaking');
        wave.style.display = 'none';
    }
}

// Voice Settings
async function initVoiceSettings() {
    try {
        const result = await apiCall('notification_settings');
        if (result.success && result.data) {
            const settings = result.data;
            document.getElementById('voiceEnabled').checked = settings.voice_enabled === 1 || settings.voice_enabled === true;
            document.getElementById('autoAnnounce').checked = settings.auto_announce === 1 || settings.auto_announce === true;
            document.getElementById('voiceVolume').value = settings.voice_volume || 1.0;
            document.getElementById('voiceRate').value = settings.voice_rate || 1.0;
            document.getElementById('voicePitch').value = settings.voice_pitch || 1.0;
            document.getElementById('voiceLanguage').value = settings.voice_language || 'en-US';
            document.getElementById('notifyStockLow').checked = settings.notify_stock_low === 1 || settings.notify_stock_low === true;
            document.getElementById('notifyStockOut').checked = settings.notify_stock_out === 1 || settings.notify_stock_out === true;
            document.getElementById('notifyStockRestocked').checked = settings.notify_stock_restocked === 1 || settings.notify_stock_restocked === true;
            document.getElementById('notifyPOCreated').checked = settings.notify_po_created === 1 || settings.notify_po_created === true;
            document.getElementById('notifyPOReceived').checked = settings.notify_po_received === 1 || settings.notify_po_received === true;
            document.getElementById('notifyWarehouseAlert').checked = settings.notify_warehouse_alert === 1 || settings.notify_warehouse_alert === true;
            
            updateRangeDisplays();
        }
    } catch (error) {
        console.error('Error loading voice settings:', error);
    }
    
    // Add event listeners for range inputs
    document.getElementById('voiceVolume').addEventListener('input', updateRangeDisplays);
    document.getElementById('voiceRate').addEventListener('input', updateRangeDisplays);
    document.getElementById('voicePitch').addEventListener('input', updateRangeDisplays);
}

function updateRangeDisplays() {
    document.getElementById('volumeValue').textContent = document.getElementById('voiceVolume').value;
    document.getElementById('rateValue').textContent = document.getElementById('voiceRate').value;
    document.getElementById('pitchValue').textContent = document.getElementById('voicePitch').value;
}

async function saveVoiceSettings() {
    const data = {
        user_id: 1,
        voice_enabled: document.getElementById('voiceEnabled').checked,
        auto_announce: document.getElementById('autoAnnounce').checked,
        voice_volume: document.getElementById('voiceVolume').value,
        voice_rate: document.getElementById('voiceRate').value,
        voice_pitch: document.getElementById('voicePitch').value,
        voice_language: document.getElementById('voiceLanguage').value,
        notify_stock_low: document.getElementById('notifyStockLow').checked,
        notify_stock_out: document.getElementById('notifyStockOut').checked,
        notify_stock_restocked: document.getElementById('notifyStockRestocked').checked,
        notify_po_created: document.getElementById('notifyPOCreated').checked,
        notify_po_received: document.getElementById('notifyPOReceived').checked,
        notify_warehouse_alert: document.getElementById('notifyWarehouseAlert').checked
    };
    
    const result = await apiCall('notification_settings', 'PUT', data);
    if (result.success) {
        aiVoice.updateSettings({
            enabled: data.voice_enabled,
            volume: parseFloat(data.voice_volume),
            rate: parseFloat(data.voice_rate),
            pitch: parseFloat(data.voice_pitch),
            language: data.voice_language,
            autoAnnounce: data.auto_announce
        });
        alert('Voice settings saved successfully!');
    } else {
        alert('Error saving settings: ' + result.message);
    }
}

function testVoice() {
    aiVoice.testVoice();
}

function stopVoice() {
    aiVoice.stop();
}
