<div class="maintenance">
    <div class="dashboard-header">
        <h1>Maintenance Management</h1>
        <p>Track and manage computer component maintenance and repairs</p>
    </div>

    <div class="row">
        <div class="col-3">
            <div class="card">
                <div class="card-header">
                    <div class="card-title">
                        <i class="fas fa-tools"></i>
                        Pending Repairs
                    </div>
                </div>
                <div class="text-center">
                    <h2 style="font-size: 2.5rem; color: var(--warning);">5</h2>
                    <p style="color: var(--text-light);">Components</p>
                </div>
            </div>
        </div>
        
        <div class="col-3">
            <div class="card">
                <div class="card-header">
                    <div class="card-title">
                        <i class="fas fa-check-circle"></i>
                        Completed
                    </div>
                </div>
                <div class="text-center">
                    <h2 style="font-size: 2.5rem; color: var(--success);">24</h2>
                    <p style="color: var(--text-light);">This Month</p>
                </div>
            </div>
        </div>
        
        <div class="col-3">
            <div class="card">
                <div class="card-header">
                    <div class="card-title">
                        <i class="fas fa-clock"></i>
                        In Progress
                    </div>
                </div>
                <div class="text-center">
                    <h2 style="font-size: 2.5rem; color: var(--info);">3</h2>
                    <p style="color: var(--text-light);">Active Repairs</p>
                </div>
            </div>
        </div>
        
        <div class="col-3">
            <div class="card">
                <div class="card-header">
                    <div class="card-title">
                        <i class="fas fa-exclamation-triangle"></i>
                        Overdue
                    </div>
                </div>
                <div class="text-center">
                    <h2 style="font-size: 2.5rem; color: var(--danger);">2</h2>
                    <p style="color: var(--text-light);">Repairs</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Pending Maintenance -->
    <div class="card">
        <div class="card-header">
            <div class="card-title">
                <i class="fas fa-list"></i>
                Pending Maintenance
            </div>
            <button class="btn btn-primary">
                <i class="fas fa-plus"></i>
                New Maintenance Request
            </button>
        </div>

        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th>Ticket ID</th>
                        <th>Component</th>
                        <th>Issue</th>
                        <th>Reported By</th>
                        <th>Reported Date</th>
                        <th>Priority</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>#MT-2024-001</td>
                        <td>
                            <div class="d-flex align-center gap-1">
                                <i class="fas fa-microchip" style="color: var(--cpu-color);"></i>
                                <strong>Intel Core i7-12700K</strong>
                            </div>
                        </td>
                        <td>Overheating, thermal throttling</td>
                        <td>John Smith</td>
                        <td>2024-01-15</td>
                        <td><span class="badge badge-danger">High</span></td>
                        <td><span class="badge badge-warning">Pending</span></td>
                        <td class="table-actions">
                            <button class="btn btn-primary btn-sm">
                                <i class="fas fa-play"></i>
                                Start
                            </button>
                        </td>
                    </tr>
                    
                    <tr>
                        <td>#MT-2024-002</td>
                        <td>
                            <div class="d-flex align-center gap-1">
                                <i class="fas fa-mouse" style="color: var(--mouse-color);"></i>
                                <strong>Logitech MX Master 3</strong>
                            </div>
                        </td>
                        <td>Left click not working properly</td>
                        <td>Maria Garcia</td>
                        <td>2024-01-14</td>
                        <td><span class="badge badge-warning">Medium</span></td>
                        <td><span class="badge badge-warning">Pending</span></td>
                        <td class="table-actions">
                            <button class="btn btn-primary btn-sm">
                                <i class="fas fa-play"></i>
                                Start
                            </button>
                        </td>
                    </tr>
                    
                    <tr>
                        <td>#MT-2024-003</td>
                        <td>
                            <div class="d-flex align-center gap-1">
                                <i class="fas fa-lightbulb" style="color: var(--led-color);"></i>
                                <strong>RGB LED Strip</strong>
                            </div>
                        </td>
                        <td>Section not lighting up (3 LEDs dead)</td>
                        <td>Robert Tan</td>
                        <td>2024-01-13</td>
                        <td><span class="badge badge-warning">Medium</span></td>
                        <td><span class="badge badge-info">In Progress</span></td>
                        <td class="table-actions">
                            <button class="btn btn-success btn-sm">
                                <i class="fas fa-check"></i>
                                Complete
                            </button>
                        </td>
                    </tr>
                    
                    <tr>
                        <td>#MT-2024-004</td>
                        <td>
                            <div class="d-flex align-center gap-1">
                                <i class="fas fa-desktop" style="color: var(--monitor-color);"></i>
                                <strong>Dell 24" Monitor</strong>
                            </div>
                        </td>
                        <td>Flickering screen, loose connection</td>
                        <td>Sarah Lim</td>
                        <td>2024-01-12</td>
                        <td><span class="badge badge-danger">High</span></td>
                        <td><span class="badge badge-info">In Progress</span></td>
                        <td class="table-actions">
                            <button class="btn btn-success btn-sm">
                                <i class="fas fa-check"></i>
                                Complete
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Maintenance Form -->
    <div class="row">
        <div class="col-8">
            <div class="card">
                <div class="card-header">
                    <div class="card-title">
                        <i class="fas fa-clipboard-list"></i>
                        Maintenance Log
                    </div>
                </div>
                
                <form id="maintenanceForm">
                    <div class="row">
                        <div class="col-6">
                            <div class="form-group">
                                <label class="form-label">Component</label>
                                <select class="form-control" required>
                                    <option value="">Select Component</option>
                                    <option value="cpu001">Intel Core i7-12700K</option>
                                    <option value="mou001">Logitech MX Master 3</option>
                                    <option value="led001">RGB LED Strip 5M</option>
                                    <option value="mon001">Dell 24" Monitor</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-group">
                                <label class="form-label">Issue Type</label>
                                <select class="form-control" required>
                                    <option value="">Select Issue</option>
                                    <option value="hardware">Hardware Failure</option>
                                    <option value="software">Software Issue</option>
                                    <option value="performance">Performance</option>
                                    <option value="physical">Physical Damage</option>
                                    <option value="preventive">Preventive Maintenance</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-4">
                            <div class="form-group">
                                <label class="form-label">Priority</label>
                                <select class="form-control" required>
                                    <option value="">Select Priority</option>
                                    <option value="low">Low</option>
                                    <option value="medium">Medium</option>
                                    <option value="high">High</option>
                                    <option value="critical">Critical</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="form-group">
                                <label class="form-label">Assigned To</label>
                                <input type="text" class="form-control" placeholder="Enter technician name">
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="form-group">
                                <label class="form-label">Estimated Duration</label>
                                <select class="form-control">
                                    <option value="">Select Duration</option>
                                    <option value="1">1 hour</option>
                                    <option value="2">2 hours</option>
                                    <option value="4">4 hours</option>
                                    <option value="8">1 day</option>
                                    <option value="24">Multiple days</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Issue Description</label>
                        <textarea class="form-control" rows="3" placeholder="Describe the issue in detail" required></textarea>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Solution Applied</label>
                        <textarea class="form-control" rows="3" placeholder="Describe the solution applied"></textarea>
                    </div>

                    <div class="row">
                        <div class="col-6">
                            <div class="form-group">
                                <label class="form-label">Parts Used</label>
                                <input type="text" class="form-control" placeholder="List parts used for repair">
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-group">
                                <label class="form-label">Cost of Repair (₱)</label>
                                <input type="number" class="form-control" step="0.01" placeholder="Enter repair cost">
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i>
                            Save Maintenance Record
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
            <!-- Maintenance Tips -->
            <div class="card">
                <div class="card-header">
                    <div class="card-title">
                        <i class="fas fa-lightbulb"></i>
                        Maintenance Tips
                    </div>
                </div>
                <div class="tips-list">
                    <div class="tip-item">
                        <div class="tip-icon">
                            <i class="fas fa-microchip"></i>
                        </div>
                        <div class="tip-content">
                            <strong>CPU Maintenance</strong>
                            <p>Clean thermal paste annually and monitor temperatures regularly.</p>
                        </div>
                    </div>
                    
                    <div class="tip-item">
                        <div class="tip-icon">
                            <i class="fas fa-mouse"></i>
                        </div>
                        <div class="tip-content">
                            <strong>Mouse Care</strong>
                            <p>Clean optical sensors monthly and replace batteries as needed.</p>
                        </div>
                    </div>
                    
                    <div class="tip-item">
                        <div class="tip-icon">
                            <i class="fas fa-lightbulb"></i>
                        </div>
                        <div class="tip-content">
                            <strong>LED Strips</strong>
                            <p>Check connections and avoid bending at sharp angles.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Upcoming Preventive Maintenance -->
            <div class="card">
                <div class="card-header">
                    <div class="card-title">
                        <i class="fas fa-calendar-alt"></i>
                        Upcoming PM
                    </div>
                </div>
                <ul class="activity-list">
                    <li class="activity-item">
                        <div class="activity-icon" style="background-color: rgba(59, 130, 246, 0.1); color: var(--info);">
                            <i class="fas fa-calendar"></i>
                        </div>
                        <div class="activity-info">
                            <h4>CPU Cleaning</h4>
                            <p>All lab CPUs - Due next week</p>
                        </div>
                    </li>
                    <li class="activity-item">
                        <div class="activity-icon" style="background-color: rgba(245, 158, 11, 0.1); color: var(--warning);">
                            <i class="fas fa-calendar"></i>
                        </div>
                        <div class="activity-info">
                            <h4>Mouse Inspection</h4>
                            <p>30 units - Due in 2 weeks</p>
                        </div>
                    </li>
                    <li class="activity-item">
                        <div class="activity-icon" style="background-color: rgba(16, 185, 129, 0.1); color: var(--success);">
                            <i class="fas fa-calendar"></i>
                        </div>
                        <div class="activity-info">
                            <h4>LED Check</h4>
                            <p>All strips - Due this month</p>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>

<style>
.tips-list {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.tip-item {
    display: flex;
    align-items: flex-start;
    gap: 1rem;
    padding: 0.75rem;
    background-color: var(--silver);
    border-radius: var(--radius);
}

.tip-icon {
    width: 40px;
    height: 40px;
    border-radius: 8px;
    background-color: var(--light-green);
    color: var(--primary-green);
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.tip-content strong {
    display: block;
    margin-bottom: 0.25rem;
    color: var(--text-dark);
}

.tip-content p {
    font-size: 0.85rem;
    color: var(--text-light);
    margin: 0;
}
</style>