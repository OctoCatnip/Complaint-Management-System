-- Complaint Management System Database Schema
-- Database: complaintmanagement

-- Create Database
CREATE DATABASE IF NOT EXISTS complaintmanagement;
USE complaintmanagement;

-- ============================================
-- 1. DEPARTMENTS TABLE
-- ============================================
CREATE TABLE IF NOT EXISTS departments (
    department_id INT PRIMARY KEY AUTO_INCREMENT,
    department_name VARCHAR(100) NOT NULL UNIQUE,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 2. USERS TABLE
-- ============================================
CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(100) NOT NULL UNIQUE,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'department', 'user') NOT NULL DEFAULT 'user',
    department_id INT,
    profile_photo VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (department_id) REFERENCES departments(department_id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 3. CATEGORIES TABLE
-- ============================================
CREATE TABLE IF NOT EXISTS categories (
    category_id INT PRIMARY KEY AUTO_INCREMENT,
    category_name VARCHAR(100) NOT NULL UNIQUE,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 4. SUBCATEGORIES TABLE
-- ============================================
CREATE TABLE IF NOT EXISTS subcategories (
    subcategory_id INT PRIMARY KEY AUTO_INCREMENT,
    subcategory_name VARCHAR(100) NOT NULL,
    category_id INT NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(category_id) ON DELETE CASCADE,
    UNIQUE KEY unique_subcategory (subcategory_name, category_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 5. COMPLAINTS TABLE
-- ============================================
CREATE TABLE IF NOT EXISTS complaints (
    complaint_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    title VARCHAR(200) NOT NULL,
    description LONGTEXT NOT NULL,
    status ENUM('Pending', 'In Progress', 'Resolved', 'Rejected', 'Closed') DEFAULT 'Pending',
    img VARCHAR(255),
    department_id INT,
    priority ENUM('Low', 'Medium', 'High', 'Critical') DEFAULT 'Medium',
    resolution_notes LONGTEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    resolved_at TIMESTAMP NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (department_id) REFERENCES departments(department_id) ON DELETE SET NULL,
    INDEX idx_user_id (user_id),
    INDEX idx_status (status),
    INDEX idx_department_id (department_id),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 6. COMPLAINT CATEGORIES TABLE (Junction Table)
-- ============================================
CREATE TABLE IF NOT EXISTS complaintcategories (
    id INT PRIMARY KEY AUTO_INCREMENT,
    complaint_id INT NOT NULL,
    category_id INT,
    subcategory_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (complaint_id) REFERENCES complaints(complaint_id) ON DELETE CASCADE,
    FOREIGN KEY (category_id) REFERENCES categories(category_id) ON DELETE SET NULL,
    FOREIGN KEY (subcategory_id) REFERENCES subcategories(subcategory_id) ON DELETE SET NULL,
    INDEX idx_complaint_id (complaint_id),
    INDEX idx_category_id (category_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 7. COMPLAINT ASSIGNMENTS TABLE (Department Assignments)
-- ============================================
CREATE TABLE IF NOT EXISTS complaint_assignments (
    assignment_id INT PRIMARY KEY AUTO_INCREMENT,
    complaint_id INT NOT NULL,
    assigned_to_user_id INT NOT NULL,
    assigned_by_user_id INT NOT NULL,
    assignment_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    due_date TIMESTAMP NULL,
    status ENUM('Active', 'Completed', 'Reassigned') DEFAULT 'Active',
    notes LONGTEXT,
    FOREIGN KEY (complaint_id) REFERENCES complaints(complaint_id) ON DELETE CASCADE,
    FOREIGN KEY (assigned_to_user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (assigned_by_user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_complaint_id (complaint_id),
    INDEX idx_assigned_to (assigned_to_user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 8. COMPLAINT COMMENTS TABLE
-- ============================================
CREATE TABLE IF NOT EXISTS complaint_comments (
    comment_id INT PRIMARY KEY AUTO_INCREMENT,
    complaint_id INT NOT NULL,
    user_id INT NOT NULL,
    comment_text LONGTEXT NOT NULL,
    is_admin_comment BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (complaint_id) REFERENCES complaints(complaint_id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_complaint_id (complaint_id),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 9. AUDIT LOG TABLE
-- ============================================
CREATE TABLE IF NOT EXISTS audit_logs (
    log_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    action VARCHAR(100) NOT NULL,
    table_name VARCHAR(50),
    record_id INT,
    old_values LONGTEXT,
    new_values LONGTEXT,
    ip_address VARCHAR(45),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_user_id (user_id),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- INDEXES FOR OPTIMIZATION
-- ============================================
CREATE INDEX idx_users_role ON users(role);
CREATE INDEX idx_users_email ON users(email);
CREATE INDEX idx_categories_name ON categories(category_name);
CREATE INDEX idx_subcategories_category ON subcategories(category_id);

-- ============================================
-- SAMPLE DATA (Optional - Remove if not needed)
-- ============================================

-- Insert Departments
INSERT INTO departments (department_name, description) VALUES
('IT Support', 'Information Technology Support Department'),
('HR', 'Human Resources Department'),
('Finance', 'Finance Department'),
('Operations', 'Operations Department'),
('Customer Service', 'Customer Service Department');

-- Insert Admin User
INSERT INTO users (username, email, password, role) VALUES
('admin', 'admin@complaintmanagement.com', '$2y$10$9nQAw8zEzpJ9vLz5mQ0nfeFdMzJ5c0Bq3VzGvlKJ5a0a0a0a0a0a0', 'admin');

-- Insert Categories
INSERT INTO categories (category_name, description) VALUES
('Technical Issues', 'Issues related to IT and technical support'),
('Service Quality', 'Complaints about service quality'),
('Billing Issues', 'Complaints related to billing or payment'),
('Human Resources', 'Issues related to HR policies and procedures'),
('General Complaint', 'General complaints'),
('Uncategorized', 'Default category for uncategorized complaints');

-- Insert Subcategories
INSERT INTO subcategories (subcategory_name, category_id) VALUES
('Internet Connectivity', 1),
('Software Issues', 1),
('Hardware Issues', 1),
('Response Time', 2),
('Staff Behavior', 2),
('Invoice Error', 3),
('Payment Issues', 3),
('Leave Policy', 4),
('Salary Issues', 4),
('Other', 5);

-- ============================================
-- VIEWS FOR EASIER DATA RETRIEVAL
-- ============================================

-- View: Active Complaints
CREATE OR REPLACE VIEW active_complaints AS
SELECT 
    c.complaint_id,
    c.title,
    u.username,
    u.email,
    cat.category_name,
    subcat.subcategory_name,
    c.status,
    c.priority,
    c.created_at,
    DATEDIFF(NOW(), c.created_at) as days_open
FROM complaints c
JOIN users u ON c.user_id = u.id
LEFT JOIN complaintcategories cc ON c.complaint_id = cc.complaint_id
LEFT JOIN categories cat ON cc.category_id = cat.category_id
LEFT JOIN subcategories subcat ON cc.subcategory_id = subcat.subcategory_id
WHERE c.status IN ('Pending', 'In Progress');

-- View: Resolved Complaints
CREATE OR REPLACE VIEW resolved_complaints AS
SELECT 
    c.complaint_id,
    c.title,
    u.username,
    c.status,
    c.resolved_at,
    DATEDIFF(c.resolved_at, c.created_at) as resolution_days
FROM complaints c
JOIN users u ON c.user_id = u.id
WHERE c.status IN ('Resolved', 'Closed');

-- View: Department Workload
CREATE OR REPLACE VIEW department_workload AS
SELECT 
    d.department_name,
    COUNT(c.complaint_id) as total_complaints,
    SUM(CASE WHEN c.status = 'Pending' THEN 1 ELSE 0 END) as pending_complaints,
    SUM(CASE WHEN c.status = 'In Progress' THEN 1 ELSE 0 END) as in_progress_complaints,
    SUM(CASE WHEN c.status = 'Resolved' THEN 1 ELSE 0 END) as resolved_complaints
FROM departments d
LEFT JOIN complaints c ON d.department_id = c.department_id
GROUP BY d.department_id, d.department_name;

-- View: User Statistics
CREATE OR REPLACE VIEW user_statistics AS
SELECT 
    u.id,
    u.username,
    u.email,
    COUNT(c.complaint_id) as total_complaints,
    SUM(CASE WHEN c.status = 'Pending' THEN 1 ELSE 0 END) as pending_complaints,
    SUM(CASE WHEN c.status = 'Resolved' THEN 1 ELSE 0 END) as resolved_complaints
FROM users u
LEFT JOIN complaints c ON u.id = c.user_id
WHERE u.role = 'user'
GROUP BY u.id, u.username, u.email;

-- ============================================
-- END OF DATABASE SCHEMA
-- ============================================
