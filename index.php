
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>STORA | Inventory Management</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f4f6fa;
            display: flex;
        }

        /* Sidebar */
        .sidebar {
            width: 260px;
            height: 100vh;
            background: #172033;
            color: white;
            padding: 25px 15px;
            position: fixed;
            overflow-y: auto;
        }

        .logo {
            font-size: 26px;
            font-weight: bold;
            padding: 10px 15px 35px;
            letter-spacing: 2px;
        }

        .menu-title {
            color: #8490a5;
            font-size: 11px;
            margin: 20px 15px 10px;
            text-transform: uppercase;
        }

        .menu-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 13px 15px;
            color: #cbd2df;
            text-decoration: none;
            border-radius: 7px;
            cursor: pointer;
            margin-bottom: 5px;
            font-size: 14px;
        }

        .menu-item:hover,
        .menu-item.active {
            background: #293750;
            color: white;
        }

        .arrow {
            font-size: 12px;
        }

        .submenu {
            display: none;
            padding-left: 20px;
        }

        .submenu a {
            display: block;
            padding: 11px 15px;
            color: #aeb9cb;
            text-decoration: none;
            font-size: 13px;
            border-radius: 6px;
        }

        .submenu a:hover {
            color: white;
            background: #293750;
        }

        .submenu.show {
            display: block;
        }

        /* Main Content */
        .main {
            margin-left: 260px;
            width: calc(100% - 260px);
            padding: 30px;
        }

        .topbar {
            background: white;
            padding: 20px 25px;
            border-radius: 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.04);
        }

        .topbar h2 {
            color: #172033;
        }

        .admin {
            color: #64748b;
            font-size: 14px;
        }

        .welcome {
            margin-top: 30px;
            margin-bottom: 25px;
        }

        .welcome h1 {
            color: #172033;
            margin-bottom: 8px;
        }

        .welcome p {
            color: #8490a5;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.04);
        }

        .card p {
            color: #8490a5;
            font-size: 14px;
            margin-bottom: 15px;
        }

        .card h2 {
            color: #172033;
            font-size: 28px;
        }

        .content-box {
            background: white;
            margin-top: 25px;
            padding: 25px;
            border-radius: 10px;
        }

        .content-box h3 {
            color: #172033;
            margin-bottom: 10px;
        }

        @media (max-width: 900px) {
            .cards {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 600px) {
            .sidebar {
                width: 210px;
            }

            .main {
                margin-left: 210px;
                width: calc(100% - 210px);
                padding: 15px;
            }

            .cards {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <div class="logo">STORA.</div>

        <p class="menu-title">Main Menu</p>

        <a href="#" class="menu-item active">
            <span>▦ Dashboard</span>
        </a>

        <!-- INVENTORY -->
        <div class="menu-item" onclick="toggleMenu('inventoryMenu')">
            <span>▣ Inventory</span>
            <span class="arrow">⌄</span>
        </div>

        <div class="submenu" id="inventoryMenu">
            <a href="#">Add Product</a>
            <a href="#">Edit Product</a>
            <a href="#">Product Details</a>
            <a href="#">Categories</a>
            <a href="#">Users</a>
        </div>

        <!-- REPORTS -->
        <div class="menu-item" onclick="toggleMenu('reportsMenu')">
            <span>▤ Reports</span>
            <span class="arrow">⌄</span>
        </div>

        <div class="submenu" id="reportsMenu">
            <a href="#">Stock Overview</a>
            <a href="#">Add Stock</a>
            <a href="#">Remove Stock</a>
            <a href="#">Low Stock</a>
            <a href="#">Expired Stock</a>
        </div>

        <!-- ACCOUNT -->
        <div class="menu-item" onclick="toggleMenu('accountMenu')">
            <span>♙ Account</span>
            <span class="arrow">⌄</span>
        </div>

        <div class="submenu" id="accountMenu">
            <a href="#">Login</a>
            <a href="#">Sign Up</a>
            <a href="#">Users</a>
        </div>

        <p class="menu-title">Other</p>

        <!-- UTILITIES -->
        <div class="menu-item" onclick="toggleMenu('utilitiesMenu')">
            <span>⚙ Utilities</span>
            <span class="arrow">⌄</span>
        </div>

        <div class="submenu" id="utilitiesMenu">
            <a href="#">404 Error</a>
            <a href="#">Documentation</a>
            <a href="#">Change Log</a>
        </div>

    </aside>

    <!-- MAIN DASHBOARD -->
    <main class="main">

        <div class="topbar">
            <h2>Dashboard</h2>
            <div class="admin">Administrator</div>
        </div>

        <div class="welcome">
            <h1>Welcome to STORA!</h1>
            <p>Inventory Management System</p>
        </div>

        <div class="cards">

            <div class="card">
                <p>Total Products</p>
                <h2>0</h2>
            </div>

            <div class="card">
                <p>Total Categories</p>
                <h2>0</h2>
            </div>

            <div class="card">
                <p>Low Stock Items</p>
                <h2>0</h2>
            </div>

            <div class="card">
                <p>Total Users</p>
                <h2>0</h2>
            </div>

        </div>

        <div class="content-box">
            <h3>Inventory Overview</h3>
            <p>Your inventory information will appear here.</p>
        </div>

    </main>

    <script>
        function toggleMenu(menuId) {
            const menu = document.getElementById(menuId);
            menu.classList.toggle("show");
        }
    </script>

</body>
</html>
