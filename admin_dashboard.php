<?php
session_start();
require_once 'functions.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}

$username = $_SESSION['username'];
$complaints = fetchComplaints();
$departments = fetchDepartments();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $complaint_id = $_POST['complaint_id'];
    $department_id = $_POST['department_id'];

    if (assignComplaintToDepartment($complaint_id, $department_id)) {
        $success = "Complaint assigned to department successfully!";
        $complaints = fetchComplaints();
    } else {
        $error = "Failed to assign complaint to department.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="CSS/dashboard.css">
    <link rel="stylesheet" href="CSS/paging.css">
</head>

<body>
    <div class="container">
        <aside id="side_bar">
            <input type="checkbox" name="" id="toggler">
            <label for="toggler" class="toggler_btn"><svg xmlns="http://www.w3.org/2000/svg" height="35px" viewBox="0 -960 960 960" width="35px" fill="#e8eaed">
                    <path d="M120-240v-80h720v80H120Zm0-200v-80h720v80H120Zm0-200v-80h720v80H120Z" />
                </svg></label>
            <ul class="sidebar_nav">
                <li class="sidebar_item">
                    <a href="a_dashboard.php" class="sidebar_link"><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#e8eaed">
                            <path d="M520-600v-240h320v240H520ZM120-440v-400h320v400H120Zm400 320v-400h320v400H520Zm-400 0v-240h320v240H120Zm80-400h160v-240H200v240Zm400 320h160v-240H600v240Zm0-480h160v-80H600v80ZM200-200h160v-80H200v80Zm160-320Zm240-160Zm0 240ZM360-280Z" />
                        </svg>
                        <span>Dashboard</span>
                    </a>
                </li>

                <li class="sidebar_item">
                    <a href="categories_table.php" class="sidebar_link"><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#e8eaed">
                            <path d="m260-520 220-360 220 360H260ZM700-80q-75 0-127.5-52.5T520-260q0-75 52.5-127.5T700-440q75 0 127.5 52.5T880-260q0 75-52.5 127.5T700-80Zm-580-20v-320h320v320H120Zm580-60q42 0 71-29t29-71q0-42-29-71t-71-29q-42 0-71 29t-29 71q0 42 29 71t71 29Zm-500-20h160v-160H200v160Zm202-420h156l-78-126-78 126Zm78 0ZM360-340Zm340 80Z" />
                        </svg>
                        <span>Categories</span>
                    </a>
                </li>

                <li class="sidebar_item">
                    <a href="admin_dashboard.php" class="sidebar_link"><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#e8eaed">
                            <path d="M200-200v-560 560Zm80-400h400v-80H280v80Zm0 160h190q20-24 43.5-44.5T565-520H280v80Zm0 160h122q2-21 7.5-41t13.5-39H280v80Zm-80 160q-33 0-56.5-23.5T120-200v-560q0-33 23.5-56.5T200-840h560q33 0 56.5 23.5T840-760v223q-19-8-39-13.5t-41-7.5v-202H200v560h202q2 21 7.5 41t13.5 39H200Zm520 80q-73 0-127.5-45.5T524-200h62q13 44 49.5 72t84.5 28q58 0 99-41t41-99q0-58-41-99t-99-41q-29 0-54 10.5T622-340h58v60H520v-160h60v57q27-26 63-41.5t77-15.5q83 0 141.5 58.5T920-240q0 83-58.5 141.5T720-40Z" />
                        </svg>
                        <span>Assign Department</span>
                    </a>
                </li>

                <li class="sidebar_item">
                    <a href="aprofile_settings.php" class="sidebar_link"><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#e8eaed">
                            <path d="M400-480q-66 0-113-47t-47-113q0-66 47-113t113-47q66 0 113 47t47 113q0 66-47 113t-113 47ZM80-160v-112q0-33 17-62t47-44q51-26 115-44t141-18h14q6 0 12 2-8 18-13.5 37.5T404-360h-4q-71 0-127.5 18T180-306q-9 5-14.5 14t-5.5 20v32h252q6 21 16 41.5t22 38.5H80Zm560 40-12-60q-12-5-22.5-10.5T584-204l-58 18-40-68 46-40q-2-14-2-26t2-26l-46-40 40-68 58 18q11-8 21.5-13.5T628-460l12-60h80l12 60q12 5 22.5 11t21.5 15l58-20 40 70-46 40q2 12 2 25t-2 25l46 40-40 68-58-18q-11 8-21.5 13.5T732-180l-12 60h-80Zm40-120q33 0 56.5-23.5T760-320q0-33-23.5-56.5T680-400q-33 0-56.5 23.5T600-320q0 33 23.5 56.5T680-240ZM400-560q33 0 56.5-23.5T480-640q0-33-23.5-56.5T400-720q-33 0-56.5 23.5T320-640q0 33 23.5 56.5T400-560Zm0-80Zm12 400Z" />
                        </svg>
                        <span>Profile Settings</span>
                    </a>
                </li>
            </ul>
            <div class="sidebar_footer">
                <a href="logout.php" class="sidebar_link"><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#e8eaed">
                        <path d="M200-120q-33 0-56.5-23.5T120-200v-560q0-33 23.5-56.5T200-840h280v80H200v560h280v80H200Zm440-160-55-58 102-102H360v-80h327L585-622l55-58 200 200-200 200Z" />
                    </svg>
                    <span>LogOut</span>
                </a>
            </div>
        </aside>

        <div class="main">
            <div class="dashboard_navbar">
                <form action="#">
                    <div class="nav_search">
                        <input type="text" class="search" placeholder="search" id="searchInput">
                        <button class="btn" type="button">Search</button>
                    </div>
                </form>
                <div class="navbar_content">
                    <ul class="main_nav">
                        <li class="user_link">
                            <a href="#">
                                <img src="img/profile.png" alt="profile" class="avatar">
                            </a>
                            <div class="user_link_dropdown">
                                <a href="aprofile.php" class="dropdown_item">Profile</a>
                                <a href="logout.php" class="dropdown_item">Logout</a>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="content">
                <h1>Assign Department</h1>

                <?php if (isset($success)): ?>
                    <p style="color: green;"><?php echo $success; ?></p>
                <?php elseif (isset($error)): ?>
                    <p style="color: red;"><?php echo $error; ?></p>
                <?php endif; ?>

                <div style="overflow-x: auto;">
                    <table id="posts" border="1">
                        <thead>
                            <tr>
                                <th style="width: 5%;">SN</th>
                                <th style="width: 10%;">Username</th>
                                <th style="width: 15%;">Title</th>
                                <th style="width: 25%;">Description</th>
                                <th style="width: 10%;">Category</th>
                                <th style="width: 10%;">Subcategory</th>
                                <th style="width: 10%;">Photo</th>
                                <th style="width: 10%;">Created At</th>
                                <th style="width: 15%;">Department</th>
                            </tr>
                        </thead>
                        <?php $sn = 1;
                        foreach ($complaints as $complaint): ?>
                            <tbody>
                                <tr>
                                    <td><?php echo $sn++; ?></td>
                                    <td><?php echo htmlspecialchars($complaint['username']); ?></td>
                                    <td><?php echo htmlspecialchars($complaint['title']); ?></td>
                                    <td><?php echo htmlspecialchars($complaint['description']); ?></td>
                                    <td><?php echo htmlspecialchars($complaint['category_name']); ?></td>
                                    <td><?php echo htmlspecialchars($complaint['subcategory_name'] ?? 'N/A'); ?></td>
                                    <td>
                                        <?php if (!empty($complaint['img'])): ?>
                                            <img src="uploads/<?php echo htmlspecialchars($complaint['img']); ?>" alt="Complaint Photo" style="width: 100px; height: auto;" onclick="openModal(this)">
                                        <?php else: ?>
                                            No Photo
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo htmlspecialchars($complaint['created_at']); ?></td>
                                    <td>
                                        <form method="POST" style="display: inline;">
                                            <input type="hidden" name="complaint_id" value="<?php echo $complaint['complaint_id']; ?>">
                                            <select name="department_id">
                                                <?php foreach ($departments as $department): ?>
                                                    <option value="<?php echo $department['department_id']; ?>" <?php if ($complaint['department_id'] == $department['department_id']) echo 'selected'; ?>>
                                                        <?php echo htmlspecialchars($department['department_name']); ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                            <button type="submit">Assign</button>
                                        </form>
                                    </td>
                                </tr>
                            </tbody>
                        <?php endforeach; ?>
                    </table>
                </div>
                <div class="pagination" id="pagination"></div>
            </div>
            <footer>
                <div class="footer_wrap">
                    <div class="copyright_text">
                        <p>© Copyright 2024</p>
                    </div>
                </div>
            </footer>
        </div>
    </div>

    <div id="myModal" class="modal">
        <span class="close" onclick="closeModal()">&times;</span>
        <img class="modal-content" id="img01">
        <div id="caption"></div>
    </div>
    
    <script src="JS/sidebar.js" defer></script>
    <script src="JS/search.js" defer></script>
    <script src="JS/modal.js" defer></script>
    <script src="JS/paging.js" defer></script>
</body>

</html>