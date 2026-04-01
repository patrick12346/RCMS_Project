<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/auth.php';

$user = isLoggedIn() ? getCurrentUser() : null;
$isStudent = $user && $user['role'] === 'student';
$isAdminOrStaff = $user && in_array($user['role'], ['admin', 'staff']);
?>
<nav class="navbar navbar-expand-lg navbar-dark navbar-custom">
    <div class="container">
        <a class="navbar-brand" href="/index.php">
            <i class="bi bi-house"></i> RCMS
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link" href="/index.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/rooms.php">Rooms</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/facilities.php">Facilities</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/announcements.php">Announcements</a>
                </li>
                
                <?php if ($isStudent): ?>
                <li class="nav-item">
                    <a class="nav-link" href="/student/dashboard.php">My Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/student/my-room.php">My Room</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/student/my-bookings.php">My Bookings</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/student/my-requests.php">My Requests</a>
                </li>
                <?php endif; ?>
            </ul>
            
            <?php if ($user): ?>
            <div class="dropdown">
                <button class="btn text-white border-0 dropdown-toggle" data-bs-toggle="dropdown">
                    <i class="bi bi-person-circle"></i> <?php echo $user['name']; ?>
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <?php if ($isStudent): ?>
                    <li><a class="dropdown-item" href="/student/profile.php">Profile</a></li>
                    <?php elseif ($isAdminOrStaff): ?>
                    <li><a class="dropdown-item" href="/dashboard/index.php">Admin Dashboard</a></li>
                    <li><a class="dropdown-item" href="/dashboard/profile.php">Profile</a></li>
                    <?php else: ?>
                    <li><a class="dropdown-item" href="/dashboard/index.php">Dashboard</a></li>
                    <li><a class="dropdown-item" href="/dashboard/profile.php">Profile</a></li>
                    <?php endif; ?>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item" href="#" id="logoutBtn">Logout</a></li>
                </ul>
            </div>
            <?php else: ?>
            <a href="login.php" class="btn btn-outline-light me-2">Login</a>
            <a href="register.php" class="btn btn-light">Register</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const logoutBtn = document.getElementById('logoutBtn');
    if (logoutBtn) {
        logoutBtn.addEventListener('click', async function(e) {
            e.preventDefault();
            try { await fetch('/api/logout.php', { method: 'POST' }); } catch (err) {}
            window.location.href = '/login.php';
        });
    }
});
</script>