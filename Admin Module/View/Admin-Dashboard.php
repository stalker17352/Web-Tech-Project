<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

    <header class="dashboard-header">
        <h1>ONLINE PHARMACY MANAGEMENT SYSTEM</h1>
        <p>Welcome, Administrator! Manage your pharmacy from here.</p>
    </header>

    <nav class="navbar">
        <a href="Admin-Dashboard.html" class="active">ADMIN DASHBOARD</a>
        <a href="Manage-User.html">MANAGE USERS</a>
        <a href="Add-User.html">ADD USERS</a>
        <a href="Admin-Registration.html">ADMIN REGISTRATION</a>
    </nav>

    <main class="dashboard-container">

        <h2>Dashboard Overview</h2>
        <p class="section-description">
            Here is a summary of your pharmacy management system.
        </p>

        <section class="dashboard-cards">

            <div class="dashboard-card">
                <h3>Total Users</h3>
                <p class="card-number">200</p>
            </div>

            <div class="dashboard-card">
                <h3>Total Medicine Types</h3>
                <p class="card-number">100</p>
            </div>

            <div class="dashboard-card">
                <h3>Total Orders</h3>
                <p class="card-number">250</p>
            </div>

            <div class="dashboard-card">
                <h3>Pending Orders</h3>
                <p class="card-number">30</p>
            </div>

        </section>

        <section class="orders-section">
            <h2>Recent Orders</h2>

            <div class="table-container">
                <table class="orders-table">
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Customer</th>
                            <th>Amount</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr>
                            <td>ORD0001</td>
                            <td>ZOBAYER</td>
                            <td>800 TK</td>
                            <td><span class="status-processing">Processing</span></td>
                        </tr>

                        <tr>
                            <td>ORD0002</td>
                            <td>ASIM</td>
                            <td>500 TK</td>
                            <td><span class="status-pending">Pending</span></td>
                        </tr>
                        
                        <tr>
                            <td>ORD0003</td>
                            <td>RAHID</td>
                            <td>1200 TK</td>
                            <td><span class="status-shipped">Shipped</span></td>
                        </tr>

                       <tr>
                            <td>ORD0004</td>
                            <td>ASIM</td>
                            <td>650 TK</td>
                            <td><span class="status-delivered">Delivered</span></td>
                        </tr>

                        <tr>
                            <td>ORD0005</td>
                            <td>ZOBAYER</td>
                            <td>450 TK</td>
                        <td><span class="status-failed">Failed</span></td>
                        </tr>

                    </tbody>
                </table>
            </div>
        </section>

    </main>

    <footer class="dashboard-footer">
        <p>Online Pharmacy Management System | Admin Panel</p>
    </footer>

</body>
</html>