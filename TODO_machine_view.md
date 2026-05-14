# Machine Unit Dashboard UI Upgrade Plan

**Information Gathered:**
Current show.blade.php has washer/dryer cards with status badges, conditional buttons, current order info. Missing: breadcrumb header, progress bar, refined styling per spec, 'Start New Load' text, button group.

**Plan:**
1. Update resources/views/staff/machines/show.blade.php:
  - Add breadcrumb + title + timestamp/refresh header
  - Refine cards: shadow-sm, light card-header, large status badge fs-1, progress bar for Ongoing
  - Update buttons: 'Start New Load', button group (.btn-group)
  - Mobile-responsive col-md-6, standard spacing

**Dependent Files:**
resources/views/staff/machines/show.blade.php

**Followup steps:**
1. php artisan view:clear
2. Test /staff/machines/1 → clean UI
3. Check mobile view

Proceed with edit?
