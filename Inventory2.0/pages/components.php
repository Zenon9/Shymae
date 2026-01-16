<div class="components">
    <div class="dashboard-header">
        <h1>Computer Components</h1>
        <p>Manage all computer hardware components in the lab</p>
    </div>


    <div class="row">
        <div class="col-3">
            <div class="stat-card cpu">
                <div class="stat-icon">
                    <i class="fas fa-microchip"></i>
                </div>
                <div class="stat-info">
                    <h3>45</h3>
                    <p>CPUs</p>
                </div>
            </div>
        </div>
        <div class="col-3">
            <div class="stat-card ram">
                <div class="stat-icon">
                    <i class="fas fa-memory"></i>
                </div>
                <div class="stat-info">
                    <h3>128</h3>
                    <p>RAM Modules</p>
                </div>
            </div>
        </div>
        <div class="col-3">
            <div class="stat-card mouse">
                <div class="stat-icon">
                    <i class="fas fa-mouse"></i>
                </div>
                <div class="stat-info">
                    <h3>62</h3>
                    <p>Mice</p>
                </div>
            </div>
        </div>
        <div class="col-3">
            <div class="stat-card led">
                <div class="stat-icon">
                    <i class="fas fa-lightbulb"></i>
                </div>
                <div class="stat-info">
                    <h3>24</h3>
                    <p>LED Lights</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Components List -->
    <div class="card">
        <div class="card-header">
            <div class="card-title">
                <i class="fas fa-list"></i>
                All Components
            </div>
            <button class="btn btn-primary">
                <i class="fas fa-plus"></i>
                Add Component
            </button>
        </div>

        <div class="search-filter">
            <div class="search-box">
                <i class="fas fa-search"></i>
                <input type="text" class="form-control" placeholder="Search components...">
            </div>
            <select class="form-control filter-select">
                <option>All Categories</option>
                <option>CPU</option>
                <option>RAM</option>
                <option>Mouse</option>
                <option>Keyboard</option>
                <option>Monitor</option>
                <option>LED</option>
                <option>Storage</option>
                <option>Network</option>
            </select>
            <select class="form-control filter-select">
                <option>All Status</option>
                <option>In Stock</option>
                <option>Low Stock</option>
                <option>Out of Stock</option>
            </select>
        </div>

        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th>Component ID</th>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Specifications</th>
                        <th>Stock</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- CPU Row -->
                    <tr>
                        <td>#CPU-001</td>
                        <td>
                            <div class="d-flex align-center gap-1">
                                <i class="fas fa-microchip" style="color: var(--cpu-color);"></i>
                                <strong>Intel Core i7-12700K</strong>
                            </div>
                        </td>
                        <td><span class="badge badge-cpu">CPU</span></td>
                        <td>
                            <div class="specs">
                                <small>12 Cores, 25MB Cache</small><br>
                                <small>3.6GHz Base Clock</small>
                            </div>
                        </td>
                        <td>15</td>
                        <td><span class="badge badge-success">In Stock</span></td>
                        <td class="table-actions">
                            <button class="btn btn-secondary btn-sm">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn btn-danger btn-sm">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                    
                    <!-- RAM Row -->
                    <tr>
                        <td>#RAM-001</td>
                        <td>
                            <div class="d-flex align-center gap-1">
                                <i class="fas fa-memory" style="color: var(--ram-color);"></i>
                                <strong>Corsair Vengeance 16GB</strong>
                            </div>
                        </td>
                        <td><span class="badge badge-ram">RAM</span></td>
                        <td>
                            <div class="specs">
                                <small>DDR4 3200MHz</small><br>
                                <small>CL16 Timing</small>
                            </div>
                        </td>
                        <td>42</td>
                        <td><span class="badge badge-success">In Stock</span></td>
                        <td class="table-actions">
                            <button class="btn btn-secondary btn-sm">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn btn-danger btn-sm">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                    
                    <!-- Mouse Row -->
                    <tr>
                        <td>#MOU-001</td>
                        <td>
                            <div class="d-flex align-center gap-1">
                                <i class="fas fa-mouse" style="color: var(--mouse-color);"></i>
                                <strong>Logitech MX Master 3</strong>
                            </div>
                        </td>
                        <td><span class="badge badge-mouse">Mouse</span></td>
                        <td>
                            <div class="specs">
                                <small>Wireless, 4000 DPI</small><br>
                                <small>Rechargeable</small>
                            </div>
                        </td>
                        <td>25</td>
                        <td><span class="badge badge-warning">Low Stock</span></td>
                        <td class="table-actions">
                            <button class="btn btn-secondary btn-sm">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn btn-danger btn-sm">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                    
                    <!-- LED Row -->
                    <tr>
                        <td>#LED-001</td>
                        <td>
                            <div class="d-flex align-center gap-1">
                                <i class="fas fa-lightbulb" style="color: var(--led-color);"></i>
                                <strong>RGB LED Strip 5M</strong>
                            </div>
                        </td>
                        <td><span class="badge badge-led">LED</span></td>
                        <td>
                            <div class="specs">
                                <small>RGB, 5050 SMD</small><br>
                                <small>Waterproof IP65</small>
                            </div>
                        </td>
                        <td>12</td>
                        <td><span class="badge badge-warning">Low Stock</span></td>
                        <td class="table-actions">
                            <button class="btn btn-secondary btn-sm">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn btn-danger btn-sm">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                    
                    <!-- Keyboard Row -->
                    <tr>
                        <td>#KBD-001</td>
                        <td>
                            <div class="d-flex align-center gap-1">
                                <i class="fas fa-keyboard" style="color: var(--keyboard-color);"></i>
                                <strong>Mechanical Keyboard RGB</strong>
                            </div>
                        </td>
                        <td><span class="badge badge-keyboard">Keyboard</span></td>
                        <td>
                            <div class="specs">
                                <small>Cherry MX Blue</small><br>
                                <small>Full RGB Backlight</small>
                            </div>
                        </td>
                        <td>18</td>
                        <td><span class="badge badge-success">In Stock</span></td>
                        <td class="table-actions">
                            <button class="btn btn-secondary btn-sm">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn btn-danger btn-sm">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                    
                    <!-- Monitor Row -->
                    <tr>
                        <td>#MON-001</td>
                        <td>
                            <div class="d-flex align-center gap-1">
                                <i class="fas fa-desktop" style="color: var(--monitor-color);"></i>
                                <strong>Dell 24" IPS Monitor</strong>
                            </div>
                        </td>
                        <td><span class="badge badge-monitor">Monitor</span></td>
                        <td>
                            <div class="specs">
                                <small>1920x1080, 75Hz</small><br>
                                <small>IPS Panel</small>
                            </div>
                        </td>
                        <td>8</td>
                        <td><span class="badge badge-danger">Critical</span></td>
                        <td class="table-actions">
                            <button class="btn btn-secondary btn-sm">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn btn-danger btn-sm">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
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

    <!-- Component Details -->
    <div class="row">
        <div class="col-6">
            <div class="card">
                <div class="card-header">
                    <div class="card-title">
                        <i class="fas fa-microchip"></i>
                        CPU Details
                    </div>
                </div>
                <div class="component-card">
                    <div class="component-header">
                        <div>
                            <div class="component-title">Intel Core i7-12700K</div>
                            <span class="badge badge-cpu">CPU</span>
                        </div>
                        <div class="cpu-cooling">
                            <div class="cooling-fan"></div>
                            <small>Cooling Active</small>
                        </div>
                    </div>
                    
                    <div class="component-specs">
                        <div class="spec-item">
                            <span class="spec-label">Cores/Threads</span>
                            <span class="spec-value">12 / 20</span>
                        </div>
                        <div class="spec-item">
                            <span class="spec-label">Base Clock</span>
                            <span class="spec-value">3.6 GHz</span>
                        </div>
                        <div class="spec-item">
                            <span class="spec-label">Cache</span>
                            <span class="spec-value">25MB</span>
                        </div>
                        <div class="spec-item">
                            <span class="spec-label">Socket</span>
                            <span class="spec-value">LGA 1700</span>
                        </div>
                    </div>
                    
                    <div class="status-bar">
                        <div class="status-fill optimal" style="width: 78%"></div>
                    </div>
                    <div class="status-details">
                        <span>Utilization: 78%</span>
                        <span>Temperature: 65°C</span>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-6">
            <div class="card">
                <div class="card-header">
                    <div class="card-title">
                        <i class="fas fa-memory"></i>
                        RAM Details
                    </div>
                </div>
                <div class="component-card">
                    <div class="component-header">
                        <div>
                            <div class="component-title">Corsair Vengeance 16GB</div>
                            <span class="badge badge-ram">RAM</span>
                        </div>
                        <div class="status-value">65%</div>
                    </div>
                    
                    <div class="component-specs">
                        <div class="spec-item">
                            <span class="spec-label">Capacity</span>
                            <span class="spec-value">16GB</span>
                        </div>
                        <div class="spec-item">
                            <span class="spec-label">Speed</span>
                            <span class="spec-value">3200 MHz</span>
                        </div>
                        <div class="spec-item">
                            <span class="spec-label">Type</span>
                            <span class="spec-value">DDR4</span>
                        </div>
                        <div class="spec-item">
                            <span class="spec-label">Timing</span>
                            <span class="spec-value">CL16</span>
                        </div>
                    </div>
                    
                    <div class="ram-usage">
                        <div class="ram-fill"></div>
                    </div>
                    <div class="status-details">
                        <span>Used: 10.4GB</span>
                        <span>Free: 5.6GB</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>