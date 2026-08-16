-- ============================================================
-- COMMITTEE MANAGEMENT SYSTEM
-- CLEAN DEMO DATABASE
-- ============================================================
-- This database contains DEMO data only.
-- No real organizational / DRDO / CFEES data is used.
-- ============================================================


-- ============================================================
-- 1. ADMIN USERS
-- ============================================================

CREATE TABLE IF NOT EXISTS id_admin (
id INT AUTO_INCREMENT PRIMARY KEY,
username VARCHAR(100) NOT NULL UNIQUE,
password VARCHAR(255) NOT NULL,
is_deleted ENUM('yes', 'no') NOT NULL DEFAULT 'no',
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);


-- Demo Admin
-- Password: admin123
INSERT INTO id_admin
(username, password, is_deleted)
VALUES
('admin', MD5('admin123'), 'no');


-- ============================================================
-- 2. NORMAL USERS
-- ============================================================

CREATE TABLE IF NOT EXISTS id_users (
id INT AUTO_INCREMENT PRIMARY KEY,
username VARCHAR(100) NOT NULL UNIQUE,
password VARCHAR(255) NOT NULL,
is_deleted ENUM('yes', 'no') NOT NULL DEFAULT 'no',
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);


-- Demo User
-- Password: user123
INSERT INTO id_users
(username, password, is_deleted)
VALUES
('user1', MD5('user123'), 'no');


-- ============================================================
-- 3. GROUPS
-- ============================================================

CREATE TABLE IF NOT EXISTS id_group (
id INT AUTO_INCREMENT PRIMARY KEY,
name VARCHAR(150) NOT NULL,
is_deleted ENUM('yes', 'no') NOT NULL DEFAULT 'no',
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);


INSERT INTO id_group
(name, is_deleted)
VALUES
('Administration', 'no'),
('Technical', 'no'),
('Finance', 'no'),
('Human Resources', 'no');


-- ============================================================
-- 4. DESIGNATIONS
-- ============================================================

CREATE TABLE IF NOT EXISTS id_desig (
id INT AUTO_INCREMENT PRIMARY KEY,
name VARCHAR(150) NOT NULL,
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);


INSERT INTO id_desig
(name)
VALUES
('Manager'),
('Senior Officer'),
('Officer'),
('Assistant Officer');


-- ============================================================
-- 5. EMPLOYEES
-- ============================================================

CREATE TABLE IF NOT EXISTS id_emp (
id INT AUTO_INCREMENT PRIMARY KEY,

first_name VARCHAR(100) NOT NULL,
middle_name VARCHAR(100) DEFAULT NULL,
last_name VARCHAR(100) DEFAULT NULL,

group_id INT DEFAULT NULL,
desig_id INT DEFAULT NULL,

is_deleted ENUM('yes', 'no') NOT NULL DEFAULT 'no',

created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

CONSTRAINT fk_employee_group
    FOREIGN KEY (group_id)
    REFERENCES id_group(id)
    ON UPDATE CASCADE
    ON DELETE SET NULL,

CONSTRAINT fk_employee_designation
    FOREIGN KEY (desig_id)
    REFERENCES id_desig(id)
    ON UPDATE CASCADE
    ON DELETE SET NULL
);


-- Demo Employees
INSERT INTO id_emp
(first_name, middle_name, last_name, group_id, desig_id, is_deleted)
VALUES
('Rahul', NULL, 'Sharma', 1, 1, 'no'),
('Amit', 'Kumar', 'Verma', 2, 2, 'no'),
('Neha', NULL, 'Singh', 3, 3, 'no'),
('Priya', 'Raj', 'Mehta', 4, 4, 'no');


-- ============================================================
-- 6. COMMITTEES
-- ============================================================

CREATE TABLE IF NOT EXISTS committees (
id INT AUTO_INCREMENT PRIMARY KEY,

full_name VARCHAR(255) NOT NULL,
short_name VARCHAR(100) NOT NULL,

status TINYINT(1) NOT NULL DEFAULT 1,

is_created TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

deleted_on DATETIME DEFAULT NULL,

INDEX idx_committee_status (status),
INDEX idx_committee_created (is_created)
);


-- Demo Committees
INSERT INTO committees
(full_name, short_name, status)
VALUES
('Demo Safety Committee', 'DSC', 1),
('Technical Review Committee', 'TRC', 1);


-- ============================================================
-- 7. COMMITTEE MEMBERS
-- ============================================================

CREATE TABLE IF NOT EXISTS committee_members (
id INT AUTO_INCREMENT PRIMARY KEY,

committee_id INT NOT NULL,
employee_id INT NOT NULL,

role VARCHAR(100) NOT NULL,

created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

INDEX idx_committee_members_committee (committee_id),
INDEX idx_committee_members_employee (employee_id),

CONSTRAINT fk_member_committee
    FOREIGN KEY (committee_id)
    REFERENCES committees(id)
    ON UPDATE CASCADE
    ON DELETE CASCADE,

CONSTRAINT fk_member_employee
    FOREIGN KEY (employee_id)
    REFERENCES id_emp(id)
    ON UPDATE CASCADE
    ON DELETE CASCADE
);


-- Demo Committee Members

INSERT INTO committee_members
(committee_id, employee_id, role)
VALUES
(1, 1, 'Chairman'),
(1, 2, 'Member Secretary'),
(1, 3, 'Member'),

(2, 2, 'Chairman'),
(2, 3, 'Vice Chairman'),
(2, 4, 'Member');


-- ============================================================
-- DATABASE READY
-- ============================================================