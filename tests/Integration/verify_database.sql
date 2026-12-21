-- FIX IT: read-only database checks. Select the FIX IT database first.
SELECT VERSION() AS mariadb_version, @@sql_mode AS sql_mode;

SELECT 'tables (16)' AS check_name, COUNT(*) AS result
  FROM information_schema.tables
 WHERE table_schema = DATABASE() AND table_type = 'BASE TABLE'
UNION ALL SELECT 'InnoDB + utf8mb4 tables (16)', COUNT(*)
  FROM information_schema.tables
 WHERE table_schema = DATABASE() AND engine = 'InnoDB'
   AND table_collation = 'utf8mb4_unicode_ci'
UNION ALL SELECT 'foreign keys (25)', COUNT(*)
  FROM information_schema.referential_constraints
 WHERE constraint_schema = DATABASE()
UNION ALL SELECT 'unique rules (14)', COUNT(*)
  FROM information_schema.table_constraints
 WHERE table_schema = DATABASE() AND constraint_type = 'UNIQUE'
UNION ALL SELECT 'roles (3)', COUNT(*) FROM roles
UNION ALL SELECT 'statuses (9)', COUNT(*) FROM request_statuses
UNION ALL SELECT 'categories (8)', COUNT(*) FROM maintenance_categories;

SELECT 'new checks (2)' AS check_name, COUNT(*) AS result
  FROM information_schema.check_constraints
 WHERE constraint_schema = DATABASE()
   AND constraint_name IN ('chk_requests_title_not_blank', 'chk_assignments_end_after_start');
