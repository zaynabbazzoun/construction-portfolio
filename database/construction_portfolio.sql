CREATE DATABASE IF NOT EXISTS `construction_portfolio`
  DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `construction_portfolio`;

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

CREATE TABLE `projects` (
  `id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `title` varchar(150) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `image` varchar(255) NOT NULL,
  `link_url` varchar(255) DEFAULT NULL,
  `sort_order` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `projects` (`id`, `category_id`, `title`, `description`, `image`, `link_url`, `sort_order`, `is_active`) VALUES
(1, 1, 'Sunset Ridge Villa', 'Premium residential complex with contemporary architecture.', 'assets/project-1.jpg', NULL, 1, 1),
(2, 2, 'Metro Business Hub', 'State-of-the-art office complex in the city center.', 'assets/project-2.jpg', NULL, 2, 1),
(3, 3, 'Riverside Highway Bridge', 'Major bridge connecting the northern corridor.', 'assets/project-3.jpg', NULL, 3, 1),
(4, 1, 'Lakeview Apartments', 'Modern waterfront apartments with panoramic views.', 'assets/project-4.jpg', NULL, 4, 1),
(5, 2, 'Harbor Tech Park', 'Smart office campus built for growing companies.', 'assets/project-5.jpg', NULL, 5, 1),
(6, 3, 'Northgate Tunnel Expansion', 'Twin-bore tunnel easing traffic across the city.', 'assets/project-6.jpg', NULL, 6, 1),
(7, 1, 'Oakwood Family Homes', 'Energy-efficient family homes in a green neighborhood.', 'assets/project-7.jpg', NULL, 7, 1),
(8, 2, 'Central Plaza Mall', 'Retail and leisure complex in the heart of downtown.', 'assets/project-8.jpg', NULL, 8, 1),
(9, 3, 'Eastside Water Plant', 'High-capacity water treatment facility for the region.', 'assets/project-9.jpg', NULL, 9, 1),
(10, 1, 'Maple Court Townhouses', 'Contemporary townhouses designed around shared gardens.', 'assets/project-10.jpg', NULL, 10, 1),
(11, 2, 'Skyline Corporate Tower', 'Landmark high-rise headquarters with sustainable design.', 'assets/project-11.jpg', NULL, 11, 1),
(12, 3, 'Valley Rail Connector', 'New rail link joining two growing industrial zones.', 'assets/project-12.jpg', NULL, 12, 1);

CREATE TABLE `project_categories` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `sort_order` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `project_categories` (`id`, `name`, `sort_order`) VALUES
(1, 'Residential', 1),
(2, 'Commercial', 2),
(3, 'Infrastructure', 3);

CREATE TABLE `section_content` (
  `id` int(11) NOT NULL,
  `section` varchar(30) NOT NULL,
  `field_key` varchar(50) NOT NULL,
  `field_value` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `section_content` (`id`, `section`, `field_key`, `field_value`) VALUES
(1, 'general', 'site_name', 'Constructify'),
(2, 'general', 'logo', 'assets/logo.png'),
(3, 'general', 'nav_phone', '+1 (555) 234-6789'),
(4, 'general', 'estimate_button_text', 'Get Estimate'),
(5, 'hero', 'small_heading', 'Trusted Construction Partner Since 1998'),
(6, 'hero', 'title', 'Building Tomorrow\'s Infrastructure'),
(7, 'hero', 'title_highlight', 'Today'),
(8, 'hero', 'description', 'Voluptatem accusantium doloremque laudantium totam rem aperiam eaque ipsa quae ab illo inventore veritatis et quasi architecto beatae vitae.'),
(9, 'hero', 'background_image', 'assets/hero-bg.jpg'),
(10, 'hero', 'button1_text', 'Explore Our Projects'),
(11, 'hero', 'button2_text', 'Request a Quote'),
(12, 'about', 'heading', 'Our Services'),
(13, 'about', 'subtitle', 'Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur'),
(14, 'about', 'image_main', 'assets/about-1.jpg'),
(15, 'about', 'image_secondary', 'assets/about-2.jpg'),
(16, 'about', 'badge_number', '25+'),
(17, 'about', 'badge_label', 'Years Experience'),
(18, 'about', 'button1_text', 'Start Your Project'),
(19, 'about', 'button2_text', 'View Our Work'),
(20, 'services', 'image', 'assets/services.jpg'),
(21, 'services', 'image_caption', 'We Deliver Excellence in Every Project'),
(22, 'services', 'link_text', 'Get a Free Consultation'),
(23, 'projects', 'subtitle', 'Excepteur sint occaecat cupidatat non proident sunt in culpa qui officia deserunt mollit anim id est laborum'),
(24, 'projects', 'all_tab_label', 'All Projects'),
(25, 'contact', 'small_label', 'Get in Touch'),
(26, 'contact', 'heading', 'Let\'s Build Together'),
(27, 'contact', 'description', 'Have a project in mind? Get in touch with our team for a free consultation and quote.'),
(28, 'contact', 'button_text', 'Send Message'),
(29, 'projects', 'per_page', '6'),
(30, 'projects', 'heading', 'Our Projects'),
(31, 'stats', 'small_label', 'Our Track Record'),
(32, 'stats', 'heading', 'Numbers That Speak for Our Commitment'),
(33, 'stats', 'description', 'Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque laudantium totam rem aperiam eaque ipsa quae ab illo inventore.'),
(34, 'stats', 'link_text', 'View Our Projects');

CREATE TABLE `section_items` (
  `id` int(11) NOT NULL,
  `section` varchar(30) NOT NULL,
  `icon` varchar(60) DEFAULT NULL,
  `title` varchar(150) DEFAULT NULL,
  `value` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `sort_order` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `section_items` (`id`, `section`, `icon`, `title`, `value`, `description`, `sort_order`, `is_active`) VALUES
(1, 'hero', NULL, 'Years Experience', '25+', NULL, 1, 1),
(2, 'hero', NULL, 'Projects Completed', '850+', NULL, 2, 1),
(3, 'hero', NULL, 'Team Experts', '120+', NULL, 3, 1),
(4, 'hero', NULL, 'Industry Awards', '35+', NULL, 4, 1),
(5, 'about', 'shield-check', 'Licensed & Insured', NULL, 'Our team is fully licensed and insured, giving you peace of mind during every project.', 1, 1),
(6, 'about', 'clock', 'On-Time Delivery', NULL, 'We value your time and complete projects on schedule without compromising quality.', 2, 1),
(7, 'about', 'people', 'Expert Workforce', NULL, 'Our skilled professionals ensure top-quality workmanship and attention to detail.', 3, 1),
(8, 'about', 'trophy', 'Award Winning', NULL, 'Recognized in the industry awards for our commitment to excellence.', 4, 1),
(9, 'services', 'building', 'Residential Building', NULL, 'Neque porro quisquam est qui dolorem ipsum quia dolor sit amet consectetur adipisci velit.', 1, 1),
(10, 'services', 'briefcase', 'Commercial Projects', NULL, 'Ut enim ad minima veniam quis nostrum exercitationem ullam corporis suscipit laboriosam.', 2, 1),
(11, 'services', 'hammer', 'Renovation & Remodeling', NULL, 'Quis autem vel eum iure reprehenderit qui in ea voluptate velit esse quam nihil molestiae.', 3, 1),
(12, 'services', 'signpost-split', 'Road & Infrastructure', NULL, 'Temporibus autem quibusdam et aut officiis debitis aut rerum necessitatibus saepe eveniet.', 4, 1),
(13, 'services', 'clipboard-data', 'Project Management', NULL, 'Nemo enim ipsam voluptatem quia voluptas sit aspernatur aut odit aut fugit sed quia.', 5, 1),
(14, 'services', 'rulers', 'Architecture & Design', NULL, 'At vero eos et accusamus et iusto odio dignissimos ducimus qui blanditiis praesentium.', 6, 1),
(15, 'contact', 'phone', 'Phone', '+1 (555) 234-6789', NULL, 1, 1),
(16, 'contact', 'mail', 'Email', 'info@constructify.com', NULL, 2, 1),
(17, 'contact', 'map-pin', 'Address', '123 Construction Ave, New York, NY 10001', NULL, 3, 1),
(18, 'stats', 'bar-chart', 'Projects Delivered', '850+', NULL, 1, 1),
(19, 'stats', 'emoji-smile', 'Satisfied Clients', '620+', NULL, 2, 1),
(20, 'stats', 'people', 'Skilled Workers', '120+', NULL, 3, 1),
(21, 'stats', 'award', 'Industry Awards', '35+', NULL, 4, 1);

ALTER TABLE `projects`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`);

ALTER TABLE `project_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

ALTER TABLE `section_content`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_section_field` (`section`,`field_key`);

ALTER TABLE `section_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_section` (`section`,`sort_order`);

ALTER TABLE `projects`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

ALTER TABLE `project_categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

ALTER TABLE `section_content`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

ALTER TABLE `section_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

ALTER TABLE `projects`
  ADD CONSTRAINT `projects_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `project_categories` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

UPDATE section_content
SET field_value = 'Built on Trust. Driven by Quality.'
WHERE section = 'about' AND field_key = 'heading';

UPDATE section_content
SET field_value = 'Every project starts with a commitment to quality, safety, and craftsmanship.'
WHERE section = 'about' AND field_key = 'subtitle';

INSERT INTO section_content (section, field_key, field_value)
VALUES
  ('services', 'heading', 'Our Construction Services'),
  ('services', 'subtitle', 'From residential spaces to commercial buildings and infrastructure, we build with purpose.')
ON DUPLICATE KEY UPDATE field_value = VALUES(field_value);

START TRANSACTION;

UPDATE section_content
SET field_value = 'assets/logo.svg'
WHERE section = 'general' AND field_key = 'logo';

UPDATE section_content
SET field_value = 'We turn ideas into thoughtfully built spaces, from homes and commercial developments to essential infrastructure.'
WHERE section = 'hero' AND field_key = 'description';

UPDATE section_content
SET field_value = 'Explore selected residential, commercial, and infrastructure projects that bring design and engineering together.'
WHERE section = 'projects' AND field_key = 'subtitle';

UPDATE section_content
SET field_value = 'A closer look at the people, experience, and projects that shape our construction portfolio.'
WHERE section = 'stats' AND field_key = 'description';

UPDATE section_items
SET description = CASE title
  WHEN 'Residential Building' THEN 'Well-planned homes and residential spaces designed for comfort, function, and lasting value.'
  WHEN 'Commercial Projects' THEN 'Flexible work and business spaces planned around everyday use and future growth.'
  WHEN 'Renovation & Remodeling' THEN 'Thoughtful improvements that refresh existing spaces while respecting their original character.'
  WHEN 'Road & Infrastructure' THEN 'Civil construction solutions that support safer connections and resilient communities.'
  WHEN 'Project Management' THEN 'Coordinating the moving parts of a project, from planning and scheduling to delivery.'
  WHEN 'Architecture & Design' THEN 'Practical, considered designs that balance appearance, performance, and buildability.'
  ELSE description
END
WHERE section = 'services'
  AND title IN (
    'Residential Building', 'Commercial Projects', 'Renovation & Remodeling',
    'Road & Infrastructure', 'Project Management', 'Architecture & Design'
  );

COMMIT;

CREATE TABLE IF NOT EXISTS `admins` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(80) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `failed_attempts` int(11) NOT NULL DEFAULT 0,
  `locked_until` datetime DEFAULT NULL,
  `last_login` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_admin_username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT IGNORE INTO `section_content` (`section`, `field_key`, `field_value`) VALUES
('general', 'nav_home', 'Home'),
('general', 'nav_about', 'About'),
('general', 'nav_services', 'Services'),
('general', 'nav_projects', 'Projects'),
('general', 'nav_contact', 'Contact'),
('general', 'footer_text', 'Construction portfolio'),
('general', 'meta_description', 'Trusted construction partner: residential, commercial and infrastructure projects.');
