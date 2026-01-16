<div class="dashboard">
    <div class="dashboard-header">
        <h1>Computer Lab Dashboard</h1>
        <p>Welcome to DLSJBC Computer Lab Inventory Management System</p>
    </div>

    <div class="lab-status">
        <div class="lab-status-item">
            <div class="lab-status-indicator online"></div>
            <span class="lab-status-text">PC Stations: 25/30 Online</span>
        </div>
        <div class="lab-status-item">
            <div class="lab-status-indicator maintenance"></div>
            <span class="lab-status-text">Under Maintenance: 3 PCs</span>
        </div>
        <div class="lab-status-item">
            <div class="lab-status-indicator online"></div>
            <span class="lab-status-text">Network: Connected</span>
        </div>
        <div class="lab-status-item">
            <div class="lab-status-indicator online"></div>
            <span class="lab-status-text">Server: Running</span>
        </div>
    </div>


    <div class="stats-grid">
        <div class="stat-card cpu">
            <div class="stat-icon">
                <i class="fas fa-microchip"></i>
            </div>
            <div class="stat-info">
                <h3>45</h3>
                <p>CPUs in Stock</p>
                <div class="stat-trend up">
                    <i class="fas fa-arrow-up"></i>
                    <span>+5 this month</span>
                </div>
            </div>
        </div>

        <div class="stat-card ram">
            <div class="stat-icon">
                <i class="fas fa-memory"></i>
            </div>
            <div class="stat-info">
                <h3>128</h3>
                <p>RAM Modules</p>
                <div class="stat-trend down">
                    <i class="fas fa-arrow-down"></i>
                    <span>-2 this week</span>
                </div>
            </div>
        </div>

        <div class="stat-card mouse">
            <div class="stat-icon">
                <i class="fas fa-mouse"></i>
            </div>
            <div class="stat-info">
                <h3>62</h3>
                <p>Computer Mice</p>
                <div class="stat-trend up">
                    <i class="fas fa-arrow-up"></i>
                    <span>+8 this month</span>
                </div>
            </div>
        </div>

        <div class="stat-card led">
            <div class="stat-icon">
                <i class="fas fa-lightbulb"></i>
            </div>
            <div class="stat-info">
                <h3>24</h3>
                <p>LED Lights</p>
                <div class="stat-trend up">
                    <i class="fas fa-arrow-up"></i>
                    <span>+12 this month</span>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-8">
            <div class="card">
                <div class="card-header">
                    <div class="card-title">
                        <i class="fas fa-tachometer-alt"></i>
                        Component Status Overview
                    </div>
                </div>
                
                <div class="component-status-grid">
                    <div class="status-card">
                        <div class="status-header">
                            <div class="status-title">
                                <i class="fas fa-microchip"></i>
                                <span>CPU Utilization</span>
                            </div>
                            <div class="status-value">78%</div>
                        </div>
                        <div class="status-bar">
                            <div class="status-fill warning"></div>
                        </div>
                        <div class="status-details">
                            <span>Average Load</span>
                            <span>45 units</span>
                        </div>
                    </div>
                    
                    <div class="status-card">
                        <div class="status-header">
                            <div class="status-title">
                                <i class="fas fa-memory"></i>
                                <span>RAM Usage</span>
                            </div>
                            <div class="status-value">65%</div>
                        </div>
                        <div class="status-bar">
                            <div class="status-fill warning"></div>
                        </div>
                        <div class="status-details">
                            <span>128GB Total</span>
                            <span>83GB Used</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="card">
                <div class="card-header">
                    <div class="card-title">
                        <i class="fas fa-bolt"></i>
                        Quick Actions
                    </div>
                </div>
                <div class="quick-actions">
                    <a href="?page=add-stock" class="quick-action-btn">
                        <i class="fas fa-plus-circle"></i>
                        <span>Add Component</span>
                    </a>
                    <a href="?page=remove-stock" class="quick-action-btn">
                        <i class="fas fa-minus-circle"></i>
                        <span>Remove Stock</span>
                    </a>
                    <a href="?page=maintenance" class="quick-action-btn">
                        <i class="fas fa-tools"></i>
                        <span>Maintenance</span>
                    </a>
                    <a href="?page=reports" class="quick-action-btn">
                        <i class="fas fa-file-export"></i>
                        <span>Generate Report</span>
                    </a>
                </div>
            </div>
        </div>
        
        <div class="col-4">
            <div class="card">
                <div class="card-header">
                    <div class="card-title">
                        <i class="fas fa-history"></i>
                        Recent Activity
                    </div>
                </div>
                <ul class="activity-list">
                    <li class="activity-item">
                        <div class="activity-icon">
                            <i class="fas fa-plus"></i>
                        </div>
                        <div class="activity-info">
                            <h4>New CPUs Added</h4>
                            <p>5x Intel i7 processors</p>
                        </div>
                        <span class="activity-time">10 min ago</span>
                    </li>
                    <li class="activity-item">
                        <div class="activity-icon">
                            <i class="fas fa-tools"></i>
                        </div>
                        <div class="activity-info">
                            <h4>Maintenance Completed</h4>
                            <p>PC Station #12 fixed</p>
                        </div>
                        <span class="activity-time">1 hour ago</span>
                    </li>
                    <li class="activity-item">
                        <div class="activity-icon">
                            <i class="fas fa-exclamation-triangle"></i>
                        </div>
                        <div class="activity-info">
                            <h4>Low Stock Alert</h4>
                            <p>Mouse inventory below threshold</p>
                        </div>
                        <span class="activity-time">3 hours ago</span>
                    </li>
                    <li class="activity-item">
                        <div class="activity-icon">
                            <i class="fas fa-shipping-fast"></i>
                        </div>
                        <div class="activity-info">
                            <h4>Order Received</h4>
                            <p>New LED lights from supplier</p>
                        </div>
                        <span class="activity-time">Yesterday</span>
                    </li>
                </ul>
            </div>
            
            <div class="card">
                <div class="card-header">
                    <div class="card-title">
                        <i class="fas fa-lightbulb"></i>
                        LED Lights Status
                    </div>
                </div>
                <div class="led-grid">
                    <div class="led-item">
                        <div class="led-color" style="background-color: #10b981;"></div>
                        <span class="led-name">Main Room</span>
                        <span class="led-status badge-success">ON</span>
                    </div>
                    <div class="led-item">
                        <div class="led-color" style="background-color: #f59e0b;"></div>
                        <span class="led-name">Server Room</span>
                        <span class="led-status badge-warning">DIM</span>
                    </div>
                    <div class="led-item">
                        <div class="led-color" style="background-color: #ef4444;"></div>
                        <span class="led-name">Storage</span>
                        <span class="led-status badge-danger">OFF</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>