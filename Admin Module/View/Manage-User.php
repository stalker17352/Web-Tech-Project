<!DOCTYPE html>
<html>

<head>
    <title>Manage Users</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

    <header class="dashboard-header">
        <h1>ONLINE PHARMACY MANAGEMENT SYSTEM</h1>
        <p>Manage all registered users from here.</p>
    </header>

    <nav class="navbar">
        <a href="Admin-Dashboard.html">ADMIN DASHBOARD</a>
        <a href="Manage-User.html" class="active">MANAGE USERS</a>
        <a href="Add-User.html">ADD USERS</a>
        <a href="Admin-Registration.html">ADMIN REGISTRATION</a>
    </nav>

    <main class="dashboard-container">

        <h2>User List</h2>
        <p class="section-description">
            View the registered users and their account types.
        </p>

        <section class="orders-section">

            <div class="table-container">
                <table class="orders-table">

                    <thead>
                        <tr>
                            <th>User ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>User Type</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr>
                            <td>U0001</td>
                            <td>ZOBAYER</td>
                            <td>zobayer@gmail.com</td>
                            <td>
                                <span class="status-processing">Customer</span>
                            </td>
                        </tr>

                        <tr>
                            <td>U0002</td>
                            <td>RAHID</td>
                            <td>rashidr@gmail.com</td>
                            <td>
                                <span class="status-shipped">Seller</span>
                            </td>
                        </tr>

                        <tr>
                            <td>U0003</td>
                            <td>sid</td>
                            <td>sid@gmail.com</td>
                            <td>
                                <span class="status-pending">Manager</span>
                            </td>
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