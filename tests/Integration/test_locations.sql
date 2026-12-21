-- TEST DATA ONLY. These are not real AMU places. Never import into a real system.
START TRANSACTION;
INSERT INTO campus_locations (location_name, location_code, location_type)
VALUES ('TEST Campus', 'TEST-CAMPUS', 'campus');
SET @campus = LAST_INSERT_ID();
INSERT INTO campus_locations (parent_location_id, location_name, location_code, location_type)
VALUES (@campus, 'TEST Building A', 'TEST-BLD-A', 'building');
SET @building = LAST_INSERT_ID();
INSERT INTO campus_locations (parent_location_id, location_name, location_code, location_type)
VALUES (@building, 'TEST Room 101', 'TEST-RM-101', 'room');
COMMIT;
