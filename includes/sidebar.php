<?php
require_once __DIR__ . '/../includes/permissions.php';

$menuItems = [
    'admin' => [
        ['icon' => 'bi-speedometer2', 'text' => 'Dashboard', 'page' => 'index', 'permission' => ''],
        ['icon' => 'bi-people', 'text' => 'User Management', 'page' => 'users', 'permission' => 'users.view'],
        ['icon' => 'bi-door-open', 'text' => 'Room Management', 'page' => 'rooms', 'permission' => 'rooms.view'],
        ['icon' => 'bi-calendar-check', 'text' => 'Booking Management', 'page' => 'booking', 'permission' => 'bookings.view'],
        ['icon' => 'bi-tools', 'text' => 'Maintenance Requests', 'page' => 'maintenance', 'permission' => 'maintenance.view'],
        ['icon' => 'bi-box-seam', 'text' => 'Inventory Management', 'page' => 'inventory', 'permission' => 'inventory.view'],
        ['icon' => 'bi-megaphone', 'text' => 'Announcements', 'page' => 'announcements', 'permission' => 'announcements.view'],
        ['icon' => 'bi-graph-up', 'text' => 'Reports Center', 'page' => 'reports', 'permission' => 'reports.view'],
    ],
    'staff' => [
        ['icon' => 'bi-speedometer2', 'text' => 'Dashboard', 'page' => 'index', 'permission' => ''],
        ['icon' => 'bi-door-open', 'text' => 'Room Management', 'page' => 'rooms', 'permission' => 'rooms.view'],
        ['icon' => 'bi-calendar-check', 'text' => 'Booking Management', 'page' => 'booking', 'permission' => 'bookings.view'],
        ['icon' => 'bi-tools', 'text' => 'Maintenance Requests', 'page' => 'maintenance', 'permission' => 'maintenance.view'],
        ['icon' => 'bi-box-seam', 'text' => 'Inventory Management', 'page' => 'inventory', 'permission' => 'inventory.view'],
        ['icon' => 'bi-megaphone', 'text' => 'Announcements', 'page' => 'announcements', 'permission' => 'announcements.view'],
        ['icon' => 'bi-graph-up', 'text' => 'Reports Center', 'page' => 'reports', 'permission' => 'reports.view'],
    ],
    'maintenance' => [
        ['icon' => 'bi-speedometer2', 'text' => 'Dashboard', 'page' => 'index', 'permission' => ''],
        ['icon' => 'bi-tools', 'text' => 'Maintenance Requests', 'page' => 'maintenance', 'permission' => 'maintenance.view'],
    ],
    'student' => [
        ['icon' => 'bi-speedometer2', 'text' => 'Dashboard', 'page' => 'index', 'permission' => ''],
        ['icon' => 'bi-door-open', 'text' => 'Room Information', 'page' => 'rooms', 'permission' => 'rooms.view'],
        ['icon' => 'bi-calendar-check', 'text' => 'Facility Booking', 'page' => 'booking', 'permission' => 'bookings.view'],
        ['icon' => 'bi-tools', 'text' => 'Maintenance Requests', 'page' => 'maintenance', 'permission' => 'maintenance.view'],
        ['icon' => 'bi-megaphone', 'text' => 'Announcements', 'page' => 'announcements', 'permission' => 'announcements.view'],
    ],
];

$role = $user['role'];
$allowedItems = $menuItems[$role] ?? [];
?>
<nav id="sidebar" class="col-md-3 col-lg-2 d-md-block bg-light sidebar collapse">
    <div class="position-sticky pt-3">
        <ul class="nav flex-column">
            <?php foreach ($allowedItems as $item): ?>
                <?php if (empty($item['permission']) || hasPermission($item['permission'])): ?>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo $item['page']; ?>.php">
                        <i class="<?php echo $item['icon']; ?>"></i> <?php echo $item['text']; ?>
                    </a>
                </li>
                <?php endif; ?>
            <?php endforeach; ?>
        </ul>
    </div>
</nav>
