# SIMPLE BOOKING - QUICK START GUIDE

## Installation & Activation

1. Go to WordPress Admin > Plugins
2. Find "booking system" (Simple Booking)
3. Click "Activate"
   - Database table `wp_simple_bookings` is created automatically

## Admin Configuration

1. Go to WordPress Admin > **Bookings** (new menu item)
2. Configure settings:
   - **Working Days**: Select which days accept bookings (checkboxes)
   - **Start Time**: When availability begins (default: 09:00)
   - **End Time**: When availability ends (default: 17:00)
   - **Slot Duration**: Booking duration in minutes (default: 30)
3. Click "Save Changes"

## Frontend Setup

1. Create or edit a Page/Post
2. Add the shortcode: `[simple_booking]`
3. Publish the page
4. Visit the page to see the booking form

## How Customers Book

1. Select a **Date** (today or future)
2. Available **Time slots** load automatically
3. Enter **Name**
4. Enter **Email**
5. Click **Book Now**
6. See success/error message

## Database Structure

Table: `wp_simple_bookings`

| Column | Type | Notes |
|--------|------|-------|
| id | BIGINT | Primary key, auto-increment |
| booking_date | DATE | Format: YYYY-MM-DD |
| booking_time | TIME | Format: HH:MM:SS |
| name | VARCHAR | Customer name |
| email | VARCHAR | Customer email |
| created_at | DATETIME | Booking creation time |

**Unique Constraint**: Only one booking per date+time combination

## Admin Menu

**Location**: WordPress Admin > Bookings

**Settings Tab**:
- Working Days (checkboxes for Monday through Sunday)
- Start Time (e.g., 09:00)
- End Time (e.g., 17:00)
- Slot Duration in minutes (e.g., 30)

All settings are saved to WordPress Options table.

## Technical Details

### Hooks Used
- `register_activation_hook` - Setup database
- `admin_menu` - Create admin page
- `admin_init` - Register settings
- `init` - Register shortcode
- AJAX hooks for form interaction

### Security Features
- Nonce verification on all AJAX requests
- Input sanitization (text, email)
- SQL injection prevention (prepared statements)
- CSRF protection

### API Endpoints (AJAX)

**Action**: `get_available_slots`
- POST parameter: `date` (YYYY-MM-DD)
- Response: JSON with `slots` array of times (HH:MM:SS)

**Action**: `submit_booking`
- POST parameters: `date`, `time`, `name`, `email`, `nonce`
- Response: JSON success/error with message

## Troubleshooting

**No time slots showing?**
- Check admin settings: is the selected date a working day?
- Verify start/end times are configured
- Ensure slot duration is set

**Can't save settings?**
- Verify you have admin permissions
- Clear browser cache
- Try refreshing the page

**Bookings not being saved?**
- Check browser console for AJAX errors
- Verify nonce is being sent
- Check database connection

## Defaults (if not configured)
- Start Time: 09:00
- End Time: 17:00
- Slot Duration: 30 minutes
- Working Days: None (must be selected by admin)

## Next Steps

For Phase Two development, see `PHASE_ONE_IMPLEMENTATION.md`

---

**Plugin Version**: 1.0.0  
**Text Domain**: simple-booking  
**Database Prefix**: `wp_` (or your custom prefix)
