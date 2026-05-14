# SparkleClean Code Quality Analysis Report
**Generated:** May 6, 2026  
**Analysis Scope:** Controllers, Models, Routes, Migrations, Views  
**Status:** Application has critical runtime-breaking issues

---

## Executive Summary
The application has **11 critical/major issues** that will cause runtime failures or data corruption. The most severe issues are:
1. **Database schema mismatches** - Models expect columns that don't exist in migrations
2. **Scope method syntax error** in Machine model
3. **Malformed/duplicate files** causing file system confusion
4. **Migration order dependency** preventing database initialization

**Estimated Impact:** Application cannot fully initialize database or will crash when trying to use Order/Machine features.

---

## CRITICAL ISSUES

### 1. **Machine Model - Incorrect Scope Syntax** 
**Severity:** CRITICAL  
**File:** [app/Models/Machine.php](app/Models/Machine.php#L14)  
**Line:** 14  
**Issue:** Scope method incorrectly defined with `static` keyword:
```php
public static function scopeByUnit($query)  // ❌ WRONG
```

**Problem:** Laravel scopes must not be static. This will cause "Call to undefined method" errors when the scope is used.

**Used by:** 
- [StaffDashboardController.php](app/Http/Controllers/StaffDashboardController.php#L50) - `Machine::byUnit()`
- [StaffMachineController.php](app/Http/Controllers/StaffMachineController.php#L6) - `Machine::byUnit()`

**Fix:** Remove `static` keyword:
```php
public function scopeByUnit($query)  // ✅ CORRECT
```

---

### 2. **Order Migration Missing Required Columns**
**Severity:** CRITICAL  
**File:** [database/migrations/2026_04_11_112321_create_orders_table.php](database/migrations/2026_04_11_112321_create_orders_table.php)  
**Issue:** Orders table is missing columns that the Order model expects:

| Column | Used By | Status |
|--------|---------|--------|
| `weight` | [Order model $fillable](app/Models/Order.php#L18), [OrderController store()](app/Http/Controllers/OrderController.php#L43), [ActiveOrdersController store()](app/Http/Controllers/ActiveOrdersController.php#L59) | **MISSING** ❌ |
| `machine_id` | [Order model $fillable](app/Models/Order.php#L18), [ActiveOrdersController store()](app/Http/Controllers/ActiveOrdersController.php#L65), [Order->machine() relationship](app/Models/Order.php#L26) | **MISSING** ❌ |
| `phone` | [Order model $fillable](app/Models/Order.php#L17) | **MISSING** ❌ |

**Impact:** 
- Attempting to create orders will silently fail or cause mass assignment exceptions
- `$order->weight` will be NULL
- `$order->machine_id` will be NULL
- Relationship `$order->machine()` will fail

**Database Schema Mismatch:**
```
Order Model expects:
  - id, customer_name, service_type, total_price, notes, status
  + weight, machine_id, phone        // ← THESE ARE MISSING
  + created_at, updated_at

Actual 2026_04_11_112321 Migration creates:
  - id, customer_name, service_type, total_price, notes, status
  - created_at, updated_at            // ← Missing weight, machine_id, phone
```

**Fix:** Create migration with missing columns or update existing migration (if not yet run):
```php
$table->decimal('weight', 8, 2)->nullable();
$table->unsignedBigInteger('machine_id')->nullable()->foreign('id')->references('id')->on('machines');
$table->string('phone', 20)->nullable();
```

---

### 3. **Machine-to-Order Foreign Key Missing**
**Severity:** CRITICAL  
**Files:** 
- [database/migrations/2024_12_02_000000_create_machines_table.php](database/migrations/2024_12_02_000000_create_machines_table.php#L12)
- [app/Models/Machine.php](app/Models/Machine.php#L28-L32)

**Issue:** Machines table has `current_order_id` column but no foreign key constraint:
```php
$table->unsignedBigInteger('current_order_id')->nullable();  // ❌ No FK constraint
```

**Problem:**
- Database has no referential integrity
- Can delete orders that are referenced by machines
- Orphaned `current_order_id` values will accumulate

**Machine Model Relationship expects FK:**
```php
public function currentOrder()
{
    return $this->belongsTo(Order::class, 'current_order_id');
}
```

**Fix:** Add foreign key constraint:
```php
$table->unsignedBigInteger('current_order_id')->nullable();
$table->foreign('current_order_id')->references('id')->on('orders')->onDelete('set null');
```

---

### 4. **Migration Execution Order Violation**
**Severity:** CRITICAL  
**Timeline Issue:**
- **2024_12_02** - Machines table created (with `current_order_id` unsignedBigInteger)
- **2026_04_11** - Orders table created (2 years later!)

**Problem:** If migrations are run sequentially:
- Machines table created first ✓
- Machines tries to reference Orders table that doesn't exist yet ✗
- If foreign key exists, migration fails
- If foreign key is missing (current state), orphan data is possible

**Files:** 
- [database/migrations/2024_12_02_000000_create_machines_table.php](database/migrations/2024_12_02_000000_create_machines_table.php)
- [database/migrations/2026_04_11_112321_create_orders_table.php](database/migrations/2026_04_11_112321_create_orders_table.php)

**Fix:** Either:
1. Rename machines migration to `2026_04_10_...` (before orders)
2. Or move orders migration earlier: `2024_12_01_...`

---

## MAJOR ISSUES

### 5. **Empty Duplicate Controller File**
**Severity:** MAJOR  
**File:** [app/Http/Controllers/KioskController..php](app/Http/Controllers/KioskController..php)  
**Issue:** Duplicate file with two dots in name (`KioskController..php`), completely empty

**Impact:** 
- Confusing for developers
- Potential autoloading conflicts
- Takes up disk space
- Should not exist

**Fix:** Delete this file (it's a duplicate of `KioskController.php`)

---

### 6. **Empty Duplicate Middleware File**
**Severity:** MAJOR  
**File:** [app/Http/Middleware/RoleMiddleware..php](app/Http/Middleware/RoleMiddleware..php)  
**Issue:** Duplicate file with two dots in name (`RoleMiddleware..php`), completely empty

**Impact:**
- Confusing for developers  
- Potential autoloading conflicts
- Should not exist

**Fix:** Delete this file (it's a duplicate of `RoleMiddleware.php`)

---

### 7. **Malformed View Files - Incomplete/Corrupted Filenames**
**Severity:** MAJOR  
**Files Found:**

| Path | Status | Issue |
|------|--------|-------|
| [resources/views/kiosk/index.bla](resources/views/kiosk/index.bla) | EMPTY | Truncated filename (missing `.php`) |
| [resources/views/layouts/admin.bla](resources/views/layouts/admin.bla) | EMPTY | Truncated filename (missing `.php`) |
| [resources/views/layouts/admin.blade..php](resources/views/layouts/admin.blade..php) | EMPTY | Double-dot syntax error |
| [resources/views/staff/orders.bla](resources/views/staff/orders.bla) | EMPTY | Truncated filename |
| [resources/views/staff/orders.bla de. php](resources/views/staff/orders.bla%20de.%20php) | EMPTY | Malformed filename with spaces |
| [resources/views/staff/orders.bla de.php](resources/views/staff/orders.bla%20de.php) | EMPTY | Malformed filename with spaces |

**Impact:**
- View rendering will fail if routes try to load these
- Blade template engine will error when accessing malformed paths
- All files are empty, so they contain no valid code

**Fix:** Delete all malformed files:
- `resources/views/kiosk/index.bla`
- `resources/views/layouts/admin.bla`
- `resources/views/layouts/admin.blade..php`
- `resources/views/staff/orders.bla`
- `resources/views/staff/orders.bla de. php`
- `resources/views/staff/orders.bla de.php`

The correct files already exist:
- ✓ `resources/views/kiosk/index.blade.php`
- ✓ `resources/views/layouts/admin.blade.php`
- ✓ `resources/views/staff/orders.blade.php`

---

### 8. **Phone Column Missing From Orders Migration**
**Severity:** MAJOR  
**Files:**
- Order model: [app/Models/Order.php](app/Models/Order.php#L17) - includes `'phone'` in `$fillable`
- ActiveOrdersController: [app/Http/Controllers/ActiveOrdersController.php](app/Http/Controllers/ActiveOrdersController.php#L49) - validates `'phone_number'`
- Migration: [database/migrations/2026_04_11_112321_create_orders_table.php](database/migrations/2026_04_11_112321_create_orders_table.php) - NO phone column

**Issue:** Phone data cannot be properly stored on orders

**Fix:** Add to migration:
```php
$table->string('phone', 20)->nullable();
```

---

## MEDIUM ISSUES

### 9. **Phone Field Name Inconsistency**
**Severity:** MEDIUM  
**File:** [app/Http/Controllers/ActiveOrdersController.php](app/Http/Controllers/ActiveOrdersController.php#L49-L65)

**Issue:** Validation uses `phone_number` but model uses `phone`:
```php
// Line 49: Validation
$validated = $request->validate([
    'phone_number' => 'nullable|string|max:20',  // ← Validates 'phone_number'
    ...
]);

// Line 59: Store (incorrect field)
'notes' => $validated['phone_number'] ? "Phone: {$validated['phone_number']} | Notes: {$validated['special_notes']}" : ...
```

**Better approach:** Either:
1. Rename field to `phone` in validation and store in `phone` column
2. Or map `phone_number` → `phone` in notes (current approach is inconsistent)

---

### 10. **CustomerController Using Direct DB Queries Instead of Models**
**Severity:** MEDIUM  
**File:** [app/Http/Controllers/CustomerController.php](app/Http/Controllers/CustomerController.php#L15-L18)

**Issue:**
```php
// ❌ Not using Order model
$order = DB::table('orders')->where('id', $search)->first();

// ✅ Should be:
$order = Order::find($search);
```

**Impact:**
- Cannot use model relationships
- Missing property casting
- Less maintainable code

**Fix:** Use Order model instead of DB::table()

---

### 11. **DashboardController Missing Implementation**
**Severity:** MEDIUM  
**File:** [app/Http/Controllers/DashboardController.php](app/Http/Controllers/DashboardController.php)

**Issue:** Controller is minimal and basic:
```php
public function index() {
    $orders = Order::all(); // Gets ALL orders - performance issue
    return view('dashboard', compact('orders'));
}
```

**Problems:**
- Loads all orders without pagination
- No filtering by date or status
- Performance will degrade with large datasets
- Dashboard view may not handle huge result sets

---

## MINOR ISSUES

### 12. **Unused PaymentController**
**Severity:** MINOR  
**File:** [app/Http/Controllers/PaymentController.php](app/Http/Controllers/PaymentController.php)

**Issue:** Controller exists but is completely empty
```php
class PaymentController extends Controller
{
    //
}
```

**Impact:** Dead code, confuses developers about payment processing flow

---

### 13. **ReportController Using Mixed Approaches**
**Severity:** MINOR  
**File:** [app/Http/Controllers/ReportController.php](app/Http/Controllers/ReportController.php)

**Issue:** Inconsistent data fetching:
```php
// DB query for orders
$totalRevenue = DB::table('orders')->sum('total_price') ?? 0;
$totalOrders = DB::table('orders')->count();
$recentOrders = DB::table('orders')->orderBy('created_at', 'desc')->limit(10)->get();

// Model query for inventory
$lowStockCount = \App\Models\Inventory::where('stock_quantity', '<', 10)->count();
```

**Better:** Use Order model consistently:
```php
$totalRevenue = Order::sum('total_price') ?? 0;
$totalOrders = Order::count();
$recentOrders = Order::latest()->limit(10)->get();
```

---

### 14. **Missing Inventory Relationships**
**Severity:** MINOR  
**File:** [app/Models/Inventory.php](app/Models/Inventory.php)

**Issue:** No model relationships defined, but relationships likely exist conceptually
- Should have `products()` relationship
- Should have `orders()` relationship through products

**Impact:** Cannot traverse relationships: `$inventory->products` will fail

---

### 15. **KioskOrder Model Casts Incomplete**
**Severity:** MINOR  
**File:** [app/Models/KioskOrder.php](app/Models/KioskOrder.php#L20-L23)

**Issue:** Status should be cast as enum or constrained:
```php
protected $casts = [
    'addons' => 'array',
    'total_price' => 'decimal:2',
    // Missing: 'status' => ? 
];
```

**Better:**
```php
'status' => 'string', // or use Enum in Laravel 8.1+
```

---

## RECOMMENDATIONS

### Immediate Actions (Critical - Do First):
1. **Fix Machine model scope** - Remove `static` keyword on line 14
2. **Create migration for missing Order columns** - Add `weight`, `machine_id`, `phone`
3. **Delete duplicate files:**
   - `app/Http/Controllers/KioskController..php`
   - `app/Http/Middleware/RoleMiddleware..php`
   - All 6 malformed view files
4. **Fix migration order** - Rename machines migration to `2026_04_10_...`
5. **Add foreign key** - Machines → Orders relationship in migration

### Short-term (Before Production):
6. Verify all views render correctly
7. Test Order creation workflow end-to-end
8. Test Machine assignment workflow
9. Run `php artisan migrate:fresh --seed` to validate new migrations
10. Add comprehensive error handling

### Long-term (Code Quality):
11. Replace all `DB::table()` queries with models
12. Add unit tests for model relationships
13. Implement pagination in DashboardController
14. Remove PaymentController or implement it
15. Add validation exception handling in controllers
16. Document the weight calculation logic (weight * 60 = total_price)

---

## Database Schema Recommendations

### Suggested additions to Orders table:
```php
// In a new migration (e.g., 2026_05_06_add_missing_columns_to_orders.php)
Schema::table('orders', function (Blueprint $table) {
    $table->decimal('weight', 8, 2)->nullable()->after('status');
    $table->string('phone', 20)->nullable()->after('customer_name');
    $table->unsignedBigInteger('machine_id')->nullable()->after('weight');
    
    // Add foreign key for referential integrity
    $table->foreign('machine_id')
        ->references('id')
        ->on('machines')
        ->onDelete('set null');
});
```

---

## Testing Checklist

- [ ] Run migrations fresh: `php artisan migrate:fresh`
- [ ] Verify orders table has all required columns
- [ ] Test order creation via OrderController
- [ ] Test active orders functionality in ActiveOrdersController
- [ ] Test machine assignment workflow
- [ ] Verify staff dashboard loads without errors
- [ ] Check admin dashboard displays correct stats
- [ ] Test kiosk order creation and tracking
- [ ] Verify all relationships work: `$order->machine()`, `$machine->currentOrder()`

---

**Report Generated:** 2026-05-06  
**Analyzed Files:** 25+ controllers, models, migrations, and views  
**Analysis Tool:** Automated code quality analysis
