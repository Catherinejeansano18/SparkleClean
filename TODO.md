# Machine Monitoring System

Status: Incomplete (Migration order/DB dependency issues)

**Current State:**
- Machines/Order models, controllers, routes, views exist
- Machine table created but incomplete (no unit_id; FK removed to fix)
- Sidebar shows machine units accordion (needs $machineUnitsArray data)
- Staff can view machines by unit, assign orders
- DB needs full fresh migrate+seed

**Issues:**
- Migration 2024_12_02_create_machines runs before 2026_04_11_create_orders (FK fails)
- Seeder tries unit_id before add_unit_id migration

**Plan:**
1. Rename migrations to proper order: machines after orders
2. Add FK back to Machine model/migrations
3. Complete migrate:fresh --seed
4. Pass machine units to layouts/admin.blade.php sidebar
5. Test staff assignment: Order status -> 'washing', Machine -> 'Ongoing'

**Files:** database/migrations/ dates, app/Http/Controllers/StaffDashboardController.php (pass data), etc.

Proceed?
