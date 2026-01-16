<div class="inventory">
    <div class="dashboard-header">
        <h1>Inventory Management</h1>
        <p>Track and manage all computer components in stock</p>
    </div>

    <div class="row">
        <div class="col-3">
            <div class="card">
                <div class="card-header">
                    <div class="card-title">
                        <i class="fas fa-boxes"></i>
                        Total Items
                    </div>
                </div>
                <div class="text-center">
                    <h2 style="font-size: 2.5rem; color: var(--forest-green);">324</h2>
                    <p style="color: var(--text-light);">Components in stock</p>
                </div>
            </div>
        </div>
        
        <div class="col-3">
            <div class="card">
                <div class="card-header">
                    <div class="card-title">
                        <i class="fas fa-money-bill-wave"></i>
                        Total Value
                    </div>
                </div>
                <div class="text-center">
                    <h2 style="font-size: 2.5rem; color: var(--forest-green);">₱1.2M</h2>
                    <p style="color: var(--text-light);">Inventory value</p>
                </div>
            </div>
        </div>
        
        <div class="col-3">
            <div class="card">
                <div class="card-header">
                    <div class="card-title">
                        <i class="fas fa-exclamation-triangle"></i>
                        Low Stock
                    </div>
                </div>
                <div class="text-center">
                    <h2 style="font-size: 2.5rem; color: var(--warning);">12</h2>
                    <p style="color: var(--text-light);">Items need restocking</p>
                </div>
            </div>
        </div>
        
        <div class="col-3">
            <div class="card">
                <div class="card-header">
                    <div class="card-title">
                        <i class="fas fa-tags"></i>
                        Categories
                    </div>
                </div>
                <div class="text-center">
                    <h2 style="font-size: 2.5rem; color: var(--forest-green);">8</h2>
                    <p style="color: var(--text-light);">Component types</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Inventory Details -->
    <div class="card">
        <div class="card-header">
            <div class="card-title">
                <i class="fas fa-clipboard-list"></i>
                Inventory Details
            </div>
            <div class="export-buttons">
                <button class="btn btn-secondary" onclick="exportToCSV('inventoryTable', 'inventory.csv')">
                    <i class="fas fa-file-export"></i>
                    Export CSV
                </button>
                <button class="btn btn-primary">
                    <i class="fas fa-print"></i>
                    Print Report
                </button>
            </div>
        </div>

        <div class="search-filter">
            <div class="search-box">
                <i class="fas fa-search"></i>
                <input type="text" class="form-control" placeholder="Search inventory...">
            </div>
            <select class="form-control filter-select">
                <option>All Categories</option>
                <option>CPU</option>
                <option>RAM</option>
                <option>Mouse</option>
                <option>LED</option>
            </select>
            <select class="form-control filter-select">
                <option>Sort by: Stock Level</option>
                <option>Sort by: Name</option>
                <option>Sort by: Category</option>
                <option>Sort by: Value</option>
            </select>
        </div>

        <div class="table-container">
            <table class="table" id="inventoryTable">
                <thead>
                    <tr>
                        <th>SKU</th>
                        <th>Component</th>
                        <th>Category</th>
                        <th>Current Stock</th>
                        <th>Min Stock Level</th>
                        <th>Reorder Quantity</th>
                        <th>Unit Price</th>
                        <th>Total Value</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- CPU -->
                    <tr>
                        <td>CPU-I7-12700K</td>
                        <td>Intel Core i7-12700K</td>
                        <td><span class="badge badge-cpu">CPU</span></td>
                        <td>15</td>
                        <td>10</td>
                        <td>20</td>
                        <td>₱18,500</td>
                        <td>₱277,500</td>
                        <td><span class="badge badge-success">Optimal</span></td>
                    </tr>
                    
                    <!-- RAM -->
                    <tr>
                        <td>RAM-COR-16GB</td>
                        <td>Corsair Vengeance 16GB DDR4</td>
                        <td><span class="badge badge-ram">RAM</span></td>
                        <td>42</td>
                        <td>20</td>
                        <td>30</td>
                        <td>₱3,200</td>
                        <td>₱134,400</td>
                        <td><span class="badge badge-success">Optimal</span></td>
                    </tr>
                    
                    <!-- Mouse -->
                    <tr>
                        <td>MOU-LOG-MX3</td>
                        <td>Logitech MX Master 3</td>
                        <td><span class="badge badge-mouse">Mouse</span></td>
                        <td>25</td>
                        <td>30</td>
                        <td>50</td>
                        <td>₱2,800</td>
                        <td>₱70,000</td>
                        <td><span class="badge badge-warning">Reorder</span></td>
                    </tr>
                    
                    <!-- LED -->
                    <tr>
                        <td>LED-RGB-5M</td>
                        <td>RGB LED Strip 5M</td>
                        <td><span class="badge badge-led">LED</span></td>
                        <td>12</td>
                        <td>15</td>
                        <td>25</td>
                        <td>₱850</td>
                        <td>₱10,200</td>
                        <td><span class="badge badge-warning">Reorder</span></td>
                    </tr>
                    
                    <!-- Keyboard -->
                    <tr>
                        <td>KBD-MECH-RGB</td>
                        <td>Mechanical Keyboard RGB</td>
                        <td><span class="badge badge-keyboard">Keyboard</span></td>
                        <td>18</td>
                        <td>15</td>
                        <td>25</td>
                        <td>₱4,500</td>
                        <td>₱81,000</td>
                        <td><span class="badge badge-success">Optimal</span></td>
                    </tr>
                    
                    <!-- Monitor -->
                    <tr>
                        <td>MON-DELL-24</td>
                        <td>Dell 24" IPS Monitor</td>
                        <td><span class="badge badge-monitor">Monitor</span></td>
                        <td>8</td>
                        <td>10</td>
                        <td>15</td>
                        <td>₱12,000</td>
                        <td>₱96,000</td>
                        <td><span class="badge badge-danger">Critical</span></td>
                    </tr>
                    
                    <!-- Storage -->
                    <tr>
                        <td>SSD-SAM-1TB</td>
                        <td>Samsung 970 EVO 1TB</td>
                        <td><span class="badge badge-storage">Storage</span></td>
                        <td>35</td>
                        <td>20</td>
                        <td>30</td>
                        <td>₱5,800</td>
                        <td>₱203,000</td>
                        <td><span class="badge badge-success">Optimal</span></td>
                    </tr>
                    
                    <!-- Network -->
                    <tr>
                        <td>NET-TP-24P</td>
                        <td>TP-Link 24-Port Switch</td>
                        <td><span class="badge badge-network">Network</span></td>
                        <td>5</td>
                        <td>3</td>
                        <td>5</td>
                        <td>₱6,500</td>
                        <td>₱32,500</td>
                        <td><span class="badge badge-success">Optimal</span></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="pagination">
            <a href="#" class="page-link active">1</a>
            <a href="#" class="page-link">2</a>
            <a href="#" class="page-link">3</a>
            <a href="#" class="page-link">4</a>
            <a href="#" class="page-link">5</a>
        </div>
    </div>

    <!-- Low Stock Alerts -->
    <div class="card">
        <div class="card-header">
            <div class="card-title">
                <i class="fas fa-exclamation-circle"></i>
                Low Stock Alerts
            </div>
            <button class="btn btn-warning">
                <i class="fas fa-shopping-cart"></i>
                Order All
            </button>
        </div>
        
        <div class="alert alert-warning">
            <i class="fas fa-exclamation-triangle"></i>
            <div>
                <strong>Attention:</strong> 3 items are below minimum stock levels and need to be reordered.
            </div>
        </div>

        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th>Component</th>
                        <th>Current Stock</th>
                        <th>Min Required</th>
                        <th>Shortage</th>
                        <th>Reorder Quantity</th>
                        <th>Urgency</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>
                            <div class="d-flex align-center gap-1">
                                <i class="fas fa-mouse" style="color: var(--mouse-color);"></i>
                                <strong>Logitech MX Master 3</strong>
                            </div>
                        </td>
                        <td>25</td>
                        <td>30</td>
                        <td><span class="badge badge-warning">-5</span></td>
                        <td>50</td>
                        <td><span class="badge badge-warning">Medium</span></td>
                        <td>
                            <button class="btn btn-primary btn-sm">
                                <i class="fas fa-cart-plus"></i>
                                Order Now
                            </button>
                        </td>
                    </tr>
                    
                    <tr>
                        <td>
                            <div class="d-flex align-center gap-1">
                                <i class="fas fa-lightbulb" style="color: var(--led-color);"></i>
                                <strong>RGB LED Strip 5M</strong>
                            </div>
                        </td>
                        <td>12</td>
                        <td>15</td>
                        <td><span class="badge badge-warning">-3</span></td>
                        <td>25</td>
                        <td><span class="badge badge-warning">Medium</span></td>
                        <td>
                            <button class="btn btn-primary btn-sm">
                                <i class="fas fa-cart-plus"></i>
                                Order Now
                            </button>
                        </td>
                    </tr>
                    
                    <tr>
                        <td>
                            <div class="d-flex align-center gap-1">
                                <i class="fas fa-desktop" style="color: var(--monitor-color);"></i>
                                <strong>Dell 24" IPS Monitor</strong>
                            </div>
                        </td>
                        <td>8</td>
                        <td>10</td>
                        <td><span class="badge badge-danger">-2</span></td>
                        <td>15</td>
                        <td><span class="badge badge-danger">High</span></td>
                        <td>
                            <button class="btn btn-primary btn-sm">
                                <i class="fas fa-cart-plus"></i>
                                Order Now
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
function exportToCSV(tableId, filename) {
    const table = document.getElementById(tableId);
    if (!table) return;
    
    let csv = [];
    const rows = table.querySelectorAll('tr');
    
    rows.forEach(row => {
        const rowData = [];
        const cols = row.querySelectorAll('td, th');
        
        cols.forEach(col => {
            // Remove HTML tags and get text content
            let text = col.textContent.replace(/(\r\n|\n|\r)/gm, '').replace(/\s+/g, ' ');
            text = text.replace(/"/g, '""');
            rowData.push(`"${text}"`);
        });
        
        csv.push(rowData.join(','));
    });
    
    const csvString = csv.join('\n');
    const blob = new Blob([csvString], { type: 'text/csv' });
    const url = window.URL.createObjectURL(blob);
    const a = document.createElement('a');
    
    a.href = url;
    a.download = filename;
    document.body.appendChild(a);
    a.click();
    document.body.removeChild(a);
    window.URL.revokeObjectURL(url);
    
    // Show success notification
    alert('Inventory data exported successfully as CSV file!');
}
</script>