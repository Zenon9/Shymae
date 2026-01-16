// Main JavaScript file for CSS Inventory System

document.addEventListener('DOMContentLoaded', function() {
    // Initialize all components
    initMobileMenu();
    initForms();
    initTables();
    initNotifications();
    initSearch();
    initSidebar();
    initTooltips();
});

// Mobile Menu Toggle
function initMobileMenu() {
    const mobileToggle = document.querySelector('.mobile-menu-toggle');
    const sidebar = document.querySelector('.sidebar');
    
    if (mobileToggle && sidebar) {
        mobileToggle.addEventListener('click', function() {
            sidebar.classList.toggle('active');
            document.body.classList.toggle('menu-open');
        });
        
        // Close menu when clicking outside
        document.addEventListener('click', function(event) {
            if (!sidebar.contains(event.target) && !mobileToggle.contains(event.target)) {
                sidebar.classList.remove('active');
                document.body.classList.remove('menu-open');
            }
        });
    }
}

// Form Handling
function initForms() {
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Basic form validation
            const inputs = this.querySelectorAll('input[required], select[required], textarea[required]');
            let isValid = true;
            
            inputs.forEach(input => {
                if (!input.value.trim()) {
                    isValid = false;
                    showInputError(input, 'This field is required');
                } else {
                    clearInputError(input);
                }
            });
            
            if (isValid) {
                showNotification('Operation completed successfully!', 'success');
                // In a real application, you would submit to server here
                
                // For demo purposes, reset form after 1 second
                setTimeout(() => {
                    if (form.id === 'addStockForm' || form.id === 'removeStockForm') {
                        form.reset();
                    }
                }, 1000);
            }
        });
    });
}

function showInputError(input, message) {
    const formGroup = input.closest('.form-group');
    if (formGroup) {
        let errorElement = formGroup.querySelector('.error-message');
        if (!errorElement) {
            errorElement = document.createElement('div');
            errorElement.className = 'error-message';
            formGroup.appendChild(errorElement);
        }
        errorElement.textContent = message;
        errorElement.style.color = 'var(--danger)';
        errorElement.style.fontSize = '0.85rem';
        errorElement.style.marginTop = '0.25rem';
    }
    input.style.borderColor = 'var(--danger)';
}

function clearInputError(input) {
    const formGroup = input.closest('.form-group');
    if (formGroup) {
        const errorElement = formGroup.querySelector('.error-message');
        if (errorElement) {
            errorElement.remove();
        }
    }
    input.style.borderColor = '';
}

// Table Functionality
function initTables() {
    // Add row selection
    const tables = document.querySelectorAll('.table tbody');
    tables.forEach(table => {
        const rows = table.querySelectorAll('tr');
        rows.forEach(row => {
            row.addEventListener('click', function(e) {
                if (!e.target.closest('.table-actions') && !e.target.closest('button')) {
                    this.classList.toggle('selected');
                }
            });
        });
    });
    
    // Add sorting functionality
    const headers = document.querySelectorAll('.table th');
    headers.forEach((header, index) => {
        header.style.cursor = 'pointer';
        header.addEventListener('click', function() {
            sortTable(index, this);
        });
    });
}

function sortTable(column, header) {
    const table = header.closest('table');
    const tbody = table.querySelector('tbody');
    const rows = Array.from(tbody.querySelectorAll('tr'));
    const isAscending = !header.classList.contains('asc');
    
    // Clear previous sort indicators
    table.querySelectorAll('th').forEach(th => {
        th.classList.remove('asc', 'desc');
    });
    
    // Set current sort indicator
    header.classList.add(isAscending ? 'asc' : 'desc');
    
    // Sort rows
    rows.sort((a, b) => {
        const aValue = a.children[column].textContent.trim();
        const bValue = b.children[column].textContent.trim();
        
        // Try to parse as number
        const aNum = parseFloat(aValue.replace(/[^0-9.-]+/g, ''));
        const bNum = parseFloat(bValue.replace(/[^0-9.-]+/g, ''));
        
        if (!isNaN(aNum) && !isNaN(bNum)) {
            return isAscending ? aNum - bNum : bNum - aNum;
        }
        
        // Otherwise sort as string
        return isAscending 
            ? aValue.localeCompare(bValue)
            : bValue.localeCompare(aValue);
    });
    
    // Reorder DOM
    rows.forEach(row => tbody.appendChild(row));
}

// Notification System
function initNotifications() {
    // Create notification container
    const notificationContainer = document.createElement('div');
    notificationContainer.className = 'notification-container';
    document.body.appendChild(notificationContainer);
}

function showNotification(message, type = 'info', duration = 5000) {
    const container = document.querySelector('.notification-container');
    if (!container) return;
    
    const notification = document.createElement('div');
    notification.className = `notification notification-${type}`;
    notification.innerHTML = `
        <i class="fas fa-${getNotificationIcon(type)}"></i>
        <span>${message}</span>
        <button class="notification-close"><i class="fas fa-times"></i></button>
    `;
    
    container.appendChild(notification);
    
    // Auto remove after duration
    setTimeout(() => {
        notification.classList.add('fade-out');
        setTimeout(() => notification.remove(), 300);
    }, duration);
    
    // Close button
    notification.querySelector('.notification-close').addEventListener('click', () => {
        notification.remove();
    });
}

function getNotificationIcon(type) {
    const icons = {
        success: 'check-circle',
        error: 'exclamation-circle',
        warning: 'exclamation-triangle',
        info: 'info-circle'
    };
    return icons[type] || 'info-circle';
}

// Search Functionality
function initSearch() {
    const searchInputs = document.querySelectorAll('.search-box input');
    searchInputs.forEach(input => {
        input.addEventListener('input', debounce(function() {
            const searchTerm = this.value.toLowerCase();
            const table = this.closest('.card').querySelector('.table tbody');
            
            if (table) {
                const rows = table.querySelectorAll('tr');
                let visibleCount = 0;
                
                rows.forEach(row => {
                    const text = row.textContent.toLowerCase();
                    const isVisible = text.includes(searchTerm);
                    row.style.display = isVisible ? '' : 'none';
                    if (isVisible) visibleCount++;
                });
                
                // Show empty state if no results
                const emptyState = table.querySelector('.empty-state');
                if (visibleCount === 0 && !emptyState) {
                    const emptyRow = document.createElement('tr');
                    emptyRow.innerHTML = `
                        <td colspan="100">
                            <div class="empty-state">
                                <i class="fas fa-search"></i>
                                <h3>No results found</h3>
                                <p>Try adjusting your search terms</p>
                            </div>
                        </td>
                    `;
                    table.appendChild(emptyRow);
                } else if (emptyState && visibleCount > 0) {
                    emptyState.closest('tr').remove();
                }
            }
        }, 300));
    });
}

function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

// Sidebar Active State
function initSidebar() {
    const menuItems = document.querySelectorAll('.menu-item');
    const currentPage = window.location.search.split('page=')[1] || 'dashboard';
    
    menuItems.forEach(item => {
        const href = item.getAttribute('href');
        if (href && href.includes(`page=${currentPage}`)) {
            item.classList.add('active');
        }
    });
}

// Tooltips
function initTooltips() {
    const tooltipElements = document.querySelectorAll('[data-tooltip]');
    tooltipElements.forEach(element => {
        element.addEventListener('mouseenter', showTooltip);
        element.addEventListener('mouseleave', hideTooltip);
    });
}

function showTooltip(e) {
    const tooltipText = this.getAttribute('data-tooltip');
    const tooltip = document.createElement('div');
    tooltip.className = 'tooltip';
    tooltip.textContent = tooltipText;
    document.body.appendChild(tooltip);
    
    const rect = this.getBoundingClientRect();
    tooltip.style.position = 'fixed';
    tooltip.style.left = rect.left + rect.width / 2 - tooltip.offsetWidth / 2 + 'px';
    tooltip.style.top = rect.top - tooltip.offsetHeight - 10 + 'px';
    
    this._tooltip = tooltip;
}

function hideTooltip() {
    if (this._tooltip) {
        this._tooltip.remove();
        this._tooltip = null;
    }
}

// Export Functions
window.exportToCSV = function(tableId, filename = 'export.csv') {
    const table = document.getElementById(tableId);
    if (!table) {
        showNotification('Table not found', 'error');
        return;
    }
    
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
    const blob = new Blob([csvString], { type: 'text/csv;charset=utf-8;' });
    const url = URL.createObjectURL(blob);
    const link = document.createElement('a');
    
    link.href = url;
    link.download = filename;
    link.style.display = 'none';
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
    URL.revokeObjectURL(url);
    
    showNotification('File exported successfully!', 'success');
};

// Print Functionality
window.printTable = function(tableId) {
    const table = document.getElementById(tableId);
    if (!table) {
        showNotification('Table not found', 'error');
        return;
    }
    
    const printWindow = window.open('', '_blank');
    const title = document.title;
    
    printWindow.document.write(`
        <html>
            <head>
                <title>${title} - Print</title>
                <style>
                    body { 
                        font-family: Arial, sans-serif; 
                        padding: 20px;
                        color: #333;
                    }
                    h1 { 
                        color: #065f46;
                        border-bottom: 2px solid #10b981;
                        padding-bottom: 10px;
                        margin-bottom: 20px;
                    }
                    table { 
                        width: 100%; 
                        border-collapse: collapse; 
                        margin: 20px 0;
                    }
                    th { 
                        background-color: #d1fae5; 
                        color: #065f46;
                        font-weight: 600;
                        text-align: left;
                        padding: 12px;
                        border: 1px solid #a7f3d0;
                    }
                    td { 
                        padding: 10px 12px;
                        border: 1px solid #ddd;
                    }
                    tr:nth-child(even) {
                        background-color: #f9fafb;
                    }
                    .badge {
                        padding: 4px 8px;
                        border-radius: 12px;
                        font-size: 12px;
                        font-weight: 600;
                    }
                    .badge-success { background-color: #d1fae5; color: #065f46; }
                    .badge-warning { background-color: #fef3c7; color: #92400e; }
                    .badge-danger { background-color: #fee2e2; color: #991b1b; }
                    .print-header {
                        display: flex;
                        justify-content: space-between;
                        align-items: center;
                        margin-bottom: 20px;
                        padding-bottom: 10px;
                        border-bottom: 1px solid #ddd;
                    }
                    .print-footer {
                        margin-top: 30px;
                        padding-top: 10px;
                        border-top: 1px solid #ddd;
                        text-align: center;
                        color: #6b7280;
                        font-size: 12px;
                    }
                </style>
            </head>
            <body>
                <div class="print-header">
                    <h1>${title}</h1>
                    <div>Printed: ${new Date().toLocaleString()}</div>
                </div>
                ${table.outerHTML}
                <div class="print-footer">
                    DLSJBC Computer Lab Inventory System &copy; ${new Date().getFullYear()}
                </div>
            </body>
        </html>
    `);
    
    printWindow.document.close();
    printWindow.print();
};

// Add CSS for dynamic elements
const dynamicStyles = `
    .notification-container {
        position: fixed;
        top: 20px;
        right: 20px;
        z-index: 9999;
        display: flex;
        flex-direction: column;
        gap: 10px;
        max-width: 350px;
    }
    
    .notification {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 16px;
        background: white;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        border-left: 4px solid;
        animation: slideInRight 0.3s ease;
    }
    
    .notification-success {
        border-left-color: #10b981;
    }
    
    .notification-error {
        border-left-color: #ef4444;
    }
    
    .notification-warning {
        border-left-color: #f59e0b;
    }
    
    .notification-info {
        border-left-color: #3b82f6;
    }
    
    .notification i {
        font-size: 1.2rem;
    }
    
    .notification-success i { color: #10b981; }
    .notification-error i { color: #ef4444; }
    .notification-warning i { color: #f59e0b; }
    .notification-info i { color: #3b82f6; }
    
    .notification span {
        flex: 1;
        font-size: 0.9rem;
    }
    
    .notification-close {
        background: none;
        border: none;
        color: #9ca3af;
        cursor: pointer;
        padding: 4px;
        border-radius: 4px;
        transition: all 0.2s;
    }
    
    .notification-close:hover {
        color: #6b7280;
        background: #f3f4f6;
    }
    
    .notification.fade-out {
        animation: fadeOutRight 0.3s ease forwards;
    }
    
    @keyframes slideInRight {
        from {
            transform: translateX(100%);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
    
    @keyframes fadeOutRight {
        to {
            transform: translateX(100%);
            opacity: 0;
        }
    }
    
    .tooltip {
        position: absolute;
        background: #111827;
        color: white;
        padding: 6px 12px;
        border-radius: 4px;
        font-size: 0.8rem;
        z-index: 10000;
        white-space: nowrap;
        pointer-events: none;
    }
    
    .tooltip:after {
        content: '';
        position: absolute;
        top: 100%;
        left: 50%;
        margin-left: -5px;
        border-width: 5px;
        border-style: solid;
        border-color: #111827 transparent transparent transparent;
    }
    
    body.menu-open {
        overflow: hidden;
    }
    
    .table tr.selected {
        background-color: rgba(16, 185, 129, 0.1) !important;
        border-left: 3px solid var(--primary-green);
    }
    
    .table th.asc:after {
        content: ' ↑';
        font-size: 0.8em;
    }
    
    .table th.desc:after {
        content: ' ↓';
        font-size: 0.8em;
    }
    
    @media print {
        .sidebar, .header, .footer, .btn, .mobile-menu-toggle,
        .search-filter, .pagination, .card-header .btn {
            display: none !important;
        }
        
        .main-content {
            padding: 0 !important;
        }
        
        .card {
            box-shadow: none !important;
            border: 1px solid #ddd !important;
            break-inside: avoid;
        }
    }
`;

// Add dynamic styles to the document
const styleSheet = document.createElement('style');
styleSheet.textContent = dynamicStyles;
document.head.appendChild(styleSheet);

// Initialize demo data on page load
window.addEventListener('load', function() {
    // Show welcome notification
    setTimeout(() => {
        showNotification('Welcome to DLSJBC Computer Lab Inventory System!', 'info', 3000);
    }, 1000);
    
    // Update notification count periodically (demo)
    setInterval(() => {
        const badge = document.querySelector('.notification-badge');
        if (badge) {
            const count = parseInt(badge.textContent);
            if (count < 5) {
                badge.textContent = count + 1;
            }
        }
    }, 30000);
});