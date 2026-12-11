CREATE DATABASE cems;
USE cems;

CREATE TABLE `user` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `fullname` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(100) NOT NULL,
  `role` enum('admin','staff','student','public') NOT NULL DEFAULT 'public',
  `reset_token_hash` varchar(64) DEFAULT NULL,
  `reset_token_expires_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


CREATE TABLE `events` (
  `event_id` int(11) NOT NULL AUTO_INCREMENT,
  `event_name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `category` varchar(100) NOT NULL,
  `venue` varchar(255) DEFAULT 'TBC',
  `max_participants` int(11) DEFAULT 100,
  `status` enum('PENDING', 'APPROVED', 'REJECTED', 'Open', 'Closed', 'Canceled') DEFAULT 'PENDING',
  `event_date` date NOT NULL,
  `event_time` time NOT NULL,
  `poster_path` varchar(255) DEFAULT 'default_event.jpg',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `organizer_id` int(11) DEFAULT NULL,
  `user_id` int(11) NOT NULL,
  PRIMARY KEY (`event_id`),
  KEY `fk_events_user` (`user_id`),
  CONSTRAINT `fk_events_user` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


CREATE TABLE `registrations` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `event_id` int(11) NOT NULL,
  `booking_date` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_registrations_user` (`user_id`),
  KEY `fk_registrations_event` (`event_id`),
  CONSTRAINT `fk_registrations_user` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_registrations_event` FOREIGN KEY (`event_id`) REFERENCES `events` (`event_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `user` (`id`, `fullname`, `username`, `password`, `email`, `role`) 
VALUES (1, 'Admin User', 'admin', 'password_hash', 'admin@cems.com', 'staff');


INSERT INTO `events` (`event_name`, `description`, `category`, `venue`, `event_date`, `event_time`, `poster_path`, `user_id`, `status`) VALUES
('Annual Sport Carnival', 'Join us for a day of track and field, football, and fun games. Open to all students!', 'Sports', 'Main Stadium', '2026-01-22', '08:00:00', 'sports.jpg', 1, 'Open'),
('Coding Workshop 101', 'Learn the basics of Web Engineering using PHP and MySQL. Laptop required.', 'Workshop', 'Lab 2, FKI', '2026-01-20', '14:00:00', 'coding.jpg', 1, 'Open'),
('Sustainability Seminar', 'A talk on how we can make our campus greener and more eco-friendly.', 'Seminar', 'Main Auditorium', '2026-01-29', '09:30:00', 'seminar.jpg', 1, 'Open');