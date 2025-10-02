-- Enhanced TTG Database Schema Updates
-- Run this after importing the original timetable_db.sql

-- 1. Create users table for role-based authentication
CREATE TABLE IF NOT EXISTS `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(100) NOT NULL,
  `email` varchar(200) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` enum('admin','teacher') NOT NULL,
  `teacher_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `last_login` timestamp NULL DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`),
  KEY `fk_users_teacher` (`teacher_id`),
  CONSTRAINT `fk_users_teacher` FOREIGN KEY (`teacher_id`) REFERENCES `teachers` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- 2. Migrate existing admin to users table
INSERT INTO `users` (`username`, `email`, `password_hash`, `role`, `teacher_id`, `created_at`) 
SELECT `UserName`, `Email`, `Password`, 'admin', NULL, `AdminRegdate` 
FROM `tbladmin` 
WHERE NOT EXISTS (SELECT 1 FROM `users` WHERE `username` = `tbladmin`.`UserName`);

-- 3. Create default teacher accounts (password: teacher123)
INSERT INTO `users` (`username`, `email`, `password_hash`, `role`, `teacher_id`) VALUES
('nitesh.yadav', 'nitesh@college.edu', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'teacher', 1),
('shivangi.yadav', 'shivangi@college.edu', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'teacher', 2),
('garima.singh', 'garima@college.edu', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'teacher', 3),
('amita.iyer', 'amita@college.edu', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'teacher', 4),
('amit.desai', 'amit@college.edu', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'teacher', 5)
ON DUPLICATE KEY UPDATE `username` = VALUES(`username`);

-- 4. Add constraints to prevent scheduling conflicts
-- Ensure only one class per timeslot per class
ALTER TABLE `timetable` ADD CONSTRAINT `uq_class_timeslot` UNIQUE (`class_id`, `timeslot_id`);

-- 5. Add helpful indexes for performance
CREATE INDEX `idx_tt_teacher_timeslot` ON `timetable`(`teacher_id`, `timeslot_id`);
CREATE INDEX `idx_tt_room_timeslot` ON `timetable`(`classroom_id`, `timeslot_id`);

-- 6. Add teacher availability table (optional - for future enhancements)
CREATE TABLE IF NOT EXISTS `teacher_availability` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `teacher_id` int(11) NOT NULL,
  `day` varchar(50) NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `is_available` tinyint(1) DEFAULT 1,
  PRIMARY KEY (`id`),
  KEY `fk_availability_teacher` (`teacher_id`),
  CONSTRAINT `fk_availability_teacher` FOREIGN KEY (`teacher_id`) REFERENCES `teachers` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- 7. Add audit log table for timetable changes
CREATE TABLE IF NOT EXISTS `timetable_audit` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `timetable_id` int(11) DEFAULT NULL,
  `action` enum('INSERT','UPDATE','DELETE') NOT NULL,
  `old_values` text DEFAULT NULL,
  `new_values` text DEFAULT NULL,
  `changed_by` int(11) DEFAULT NULL,
  `changed_at` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `fk_audit_user` (`changed_by`),
  CONSTRAINT `fk_audit_user` FOREIGN KEY (`changed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- 8. Update classes for college undergraduate naming
UPDATE `classes` SET `name` = 'Computer Science - Year 1' WHERE `id` = 1;
UPDATE `classes` SET `name` = 'Computer Science - Year 2' WHERE `id` = 2;
UPDATE `classes` SET `name` = 'Computer Science - Year 3' WHERE `id` = 3;
UPDATE `classes` SET `name` = 'Computer Science - Year 4' WHERE `id` = 5;
UPDATE `classes` SET `name` = 'Information Technology - Year 1' WHERE `id` = 6;

-- Add more college classes
INSERT INTO `classes` (`name`) VALUES 
('Electronics Engineering - Year 1'),
('Electronics Engineering - Year 2'),
('Mechanical Engineering - Year 1'),
('Mechanical Engineering - Year 2')
ON DUPLICATE KEY UPDATE `name` = VALUES(`name`);
