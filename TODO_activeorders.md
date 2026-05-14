# Active Orders Management Plan

**Information Gathered:**
- Existing OrderController.php has basic create/store (no machine_id/special_notes, no smart machines)
- routes/web.php has /orders/create & /orders/store
- staff/dashboard.blade.php has modal linking route('orders.store')
- order/create.blade.php exists but standalone (not dashboard-integrated)
- User request: ActiveOrdersController, active-orders.blade.php table + smart machine dropdown (status emojis, disable busy), JS total_price = weight*60

**Plan:**
1. [x] Create app/Http/Controllers/ActiveOrdersController.php:
  - index(): fetch non-completed orders + machines w/ status for dropdown
  - store(): validate all fields, DB::transaction update order + machine status 'Ongoing'
2. [x] Update routes/web.php: /active-orders GET/POST → ActiveOrdersController
3. [x] Create resources/views/staff/active-orders.blade.php: table + '+ New Intake' modal w/ smart dropdown JS
4. [x] Update sidebar layouts/admin.blade.php: add Active Orders link
5. [x] Update staff/dashboard.blade.php: replace modal with link to /active-orders
6. Add migration if needed (order.machine_id)

**Dependent Files:**
app/Http/Controllers/ActiveOrdersController.php (new), routes/web.php, resources/views/staff/active-orders.blade.php (new), layouts/admin.blade.php, staff/dashboard.blade.php

**Followup:**
php artisan make:migration add_machine_id_to_orders, migrate, view:clear, test /active-orders

Proceed?
