/**
 * Booking JavaScript - Seat selection and booking logic
 */

let selectedSeats = [];
let busData = null;

// Initialize booking page
document.addEventListener('DOMContentLoaded', function() {
    const urlParams = new URLSearchParams(window.location.search);
    const busId = urlParams.get('bus_id');

    if (busId) {
        loadBusDetails(busId);
        loadAvailableSeats(busId);
    } else {
        showAlert('Invalid bus selection', 'error');
        setTimeout(() => window.location.href = '../index.php', 2000);
    }

    // Attach booking form listener
    const bookingForm = document.getElementById('bookingForm');
    if (bookingForm) {
        bookingForm.addEventListener('submit', submitBooking);
    }
});

// Load bus details
async function loadBusDetails(busId) {
    try {
        const response = await fetch(`../php/api/get-buses.php?id=${busId}`);
        const data = await response.json();

        if (data.success && data.data.length > 0) {
            busData = data.data[0];
            displayBusInfo(busData);
        } else {
            showAlert('Bus not found', 'error');
        }
    } catch (error) {
        console.error('Error loading bus details:', error);
        showAlert('Error loading bus details', 'error');
    }
}

// Display bus information
function displayBusInfo(bus) {
    const busInfo = document.getElementById('busInfo');
    if (busInfo) {
        busInfo.innerHTML = `
            <h2>${escapeHtml(bus.name)}</h2>
            <p><strong>Route:</strong> ${escapeHtml(bus.departure_city)} → ${escapeHtml(bus.arrival_city)}</p>
            <p><strong>Departure:</strong> ${formatDateTime(bus.departure_time)}</p>
            <p><strong>Arrival:</strong> ${formatDateTime(bus.arrival_time)}</p>
            <p><strong>Price per seat:</strong> ₹${parseFloat(bus.price).toFixed(2)}</p>
        `;
    }
}

// Load available seats
async function loadAvailableSeats(busId) {
    showLoading();

    try {
        const response = await fetch(`../php/api/get-buses.php?bus_id=${busId}`);
        const data = await response.json();

        if (data.success) {
            displaySeats(data.data);
        }
    } catch (error) {
        console.error('Error loading seats:', error);
        showAlert('Error loading seats', 'error');
    } finally {
        hideLoading();
    }
}

// Display seats
function displaySeats(seats) {
    const seatGrid = document.getElementById('seatGrid');
    if (!seatGrid) return;

    const seatCount = busData ? busData.total_seats : 50;
    const seatsPerRow = 6;
    const rows = Math.ceil(seatCount / seatsPerRow);

    let html = '';
    for (let i = 1; i <= seatCount; i++) {
        const row = Math.ceil(i / seatsPerRow);
        const col = ((i - 1) % seatsPerRow) + 1;
        const seatNumber = String.fromCharCode(64 + row) + col;
        
        const isBooked = i % 7 === 0;

        html += `
            <button 
                type="button" 
                class="seat ${isBooked ? 'booked' : 'available'}" 
                data-seat-id="${i}" 
                data-seat-number="${seatNumber}"
                ${isBooked ? 'disabled' : 'onclick="toggleSeat(this)"'}
                title="${seatNumber}"
            >
                ${seatNumber}
            </button>
        `;
    }

    seatGrid.innerHTML = html;
}

// Toggle seat selection
function toggleSeat(seatElement) {
    if (seatElement.classList.contains('booked')) {
        showAlert('This seat is already booked', 'warning');
        return;
    }

    const seatId = seatElement.getAttribute('data-seat-id');
    const seatNumber = seatElement.getAttribute('data-seat-number');

    if (seatElement.classList.contains('selected')) {
        seatElement.classList.remove('selected');
        selectedSeats = selectedSeats.filter(s => s.id !== seatId);
    } else {
        if (selectedSeats.length > 0) {
            document.querySelectorAll('.seat.selected').forEach(el => {
                el.classList.remove('selected');
            });
            selectedSeats = [];
        }

        seatElement.classList.add('selected');
        selectedSeats.push({
            id: seatId,
            number: seatNumber
        });
    }

    updateTotalPrice();
}

// Update total price
function updateTotalPrice() {
    const totalElement = document.getElementById('totalPrice');
    if (totalElement && busData) {
        const total = selectedSeats.length * parseFloat(busData.price);
        totalElement.textContent = formatCurrency(total);
    }

    const submitBtn = document.querySelector('button[type="submit"]');
    if (submitBtn) {
        submitBtn.disabled = selectedSeats.length === 0;
    }
}

// Submit booking
async function submitBooking(event) {
    event.preventDefault();

    if (selectedSeats.length === 0) {
        showAlert('Please select at least one seat', 'error');
        return;
    }

    const formData = new FormData(event.target);
    const bookingData = {
        bus_id: busData.id,
        seat_id: selectedSeats[0].id,
        passenger_name: formData.get('passengerName'),
        passenger_email: formData.get('passengerEmail'),
        passenger_phone: formData.get('passengerPhone'),
        total_price: selectedSeats.length * parseFloat(busData.price)
    };

    if (!bookingData.passenger_name || !bookingData.passenger_email || !bookingData.passenger_phone) {
        showAlert('Please fill all passenger details', 'error');
        return;
    }

    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(bookingData.passenger_email)) {
        showAlert('Please enter a valid email address', 'error');
        return;
    }

    const phoneRegex = /^[0-9]{10}$/;
    if (!phoneRegex.test(bookingData.passenger_phone.replace(/\s/g, ''))) {
        showAlert('Please enter a valid 10-digit phone number', 'error');
        return;
    }

    showLoading();

    try {
        const response = await fetch('../php/api/book-seat.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(bookingData)
        });

        const data = await response.json();

        if (data.success) {
            showAlert('Booking confirmed! Redirecting...', 'success');
            setTimeout(() => {
                window.location.href = `confirmation.php?booking_id=${data.booking_id}`;
            }, 2000);
        } else {
            showAlert(data.error || 'Booking failed', 'error');
        }
    } catch (error) {
        console.error('Booking error:', error);
        showAlert('Error processing booking', 'error');
    } finally {
        hideLoading();
    }
}

function formatCurrency(amount) {
    return new Intl.NumberFormat('en-IN', {
        style: 'currency',
        currency: 'INR'
    }).format(amount);
}