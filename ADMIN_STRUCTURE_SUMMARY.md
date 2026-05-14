# SparkleClean Admin Dashboard Structure Summary

## 1. ROUTE ORGANIZATION

**Location:** [routes/web.php](routes/web.php)

### Admin Routes (Protected)
```php
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('dashboard', [\App\Http\Controllers\Admin\AdminDashboardController::class, 'index'])->name('dashboard');
    Route::resource('users', \App\Http\Controllers\Admin\UserController::class)->only(['index', 'create', 'store', 'edit', 'update']);
    Route::patch('users/{user}/toggle-status', [\App\Http\Controllers\Admin\UserController::class, 'toggleStatus'])->name('users.toggle-status');
});
```

**Key Routes:**
- `/admin/dashboard` - Admin dashboard (AdminDashboardController@index)
- `/admin/users` - Staff management (Resource controller)
- `/reports` - Reports view (ReportController@index)

**Route Prefixes:**
- Admin: `/admin/*` (requires `role:admin` middleware)
- Staff: `/staff/*` (for staff user operations)
- Public: `/kiosk/*` (public kiosk operations)

---

## 2. ADMIN CONTROLLER STRUCTURE

**Location:** [app/Http/Controllers/Admin/](app/Http/Controllers/Admin/)

### AdminDashboardController
- **File:** [AdminDashboardController.php](app/Http/Controllers/Admin/AdminDashboardController.php)
- **Method:** `index()`
- **Returns:** `admin.dashboard` view with stats:
  - `daily_revenue` - Sum of orders for today
  - `active_orders` - Count of non-completed orders
  - `low_stock` - Count of inventory items < 10 units
  - `new_customers` - Distinct customers created today
  - `weeklyData` - Orders and revenue grouped by date (last 7 days)
  - `serviceData` - Orders grouped by service_type
  - `activity` - Last 5 orders

### UserController
- **File:** [UserController.php](app/Http/Controllers/Admin/UserController.php)
- **Methods:**
  - `index()` - List all staff (role='staff')
  - `create()` - Show staff creation form
  - `store(Request)` - Create new staff with generated password
  - `edit(User)` - Edit staff form
  - `update(Request, User)` - Update staff details
  - `toggleStatus()` - Activate/deactivate staff

---

## 3. ADMIN VIEWS STRUCTURE

**Location:** [resources/views/admin/](resources/views/admin/)

### Existing Views:
- **dashboard.blade.php** - Main admin dashboard with 4 KPI cards + charts
  - Daily Revenue (₱)
  - Active Orders (count)
  - Low Stock Items (count)
  - New Customers (count)
  - Weekly Order Trends (line chart)
  - Service Type Distribution (pie chart)
  - Recent Orders activity feed

- **users/index.blade.php** - Staff directory with add/edit/toggle status
- **users/create.blade.php** - Create new staff form
- **users/edit.blade.php** - Edit staff form

### Layout:
- **layouts/admin.blade.php** - Admin layout template

---

## 4. MODELS FOR SALES & REPORTS

**Location:** [app/Models/](app/Models/)

### Primary Data Models:

#### User Model
```php
// Fields:
- id
- name
- email
- password (hashed)
- role (admin, staff)
- status (active, inactive)
- created_at, updated_at

// Methods:
- isActive(): bool
- isAdmin(): bool
```

#### Order Model
```php
// Fields:
- id
- customer_name
- service_type (Wash & Fold, Dry Clean, etc.)
- total_price (decimal 10,2)
- notes
- status (pending, processing, completed)
- weight
- phone
- machine_id
- created_at, updated_at

// Relationships:
- machine() -> belongsTo(Machine::class)
```

#### KioskOrder Model
```php
// Fields:
- id
- unique_id (SPK-YYYYMMDD-XXXX format)
- customer_name
- phone
- service_type (enum: Wash, Dry, Wash & Dry)
- addons (JSON - Fabcon, Detergent, Bleach quantities)
- total_price (decimal 10,2)
- actual_weight (decimal 10,2)
- status (enum - Pending Approval, etc.)
- created_at, updated_at

// Methods:
- generateUniqueId() - Create SPK-YYYYMMDD-XXXX IDs
- calculatePrice($serviceType, $addons) - Compute total price
```

#### Product Model
```php
// Fields:
- id
- name
- sku
- description
- quantity
- price (decimal)
- category
- created_at, updated_at

// Methods:
- getFormattedPriceAttribute() - Returns '$XX.XX' format
```

#### Machine Model
```php
// Fields:
- id
- name
- status (string)
- current_order_id (FK)
- unit_id
- created_at, updated_at

// Relationships:
- currentOrder() -> belongsTo(Order::class, 'current_order_id')

// Scopes:
- byUnit() -> orderBy('unit_id')->orderBy('name')
```

#### Inventory Model
```php
// Fields:
- id
- item_name
- stock_quantity
- unit
- description
- created_at, updated_at
```

---

## 5. EXISTING REPORTS FEATURE

**Location:** [app/Http/Controllers/ReportController.php](app/Http/Controllers/ReportController.php)

### Current Implementation:
```php
public function index()
{
    // Queries:
    - $totalRevenue = DB::table('orders')->sum('total_price')
    - $totalOrders = DB::table('orders')->count()
    - $lowStockCount = Inventory::where('stock_quantity', '<', 10)->count()
    - $recentOrders = DB::table('orders')->orderBy('created_at', 'desc')->limit(10)->get()
    
    // Returns: reports.index view
}
```

**View:** [resources/views/reports/index.blade.php](resources/views/reports/index.blade.php)
- KPI cards: Total Revenue, Orders Processed, Low Stock Items
- Recent Activity table (10 orders)
- Print functionality

---

## 6. MIDDLEWARE & AUTHENTICATION

**Authentication Flow:**
- `auth` middleware - Requires logged-in user
- `role:admin` middleware - Requires user with role='admin'
- `role:staff` middleware - Requires user with role='staff'

**User Roles:**
- `admin` - Full access to admin routes
- `staff` - Access to staff dashboard and order processing
- (No role) - Customer/Kiosk access

---

## 7. DATABASE TABLES USED FOR SALES/REPORTS

| Table | Primary Use | Key Columns |
|-------|------------|-------------|
| `orders` | Order management | id, customer_name, service_type, total_price, status, created_at |
| `kiosk_orders` | Kiosk orders | id, unique_id, customer_name, service_type, total_price, status, created_at |
| `users` | User management | id, name, email, role, status |
| `machines` | Machine status | id, name, status, current_order_id, unit_id |
| `products` | Inventory products | id, name, price, quantity, category |
| `inventories` | Stock tracking | id, item_name, stock_quantity, unit |

---

## 8. CURRENT DASHBOARD KPIs

The admin dashboard currently tracks:
1. **Daily Revenue** - Sum of `orders.total_price` where `created_at` = today
2. **Active Orders** - Count of orders where `status != 'completed'`
3. **Low Stock** - Count of inventory items where `stock_quantity < 10`
4. **New Customers** - Distinct count of `customer_name` created today

**Charts:**
- Weekly trends (orders count + revenue by date, last 7 days)
- Service type distribution (pie chart by order service_type)

---

## 9. RECOMMENDED STRUCTURE FOR SALES/REPORT FEATURES

### New Routes to Add:
```php
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    // Sales Reports
    Route::get('sales', [SalesReportController::class, 'index'])->name('sales.index');
    Route::get('sales/export', [SalesReportController::class, 'export'])->name('sales.export');
    
    // Detailed Reports
    Route::get('reports/revenue', [AnalyticsController::class, 'revenue'])->name('reports.revenue');
    Route::get('reports/orders', [AnalyticsController::class, 'orders'])->name('reports.orders');
    Route::get('reports/customers', [AnalyticsController::class, 'customers'])->name('reports.customers');
});
```

### New Controllers:
- [app/Http/Controllers/Admin/SalesReportController.php](app/Http/Controllers/Admin/SalesReportController.php)
- [app/Http/Controllers/Admin/AnalyticsController.php](app/Http/Controllers/Admin/AnalyticsController.php)

### New Views:
- [resources/views/admin/sales/index.blade.php](resources/views/admin/sales/index.blade.php)
- [resources/views/admin/sales/report.blade.php](resources/views/admin/sales/report.blade.php)
- [resources/views/admin/analytics/revenue.blade.php](resources/views/admin/analytics/revenue.blade.php)

### Suggested Queries:
```php
// Daily sales trend
Order::selectRaw('DATE(created_at) as date, COUNT(*) as orders, SUM(total_price) as revenue')
    ->whereBetween('created_at', [$startDate, $endDate])
    ->groupBy('date')
    ->get();

// Sales by service type
Order::selectRaw('service_type, COUNT(*) as count, SUM(total_price) as revenue')
    ->groupBy('service_type')
    ->get();

// Top customers
Order::selectRaw('customer_name, COUNT(*) as orders, SUM(total_price) as total_spent')
    ->groupBy('customer_name')
    ->orderByDesc('total_spent')
    ->limit(10)
    ->get();
```

---

## 10. KEY FILES REFERENCE

| File | Purpose |
|------|---------|
| [routes/web.php](routes/web.php) | All route definitions |
| [app/Http/Controllers/Admin/AdminDashboardController.php](app/Http/Controllers/Admin/AdminDashboardController.php) | Dashboard data logic |
| [resources/views/admin/dashboard.blade.php](resources/views/admin/dashboard.blade.php) | Dashboard UI |
| [app/Models/Order.php](app/Models/Order.php) | Order data model |
| [database/migrations/2026_04_11_112321_create_orders_table.php](database/migrations/2026_04_11_112321_create_orders_table.php) | Orders table schema |

