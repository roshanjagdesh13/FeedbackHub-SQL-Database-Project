-- FeedbackHub Database Structure
-- Compatible with XAMPP/phpMyAdmin

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

--
-- Database: `feedback_system`
--
CREATE DATABASE IF NOT EXISTS `feedback_system` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `feedback_system`;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','user') NOT NULL DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`user_id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `name`, `email`, `password`, `role`, `created_at`) VALUES
(1, 'Admin User', 'admin@feedback.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', '2024-01-01 00:00:00'),
(2, 'John Doe', 'user@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user', '2024-01-01 00:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `category_id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`category_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`category_id`, `name`, `description`, `created_at`) VALUES
(1, 'Bug Report', 'Report bugs and technical issues', '2024-01-01 00:00:00'),
(2, 'Feature Request', 'Request new features and improvements', '2024-01-01 00:00:00'),
(3, 'Suggestion', 'General suggestions for improvement', '2024-01-01 00:00:00'),
(4, 'Complaint', 'Complaints and concerns', '2024-01-01 00:00:00'),
(5, 'General Feedback', 'General feedback and comments', '2024-01-01 00:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `feedback_id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `rating` int(11) NOT NULL CHECK (`rating` >= 1 AND `rating` <= 5),
  `status` enum('pending','in_progress','resolved','rejected') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`feedback_id`),
  KEY `user_id` (`user_id`),
  KEY `category_id` (`category_id`),
  CONSTRAINT `feedback_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  CONSTRAINT `feedback_ibfk_2` FOREIGN KEY (`category_id`) REFERENCES `categories` (`category_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `feedback`
--

INSERT INTO `feedback` (`feedback_id`, `user_id`, `category_id`, `subject`, `message`, `rating`, `status`, `created_at`) VALUES
(1, 2, 1, 'Login button not working on mobile', 'The login button on mobile devices does not respond when clicked. Please fix this issue.', 2, 'pending', '2024-12-15 10:30:00'),
(2, 2, 2, 'Add dark mode support', 'It would be great if the application had a dark mode option for better viewing at night.', 5, 'in_progress', '2024-12-14 09:15:00'),
(3, 2, 3, 'Improve search functionality', 'The search feature could be faster and show more relevant results.', 4, 'pending', '2024-12-13 14:20:00'),
(4, 2, 1, 'Email notifications not sent', 'I am not receiving email notifications for feedback responses.', 3, 'resolved', '2024-12-12 11:45:00'),
(5, 2, 5, 'Great app! Love the interface', 'The user interface is very clean and easy to use. Great work!', 5, 'resolved', '2024-12-11 16:00:00'),
(6, 2, 4, 'Slow loading times', 'The dashboard takes too long to load. Please optimize the performance.', 2, 'pending', '2024-12-10 08:30:00'),
(7, 2, 2, 'Export reports to PDF', 'Add a feature to export feedback reports to PDF format.', 4, 'in_progress', '2024-12-09 13:45:00'),
(8, 2, 3, 'Add multi-language support', 'It would be helpful to have the app available in multiple languages.', 5, 'pending', '2024-12-08 10:20:00');

-- --------------------------------------------------------

--
-- Table structure for table `responses`
--

CREATE TABLE `responses` (
  `response_id` int(11) NOT NULL AUTO_INCREMENT,
  `feedback_id` int(11) NOT NULL,
  `admin_id` int(11) NOT NULL,
  `response_text` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`response_id`),
  KEY `feedback_id` (`feedback_id`),
  KEY `admin_id` (`admin_id`),
  CONSTRAINT `responses_ibfk_1` FOREIGN KEY (`feedback_id`) REFERENCES `feedback` (`feedback_id`) ON DELETE CASCADE,
  CONSTRAINT `responses_ibfk_2` FOREIGN KEY (`admin_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `responses`
--

INSERT INTO `responses` (`response_id`, `feedback_id`, `admin_id`, `response_text`, `created_at`) VALUES
(1, 4, 1, 'Thank you for reporting this issue. We have fixed the email notification system and it should be working now.', '2024-12-12 15:30:00'),
(2, 5, 1, 'Thank you for your positive feedback! We appreciate your support.', '2024-12-11 18:00:00');

COMMIT;
