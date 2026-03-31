// ARKANSTORE Admin Dashboard JavaScript

document.addEventListener('DOMContentLoaded', function() {
    // Initialize admin dashboard
    initializeAdminDashboard();
});

function initializeAdminDashboard() {
    // Initialize sidebar functionality
    initializeSidebar();
    
    // Initialize order management
    initializeOrderManagement();
    
    // Initialize statistics
    initializeStatistics();
    
    // Initialize modal functionality
    initializeModals();
}

// Sidebar Toggle Functionality
function initializeSidebar() {
    const sidebarToggle = document.getElementById('sidebar-toggle');
    const sidebar = document.getElementById('sidebar');
    const sidebarOverlay = document.getElementById('sidebar-overlay');

    if (sidebarToggle && sidebar && sidebarOverlay) {
        sidebarToggle.addEventListener('click', () => {
            sidebar.classList.toggle('-translate-x-full');
            sidebarOverlay.classList.toggle('hidden');
        });

        sidebarOverlay.addEventListener('click', () => {
            sidebar.classList.add('-translate-x-full');
            sidebarOverlay.classList.add('hidden');
        });
    }
}

// Order Management
function initializeOrderManagement() {
    // Initialize order status updates
    initializeOrderStatusUpdates();
}

let currentOrderId = null;

// Update order status function
function updateOrderStatus(orderId, newStatus) {
    currentOrderId = orderId;
    const modal = document.getElementById('status-modal');
    if (modal) {
        modal.classList.remove('hidden');
        
        // Set current status as selected
        const radioButtons = document.querySelectorAll('input[name="status"]');
        radioButtons.forEach(radio => {
            radio.checked = radio.value === newStatus;
        });
    }
}

// Close status modal
function closeStatusModal() {
    const modal = document.getElementById('status-modal');
    if (modal) {
        modal.classList.add('hidden');
        currentOrderId = null;
    }
}

// Confirm status update
function confirmStatusUpdate() {
    const selectedStatus = document.querySelector('input[name="status"]:checked');
    if (selectedStatus && currentOrderId) {
        // Update the status in the table
        updateOrderStatusInTable(currentOrderId, selectedStatus.value);
        
        // Show success notification
        showNotification(`Status pesanan ${currentOrderId} berhasil diupdate menjadi: ${selectedStatus.value}`, 'success');
        
        // Close modal
        closeStatusModal();
        
        // Here you would typically make an API call to update the status
        console.log(`Updating order ${currentOrderId} to status: ${selectedStatus.value}`);
    }
}

// Update order status in table
function updateOrderStatusInTable(orderId, newStatus) {
    const orderRow = document.querySelector(`button[onclick*="${orderId}"]`).closest('tr');
    const statusCell = orderRow.querySelector('.status-badge');
    
    if (statusCell) {
        // Remove old status class
        statusCell.className = 'status-badge';
        
        // Add new status class
        statusCell.classList.add(`status-${newStatus}`);
        statusCell.textContent = capitalizeFirstLetter(newStatus);
    }
}

// View order function
function viewOrder(orderId) {
    // Create order detail modal
    showOrderDetailModal(orderId);
}

// Show order detail modal
function showOrderDetailModal(orderId) {
    // This would typically fetch order details from an API
    const orderDetails = {
        id: orderId,
        customer: 'John Doe',
        items: [
            { name: 'Nasi Goreng Spesial', quantity: 1, price: 25000 },
            { name: 'Es Teh Manis', quantity: 1, price: 5000 }
        ],
        total: 30000,
        status: 'pending',
        date: '2024-01-15',
        address: 'Jl. Contoh No. 123, Jakarta'
    };
    
    const modal = createOrderDetailModal(orderDetails);
    document.body.appendChild(modal);
}

// Create order detail modal
function createOrderDetailModal(orderDetails) {
    const modal = document.createElement('div');
    modal.className = 'fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4';
    modal.innerHTML = `
        <div class="bg-white rounded-lg shadow-xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
            <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                <h3 class="text-lg font-medium text-gray-900">Detail Pesanan ${orderDetails.id}</h3>
                <button onclick="this.closest('.fixed').remove()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            <div class="px-6 py-4 space-y-4">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Customer</label>
                        <p class="mt-1 text-sm text-gray-900">${orderDetails.customer}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Tanggal</label>
                        <p class="mt-1 text-sm text-gray-900">${orderDetails.date}</p>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Alamat</label>
                    <p class="mt-1 text-sm text-gray-900">${orderDetails.address}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Items</label>
                    <div class="mt-2 space-y-2">
                        ${orderDetails.items.map(item => `
                            <div class="flex justify-between items-center p-2 bg-gray-50 rounded">
                                <span class="text-sm">${item.name} x${item.quantity}</span>
                                <span class="text-sm font-medium">${formatPrice(item.price * item.quantity)}</span>
                            </div>
                        `).join('')}
                    </div>
                </div>
                <div class="border-t pt-4">
                    <div class="flex justify-between items-center">
                        <span class="text-lg font-medium">Total</span>
                        <span class="text-lg font-bold text-blue-600">${formatPrice(orderDetails.total)}</span>
                    </div>
                </div>
            </div>
            <div class="px-6 py-4 border-t border-gray-200 flex justify-end">
                <button onclick="this.closest('.fixed').remove()" class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-md hover:bg-gray-200">
                    Tutup
                </button>
            </div>
        </div>
    `;
    
    // Close modal when clicking outside
    modal.addEventListener('click', function(e) {
        if (e.target === this) {
            this.remove();
        }
    });
    
    return modal;
}

// Statistics Management
function initializeStatistics() {
    // Animate statistics on load
    animateStatistics();
    
    // Update statistics periodically (simulate real-time updates)
    setInterval(updateStatistics, 30000); // Update every 30 seconds
}

function animateStatistics() {
    const statCards = document.querySelectorAll('.stat-card');
    statCards.forEach((card, index) => {
        setTimeout(() => {
            card.classList.add('fade-in');
        }, index * 200);
    });
}

function updateStatistics() {
    // Simulate real-time statistics updates
    const totalProducts = document.querySelector('.stat-card:nth-child(1) .text-2xl');
    const totalOrders = document.querySelector('.stat-card:nth-child(2) .text-2xl');
    const totalRevenue = document.querySelector('.stat-card:nth-child(3) .text-2xl');
    
    if (totalProducts) {
        // Simulate product count change
        const currentCount = parseInt(totalProducts.textContent);
        const newCount = currentCount + Math.floor(Math.random() * 3) - 1;
        if (newCount > 0) {
            totalProducts.textContent = newCount;
        }
    }
    
    if (totalOrders) {
        // Simulate order count change
        const currentCount = parseInt(totalOrders.textContent);
        const newCount = currentCount + Math.floor(Math.random() * 5);
        totalOrders.textContent = newCount;
    }
}

// Modal Management
function initializeModals() {
    // Initialize status update modal
    const statusModal = document.getElementById('status-modal');
    if (statusModal) {
        statusModal.addEventListener('click', function(e) {
            if (e.target === this) {
                closeStatusModal();
            }
        });
    }
}

// Notification System
function showNotification(message, type = 'info') {
    // Create notification element
    const notification = document.createElement('div');
    notification.className = `fixed top-4 right-4 z-50 p-4 rounded-lg shadow-lg max-w-sm ${getNotificationClass(type)}`;
    notification.innerHTML = `
        <div class="flex items-center">
            <i class="fas ${getNotificationIcon(type)} mr-2"></i>
            <span>${message}</span>
            <button onclick="this.parentElement.parentElement.remove()" class="ml-4 text-gray-500 hover:text-gray-700">
                <i class="fas fa-times"></i>
            </button>
        </div>
    `;
    
    // Add to page
    document.body.appendChild(notification);
    
    // Auto remove after 3 seconds
    setTimeout(() => {
        if (notification.parentElement) {
            notification.remove();
        }
    }, 3000);
}

function getNotificationClass(type) {
    switch (type) {
        case 'success':
            return 'bg-green-100 text-green-800 border border-green-200';
        case 'error':
            return 'bg-red-100 text-red-800 border border-red-200';
        case 'warning':
            return 'bg-yellow-100 text-yellow-800 border border-yellow-200';
        default:
            return 'bg-blue-100 text-blue-800 border border-blue-200';
    }
}

function getNotificationIcon(type) {
    switch (type) {
        case 'success':
            return 'fa-check-circle';
        case 'error':
            return 'fa-exclamation-circle';
        case 'warning':
            return 'fa-exclamation-triangle';
        default:
            return 'fa-info-circle';
    }
}

// Utility Functions
function formatPrice(price) {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0
    }).format(price);
}

function capitalizeFirstLetter(string) {
    return string.charAt(0).toUpperCase() + string.slice(1);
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

// Export functions for global access
window.ARKANSTORE_ADMIN = {
    updateOrderStatus,
    closeStatusModal,
    confirmStatusUpdate,
    viewOrder,
    showNotification,
    formatPrice,
    capitalizeFirstLetter
};
