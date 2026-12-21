SET time_zone = '+00:00';

-- ============================================================
-- FIX IT
-- DATABASE SEED DATA

-- ============================================================
-- FIX IT
-- DATABASE SEED DATA
-- Approved reference data only
-- ============================================================

START TRANSACTION;

-- 1. SYSTEM ROLES
INSERT IGNORE INTO roles (role_name, description)
VALUES
('requester', 'AMU user who submits maintenance requests'),
('administrator', 'Authorized system administrator'),
('technician', 'Authorized maintenance technician');


-- 2. REQUEST STATUSES
INSERT IGNORE INTO request_statuses (status_name, description)
VALUES
('submitted', 'Request submitted by requester'),
('under_review', 'Request being reviewed by administrator'),
('approved', 'Request approved and awaiting assignment'),
('rejected', 'Request rejected by administrator'),
('assigned', 'Request assigned to a technician'),
('in_progress', 'Maintenance work is in progress'),
('on_hold', 'Maintenance work temporarily paused'),
('completion_submitted', 'Technician submitted work for verification'),
('completed', 'Completion verified by administrator');


-- 3. MAINTENANCE CATEGORIES
INSERT IGNORE INTO maintenance_categories
(category_name, description, is_active)
VALUES
('Electricity', 'Electrical installations and power problems', TRUE),
('Water Supply', 'Water supply and plumbing problems', TRUE),
('Classroom Maintenance', 'Classroom facilities and maintenance', TRUE),
('Dormitory Maintenance', 'Student dormitory maintenance', TRUE),
('Internet and Network', 'Internet connectivity and network problems', TRUE),
('Furniture', 'Desks, chairs, tables and other furniture', TRUE),
('Toilet and Sanitation', 'Toilet, drainage and sanitation problems', TRUE),
('Other Facilities', 'Other campus facility maintenance needs', TRUE);

COMMIT;