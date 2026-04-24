# File Organization Mapping

## Move These Files To: `pages/auth/`
- login.php
- signup.php
- logout.php

## Move These Files To: `pages/admin/`
- a_dashboard.php
- admin_dashboard.php
- aprofile.php
- aprofile_settings.php

## Move These Files To: `pages/department/`
- d_dashboard.php
- department_dashboard.php
- dprofile.php
- dprofile_settings.php

## Move These Files To: `pages/user/`
- u_dashboard.php
- user_dashboard.php
- uprofile.php
- uprofile_settings.php
- submit_complaint.php
- edit_complaint.php
- delete_complaint.php

## Move These Files To: `pages/categories/`
- manage_categories.php
- add_category.php
- edit_category.php
- delete_category.php
- add_subcategory.php
- edit_subcategory.php
- delete_subcategory.php
- categories_table.php
- fetch_subcategories.php

## Move These Files To: `includes/`
- functions.php

## Move Entire Folder Contents:

### CSS/ → assets/css/
- dashboard.css
- form.css
- input.css
- landing.css
- paging.css
- profile_form.css
- profile.css
- style.css

### JS/ → assets/js/
- category.js
- fetchsubcat.js
- jquery.js
- modal.js
- paging.js
- search.js
- sidebar.js
- signup.js
- validation.js

### fornts/ → assets/fonts/ (rename folder)
- OFL.txt
- [all font files]

### icon/ → assets/img/icons/
- [all icon files]

### img/ → assets/img/
- [all image files]

## Keep in Root:
- landing.php
- index.php
- (OR move to pages/ if using routing)

## Keep/Create:
- uploads/ (ensure 755 permissions)
- config/
- includes/
- database/

---

## Updated .htaccess (Optional - for clean URLs)

```apache
<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteBase /Complaint_Project/
    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteRule ^(.+)$ index.php?page=$1 [QSA,L]
</IfModule>
```

---

## After Moving Files - Update PHP Include Paths

### In `includes/functions.php`, update database path:
```php
// OLD
require_once 'functions.php';

// NEW
require_once __DIR__ . '/../includes/functions.php';
// OR
require_once dirname(__FILE__) . '/../includes/functions.php';
```

### In files under `pages/`, update to point to config:
```php
// Add at top of each page file
require_once dirname(__FILE__) . '/../../config/db.php';
require_once dirname(__FILE__) . '/../../includes/functions.php';
require_once dirname(__FILE__) . '/../../includes/header.php';
```

### For CSS files:
```html
<!-- OLD -->
<link rel="stylesheet" href="CSS/style.css">

<!-- NEW -->
<link rel="stylesheet" href="../../assets/css/style.css">
```

### For JavaScript files:
```html
<!-- OLD -->
<script src="JS/jquery.js"></script>

<!-- NEW -->
<script src="../../assets/js/jquery.js"></script>
```
