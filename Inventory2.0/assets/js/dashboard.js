// Dashboard specific JavaScript for CSS Inventory System

document.addEventListener('DOMContentLoaded', function() {
    initDashboard();
    initQuickActions();
    initStatsCards();
    initLiveUpdates();
    initComponentStatus();
});

function initDashboard() {
    // Update current date and time
    updateDateTime();
    
    // Initialize real-time updates
    initRealTimeUpdates();
    
    // Initialize dashboard widgets
    initWidgets();
}

function updateDateTime() {
    const updateTime = () => {
        const now = new Date();
        const dateOptions = { 
            weekday: 'long', 
            year: 'numeric', 
            month: 'long', 
            day: 'numeric' 
        };
        const timeOptions = {
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit',
            hour12: true
        };
        
        const dateString = now.toLocaleDateString('en-US', dateOptions);
        const timeString = now.toLocaleTimeString('en-US', timeOptions);
        
        // Update dashboard header if time element exists
        const timeElement = document.querySelector('.dashboard-time');
        if (!timeElement) {
            const header = document.querySelector('.dashboard-header p');
            if (header) {
                const timeSpan = document.createElement('span');
                timeSpan.className = 'dashboard-time';
                timeSpan.style.display = 'block';
                timeSpan.style.marginTop = '0.5rem';
                timeSpan.style.color = 'var(--text-light)';
                timeSpan.style.fontSize = '0.9rem';
                header.appendChild(timeSpan);
            }
        }
        
        if (timeElement || document.querySelector('.dashboard-time')) {
            const element = timeElement || document.querySelector('.dashboard-time');
            element.textContent = `${dateString} • ${timeString}`;
        }
    };
    
    updateTime();
    setInterval(updateTime, 1000); // Update every second
}

function initRealTimeUpdates() {
    // Simulate real-time updates every 15 seconds
    setInterval(updateStats, 15000);
    setInterval(updateComponentStatus, 20000);
}

function updateStats() {
    // Update stock counts with small random variations (simulation)
    const statCards = document.querySelectorAll('.stat-info h3');
    statCards.forEach(card => {
        const currentText = card.textContent;
        const currentValue = parseInt(currentText.replace(/,/g, ''));
        
        if (!isNaN(currentValue)) {
            // Small random change (±2)
            const change = Math.floor(Math.random() * 5) - 2;
            const newValue = Math.max(0, currentValue + change);
            
            // Format with commas
            card.textContent = newValue.toLocaleString();
            
            // Add animation
            card.classList.add('updated');
            setTimeout(() => card.classList.remove('updated'), 1000);
            
            // Update trend indicator
            const trendElement = card.closest('.stat-info').querySelector('.stat-trend');
            if (trendElement) {
                const icon = trendElement.querySelector('i');
                const text = trendElement.querySelector('span');
                
                if (change > 0) {
                    trendElement.className = 'stat-trend up';
                    icon.className = 'fas fa-arrow-up';
                    text.textContent = `+${change} this hour`;
                } else if (change < 0) {
                    trendElement.className = 'stat-trend down';
                    icon.className = 'fas fa-arrow-down';
                    text.textContent = `${change} this hour`;
                } else {
                    trendElement.className = 'stat-trend';
                    icon.className = 'fas fa-minus';
                    text.textContent = 'No change';
                }
            }
        }
    });
}

function initQuickActions() {
    const quickActionBtns = document.querySelectorAll('.quick-action-btn');
    quickActionBtns.forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const action = this.querySelector('span').textContent;
            
            // Show loading state
            const originalHTML = this.innerHTML;
            this.innerHTML = '<i class="fas fa-spinner fa-spin"></i><span>Loading...</span>';
            this.classList.add('loading');
            
            // Simulate API call
            setTimeout(() => {
                this.innerHTML = originalHTML;
                this.classList.remove('loading');
                showNotification(`${action} started successfully!`, 'success');
            }, 1500);
        });
    });
}

function initStatsCards() {
    const statCards = document.querySelectorAll('.stat-card');
    statCards.forEach(card => {
        card.addEventListener('click', function() {
            const category = this.querySelector('p').textContent;
            const count = this.querySelector('h3').textContent;
            
            // Show detailed modal (simulated)
            showComponentModal(category, count);
        });
    });
}

function showComponentModal(category, count) {
    // Create modal
    const modal = document.createElement('div');
    modal.className = 'component-modal';
    modal.innerHTML = `
        <div class="modal-overlay"></div>
        <div class="modal-content">
            <div class="modal-header">
                <h3>${category} Details</h3>
                <button class="modal-close"><i class="fas fa-times"></i></button>
            </div>
            <div class="modal-body">
                <p>Total in stock: <strong>${count}</strong></p>
                <p>Detailed information about ${category} inventory would appear here.</p>
                <div class="modal-stats">
                    <div class="modal-stat">
                        <span>Available</span>
                        <strong>${Math.floor(parseInt(count) * 0.8)}</strong>
                    </div>
                    <div class="modal-stat">
                        <span>In Use</span>
                        <strong>${Math.floor(parseInt(count) * 0.15)}</strong>
                    </div>
                    <div class="modal-stat">
                        <span>Maintenance</span>
                        <strong>${Math.floor(parseInt(count) * 0.05)}</strong>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary modal-close-btn">Close</button>
                <button class="btn btn-primary">View Full Report</button>
            </div>
        </div>
    `;
    
    document.body.appendChild(modal);
    
    // Add modal styles
    const modalStyles = `
        .component-modal {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 9999;
            display: flex;
            align-items: center;
            justify-content: center;
            animation: fadeIn 0.3s ease;
        }
        
        .modal-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(4px);
        }
        
        .modal-content {
            position: relative;
            background: white;
            border-radius: 12px;
            width: 90%;
            max-width: 500px;
            max-height: 90vh;
            overflow-y: auto;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            animation: slideUp 0.3s ease;
        }
        
        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1.5rem;
            border-bottom: 1px solid var(--silver);
        }
        
        .modal-header h3 {
            margin: 0;
            color: var(--forest-green);
        }
        
        .modal-close {
            background: none;
            border: none;
            color: var(--text-light);
            cursor: pointer;
            padding: 0.5rem;
            border-radius: 6px;
            transition: all 0.2s;
        }
        
        .modal-close:hover {
            background: var(--silver);
            color: var(--text-dark);
        }
        
        .modal-body {
            padding: 1.5rem;
        }
        
        .modal-stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1rem;
            margin-top: 1.5rem;
        }
        
        .modal-stat {
            text-align: center;
            padding: 1rem;
            background: var(--off-white);
            border-radius: 8px;
            border: 1px solid var(--silver);
        }
        
        .modal-stat span {
            display: block;
            color: var(--text-light);
            font-size: 0.85rem;
            margin-bottom: 0.5rem;
        }
        
        .modal-stat strong {
            display: block;
            font-size: 1.5rem;
            color: var(--forest-green);
        }
        
        .modal-footer {
            padding: 1.5rem;
            border-top: 1px solid var(--silver);
            display: flex;
            justify-content: flex-end;
            gap: 1rem;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    `;
    
    const styleSheet = document.createElement('style');
    styleSheet.textContent = modalStyles;
    document.head.appendChild(styleSheet);
    
    // Close modal functionality
    const closeModal = () => {
        modal.remove();
        styleSheet.remove();
    };
    
    modal.querySelector('.modal-close').addEventListener('click', closeModal);
    modal.querySelector('.modal-close-btn').addEventListener('click', closeModal);
    modal.querySelector('.modal-overlay').addEventListener('click', closeModal);
}

function initLiveUpdates() {
    // Update recent activity times
    updateActivityTimes();
    
    // Update LED status
    updateLEDStatus();
}

function updateActivityTimes() {
    const timeElements = document.querySelectorAll('.activity-time');
    timeElements.forEach(element => {
        const text = element.textContent;
        if (text.includes('ago')) {
            // Convert relative times (simplified demo)
            if (text.includes('min ago')) {
                const mins = parseInt(text);
                if (mins < 60) {
                    element.textContent = `${mins + 1} min ago`;
                }
            }
        }
    });
}

function updateLEDStatus() {
    // Randomly update LED status for demo
    const ledItems = document.querySelectorAll('.led-item');
    ledItems.forEach(item => {
        if (Math.random() > 0.7) { // 30% chance to change status
            const status = item.querySelector('.led-status');
            const colors = ['badge-success', 'badge-warning', 'badge-danger'];
            const texts = ['ON', 'DIM', 'OFF'];
            const randomIndex = Math.floor(Math.random() * 3);
            
            // Remove all status classes
            status.classList.remove('badge-success', 'badge-warning', 'badge-danger');
            // Add new random status
            status.classList.add(colors[randomIndex]);
            status.textContent = texts[randomIndex];
        }
    });
}

function initComponentStatus() {
    // Animate status bars
    const statusBars = document.querySelectorAll('.status-fill');
    statusBars.forEach(bar => {
        const width = bar.style.width;
        bar.style.width = '0%';
        
        setTimeout(() => {
            bar.style.transition = 'width 1.5s ease';
            bar.style.width = width;
        }, 500);
    });
    
    // Check for alerts
    checkLowStockAlerts();
}

function checkLowStockAlerts() {
    const lowStockItems = document.querySelectorAll('.badge-danger, .badge-warning');
    if (lowStockItems.length > 0) {
        const alertCount = lowStockItems.length;
        
        // Only show alert if it hasn't been shown recently
        if (!sessionStorage.getItem('lowStockAlertShown')) {
            setTimeout(() => {
                showNotification(`${alertCount} components need attention (low/critical stock)`, 'warning', 8000);
                sessionStorage.setItem('lowStockAlertShown', 'true');
                
                // Clear after 5 minutes
                setTimeout(() => {
                    sessionStorage.removeItem('lowStockAlertShown');
                }, 5 * 60 * 1000);
            }, 2000);
        }
    }
}

function initWidgets() {
    // Add refresh button to dashboard cards
    const cardHeaders = document.querySelectorAll('.card-header');
    cardHeaders.forEach(header => {
        const refreshBtn = document.createElement('button');
        refreshBtn.className = 'btn btn-sm btn-secondary';
        refreshBtn.innerHTML = '<i class="fas fa-sync-alt"></i>';
        refreshBtn.style.marginLeft = 'auto';
        refreshBtn.style.marginRight = '0.5rem';
        
        refreshBtn.addEventListener('click', function() {
            const card = this.closest('.card');
            this.classList.add('rotating');
            
            // Simulate refresh
            setTimeout(() => {
                this.classList.remove('rotating');
                showNotification('Data refreshed', 'info');
                
                // Add subtle animation to card
                card.classList.add('refreshed');
                setTimeout(() => card.classList.remove('refreshed'), 1000);
            }, 1000);
        });
        
        // Insert refresh button before any existing buttons
        const existingBtn = header.querySelector('.btn');
        if (existingBtn) {
            header.insertBefore(refreshBtn, existingBtn);
        } else {
            header.appendChild(refreshBtn);
        }
    });
    
    // Add refresh animation styles
    const refreshStyles = `
        .btn.rotating i {
            animation: rotate 1s linear infinite;
        }
        
        @keyframes rotate {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        
        .card.refreshed {
            animation: pulse 1s ease;
        }
        
        @keyframes pulse {
            0% { box-shadow: var(--shadow); }
            50% { box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.2); }
            100% { box-shadow: var(--shadow); }
        }
        
        .stat-info h3.updated {
            animation: countUp 0.5s ease;
        }
        
        @keyframes countUp {
            0% { transform: scale(1); color: var(--text-dark); }
            50% { transform: scale(1.1); color: var(--primary-green); }
            100% { transform: scale(1); color: var(--text-dark); }
        }
    `;
    
    const styleSheet = document.createElement('style');
    styleSheet.textContent = refreshStyles;
    document.head.appendChild(styleSheet);
}

// Initialize dashboard on page load
window.addEventListener('load', function() {
    // Show welcome message
    setTimeout(() => {
        if (window.location.search.includes('page=dashboard') || window.location.search === '') {
            showNotification('Welcome to DLSJBC Computer Lab Dashboard!', 'info', 4000);
        }
    }, 1500);
    
    // Periodically update dashboard
    setInterval(updateComponentStatus, 30000); // Every 30 seconds
});

// Export dashboard data
window.exportDashboardData = function() {
    const data = {
        timestamp: new Date().toISOString(),
        components: {},
        alerts: []
    };
    
    // Gather component data
    document.querySelectorAll('.stat-card').forEach(card => {
        const category = card.querySelector('p').textContent;
        const count = card.querySelector('h3').textContent;
        data.components[category] = count;
    });
    
    // Gather alert data
    document.querySelectorAll('.badge-warning, .badge-danger').forEach(badge => {
        const component = badge.closest('tr')?.querySelector('td:nth-child(2)')?.textContent || 'Unknown';
        data.alerts.push({
            component: component.trim(),
            status: badge.classList.contains('badge-danger') ? 'critical' : 'warning'
        });
    });
    
    // Create and download JSON file
    const json = JSON.stringify(data, null, 2);
    const blob = new Blob([json], { type: 'application/json' });
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a');
    
    a.href = url;
    a.download = `dashboard-export-${new Date().toISOString().split('T')[0]}.json`;
    a.click();
    URL.revokeObjectURL(url);
    
    showNotification('Dashboard data exported successfully!', 'success');
};