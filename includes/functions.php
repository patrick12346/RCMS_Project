<?php
function jsonResponse($data, $statusCode = 200) {
    http_response_code($statusCode);
    header('Content-Type: application/json');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

function jsonError($message, $statusCode = 400) {
    jsonResponse(['error' => $message], $statusCode);
}

function getInput() {
    $input = file_get_contents('php://input');
    return json_decode($input, true) ?? $_POST;
}

function sanitize($data) {
    if (is_array($data)) {
        return array_map('sanitize', $data);
    }
    return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
}

function validateRequired($data, $fields) {
    $missing = [];
    foreach ($fields as $field) {
        if (!isset($data[$field]) || $data[$field] === '') {
            $missing[] = $field;
        }
    }
    if (!empty($missing)) {
        jsonError('Missing required fields: ' . implode(', ', $missing));
    }
}

function getRoomTypeName($type) {
    $types = [
        'dormitory' => 'Dormitory',
        'study_room' => 'Study Room',
        'activity_room' => 'Activity Room',
        'common_area' => 'Common Area'
    ];
    return $types[$type] ?? $type;
}

function getStatusName($status) {
    $statuses = [
        'available' => 'Available',
        'occupied' => 'Occupied',
        'maintenance' => 'Under Maintenance',
        'pending' => 'Pending',
        'approved' => 'Approved',
        'rejected' => 'Rejected',
        'cancelled' => 'Cancelled',
        'completed' => 'Completed',
        'in_progress' => 'In Progress'
    ];
    return $statuses[$status] ?? $status;
}
