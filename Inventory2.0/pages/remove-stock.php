<div class="remove-stock">
    <div class="dashboard-header">
        <h1>Remove Stock</h1>
        <p>Remove components from inventory for maintenance, disposal, or usage</p>
    </div>

    <div class="row">
        <div class="col-8">
            <div class="card">
                <div class="card-header">
                    <div class="card-title">
                        <i class="fas fa-minus-circle"></i>
                        Remove Stock Items
                    </div>
                </div>
                
                <form id="removeStockForm">
                    <div class="row">
                        <div class="col-6">
                            <div class="form-group">
                                <label class="form-label">Reason for Removal</label>
                                <select class="form-control" required>
                                    <option value="">Select Reason</option>
                                    <option value="maintenance">Maintenance/Repair</option>
                                    <option value="damaged">Damaged/Faulty</option>
                                    <option value="upgrade">System Upgrade</option>
                                    <option value="disposal">Disposal</option>
                                    <option value="transfer">Transfer to Another Lab</option>
                                    <option value="student_use">Student Use</option>
                                    <option value="demo">Demonstration</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-group">
                                <label class="form-label">Reference Number</label>
                                <input type="text" class="form-control" placeholder="Enter reference number">
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Select Component</label>
                        <select class="form-control" required>
                            <option value="">Search and select component</option>
                            <option value="cpu001">CPU-001 - Intel Core i7-12700K (Stock: 15)</option>
                            <option value="ram001">RAM-001 - Corsair Vengeance 16GB (Stock: 42)</option>
                            <option value="mou001">MOU-001 - Logitech MX Master 3 (Stock: 25)</option>
                            <option value="led001">LED-001 - RGB LED Strip 5M (Stock: 12)</option>
                            <option value="kbd001">KBD-001 - Mechanical Keyboard (Stock: 18)</option>
                        </select>
                    </div>

                    <div class="row">
                        <div class="col-6">
                            <div class="form-group">
                                <label class="form-label">Quantity to Remove</label>
                                <input type="number" class="form-control" min="1" placeholder="Enter quantity" required>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-group">
                                <label class="form-label">Removal Date</label>
                                <input type="date" class="form-control" required>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Authorized By</label>
                        <input type="text" class="form-control" placeholder="Enter authorizing person" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Notes/Remarks</label>
                        <textarea class="form-control" rows="3" placeholder="Enter removal notes"></textarea>
                    </div>

                    <div class="form-group">
                        <label class="checkbox-label">
                            <input type="checkbox" required>
                            <span>I confirm that this removal is authorized and documented</span>
                        </label>
                    </div>

                    <div class="form-group">
                        <button type="submit" class="btn btn-danger btn-lg">
                            <i class="fas fa-minus-circle"></i>
                            Remove from Inventory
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
            <!-- Stock Levels -->
            <div class="card">
                <div class="card-header">
                    <div class="card-title">
                        <i class="fas fa-chart-bar"></i>
                        Current Stock Levels
                    </div>
                </div>
                <div class="stock-levels">
                    <div class="component-card">
                        <div class="component-header">
                            <div>
                                <div class="component-title">Intel Core i7-12700K</div>
                                <span class="badge badge-cpu">CPU</span>
                            </div>
                            <div class="status-value">15</div>
                        </div>
                        <div class="status-bar">
                            <div class="status-fill optimal"></div>
                        </div>
                        <div class="status-details">
                            <span>Min: 10</span>
                            <span>Reorder: 20</span>
                        </div>
                    </div>
                    
                    <div class="component-card">
                        <div class="component-header">
                            <div>
                                <div class="component-title">Logitech MX Master 3</div>
                                <span class="badge badge-mouse">Mouse</span>
                            </div>
                            <div class="status-value">25</div>
                        </div>
                        <div class="status-bar">
                            <div class="status-fill warning" style="width: 65%"></div>
                        </div>
                        <div class="status-details">
                            <span>Min: 30</span>
                            <span>Reorder: 50</span>
                        </div>
                    </div>
                    
                    <div class="component-card">
                        <div class="component-header">
                            <div>
                                <div class="component-title">RGB LED Strip 5M</div>
                                <span class="badge badge-led">LED</span>
                            </div>
                            <div class="status-value">12</div>
                        </div>
                        <div class="status-bar">
                            <div class="status-fill warning" style="width: 45%"></div>
                        </div>
                        <div class="status-details">
                            <span>Min: 15</span>
                            <span>Reorder: 25</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Removals -->
            <div class="card">
                <div class="card-header">
                    <div class="card-title">
                        <i class="fas fa-history"></i>
                        Recent Removals
                    </div>
                </div>
                <ul class="activity-list">
                    <li class="activity-item">
                        <div class="activity-icon" style="background-color: rgba(245, 158, 11, 0.1); color: var(--warning);">
                            <i class="fas fa-tools"></i>
                        </div>
                        <div class="activity-info">
                            <h4>2 CPUs for Repair</h4>
                            <p>Intel i7-12700K</p>
                        </div>
                        <span class="activity-time">Yesterday</span>
                    </li>
                    <li class="activity-item">
                        <div class="activity-icon" style="background-color: rgba(239, 68, 68, 0.1); color: var(--danger);">
                            <i class="fas fa-trash"></i>
                        </div>
                        <div class="activity-info">
                            <h4>3 Mice Disposed</h4>
                            <p>Damaged beyond repair</p>
                        </div>
                        <span class="activity-time">2 days ago</span>
                    </li>
                    <li class="activity-item">
                        <div class="activity-icon" style="background-color: rgba(16, 185, 129, 0.1); color: var(--success);">
                            <i class="fas fa-exchange-alt"></i>
                        </div>
                        <div class="activity-info">
                            <h4>5 LED Strips</h4>
                            <p>Transferred to Lab 2</p>
                        </div>
                        <span class="activity-time">3 days ago</span>
                    </li>
                </ul>
            </div>

            <!-- Removal Guidelines -->
            <div class="card">
                <div class="card-header">
                    <div class="card-title">
                        <i class="fas fa-exclamation-triangle"></i>
                        Important Notes
                    </div>
                </div>
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-circle"></i>
                    <div style="font-size: 0.85rem;">
                        <strong>Before removing stock:</strong><br>
                        1. Verify component condition<br>
                        2. Get proper authorization<br>
                        3. Update maintenance records<br>
                        4. Check warranty status
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.stock-levels {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}
</style>