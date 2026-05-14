# Machine Assignment Plan

**Information Gathered:**
- Machines table: name, status, current_order_id, unit_id (migration)
- Seeder creates Washer1/Dryer1 unit_id=1 etc.
- show.blade.php expects $washer, $dryer from firstWhere name match
- InventoryController for supplies, separate from machines
- Raw PHP in header = view compilation/cache issue (cleared multiple times)

**Plan:**
1. Fix washer/dryer detection (case-insensitive)
2. Add assign machine to unit form/route in inventory or new controller
3. Add brand/capacity to machines migration/model if needed

**Files:**
- StaffMachineController.php (detection fix)
- New: routes/web.php machine assign
- New: MachineAssignmentController or extend InventoryController

**Proceed?**
