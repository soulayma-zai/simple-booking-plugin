# Simple Booking Plugin - PHASE ONE Implementation

## Overview
A minimal, functional booking system with admin-defined availability, fixed slot duration, and frontend booking form with double-booking prevention.

## COMPLETED COMPONENTS

### 1. DATABASE (Activator)
**File:** `includes/class-simple-booking-activator.php`

- Created `wp_simple_bookings` table using `dbDelta()`
- Columns:
  - `id` (BIGINT, auto-increment, PK)
  - `booking_date` (DATE)
  - `booking_time` (TIME)
  - `name` (VARCHAR)
  - `email` (VARCHAR)
  - `created_at` (DATETIME)
  - UNIQUE constraint on (booking_date, booking_time) for double-booking prevention
- Runs on plugin activation only

### 2. CORE BOOKING LOGIC
**File:** `includes/class-simple-booking.php`

Methods added:
- `check_availability($date, $time)` - Checks if a slot is available
- `insert_booking($date, $time, $name, $email)` - Inserts booking after availability check
- `get_available_slots($date)` - Returns array of available times based on settings
- `ajax_get_available_slots()` - AJAX handler for fetching slots with nonce validation
- `ajax_submit_booking()` - AJAX handler for submitting bookings with validation

Features:
- Prevents double bookings (unique constraint + PHP check)
- Respects working days setting
- Generates slots based on start/end time and duration
- Full input sanitization and nonce verification

### 3. ADMIN SETTINGS PAGE
**Files:**
- `admin/class-simple-booking-admin.php`
- `admin/partials/simple-booking-admin-display.php`

Methods added:
- `add_admin_menu()` - Creates "Bookings" menu item (position 6)
- `register_settings()` - Registers 4 options with WordPress Options API
- `display_admin_page()` - Renders admin form

Settings managed:
- **Working Days** (checkboxes Mon-Sun, stored as array of day numbers 1-7)
- **Start Time** (time input, default: 09:00)
- **End Time** (time input, default: 17:00)
- **Slot Duration** (number input in minutes, default: 30, min: 15)

All settings use WordPress Options API with proper escaping and security.

### 4. FRONTEND BOOKING FORM
**Files:**
- `public/class-simple-booking-public.php`
- `public/partials/simple-booking-public-display.php`

Shortcode: `[simple_booking]`

Form fields:
- Date input (min: today)
- Time slot dropdown (populated via AJAX)
- Name field
- Email field
- Submit button

Features:
- Nonce field for CSRF protection
- Proper input sanitization
- Error/success message display
- HTML-only, minimal styling

### 5. AJAX HANDLERS
**File:** `includes/class-simple-booking.php`

Two AJAX actions:
1. `get_available_slots` - Returns JSON array of available times for a date
2. `submit_booking` - Validates and creates booking, returns success/error

Both:
- Check nonce with `check_ajax_referer()`
- Sanitize all inputs
- Return JSON responses
- Available to both authenticated and unauthenticated users

### 6. JAVASCRIPT
**Files:**
- `public/js/simple-booking-public.js` - Handles form interactions
- `admin/js/simple-booking-admin.js` - Minimal, uses standard WordPress forms

Public JS features:
- Vanilla jQuery code
- On date change: fetches available slots via AJAX
- On form submit: validates and submits booking via AJAX
- Displays success/error messages
- No frameworks, minimal dependencies

### 7. CSS STYLING
**Files:**
- `public/css/simple-booking-public.css` - Layout and spacing only
- `admin/css/simple-booking-admin.css` - Form table styling

Features:
- Layout and spacing only
- No colors applied
- No global selectors
- Minimal and functional

## WORDPRESS INTEGRATION

### Hooks Used
- `register_activation_hook` - Runs database setup
- `admin_menu` - Creates admin page
- `admin_init` - Registers settings
- `init` - Registers shortcode
- `wp_enqueue_scripts` - Loads public assets
- `admin_enqueue_scripts` - Loads admin assets
- `wp_ajax_get_available_slots` - AJAX handler
- `wp_ajax_nopriv_get_available_slots` - AJAX (public)
- `wp_ajax_submit_booking` - AJAX handler
- `wp_ajax_nopriv_submit_booking` - AJAX (public)

### Security
- Nonce verification on all AJAX requests
- Input sanitization (text_field, email)
- Options API for settings
- CSRF protection via nonces
- SQL injection prevention via prepared statements

## DEFAULTS
- Working days: None (admin must configure)
- Start time: 09:00
- End time: 17:00
- Slot duration: 30 minutes

## USAGE

### Admin Setup
1. Go to "Bookings" menu in WordPress admin
2. Select working days (checkboxes)
3. Set start and end times
4. Set slot duration in minutes
5. Click Save Changes

### Frontend
1. Add `[simple_booking]` shortcode to any page/post
2. Users select date
3. Available time slots load automatically
4. Fill in name and email
5. Click "Book Now"

## FILE STRUCTURE (Unchanged)
```
simple-booking/
├── includes/
│   ├── class-simple-booking.php (MODIFIED - added booking logic + AJAX)
│   ├── class-simple-booking-activator.php (MODIFIED - added DB table)
│   ├── class-simple-booking-deactivator.php
│   ├── class-simple-booking-i18n.php
│   ├── class-simple-booking-loader.php
│   └── index.php
├── admin/
│   ├── class-simple-booking-admin.php (MODIFIED - added menu + settings)
│   ├── index.php
│   ├── css/
│   │   └── simple-booking-admin.css (MODIFIED - added styling)
│   ├── js/
│   │   └── simple-booking-admin.js (MODIFIED)
│   └── partials/
│       └── simple-booking-admin-display.php (MODIFIED - added settings form)
├── public/
│   ├── class-simple-booking-public.php (MODIFIED - added shortcode)
│   ├── index.php
│   ├── css/
│   │   └── simple-booking-public.css (MODIFIED - added styling)
│   ├── js/
│   │   └── simple-booking-public.js (MODIFIED - added form handlers)
│   └── partials/
│       └── simple-booking-public-display.php (MODIFIED - added booking form)
├── languages/
├── simple-booking.php (NOT MODIFIED)
├── uninstall.php
└── README.txt
```

## PHASE ONE COMPLETE
All requirements implemented:
- ✅ Admin-defined weekly availability
- ✅ Fixed slot duration
- ✅ Frontend booking form
- ✅ Booking stored in custom table
- ✅ Double booking prevention
- ✅ No services/employees/payments/emails
- ✅ Respects existing architecture
- ✅ WordPress coding standards
- ✅ Minimal and functional

## NEXT STEPS
Awaiting instructions for Phase Two.
