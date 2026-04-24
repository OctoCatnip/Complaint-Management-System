# Database Documentation

## Database Name: `complaintmanagement`

---

## Table Structures

### 1. DEPARTMENTS
```sql
CREATE TABLE departments (
    department_id INT PRIMARY KEY AUTO_INCREMENT,
    department_name VARCHAR(100) NOT NULL UNIQUE,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)
```

**Purpose:** Store all departments that handle complaints  
**Primary Key:** department_id  
**Indexes:** department_name (UNIQUE)  

**Sample Data:**
- IT Support
- HR
- Finance
- Operations
- Customer Service

---

### 2. USERS
```sql
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(100) NOT NULL UNIQUE,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'department', 'user') NOT NULL DEFAULT 'user',
    department_id INT,
    profile_photo VARCHAR(255),
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    FOREIGN KEY (department_id) REFERENCES departments(department_id)
)
```

**Purpose:** Store user account information  
**Primary Key:** id  
**Foreign Key:** department_id → departments.department_id  
**Unique Indexes:** username, email  
**Roles:**
- `admin` - System administrator with full access
- `department` - Department staff who resolve complaints
- `user` - Regular users who submit complaints

---

### 3. CATEGORIES
```sql
CREATE TABLE categories (
    category_id INT PRIMARY KEY AUTO_INCREMENT,
    category_name VARCHAR(100) NOT NULL UNIQUE,
    description TEXT,
    created_at TIMESTAMP,
    updated_at TIMESTAMP
)
```

**Purpose:** Define complaint categories  
**Primary Key:** category_id  
**Unique Index:** category_name  

**Sample Data:**
- Technical Issues
- Service Quality
- Billing Issues
- Human Resources
- General Complaint
- Uncategorized (default)

---

### 4. SUBCATEGORIES
```sql
CREATE TABLE subcategories (
    subcategory_id INT PRIMARY KEY AUTO_INCREMENT,
    subcategory_name VARCHAR(100) NOT NULL,
    category_id INT NOT NULL,
    description TEXT,
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(category_id) ON DELETE CASCADE,
    UNIQUE KEY (subcategory_name, category_id)
)
```

**Purpose:** Define subcategories under each category  
**Primary Key:** subcategory_id  
**Foreign Key:** category_id → categories.category_id  
**Composite Unique:** (subcategory_name, category_id)

**Sample Data:**
- Internet Connectivity (under Technical Issues)
- Software Issues (under Technical Issues)
- Hardware Issues (under Technical Issues)
- Response Time (under Service Quality)
- Staff Behavior (under Service Quality)
- Invoice Error (under Billing Issues)
- Payment Issues (under Billing Issues)
- Leave Policy (under Human Resources)
- Salary Issues (under Human Resources)

---

### 5. COMPLAINTS
```sql
CREATE TABLE complaints (
    complaint_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    title VARCHAR(200) NOT NULL,
    description LONGTEXT NOT NULL,
    status ENUM('Pending', 'In Progress', 'Resolved', 'Rejected', 'Closed') DEFAULT 'Pending',
    img VARCHAR(255),
    department_id INT,
    priority ENUM('Low', 'Medium', 'High', 'Critical') DEFAULT 'Medium',
    resolution_notes LONGTEXT,
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    resolved_at TIMESTAMP NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (department_id) REFERENCES departments(department_id) ON DELETE SET NULL
)
```

**Purpose:** Store all complaint submissions  
**Primary Key:** complaint_id  
**Foreign Keys:**
- user_id → users.id
- department_id → departments.department_id  
**Indexes:** user_id, status, department_id, created_at  

**Status Options:**
- `Pending` - Newly submitted, awaiting review
- `In Progress` - Being investigated
- `Resolved` - Solution provided
- `Rejected` - Not valid/actionable
- `Closed` - Complaint resolved and closed

**Priority Levels:**
- `Low` - Non-urgent
- `Medium` - Standard priority (default)
- `High` - Urgent
- `Critical` - Immediate action required

---

### 6. COMPLAINTCATEGORIES (Junction Table)
```sql
CREATE TABLE complaintcategories (
    id INT PRIMARY KEY AUTO_INCREMENT,
    complaint_id INT NOT NULL,
    category_id INT,
    subcategory_id INT,
    created_at TIMESTAMP,
    FOREIGN KEY (complaint_id) REFERENCES complaints(complaint_id) ON DELETE CASCADE,
    FOREIGN KEY (category_id) REFERENCES categories(category_id) ON DELETE SET NULL,
    FOREIGN KEY (subcategory_id) REFERENCES subcategories(subcategory_id) ON DELETE SET NULL
)
```

**Purpose:** Link complaints to categories and subcategories (Many-to-Many)  
**Primary Key:** id  
**Foreign Keys:**
- complaint_id → complaints.complaint_id (required)
- category_id → categories.category_id (optional)
- subcategory_id → subcategories.subcategory_id (optional)

**Note:** This allows multiple categories per complaint if needed

---

### 7. COMPLAINT_ASSIGNMENTS
```sql
CREATE TABLE complaint_assignments (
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
    FOREIGN KEY (assigned_by_user_id) REFERENCES users(id) ON DELETE CASCADE
)
```

**Purpose:** Track complaint assignments to department staff  
**Primary Key:** assignment_id  
**Foreign Keys:**
- complaint_id → complaints.complaint_id
- assigned_to_user_id → users.id (department staff)
- assigned_by_user_id → users.id (admin/supervisor)

**Status:**
- `Active` - Currently assigned
- `Completed` - Task completed
- `Reassigned` - Assigned to someone else

---

### 8. COMPLAINT_COMMENTS
```sql
CREATE TABLE complaint_comments (
    comment_id INT PRIMARY KEY AUTO_INCREMENT,
    complaint_id INT NOT NULL,
    user_id INT NOT NULL,
    comment_text LONGTEXT NOT NULL,
    is_admin_comment BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    FOREIGN KEY (complaint_id) REFERENCES complaints(complaint_id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
)
```

**Purpose:** Store comments and updates on complaints  
**Primary Key:** comment_id  
**Foreign Keys:**
- complaint_id → complaints.complaint_id
- user_id → users.id

**Fields:**
- `is_admin_comment` - TRUE if posted by admin/department staff

---

### 9. AUDIT_LOGS
```sql
CREATE TABLE audit_logs (
    log_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    action VARCHAR(100) NOT NULL,
    table_name VARCHAR(50),
    record_id INT,
    old_values LONGTEXT,
    new_values LONGTEXT,
    ip_address VARCHAR(45),
    created_at TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
)
```

**Purpose:** Log all important system actions for audit trail  
**Primary Key:** log_id  
**Foreign Key:** user_id → users.id  

**Tracked Actions:**
- INSERT
- UPDATE
- DELETE
- STATUS_CHANGE
- ASSIGNMENT
- CLOSURE

---

## Database Views

### 1. active_complaints
```sql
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
```

**Usage:** Get all pending and in-progress complaints with details

---

### 2. resolved_complaints
```sql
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
```

**Usage:** Analytics on resolved complaints and resolution time

---

### 3. department_workload
```sql
SELECT 
    d.department_name,
    COUNT(c.complaint_id) as total_complaints,
    SUM(CASE WHEN c.status = 'Pending' THEN 1 ELSE 0 END) as pending_complaints,
    SUM(CASE WHEN c.status = 'In Progress' THEN 1 ELSE 0 END) as in_progress_complaints,
    SUM(CASE WHEN c.status = 'Resolved' THEN 1 ELSE 0 END) as resolved_complaints
FROM departments d
LEFT JOIN complaints c ON d.department_id = c.department_id
GROUP BY d.department_id, d.department_name;
```

**Usage:** Get department-wise complaint statistics

---

### 4. user_statistics
```sql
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
```

**Usage:** Get user submission statistics

---

## Common Queries

### Get all complaints by a user
```sql
SELECT c.*, cat.category_name, subcat.subcategory_name
FROM complaints c
LEFT JOIN complaintcategories cc ON c.complaint_id = cc.complaint_id
LEFT JOIN categories cat ON cc.category_id = cat.category_id
LEFT JOIN subcategories subcat ON cc.subcategory_id = subcat.subcategory_id
WHERE c.user_id = ? 
ORDER BY c.created_at DESC;
```

### Get pending complaints by department
```sql
SELECT c.*, u.username, cat.category_name
FROM complaints c
JOIN users u ON c.user_id = u.id
LEFT JOIN complaintcategories cc ON c.complaint_id = cc.complaint_id
LEFT JOIN categories cat ON cc.category_id = cat.category_id
WHERE c.department_id = ? AND c.status = 'Pending'
ORDER BY c.priority DESC, c.created_at ASC;
```

### Get complaint resolution time
```sql
SELECT 
    complaint_id,
    title,
    created_at,
    resolved_at,
    DATEDIFF(resolved_at, created_at) as resolution_days
FROM complaints
WHERE status IN ('Resolved', 'Closed')
ORDER BY resolution_days DESC;
```

### Get department workload
```sql
SELECT 
    d.department_name,
    COUNT(c.complaint_id) as total,
    SUM(CASE WHEN status = 'Pending' THEN 1 ELSE 0 END) as pending,
    SUM(CASE WHEN status = 'In Progress' THEN 1 ELSE 0 END) as in_progress,
    SUM(CASE WHEN status = 'Resolved' THEN 1 ELSE 0 END) as resolved
FROM departments d
LEFT JOIN complaints c ON d.department_id = c.department_id
GROUP BY d.department_id;
```

---

## Data Backup

### Export Database
```bash
mysqldump -u root -p complaintmanagement > backup.sql
```

### Import Database
```bash
mysql -u root -p complaintmanagement < backup.sql
```

---

## Performance Optimization

1. **Indexes Created:**
   - users.role
   - users.email
   - categories.category_name
   - subcategories.category_id
   - complaints.user_id
   - complaints.status
   - complaints.department_id
   - complaints.created_at

2. **For Large Datasets, Add:**
   ```sql
   CREATE INDEX idx_complaints_status_date ON complaints(status, created_at);
   CREATE INDEX idx_complaints_user_status ON complaints(user_id, status);
   ```

---

## Maintenance

### Regular Backups
- Schedule daily automated backups
- Archive monthly backups

### Data Cleanup
- Archive old resolved complaints (6+ months)
- Delete spam/duplicate entries

### Monitoring
- Monitor database size growth
- Check for slow queries
- Optimize tables monthly: `OPTIMIZE TABLE table_name;`
