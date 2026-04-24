# Complaint Management System - Setup Guide

## Project Structure

```
Complaint_Project/
├── config/                    # Configuration files
├── includes/                  # Reusable PHP includes (header, footer, sidebar)
├── database/                  # Database related files
│   └── complaintmanagement.sql
├── pages/                     # Application pages organized by role
│   ├── admin/                # Admin dashboard and management pages
│   ├── department/           # Department specific pages
│   ├── user/                 # User complaint submission and view pages
│   ├── auth/                 # Login, signup, logout pages
│   └── categories/           # Category management pages
├── assets/                    # Static assets
│   ├── css/                  # Stylesheets
│   ├── js/                   # JavaScript files
│   ├── fonts/                # Web fonts
│   └── img/                  # Images and icons
├── uploads/                  # User uploaded complaint photos
├── index.php                 # Landing page
└── README.md                 # Project documentation
```

## File Organization Guide

### Files to Move/Reorganize

**Authentication Pages** → `pages/auth/`
- login.php
- signup.php
- logout.php

**Admin Pages** → `pages/admin/`
- a_dashboard.php
- admin_dashboard.php
- aprofile.php
- aprofile_settings.php

**Department Pages** → `pages/department/`
- d_dashboard.php
- department_dashboard.php
- dprofile.php
- dprofile_settings.php

**User Pages** → `pages/user/`
- u_dashboard.php
- user_dashboard.php
- uprofile.php
- uprofile_settings.php
- submit_complaint.php
- edit_complaint.php
- delete_complaint.php

**Category Management** → `pages/categories/`
- manage_categories.php
- add_category.php
- edit_category.php
- delete_category.php
- add_subcategory.php
- edit_subcategory.php
- delete_subcategory.php
- categories_table.php
- fetch_subcategories.php

**Includes** → `includes/`
- functions.php

**CSS** → `assets/css/`
- All CSS files from `CSS/` folder

**JavaScript** → `assets/js/`
- All JS files from `JS/` folder

**Fonts** → `assets/fonts/`
- All font files from `fornts/` folder (note: rename folder from "fornts")

**Images** → `assets/img/`
- All images from `img/` folder

**Icons** → `assets/img/icons/`
- All icon files from `icon/` folder

---

## Database Setup Instructions

### Step 1: Create Database

1. Open **phpMyAdmin** (or MySQL Command Line)
2. Go to SQL tab or open terminal
3. Copy the entire content from `database/complaintmanagement.sql`
4. Execute the SQL queries

Or from command line:
```bash
mysql -u root -p < database/complaintmanagement.sql
```

### Step 2: Update Database Connection

1. Update `config/db.php` (or `includes/functions.php`):
```php
function connectDB()
{
    $servername = "localhost";
    $username = "root";        // Your MySQL username
    $password = "";            // Your MySQL password
    $dbname = "complaintmanagement";

    $conn = new mysqli($servername, $username, $password, $dbname);

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    return $conn;
}
```

---

## Database Tables Overview

### 1. **Users Table**
- Stores user information (admin, department staff, regular users)
- Fields: id, username, email, password, role, department_id, profile_photo

### 2. **Departments Table**
- Manages departments that handle complaints
- Fields: department_id, department_name, description

### 3. **Complaints Table**
- Main complaints data
- Fields: complaint_id, user_id, title, description, status, img, department_id, priority

### 4. **Categories Table**
- Complaint categories (Technical Issues, Service Quality, etc.)
- Fields: category_id, category_name, description

### 5. **Subcategories Table**
- Sub-categories under each category
- Fields: subcategory_id, subcategory_name, category_id

### 6. **ComplaintCategories Table**
- Junction table linking complaints to categories/subcategories
- Fields: id, complaint_id, category_id, subcategory_id

### 7. **Complaint_Assignments Table** *(Optional - for department workflow)*
- Tracks complaint assignments to department staff
- Fields: assignment_id, complaint_id, assigned_to_user_id, assigned_by_user_id

### 8. **Complaint_Comments Table** *(Optional - for feedback)*
- Stores comments on complaints
- Fields: comment_id, complaint_id, user_id, comment_text

### 9. **Audit_Logs Table** *(Optional - for tracking changes)*
- Logs all important actions
- Fields: log_id, user_id, action, table_name, record_id, old_values, new_values

---

## Database Views Included

1. **active_complaints** - View all pending/in-progress complaints
2. **resolved_complaints** - View resolved and closed complaints with resolution time
3. **department_workload** - Department statistics
4. **user_statistics** - User submission statistics

---

## Sample Credentials

After running the SQL:

**Admin Login:**
- Email: `admin@complaintmanagement.com`
- Password: `admin123` (if you update the hash)

**Note:** The password hash in the SQL is just a placeholder. You need to generate a proper bcrypt hash using:
```php
$hash = password_hash('admin123', PASSWORD_BCRYPT);
```

---

## Important Notes

1. **Upload Directory**: Ensure `uploads/` folder has write permissions (755)
2. **File Uploads**: Maximum 2MB per the current configuration
3. **Passwords**: Always use bcrypt hashing with `password_hash()` and `password_verify()`
4. **Timestamps**: All tables use automatic timestamps for audit trails
5. **Foreign Keys**: Enabled for data integrity

---

## Configuration Checklist

- [ ] Database created
- [ ] Tables imported
- [ ] Database credentials updated in PHP
- [ ] File structure reorganized
- [ ] CSS files moved to `assets/css/`
- [ ] JS files moved to `assets/js/`
- [ ] Uploads directory permissions set to 755
- [ ] Admin account verified

---

## Next Steps

1. Reorganize files according to the folder structure
2. Update all file paths in PHP includes
3. Test login functionality
4. Verify complaint submission workflow
5. Test all CRUD operations for categories
