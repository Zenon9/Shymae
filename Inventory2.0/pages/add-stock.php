<div class="add-stock">
    <div class="dashboard-header">
        <h1>Add New Stock</h1>
        <p>Add new computer components to inventory</p>
    </div>

    <div class="row">
        <div class="col-8">
            <div class="card">
                <div class="card-header">
                    <div class="card-title">
                        <i class="fas fa-plus-circle"></i>
                        Add New Component
                    </div>
                </div>
                
                <form id="addStockForm">
                    <div class="row">
                        <div class="col-6">
                            <div class="form-group">
                                <label class="form-label">Component Category</label>
                                <select class="form-control" required>
                                    <option value="">Select Category</option>
                                    <option value="cpu">CPU / Processor</option>
                                    <option value="ram">RAM / Memory</option>
                                    <option value="mouse">Mouse</option>
                                    <option value="keyboard">Keyboard</option>
                                    <option value="monitor">Monitor</option>
                                    <option value="led">LED Lights</option>
                                    <option value="storage">Storage</option>
                                    <option value="network">Network</option>
                                    <option value="cooling">Cooling</option>
                                    <option value="psu">Power Supply</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-group">
                                <label class="form-label">Component Name</label>
                                <input type="text" class="form-control" placeholder="Enter component name" required>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-4">
                            <div class="form-group">
                                <label class="form-label">Brand</label>
                                <input type="text" class="form-control" placeholder="Enter brand" required>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="form-group">
                                <label class="form-label">Model Number</label>
                                <input type="text" class="form-control" placeholder="Enter model number" required>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="form-group">
                                <label class="form-label">Quantity</label>
                                <input type="number" class="form-control" min="1" placeholder="Enter quantity" required>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-6">
                            <div class="form-group">
                                <label class="form-label">Unit Price (₱)</label>
                                <input type="number" class="form-control" step="0.01" placeholder="Enter unit price" required>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-group">
                                <label class="form-label">Supplier</label>
                                <select class="form-control" required>
                                    <option value="">Select Supplier</option>
                                    <option value="supplier1">PC Express</option>
                                    <option value="supplier2">Dynaquest PC</option>
                                    <option value="supplier3">EasyPC</option>
                                    <option value="supplier4">Softbox Solutions</option>
                                    <option value="supplier5">Tech Source</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Specifications</label>
                        <textarea class="form-control" rows="3" placeholder="Enter component specifications"></textarea>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Location in Lab</label>
                        <select class="form-control">
                            <option value="">Select Location</option>
                            <option value="storage">Storage Room</option>
                            <option value="main">Main Lab</option>
                            <option value="server">Server Room</option>
                            <option value="repair">Repair Station</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="checkbox-label">
                            <input type="checkbox" required>
                            <span>I confirm that this component is in good condition</span>
                        </label>
                    </div>

                    <div class="form-group">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="fas fa-plus-circle"></i>
                            Add to Inventory
                        </button>
                        <button type="reset" class="btn btn-secondary">
                            <i class="fas fa-redo"></i>
                            Reset Form
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="col-4">
            <!-- Quick Add -->
            <div class="card">
                <div class="card-header">
                    <div class="card-title">
                        <i class="fas fa-bolt"></i>
                        Quick Add Existing
                    </div>
                </div>
                <div class="quick-add-items">
                    <div class="component-card">
                        <div class="component-header">
                            <div>
                                <div class="component-title">Logitech MX Master 3</div>
                                <span class="badge badge-mouse">Mouse</span>
                            </div>
                            <small>Stock: 25</small>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Quantity to Add</label>
                            <input type="number" class="form-control" value="5" min="1">
                        </div>
                        <button class="btn btn-success btn-sm">
                            <i class="fas fa-plus"></i>
                            Add Stock
                        </button>
                    </div>
                    
                    <div class="component-card">
                        <div class="component-header">
                            <div>
                                <div class="component-title">RGB LED Strip 5M</div>
                                <span class="badge badge-led">LED</span>
                            </div>
                            <small>Stock: 12</small>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Quantity to Add</label>
                            <input type="number" class="form-control" value="10" min="1">
                        </div>
                        <button class="btn btn-success btn-sm">
                            <i class="fas fa-plus"></i>
                            Add Stock
                        </button>
                    </div>
                </div>
            </div>

            <!-- Recent Additions -->
            <div class="card">
                <div class="card-header">
                    <div class="card-title">
                        <i class="fas fa-history"></i>
                        Recent Additions
                    </div>
                </div>
                <ul class="activity-list">
                    <li class="activity-item">
                        <div class="activity-icon">
                            <i class="fas fa-microchip"></i>
                        </div>
                        <div class="activity-info">
                            <h4>5 CPUs Added</h4>
                            <p>Intel i7-12700K</p>
                        </div>
                        <span class="activity-time">2 hours ago</span>
                    </li>
                    <li class="activity-item">
                        <div class="activity-icon">
                            <i class="fas fa-memory"></i>
                        </div>
                        <div class="activity-info">
                            <h4>10 RAM Modules</h4>
                            <p>Corsair 16GB DDR4</p>
                        </div>
                        <span class="activity-time">Yesterday</span>
                    </li>
                    <li class="activity-item">
                        <div class="activity-icon">
                            <i class="fas fa-lightbulb"></i>
                        </div>
                        <div class="activity-info">
                            <h4>15 LED Strips</h4>
                            <p>RGB 5M Waterproof</p>
                        </div>
                        <span class="activity-time">2 days ago</span>
                    </li>
                </ul>
            </div>

            <!-- Stock Guidelines -->
            <div class="card">
                <div class="card-header">
                    <div class="card-title">
                        <i class="fas fa-info-circle"></i>
                        Stock Guidelines
                    </div>
                </div>
                <div class="alert alert-info">
                    <i class="fas fa-lightbulb"></i>
                    <div style="font-size: 0.85rem;">
                        <strong>Minimum Stock Levels:</strong><br>
                        • CPUs: 10 units<br>
                        • RAM: 20 units<br>
                        • Mouse: 30 units<br>
                        • LED: 15 units
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.quick-add-items {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.quick-add-items .component-card {
    padding: 1rem;
    margin: 0;
}
</style>