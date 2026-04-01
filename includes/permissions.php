<?php
function hasPermission($permission) {
    $user = $_SESSION['role'] ?? null;
    
    $permissions = [
        'admin' => ['users.manage', 'users.view', 'rooms.manage', 'rooms.view', 'rooms.assign', 
                    'bookings.manage', 'bookings.view', 'bookings.create',
                    'maintenance.manage', 'maintenance.view', 'maintenance.create',
                    'inventory.manage', 'inventory.view', 
                    'announcements.manage', 'announcements.view', 
                    'reports.view', 'reports.export'],
        'staff' => ['rooms.manage', 'rooms.view', 'rooms.assign', 
                    'bookings.manage', 'bookings.view', 'bookings.create',
                    'maintenance.manage', 'maintenance.view', 'maintenance.create',
                    'inventory.view', 
                    'announcements.manage', 'announcements.view', 
                    'reports.view', 'reports.export'],
        'maintenance' => ['maintenance.manage', 'maintenance.view'],
        'student' => ['rooms.view', 'bookings.view', 'bookings.create', 
                     'maintenance.view', 'maintenance.create', 
                     'announcements.view']
    ];
    
    return in_array($permission, $permissions[$user] ?? []);
}

function requirePermission($permission) {
    if (!hasPermission($permission)) {
        http_response_code(403);
        echo json_encode(['error' => 'Permission denied']);
        exit;
    }
}

function getRolePermissions($role) {
    $allPermissions = [
        'admin' => ['users.manage', 'users.view', 'rooms.manage', 'rooms.view', 'rooms.assign', 
                    'bookings.manage', 'bookings.view', 'bookings.create',
                    'maintenance.manage', 'maintenance.view', 'maintenance.create',
                    'inventory.manage', 'inventory.view', 
                    'announcements.manage', 'announcements.view', 
                    'reports.view', 'reports.export'],
        'staff' => ['rooms.manage', 'rooms.view', 'rooms.assign', 
                    'bookings.manage', 'bookings.view', 'bookings.create',
                    'maintenance.manage', 'maintenance.view', 'maintenance.create',
                    'inventory.view', 
                    'announcements.manage', 'announcements.view', 
                    'reports.view', 'reports.export'],
        'maintenance' => ['maintenance.manage', 'maintenance.view'],
        'student' => ['rooms.view', 'bookings.view', 'bookings.create', 
                     'maintenance.view', 'maintenance.create', 
                     'announcements.view']
    ];
    return $allPermissions[$role] ?? [];
}
