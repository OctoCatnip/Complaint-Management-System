<?php
session_start();
require_once 'functions.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];
$categories = fetchCategories();
$complaints = fetchComplaints($user_id);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard</title>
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
                    <a href="u_dashboard.php" class="sidebar_link"><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#e8eaed">
                            <path d="M520-600v-240h320v240H520ZM120-440v-400h320v400H120Zm400 320v-400h320v400H520Zm-400 0v-240h320v240H120Zm80-400h160v-240H200v240Zm400 320h160v-240H600v240Zm0-480h160v-80H600v80ZM200-200h160v-80H200v80Zm160-320Zm240-160Zm0 240ZM360-280Z" />
                        </svg>
                        <span>Dashboard</span>
                    </a>
                </li>

                <li class="sidebar_item">
                    <a href="submit_complaint.php" class="sidebar_link"><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#e8eaed">
                            <path d="M200-120q-33 0-56.5-23.5T120-200v-400q0-33 23.5-56.5T200-680h160v80H200v400h560v-400H600v-80h160q33 0 56.5 23.5T840-600v400q0 33-23.5 56.5T760-120H200Zm280-200L320-480l56-56 64 63v-487h80v487l64-63 56 56-160 160Z" />
                        </svg>
                        <span>Submit Complaint</span>
                    </a>
                </li>

                <li class="sidebar_item">
                    <a href="user_dashboard.php" class="sidebar_link"><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#e8eaed">
                            <path d="m200-120-80-480h720l-80 480H200Zm67-80h426l51-320H216l51 320Zm133-160h160q17 0 28.5-11.5T600-400q0-17-11.5-28.5T560-440H400q-17 0-28.5 11.5T360-400q0 17 11.5 28.5T400-360ZM240-640q-17 0-28.5-11.5T200-680q0-17 11.5-28.5T240-720h480q17 0 28.5 11.5T760-680q0 17-11.5 28.5T720-640H240Zm80-120q-17 0-28.5-11.5T280-800q0-17 11.5-28.5T320-840h320q17 0 28.5 11.5T680-800q0 17-11.5 28.5T640-760H320Zm-53 560h426-426Z" />
                        </svg>
                        <span>Manage Complain</span>
                    </a>
                </li>

                <li class="sidebar_item">
                    <a href="uprofile_settings.php" class="sidebar_link"><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#e8eaed">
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
                        <input type="search" class="search" placeholder="search" id="searchInput">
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
                                <a href="uprofile.php" class="dropdown_item">Profile</a>
                                <a href="logout.php" class="dropdown_item">Logout</a>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="content">
                <h1>Manage complaint</h1>
                <div style="overflow-x: auto;">
                    <table id="posts" border="1">
                        <thead>
                            <tr>
                                <th style="width: 5%;">SN</th>
                                <th style="width: 10%;">Title</th>
                                <th style="width: 20%;">Description</th>
                                <th style="width: 10%;">Category</th>
                                <th style="width: 9%;">Subcategory</th>
                                <th style="width: 5%;">Status</th>
                                <th style="width: 10%;">Photo</th>
                                <th style="width: 11%;">Created At</th>
                                <th style="width: 20%;">Operations</th>
                            </tr>
                        </thead>
                        <?php $sn = 1;
                        foreach ($complaints as $complaint): ?>
                            <tbody>
                                <tr>
                                    <td><?php echo $sn++; ?></td>
                                    <td><?php echo htmlspecialchars($complaint['title']); ?></td>
                                    <td><?php echo htmlspecialchars($complaint['description']); ?></td>
                                    <td><?php echo htmlspecialchars($complaint['category_name']); ?></td>
                                    <td><?php echo htmlspecialchars($complaint['subcategory_name'] ?? 'N/A'); ?></td>
                                    <td><?php echo htmlspecialchars($complaint['status']); ?></td>
                                    <td>
                                        <?php if (!empty($complaint['img'])): ?>
                                            <img src="uploads/<?php echo htmlspecialchars($complaint['img']); ?>" alt="Complaint Photo" style="width: 100px; height: auto;" onclick="openModal(this)">
                                        <?php else: ?>
                                            No Photo
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo htmlspecialchars($complaint['created_at']); ?></td>
                                    <td class="operations">
                                        <button id="edit_btn"><a href="edit_complaint.php?edit_id=<?= $complaint['complaint_id']; ?>">Edit</a></button>
                                        <button id="delete_btn"><a href="delete_complaint.php?delete_id=<?= $complaint['complaint_id']; ?>">Delete</a></button>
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