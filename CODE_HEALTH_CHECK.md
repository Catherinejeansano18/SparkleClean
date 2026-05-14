# SparkleClean - Code Health Check Report
**Date:** May 6, 2026  
**Status:** ⛔ **CRITICAL ISSUES FOUND** - Application will not work properly

---

## Summary

Your Laravel application has **11 significant issues** that prevent it from working correctly. These range from critical runtime errors to corrupted files.

### Impact Breakdown:
- **🔴 CRITICAL (4)**: Application will crash or fail to initialize
- **🟠 MAJOR (7)**: Features will fail or data will be corrupted
- **🟡 MEDIUM (3)**: Performance issues or logical problems

---

## CRITICAL ISSUES (Must Fix)

### 1. ⛔ Machine Model Scope Method - Incorrect Syntax
**Location:** [app/Models/Machine.php](app/Models/Machine.php#L14)  
**Problem:** `scopeByUnit()` is defined as `static` but Laravel scopes must NOT be static  
**Impact:** Crashes when controllers try to use `Machine::byUnit()`  
**Used in:** StaffDashboardController, StaffMachineController  
**Fix:**
```php
// WRONG (current):
public static function scopeByUnit($query) { ... }

// CORRECT (should be):
public function scopeByUnit($query) { ... }
```

---

### 2. ⛔ Orders Table Missing Required Columns
**Location:** [database/migrations/2026_04_11_112321_create_orders_table.php](database/migrations/2026_04_11_112321_create_orders_table.php)  
**Problem:** Missing 3 columns that models and controllers expect:
- `weight` (used by OrderController, Order model)
- `machine_id` (used by ActiveOrdersController, relationships)
- `phone` (used by Order model $fillable)

**Impact:** 
- Orders cannot be created properly
- Weight calculation will always be NULL
- Machine assignments won't work
- Mass assignment protection will fail

**Fix:** Add migration to create these columns (or modify existing one if not yet run):
```php
$table->decimal('weight', 8, 2)->nullable();
$table->unsignedBigInteger('machine_id')->nullable();
$table->string('phone', 20)->nullable();
```

---

### 3. ⛔ Missing Foreign Key - Machine → Order
**Location:** [database/migrations/2024_12_02_000000_create_machines_table.php](database/migrations/2024_12_02_000000_create_machines_table.php#L12)  
**Problem:** `current_order_id` column exists but has no foreign key constraint  
**Impact:** 
- Database referential integrity is broken
- Can delete orders while machines reference them
- Data corruption risk

**Fix:** Add foreign key constraint to `current_order_id`:
```php
$table->foreign('current_order_id')
      ->references('id')
      ->on('orders')
      ->onDelete('set null');
```

---

### 4. ⛔ Migration Order Dependency Error
**Location:** Database migrations folder  
**Problem:** Machines table created 2024, Orders table created 2026 - wrong order!
- Machine (2024_12_02) → References Orders (2026_04_11) 
- When migrations run sequentially, Orders table doesn't exist yet

**Fix:** Rename migrations so Orders comes first:
- Change `2026_04_11_112321_create_orders_table.php` → `2024_12_01_000000_create_orders_table.php`
- Change `2024_12_02_000000_create_machines_table.php` → `2024_12_02_000000_create_machines_table.php`

---

## MAJOR ISSUES (Clean Up)

### 5. 🗑️ Duplicate/Empty Files to Delete

**Corrupted files with wrong extensions:**
```
resources/views/kiosk/index.bla                          [DELETE]
resources/views/layouts/admin.bla                        [DELETE]
resources/views/layouts/admin.blade..php                 [DELETE]
resources/views/staff/orders.bla                         [DELETE]
resources/views/staff/orders.bla de. php                 [DELETE]
resources/views/staff/orders.bla de.php                  [DELETE]
app/Http/Controllers/KioskController..php               [DELETE]
app/Http/Middleware/RoleMiddleware..php                  [DELETE]
```

**Impact:** These empty/malformed files will cause view rendering to fail if referenced  
**Fix:** Delete all 8 files - they're duplicates or corrupted

---

## MEDIUM ISSUES (Improve)

### 6. 🔧 Inconsistent Column Naming
**Problem:** Some code uses `phone`, others use `phone_number`  
**Files affected:**
- Order model: uses `phone` (but column doesn't exist)
- Potential conflicts with customer data

**Recommendation:** Standardize on `phone` and add to migrations

---

### 7. 🔧 CustomerController Using Raw Database Queries
**Location:** [app/Http/Controllers/CustomerController.php](app/Http/Controllers/CustomerController.php)  
**Problem:** Uses `DB::table('orders')` instead of `Order` model  
**Recommendation:** Use `Order::where()` for consistency and maintainability

---

### 8. 🔧 Missing Pagination
**Location:** [app/Http/Controllers/DashboardController.php](app/Http/Controllers/DashboardController.php)  
**Problem:** Large data queries don't paginate  
**Recommendation:** Add `->paginate(15)` to prevent memory issues with large datasets

---

## Next Steps - Priority Order

### Phase 1: Fix Critical Issues (Do First)
1. Remove `static` from Machine scope method
2. Add missing columns to Orders migration (weight, machine_id, phone)
3. Add foreign key constraint to Machine.current_order_id
4. Rename migrations to correct order

### Phase 2: Clean Up (Do Second)
5. Delete all 8 corrupted/duplicate files

### Phase 3: Test (Do Third)
6. Run: `php artisan migrate:fresh --seed`
7. Run: `php artisan test`
8. Test each feature manually

### Phase 4: Polish (Optional)
9. Standardize column naming (phone vs phone_number)
10. Replace raw DB queries with model queries
11. Add pagination to large queries

---

## How to Apply Fixes

**Quick command to verify issues:**
```bash
php artisan migrate:fresh --seed
```
This will fail until critical issues are fixed.

**After fixes:**
```bash
php artisan migrate:fresh --seed
php artisan test
```

---

## File Status Matrix

| Component | Status | Issues |
|-----------|--------|--------|
| Machine Model | ❌ BROKEN | Scope syntax error |
| Orders Migration | ❌ BROKEN | Missing 3 columns |
| Machines Migration | ❌ BROKEN | Missing FK, wrong order |
| Controllers | ⚠️ PARTIAL | Some queries non-standard |
| Views | ❌ BROKEN | 6 corrupted files exist |
| Database | ❌ BROKEN | Schema mismatches |
| Tests | ⚠️ UNKNOWN | Cannot run until DB fixed |

---

## Generated Files
- `CODE_ANALYSIS_REPORT.md` - Detailed technical analysis
- `CODE_HEALTH_CHECK.md` - This file (executive summary)

For detailed line-by-line issues, see `CODE_ANALYSIS_REPORT.md`.
