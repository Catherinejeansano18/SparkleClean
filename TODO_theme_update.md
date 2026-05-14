# SparkleClean Theme Update TODO

## Status: In Progress

## Plan Summary:
Update all SparkleClean pages to have a consistent, modern, professional theme using:
- Primary Color: Deep Blue (#0d6efd) + Clean Teal (#20c997)
- Font: 'Poppins' from Google Fonts
- Cards: border-radius: 15px, soft shadows

## Steps:

### Step 1: Kiosk Self-Service Page (kiosk/index.blade.php)
- [x] Rewrite with consistent Deep Blue (#0d6efd) + Teal (#20c997) theme
- [x] Add Cart sidebar styles with real-time total price calculation
- [x] Implement pill-shaped quantity toggles (+/-) using teal colors
- [x] Large touch-friendly service buttons (Wash, Dry, Fold)
- [x] Add Bootstrap Icons integration
- [x] Use Poppins font

### Step 2: Customer Tracking Page (kiosk/track.blade.php)
- [x] Update to consistent Deep Blue/Teal theme
- [x] Minimalist centered search card
- [x] Horizontal stepper with washing machine/dryer icons
- [x] High-contrast text for mobile readability
- [x] Use Bootstrap Icons

### Step 3: Staff Dashboard (staff/dashboard.blade.php)
- [x] Update status badges to: Pending=bg-warning, Washing=bg-info, Ready=bg-success
- [x] Ensure Bootstrap Icons are used throughout
- [x] Compact action buttons with icons
- [x] Verify consistent card styling (15px radius)

### Step 4: Kiosk Success Page (kiosk/success.blade.php)
- [x] Update to consistent theme colors
- [x] Use same styling as other pages

### Step 5: Admin Layout Fix
- [x] Fixed CSS syntax issues in admin.blade.php
- [x] Cleaned up sidebar structure
- [x] Simplified navigation without complex accordions

## Files Modified:
1. `resources/views/kiosk/index.blade.php` - DONE
2. `resources/views/kiosk/track.blade.php` - DONE
3. `resources/views/staff/dashboard.blade.php` - DONE
4. `resources/views/kiosk/success.blade.php` - DONE
5. `resources/views/layouts/admin.blade.php` - DONE

## Theme Complete!
