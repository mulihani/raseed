# Raseed System Documentation

This directory contains the technical reference for Raseed, an ink inventory management system. It is intended to help developers and AI assistants quickly understand the project structure, database, workflows, and extension points before making changes.

## Files

- [Overview](./01-overview.md)
- [Project Architecture](./02-architecture.md)
- [Database](./03-database.md)
- [Routes and Permissions](./04-routes-permissions.md)
- [Workflows](./05-workflows.md)
- [Services and Business Logic](./06-services-business-logic.md)
- [Views and Reports](./07-views-reports.md)
- [Development Guide](./08-development-guide.md)

## Notes for Developers and AI Assistants

- Read `01-overview.md` and then `02-architecture.md` before editing files.
- Central inventory logic lives in `app/Services/InventoryService.php`.
- Do not update inventory quantities directly in the database except during clear maintenance work. Use the service logic, or understand the effect on `warehouse_ink_stocks` first.
- Seeders that create supply, issue, or transfer records must also keep `warehouse_ink_stocks` synchronized. Prefer `InventoryService` for seeded inventory operations.
- `DatabaseSeeder` installs core system data. `DemoInventorySeeder` installs optional ink catalog and opening balance data.
- The dashboard summary counts inventory alerts globally per ink item across all warehouses. Stock alert pages can still show warehouse-level rows.
- Permissions are based on Spatie Laravel Permission, and permission names are used directly in `routes/web.php`.
- The main Bootstrap layout is `resources/views/layouts/app.blade.php`.
