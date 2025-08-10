<?php if (is_customer_logged_in()): ?>
<nav>
    <a href="customers/dashboard.php">Dashboard</a>
    <a href="auth/logout.php">Logout</a>
</nav>
<?php elseif (is_admin_logged_in()): ?>
<nav>
    <a href="admin/admin.php">Dashboard</a>
    <a href="auth/logout.php">Logout</a>
</nav>
<?php else: ?>
<nav>
    <a href="auth/login.php">Customer Login</a>
    <a href="auth/register.php">Register</a>
    <a href="auth/admin_login.php">Admin Login</a>
</nav>
<?php endif; ?>