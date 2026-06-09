/**
 * Main JavaScript - Core functionality
 */

// Utility function to show alerts
function showAlert(message, type = 'info') {
    const alert = document.createElement('div');
    alert.className = `alert alert-${type} show`;
    alert.textContent = message;
    
    const container = document.querySelector('.container');
    if (container) {
        container.insertBefore(alert, container.firstChild);
    } else {
        document.body.insertBefore(alert, document.body.firstChild);
    }

    setTimeout(() => {
        alert.remove();
    }, 4000);
}

// Show loading spinner
function showLoading() {
    const loading = document.querySelector('.loading');
    if (loading) {
        loading.classList.add('active');
    }
}

// Hide loading spinner
function hideLoading() {
    const loading = document.querySelector('.loading');
    if (loading) {
        loading.classList.remove('active');
    }
}

// Search buses
async function searchBuses(event) {
    event.preventDefault();
    
    const departure = document.getElementById('departure').value;
    const arrival = document.getElementById('arrival').value;
    const travelDate = document.getElementById('travelDate').value;

    if (!departure || !arrival || !travelDate) {
        showAlert('Please fill all search fields', 'error');
        return;
    }

    showLoading();

    try {
        const response = await fetch(
            `php/api/get-buses.php?action=search&departure=${encodeURIComponent(departure)}&arrival=${encodeURIComponent(arrival)}&date=${travelDate}`
        );
        
        const data = await response.json();
        
        if (data.success) {
            displayBuses(data.data);
            showAlert(`Found ${data.data.length} buses`, 'success');
        } else {
            showAlert(data.error || 'No buses found', 'warning');
        }
    } catch (error) {
        console.error('Search error:', error);
        showAlert('Error searching buses', 'error');
    } finally {
        hideLoading();
    }
}

// Display buses in grid
function displayBuses(buses) {
    const container = document.getElementById('busesContainer');
    
    if (!container) return;

    if (buses.length === 0) {
        container.innerHTML = '<div class="no-buses"><p>No buses available for your search</p></div>';
        return;
    }

    container.innerHTML = buses.map(bus => `
        <div class="bus-card">
            <div class="bus-header">
                <h3>${escapeHtml(bus.name)}</h3>
                <span class="bus-type">${escapeHtml(bus.bus_type)}</span>
            </div>
            <div class="bus-details">
                <div class="detail-item">
                    <span class="label">From:</span>
                    <span class="value">${escapeHtml(bus.departure_city)}</span>
                </div>
                <div class="detail-item">
                    <span class="label">To:</span>
                    <span class="value">${escapeHtml(bus.arrival_city)}</span>
                </div>
                <div class="detail-item">
                    <span class="label">Departure:</span>
                    <span class="value">${formatDateTime(bus.departure_time)}</span>
                </div>
                <div class="detail-item">
                    <span class="label">Available Seats:</span>
                    <span class="value highlight">${bus.available_seats}/${bus.total_seats}</span>
                </div>
            </div>
            <div class="bus-price">
                <span class="price-label">Price per seat:</span>
                <span class="price-value">₹${parseFloat(bus.price).toFixed(2)}</span>
            </div>
            <button 
                class="btn btn-book" 
                onclick="bookBus(${bus.id})"
                ${bus.available_seats == 0 ? 'disabled' : ''}
            >
                ${bus.available_seats > 0 ? 'Book Now' : 'Fully Booked'}
            </button>
        </div>
    `).join('');
}

// Format date and time
function formatDateTime(dateString) {
    const date = new Date(dateString);
    const options = {
        year: 'numeric',
        month: 'short',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    };
    return date.toLocaleDateString('en-IN', options);
}

// Escape HTML to prevent XSS
function escapeHtml(text) {
    const map = {
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
    };
    return text.replace(/[&<>"']/g, m => map[m]);
}

// Book bus
function bookBus(busId) {
    window.location.href = `pages/booking.php?bus_id=${busId}`;
}

// Format currency
function formatCurrency(amount) {
    return new Intl.NumberFormat('en-IN', {
        style: 'currency',
        currency: 'INR'
    }).format(amount);
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    // Attach search form listener if it exists
    const searchForm = document.getElementById('searchForm');
    if (searchForm) {
        searchForm.addEventListener('submit', searchBuses);
    }

    // Set minimum date to today
    const travelDateInput = document.getElementById('travelDate');
    if (travelDateInput) {
        const today = new Date().toISOString().split('T')[0];
        travelDateInput.min = today;
    }

    // Add smooth scrolling
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({ behavior: 'smooth' });
            }
        });
    });
});

// Export functions for use in other files
window.showAlert = showAlert;
window.showLoading = showLoading;
window.hideLoading = hideLoading;
window.searchBuses = searchBuses;
window.displayBuses = displayBuses;
window.bookBus = bookBus;
window.formatCurrency = formatCurrency;