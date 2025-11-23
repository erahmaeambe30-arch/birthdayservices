<!-- admin_sidebar.php -->
<style>
    /* Sidebar Styling */
    body {
        margin: 0;
        font-family: Arial, sans-serif;
    }

    .sidebar {
        width: 250px;
        height: 100vh;
        background-color: #FF6F5E;
        /* changed */
        position: fixed;
        top: 0;
        left: 0;
        padding-top: 20px;
        color: white;
        display: flex;
        flex-direction: column;
    }

    .sidebar-logo {
        text-align: center;
        margin-bottom: 30px;
    }

    .sidebar-logo i {
        font-size: 2rem;
    }

    .sidebar-logo h2 {
        margin: 10px 0 0;
        font-size: 1.3rem;
    }

    .sidebar-menu {
        list-style: none;
        padding: 0;
        margin: 0;
        flex-grow: 1;
    }

    .sidebar-menu li {
        margin: 10px 0;
    }

    .sidebar-menu li a {
        display: flex;
        align-items: center;
        padding: 12px 20px;
        color: white;
        text-decoration: none;
        transition: 0.3s;
        border-radius: 8px;
    }

    .sidebar-menu li a i {
        margin-right: 10px;
        min-width: 20px;
    }

    .sidebar-menu li a:hover,
    .sidebar-menu li a.active {
        background-color: #E65A4B;
        /* hover darker shade */
    }

    .logout {
        margin-top: auto;
        display: block;
        padding: 12px 20px;
        background-color: #FF6F5E;
        /* changed */
        text-align: center;
        color: white;
        text-decoration: none;
        border-radius: 8px;
        margin-bottom: 20px;
        transition: 0.3s;
    }

    .logout:hover {
        background-color: #E65A4B;
        /* darker hover */
    }

    /* For responsive main content */
    .admin-container {
        display: flex;
    }

    .dashboard-content {
        margin-left: 250px;
        padding: 20px;
        width: calc(100% - 250px);
    }

    /* Card styling */
    .dashboard-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 20px;
    }

    .card {
        background: #fff;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        text-align: center;
    }

    .card i {
        font-size: 2rem;
        color: #FF6F5E;
        /* changed */
        margin-bottom: 10px;
    }

    .card h3 {
        margin: 10px 0;
    }

    .card p {
        font-size: 0.9rem;
        color: #555;
    }

    .card-btn {
        display: inline-block;
        margin-top: 10px;
        padding: 8px 15px;
        background-color: #FF6F5E;
        /* changed */
        color: white;
        text-decoration: none;
        border-radius: 5px;
        transition: 0.3s;
    }

    .card-btn:hover {
        background-color: #E65A4B;
        /* darker hover */
    }

    /* Responsive adjustments */
    @media screen and (max-width: 768px) {
        .sidebar {
            width: 200px;
        }

        .dashboard-content {
            margin-left: 200px;
        }
    }

    @media screen and (max-width: 500px) {
        .sidebar {
            position: relative;
            width: 100%;
            height: auto;
        }

        .dashboard-content {
            margin-left: 0;
            width: 100%;
        }
    }
</style>

<aside class="sidebar">
    <div class="sidebar-logo">
        <i class="fa-solid fa-cake-candles"></i>
        <h2>Birthday Admin</h2>
    </div>
    <ul class="sidebar-menu">
        <li><a href="admin_dashboard.php" class="active"><i class="fa-solid fa-gauge"></i> Dashboard</a></li>
        <li><a href="manage_bookings.php"><i class="fa-solid fa-calendar-check"></i> Manage Bookings</a></li>
        <li><a href="manage_services.php"><i class="fa-solid fa-bell-concierge"></i> Manage Services</a></li>
        <li><a href="manage_users.php"><i class="fa-solid fa-users"></i> Manage Users</a></li>
        <li><a href="manage_messages.php"><i class="fa-solid fa-envelope-open-text"></i> View Messages</a></li>
        <li><a href="manage_gallery.php"><i class="fa-solid fa-image"></i> Manage Gallery</a></li>
        <li><a href="../admins/logout.php" class="logout"><i class="fa-solid fa-right-from-bracket"></i> Logout</a></li>
    </ul>
</aside>