SET time_zone = '+00:00';

-- ============================================================
-- FIX IT
-- DATABASE SCHEMA
-- SECTION 1: FOUNDATION TABLES
-- Total approved tables: 16
-- Engine: InnoDB
-- Character set: utf8mb4
-- ============================================================

-- 1. ROLES
CREATE TABLE roles (
    role_id TINYINT UNSIGNED AUTO_INCREMENT,
    role_name VARCHAR(30) NOT NULL,
    description VARCHAR(255) NULL,

    PRIMARY KEY (role_id),
    UNIQUE KEY uq_roles_role_name (role_name)
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;


-- 2. REQUEST STATUSES
CREATE TABLE request_statuses (
    status_id TINYINT UNSIGNED AUTO_INCREMENT,
    status_name VARCHAR(30) NOT NULL,
    description VARCHAR(255) NULL,

    PRIMARY KEY (status_id),
    UNIQUE KEY uq_request_statuses_status_name (status_name)
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;


-- 3. MAINTENANCE CATEGORIES
CREATE TABLE maintenance_categories (
    category_id INT UNSIGNED AUTO_INCREMENT,
    category_name VARCHAR(100) NOT NULL,
    description VARCHAR(255) NULL,
    is_active BOOLEAN NOT NULL DEFAULT TRUE,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    PRIMARY KEY (category_id),
    UNIQUE KEY uq_maintenance_categories_name (category_name)
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;
  
  
  
  
  
  
-- ============================================================
-- SECTION 2: USER AND PROFILE TABLES
-- Tables 4–6 of the approved 16-table structure
-- ============================================================

-- 4. USERS
CREATE TABLE users (
    user_id BIGINT UNSIGNED AUTO_INCREMENT,
    role_id TINYINT UNSIGNED NOT NULL,

    first_name VARCHAR(60) NOT NULL,
    last_name VARCHAR(60) NOT NULL,
    email VARCHAR(150) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    phone VARCHAR(20) NULL,

    account_status ENUM(
        'pending',
        'active',
        'suspended'
    ) NOT NULL DEFAULT 'pending',

    email_verified_at DATETIME NULL,
    last_login_at DATETIME NULL,

    email_verification_token_hash VARCHAR(255) NULL,
    email_verification_expires_at DATETIME NULL,

    password_reset_token_hash VARCHAR(255) NULL,
    password_reset_expires_at DATETIME NULL,

    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    PRIMARY KEY (user_id),

    UNIQUE KEY uq_users_email (email),

    CONSTRAINT fk_users_role
        FOREIGN KEY (role_id)
        REFERENCES roles(role_id)
        ON DELETE RESTRICT
        ON UPDATE RESTRICT

) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;


-- 5. USER PROFILES
CREATE TABLE user_profiles (
    profile_id BIGINT UNSIGNED AUTO_INCREMENT,
    user_id BIGINT UNSIGNED NOT NULL,

    requester_category ENUM(
        'student',
        'lecturer',
        'dormitory_proctor',
        'other_staff'
    ) NOT NULL,

    institutional_id VARCHAR(30) NULL,
    department VARCHAR(120) NULL,
    program VARCHAR(120) NULL,
    year_of_study TINYINT UNSIGNED NULL,

    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    PRIMARY KEY (profile_id),

    UNIQUE KEY uq_user_profiles_user_id (user_id),
    UNIQUE KEY uq_user_profiles_institutional_id (institutional_id),

    CONSTRAINT fk_user_profiles_user
        FOREIGN KEY (user_id)
        REFERENCES users(user_id)
        ON DELETE RESTRICT
        ON UPDATE RESTRICT

) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;


-- 6. TECHNICIAN PROFILES
CREATE TABLE technician_profiles (
    technician_profile_id BIGINT UNSIGNED AUTO_INCREMENT,
    user_id BIGINT UNSIGNED NOT NULL,

    employee_id VARCHAR(30) NOT NULL,
    specialization VARCHAR(120) NOT NULL,

    availability_status ENUM(
        'available',
        'busy',
        'unavailable'
    ) NOT NULL DEFAULT 'available',

    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    PRIMARY KEY (technician_profile_id),

    UNIQUE KEY uq_technician_profiles_user_id (user_id),
    UNIQUE KEY uq_technician_profiles_employee_id (employee_id),

    CONSTRAINT fk_technician_profiles_user
        FOREIGN KEY (user_id)
        REFERENCES users(user_id)
        ON DELETE RESTRICT
        ON UPDATE RESTRICT

) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;
  
  
  
  
-- ============================================================
-- SECTION 3: LOCATIONS AND MAINTENANCE REQUESTS
-- Tables 7–9 of the approved 16-table structure
-- ============================================================

-- 7. CAMPUS LOCATIONS
CREATE TABLE campus_locations (
    location_id INT UNSIGNED AUTO_INCREMENT,
    parent_location_id INT UNSIGNED NULL,

    location_name VARCHAR(120) NOT NULL,
    location_code VARCHAR(30) NULL,

    location_type ENUM(
        'campus',
        'building',
        'floor',
        'room',
        'outdoor_area'
    ) NOT NULL,

    latitude DECIMAL(10,7) NULL,
    longitude DECIMAL(10,7) NULL,
    description VARCHAR(255) NULL,
    is_active BOOLEAN NOT NULL DEFAULT TRUE,

    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    PRIMARY KEY (location_id),
    UNIQUE KEY uq_campus_locations_code (location_code),
    KEY idx_campus_locations_parent (parent_location_id),

    CONSTRAINT fk_campus_locations_parent
        FOREIGN KEY (parent_location_id)
        REFERENCES campus_locations(location_id)
        ON DELETE RESTRICT
        ON UPDATE RESTRICT

) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;


-- 8. MAINTENANCE REQUESTS
CREATE TABLE maintenance_requests (
    request_id BIGINT UNSIGNED AUTO_INCREMENT,

    request_code VARCHAR(30) NOT NULL,
    requester_id BIGINT UNSIGNED NOT NULL,
    category_id INT UNSIGNED NOT NULL,
    location_id INT UNSIGNED NOT NULL,
    status_id TINYINT UNSIGNED NOT NULL,

    title VARCHAR(150) NOT NULL,
    description TEXT NOT NULL,
    location_details VARCHAR(255) NULL,

    priority ENUM(
        'low',
        'normal',
        'high',
        'urgent'
    ) NOT NULL DEFAULT 'normal',

    reviewed_by BIGINT UNSIGNED NULL,
    reviewed_at DATETIME NULL,
    rejection_reason TEXT NULL,

    completion_submitted_at DATETIME NULL,
    completion_verified_by BIGINT UNSIGNED NULL,
    completion_verified_at DATETIME NULL,
    completion_rejection_reason TEXT NULL,

    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,
    completed_at DATETIME NULL,

    PRIMARY KEY (request_id),

    UNIQUE KEY uq_maintenance_requests_code (request_code),

    CONSTRAINT chk_requests_title_not_blank
        CHECK (title REGEXP '[^[:space:]]'),

    KEY idx_requests_requester_created (requester_id, created_at),
    KEY idx_requests_status_created (status_id, created_at),
    KEY idx_requests_category (category_id),
    KEY idx_requests_location (location_id),
    KEY idx_requests_reviewed_by (reviewed_by),
    KEY idx_requests_completion_verified_by (completion_verified_by),

    CONSTRAINT fk_requests_requester
        FOREIGN KEY (requester_id)
        REFERENCES users(user_id)
        ON DELETE RESTRICT
        ON UPDATE RESTRICT,

    CONSTRAINT fk_requests_category
        FOREIGN KEY (category_id)
        REFERENCES maintenance_categories(category_id)
        ON DELETE RESTRICT
        ON UPDATE RESTRICT,

    CONSTRAINT fk_requests_location
        FOREIGN KEY (location_id)
        REFERENCES campus_locations(location_id)
        ON DELETE RESTRICT
        ON UPDATE RESTRICT,

    CONSTRAINT fk_requests_status
        FOREIGN KEY (status_id)
        REFERENCES request_statuses(status_id)
        ON DELETE RESTRICT
        ON UPDATE RESTRICT,

    CONSTRAINT fk_requests_reviewed_by
        FOREIGN KEY (reviewed_by)
        REFERENCES users(user_id)
        ON DELETE RESTRICT
        ON UPDATE RESTRICT,

    CONSTRAINT fk_requests_completion_verified_by
        FOREIGN KEY (completion_verified_by)
        REFERENCES users(user_id)
        ON DELETE RESTRICT
        ON UPDATE RESTRICT

) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;


-- 9. REQUEST ATTACHMENTS
CREATE TABLE request_attachments (
    attachment_id BIGINT UNSIGNED AUTO_INCREMENT,
    request_id BIGINT UNSIGNED NOT NULL,
    uploaded_by BIGINT UNSIGNED NOT NULL,

    original_filename VARCHAR(255) NOT NULL,
    stored_filename VARCHAR(255) NOT NULL,
    file_path VARCHAR(500) NOT NULL,
    mime_type VARCHAR(100) NOT NULL,
    file_size BIGINT UNSIGNED NOT NULL,

    uploaded_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

    PRIMARY KEY (attachment_id),

    UNIQUE KEY uq_request_attachments_stored_filename (stored_filename),
    KEY idx_attachments_request (request_id),
    KEY idx_attachments_uploaded_by (uploaded_by),

    CONSTRAINT fk_attachments_request
        FOREIGN KEY (request_id)
        REFERENCES maintenance_requests(request_id)
        ON DELETE RESTRICT
        ON UPDATE RESTRICT,

    CONSTRAINT fk_attachments_uploader
        FOREIGN KEY (uploaded_by)
        REFERENCES users(user_id)
        ON DELETE RESTRICT
        ON UPDATE RESTRICT

) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;
  
  
  
  
-- ============================================================
-- SECTION 4: ASSIGNMENT AND WORK TRACKING
-- Tables 10–12 of the approved 16-table structure
-- ============================================================

-- 10. REQUEST ASSIGNMENTS
CREATE TABLE request_assignments (
    assignment_id BIGINT UNSIGNED AUTO_INCREMENT,

    request_id BIGINT UNSIGNED NOT NULL,
    technician_id BIGINT UNSIGNED NOT NULL,
    assigned_by BIGINT UNSIGNED NOT NULL,

    assigned_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    ended_at DATETIME NULL,
    assignment_note TEXT NULL,

    active_request_id BIGINT UNSIGNED
        GENERATED ALWAYS AS (
            CASE
                WHEN ended_at IS NULL THEN request_id
                ELSE NULL
            END
        ) STORED,

    PRIMARY KEY (assignment_id),

    UNIQUE KEY uq_one_active_assignment (active_request_id),

    CONSTRAINT chk_assignments_end_after_start
        CHECK (ended_at IS NULL OR ended_at >= assigned_at),

    KEY idx_assignments_request (request_id),
    KEY idx_assignments_technician (technician_id),
    KEY idx_assignments_assigned_by (assigned_by),
    KEY idx_assignments_technician_active (technician_id, ended_at),

    CONSTRAINT fk_assignments_request
        FOREIGN KEY (request_id)
        REFERENCES maintenance_requests(request_id)
        ON DELETE RESTRICT
        ON UPDATE RESTRICT,

    CONSTRAINT fk_assignments_technician
        FOREIGN KEY (technician_id)
        REFERENCES users(user_id)
        ON DELETE RESTRICT
        ON UPDATE RESTRICT,

    CONSTRAINT fk_assignments_assigned_by
        FOREIGN KEY (assigned_by)
        REFERENCES users(user_id)
        ON DELETE RESTRICT
        ON UPDATE RESTRICT

) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;


-- 11. REQUEST STATUS HISTORY
CREATE TABLE request_status_history (
    history_id BIGINT UNSIGNED AUTO_INCREMENT,

    request_id BIGINT UNSIGNED NOT NULL,
    previous_status_id TINYINT UNSIGNED NULL,
    new_status_id TINYINT UNSIGNED NOT NULL,
    changed_by BIGINT UNSIGNED NOT NULL,

    change_note TEXT NULL,
    changed_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

    PRIMARY KEY (history_id),

    KEY idx_status_history_request_time (request_id, changed_at),
    KEY idx_status_history_changed_by (changed_by),

    CONSTRAINT fk_status_history_request
        FOREIGN KEY (request_id)
        REFERENCES maintenance_requests(request_id)
        ON DELETE RESTRICT
        ON UPDATE RESTRICT,

    CONSTRAINT fk_status_history_previous
        FOREIGN KEY (previous_status_id)
        REFERENCES request_statuses(status_id)
        ON DELETE RESTRICT
        ON UPDATE RESTRICT,

    CONSTRAINT fk_status_history_new
        FOREIGN KEY (new_status_id)
        REFERENCES request_statuses(status_id)
        ON DELETE RESTRICT
        ON UPDATE RESTRICT,

    CONSTRAINT fk_status_history_user
        FOREIGN KEY (changed_by)
        REFERENCES users(user_id)
        ON DELETE RESTRICT
        ON UPDATE RESTRICT

) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;


-- 12. REQUEST UPDATES
CREATE TABLE request_updates (
    update_id BIGINT UNSIGNED AUTO_INCREMENT,

    request_id BIGINT UNSIGNED NOT NULL,
    author_id BIGINT UNSIGNED NOT NULL,

    update_message TEXT NOT NULL,

    visibility ENUM(
        'public',
        'internal'
    ) NOT NULL DEFAULT 'public',

    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

    PRIMARY KEY (update_id),

    KEY idx_request_updates_request_time (request_id, created_at),
    KEY idx_request_updates_author (author_id),

    CONSTRAINT fk_request_updates_request
        FOREIGN KEY (request_id)
        REFERENCES maintenance_requests(request_id)
        ON DELETE RESTRICT
        ON UPDATE RESTRICT,

    CONSTRAINT fk_request_updates_author
        FOREIGN KEY (author_id)
        REFERENCES users(user_id)
        ON DELETE RESTRICT
        ON UPDATE RESTRICT

) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;
  
  
  
  
  
  -- ============================================================
-- SECTION 5: NOTIFICATIONS, CONTACT, AUDIT AND EMAIL
-- Tables 13–16 of the approved 16-table structure
-- ============================================================

-- 13. NOTIFICATIONS
CREATE TABLE notifications (
    notification_id BIGINT UNSIGNED AUTO_INCREMENT,

    user_id BIGINT UNSIGNED NOT NULL,
    request_id BIGINT UNSIGNED NULL,

    notification_type VARCHAR(50) NOT NULL,
    title VARCHAR(150) NOT NULL,
    message TEXT NOT NULL,

    is_read BOOLEAN NOT NULL DEFAULT FALSE,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    read_at DATETIME NULL,

    event_key VARCHAR(150) NOT NULL,

    PRIMARY KEY (notification_id),

    UNIQUE KEY uq_notifications_user_event (user_id, event_key),

    KEY idx_notifications_user_read_created (user_id, is_read, created_at),
    KEY idx_notifications_request (request_id),

    CONSTRAINT fk_notifications_user
        FOREIGN KEY (user_id)
        REFERENCES users(user_id)
        ON DELETE RESTRICT
        ON UPDATE RESTRICT,

    CONSTRAINT fk_notifications_request
        FOREIGN KEY (request_id)
        REFERENCES maintenance_requests(request_id)
        ON DELETE RESTRICT
        ON UPDATE RESTRICT

) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;


-- 14. CONTACT MESSAGES
CREATE TABLE contact_messages (
    message_id BIGINT UNSIGNED AUTO_INCREMENT,

    sender_name VARCHAR(120) NOT NULL,
    sender_email VARCHAR(150) NOT NULL,
    subject VARCHAR(150) NOT NULL,
    message TEXT NOT NULL,

    message_status ENUM(
        'new',
        'in_progress',
        'resolved'
    ) NOT NULL DEFAULT 'new',

    handled_by BIGINT UNSIGNED NULL,
    handled_at DATETIME NULL,
    admin_response TEXT NULL,

    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

    PRIMARY KEY (message_id),

    KEY idx_contact_messages_status_created (message_status, created_at),
    KEY idx_contact_messages_handler (handled_by),

    CONSTRAINT fk_contact_messages_handler
        FOREIGN KEY (handled_by)
        REFERENCES users(user_id)
        ON DELETE RESTRICT
        ON UPDATE RESTRICT

) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;


-- 15. AUDIT LOGS
CREATE TABLE audit_logs (
    log_id BIGINT UNSIGNED AUTO_INCREMENT,

    user_id BIGINT UNSIGNED NULL,

    action VARCHAR(100) NOT NULL,
    entity_type VARCHAR(50) NOT NULL,
    entity_id BIGINT UNSIGNED NULL,

    description TEXT NULL,
    ip_address VARCHAR(45) NULL,

    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

    PRIMARY KEY (log_id),

    KEY idx_audit_logs_user_created (user_id, created_at),
    KEY idx_audit_logs_entity (entity_type, entity_id),
    KEY idx_audit_logs_action_created (action, created_at),

    CONSTRAINT fk_audit_logs_user
        FOREIGN KEY (user_id)
        REFERENCES users(user_id)
        ON DELETE RESTRICT
        ON UPDATE RESTRICT

) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;


-- 16. EMAIL OUTBOX
CREATE TABLE email_outbox (
    outbox_id BIGINT UNSIGNED AUTO_INCREMENT,

    event_key VARCHAR(150) NOT NULL,

    recipient_email VARCHAR(150) NOT NULL,
    recipient_name VARCHAR(120) NULL,

    template_key VARCHAR(80) NOT NULL,
    subject VARCHAR(200) NOT NULL,
    payload_json LONGTEXT NOT NULL,

    status ENUM(
        'queued',
        'processing',
        'sent',
        'failed'
    ) NOT NULL DEFAULT 'queued',

    attempt_count SMALLINT UNSIGNED NOT NULL DEFAULT 0,
    max_attempts SMALLINT UNSIGNED NOT NULL DEFAULT 5,

    available_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

    locked_at DATETIME NULL,
    locked_until DATETIME NULL,
    lock_token VARCHAR(64) NULL,

    last_attempt_at DATETIME NULL,
    sent_at DATETIME NULL,

    provider_message_id VARCHAR(255) NULL,
    last_error_code VARCHAR(100) NULL,
    last_error_message VARCHAR(500) NULL,

    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    PRIMARY KEY (outbox_id),

    UNIQUE KEY uq_email_outbox_event_key (event_key),

    KEY idx_email_outbox_queue (status, available_at),
    KEY idx_email_outbox_lease (status, locked_until)

) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;