# FIX IT database setup (XAMPP)

1. In the XAMPP Control Panel, start Apache and MySQL.
2. Open http://localhost/phpmyadmin
3. Create a new, empty database named `fixit`, collation `utf8mb4_unicode_ci`.
4. Click `fixit`, then Import `database/schema.sql`.
5. With `fixit` selected, Import `database/seed.sql`.
6. Optional test data: Import `tests/Integration/test_locations.sql` (once).
7. Open the SQL tab, paste `tests/Integration/verify_database.sql`, run it.

Expected: tables 16, InnoDB + utf8mb4 16, foreign keys 25, unique rules 14,
roles 3, statuses 9, categories 8, new checks 2.

## Only if you already imported the OLD schema.sql
Do not import schema.sql again. Run these once in the SQL tab:

```sql
ALTER TABLE maintenance_requests
  ADD CONSTRAINT chk_requests_title_not_blank CHECK (title REGEXP '[^[:space:]]');
ALTER TABLE request_assignments
  ADD CONSTRAINT chk_assignments_end_after_start CHECK (ended_at IS NULL OR ended_at >= assigned_at);
```

If anything fails, stop and keep the exact error message.
