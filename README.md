# Bus Booking System

A modern, responsive bus booking system built with HTML, CSS, JavaScript, and PHP.

## Features

- ✅ Browse available bus routes
- ✅ Check real-time seat availability
- ✅ Book seats with passenger details
- ✅ Payment processing
- ✅ Booking confirmation and ticket generation
- ✅ Admin dashboard for bus management
- ✅ Responsive design for all devices

## Project Structure

```
Bus-booking-system/
├── index.php                 # Home page
├── css/
│   ├── style.css            # Main stylesheet
│   └── responsive.css       # Mobile responsive styles
├── js/
│   ├── main.js              # Core functionality
│   ├── booking.js           # Booking logic
│   └── seat-selector.js     # Seat selection UI
├── php/
│   ├── config.php           # Database configuration
│   ├── api/
│   │   ├── get-buses.php    # Fetch bus routes
│   │   ├── book-seat.php    # Process booking
│   │   └── get-booking.php  # Retrieve booking details
│   ├── db/
│   │   └── schema.sql       # Database schema
│   └── classes/
│       ├── Bus.php          # Bus model
│       ├── Booking.php      # Booking model
│       └── Database.php     # Database connection
├── pages/
│   ├── booking.php          # Booking page
│   ├── confirmation.php     # Confirmation page
│   └── admin/
│       ├── dashboard.php    # Admin dashboard
│       └── manage-buses.php # Bus management
└── assets/
    └── images/              # Images and icons

```

## Setup Instructions

1. **Clone the repository**
   ```bash
   git clone https://github.com/dainessdickson53-svg/Bus-booking-system.git
   ```

2. **Set up database**
   - Import `php/db/schema.sql` into your database
   - Configure database credentials in `php/config.php`

3. **Configure web server**
   - Place project in web root (htdocs for XAMPP)
   - Ensure PHP 7.4+ is installed

4. **Start booking!**
   - Navigate to `http://localhost/Bus-booking-system`

## Technologies Used

- **Frontend**: HTML5, CSS3, JavaScript (Vanilla)
- **Backend**: PHP 7.4+
- **Database**: MySQL/MariaDB
- **API**: RESTful endpoints

## License

MIT License