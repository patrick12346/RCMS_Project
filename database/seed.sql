-- RCMS Test Data
-- MySQL 8.0

USE if0_41551761_rcms;

-- Insert test users
INSERT INTO `users` (`username`, `name`, `password`, `role`, `email`, `phone`) VALUES
('admin001', 'System Admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 'admin@rcms.edu', '13800000001'),
('staff001', 'Mr. Zhang', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'staff', 'zhang@rcms.edu', '13800000002'),
('staff002', 'Ms. Li', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'staff', 'li@rcms.edu', '13800000003'),
('maint001', 'Mr. Wang', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'maintenance', 'wang@rcms.edu', '13800000004'),
('student001', 'Wang Xiaoming', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student', 'student001@rcms.edu', '13800000010'),
('student002', 'Li Xiaohong', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student', 'student002@rcms.edu', '13800000011'),
('student003', 'Zhang Xiaohua', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student', 'student003@rcms.edu', '13800000012'),
('student004', 'Chen Xiaogang', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student', 'student004@rcms.edu', '13800000013');

-- Insert test rooms
INSERT INTO `rooms` (`room_number`, `room_type`, `capacity`, `status`, `current_resident_id`, `remark`) VALUES
('A101', 'dormitory', 4, 'occupied', 5, 'Male dormitory floor 1'),
('A102', 'dormitory', 4, 'occupied', 6, 'Male dormitory floor 1'),
('A103', 'dormitory', 4, 'available', NULL, 'Male dormitory floor 1'),
('A201', 'dormitory', 4, 'occupied', 7, 'Female dormitory floor 2'),
('A202', 'dormitory', 4, 'occupied', 8, 'Female dormitory floor 2'),
('B101', 'study_room', 30, 'available', NULL, 'Study Room A'),
('B102', 'study_room', 20, 'available', NULL, 'Study Room B'),
('C101', 'activity_room', 50, 'available', NULL, 'Activity room capacity 50'),
('C102', 'activity_room', 30, 'available', NULL, 'Small activity room'),
('D101', 'common_area', 0, 'available', NULL, 'Common lounge area');

-- Insert room assignments
INSERT INTO `room_assignments` (`room_id`, `student_id`, `check_in_date`, `check_out_date`, `remark`) VALUES
(1, 5, '2024-09-01', NULL, 'New student check-in'),
(2, 6, '2024-09-01', NULL, 'New student check-in'),
(4, 7, '2024-09-01', NULL, 'New student check-in'),
(5, 8, '2024-09-01', NULL, 'New student check-in');

-- Insert bookings
INSERT INTO `bookings` (`room_id`, `student_id`, `booking_date`, `start_time`, `end_time`, `status`, `approver_id`, `approved_at`, `remark`) VALUES
(6, 5, '2024-12-01', '09:00:00', '11:00:00', 'approved', 2, '2024-11-25 10:00:00', 'Self-study'),
(6, 6, '2024-12-02', '14:00:00', '16:00:00', 'pending', NULL, NULL, 'Group discussion'),
(7, 7, '2024-12-01', '10:00:00', '12:00:00', 'approved', 2, '2024-11-26 09:30:00', 'Exam preparation'),
(8, 5, '2024-12-05', '19:00:00', '21:00:00', 'pending', NULL, NULL, 'Class activity');

-- Insert maintenance requests
INSERT INTO `maintenance_requests` (`room_id`, `submitter_id`, `title`, `description`, `status`, `handler_id`, `handled_at`, `handler_remark`) VALUES
(1, 5, 'Faucet leaking', 'Bathroom faucet leaking severely', 'pending', NULL, NULL, NULL),
(2, 6, 'Door lock broken', 'Room door lock cannot be locked', 'in_progress', 4, '2024-11-27 14:00:00', 'Repair scheduled'),
(3, 7, 'Light bulb not working', 'Room light bulb needs replacement', 'completed', 4, '2024-11-26 10:00:00', 'Replaced with new bulb'),
(6, 5, 'AC not cooling', 'Study room air conditioner not cooling', 'pending', NULL, NULL, NULL);

-- Insert inventory items (some assigned to rooms, some in warehouse)
INSERT INTO `inventory_items` (`item_name`, `item_type`, `quantity`, `unit`, `room_id`, `remark`) VALUES
-- Items assigned to rooms (in use)
('Single bed', 'furniture', 4, 'pcs', 1, 'Room A101 - 4 beds'),
('Desk', 'furniture', 4, 'pcs', 1, 'Room A101 - 4 desks'),
('Chair', 'furniture', 4, 'pcs', 1, 'Room A101 - 4 chairs'),
('Air conditioner', 'equipment', 1, 'units', 1, 'Room A101'),
('Single bed', 'furniture', 4, 'pcs', 2, 'Room A102 - 4 beds'),
('Desk', 'furniture', 4, 'pcs', 2, 'Room A102 - 4 desks'),
('Chair', 'furniture', 4, 'pcs', 2, 'Room A102 - 4 chairs'),
('Air conditioner', 'equipment', 1, 'units', 2, 'Room A102'),
('Single bed', 'furniture', 4, 'pcs', 4, 'Room A201 - 4 beds'),
('Desk', 'furniture', 4, 'pcs', 4, 'Room A201 - 4 desks'),
('Chair', 'furniture', 4, 'pcs', 4, 'Room A201 - 4 chairs'),
('Air conditioner', 'equipment', 1, 'units', 4, 'Room A201'),
('Single bed', 'furniture', 4, 'pcs', 5, 'Room A202 - 4 beds'),
('Desk', 'furniture', 4, 'pcs', 5, 'Room A202 - 4 desks'),
('Chair', 'furniture', 4, 'pcs', 5, 'Room A202 - 4 chairs'),
('Air conditioner', 'equipment', 1, 'units', 5, 'Room A202'),
-- Items in common areas / facilities
('Air conditioner', 'equipment', 1, 'units', 6, 'Study Room B101'),
('Air conditioner', 'equipment', 1, 'units', 7, 'Study Room B102'),
('Air conditioner', 'equipment', 1, 'units', 8, 'Activity Room C101'),
('Air conditioner', 'equipment', 1, 'units', 9, 'Activity Room C102'),
('Water dispenser', 'equipment', 1, 'units', 10, 'Common Area D101'),
-- Items in warehouse (room_id = NULL) - spare items
('Single bed', 'furniture', 46, 'pcs', NULL, 'Warehouse - spare beds'),
('Desk', 'furniture', 46, 'pcs', NULL, 'Warehouse - spare desks'),
('Chair', 'furniture', 92, 'pcs', NULL, 'Warehouse - spare chairs'),
('Air conditioner', 'equipment', 17, 'units', NULL, 'Warehouse - spare ACs'),
('Water dispenser', 'equipment', 4, 'units', NULL, 'Warehouse - spare dispensers'),
('Mop', 'supplies', 3, 'pcs', NULL, 'Warehouse - cleaning tools'),
('Broom', 'supplies', 2, 'pcs', NULL, 'Warehouse - cleaning tools'),
('Trash bag', 'supplies', 100, 'rolls', NULL, 'Warehouse'),
('Fluorescent tube', 'equipment', 20, 'tubes', NULL, 'Warehouse - spare tubes');

-- Insert announcements
INSERT INTO `announcements` (`title`, `content`, `publisher_id`, `target_audience`) VALUES
('Welcome Letter', 'Welcome to the residential college! Please complete check-in at the management center from September 1-3.', 2, 'student'),
('Study Room Holiday Notice', 'Study rooms will remain open during the holiday from 8:00-21:00. Please follow usage rules.', 2, 'all'),
('Facility Maintenance Notice', 'Building A will have routine inspection this Saturday, temporary power outage may occur.', 2, 'all'),
('Upcoming Event', 'Welcome party this Friday at 7 PM in Activity Room C101!', 3, 'student');

-- Update room assignments to set current resident properly
UPDATE rooms SET current_resident_id = 5 WHERE id = 1;
UPDATE rooms SET current_resident_id = 6 WHERE id = 2;
UPDATE rooms SET current_resident_id = 7 WHERE id = 4;
UPDATE rooms SET current_resident_id = 8 WHERE id = 5;
