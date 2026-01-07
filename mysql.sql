*
DROP TABLE IF EXISTS `chat_rooms`;
CREATE TABLE `chat_rooms` (
  `room_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `owners` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`owners`)),
  PRIMARY KEY (`room_id`),
  KEY `chat_rooms_owners_index` (`owners`(768)),
  KEY `chat_rooms_room_id_index` (`room_id`)
);

*
DROP TABLE IF EXISTS `failed_jobs`;
CREATE TABLE `failed_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
);

*
DROP TABLE IF EXISTS `friends`;
CREATE TABLE `friends` (
  `sender_id` bigint(20) unsigned NOT NULL,
  `reciever_id` bigint(20) unsigned NOT NULL,
  `status` char(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `friendship_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  PRIMARY KEY (`friendship_id`),
  KEY `friends_sender_id_index` (`sender_id`),
  KEY `friends_reciever_id_index` (`reciever_id`),
  KEY `friends_status_index` (`status`),
  CONSTRAINT `friends_reciever_id_foreign` FOREIGN KEY (`reciever_id`) REFERENCES `users` (`id`),
  CONSTRAINT `friends_sender_id_foreign` FOREIGN KEY (`sender_id`) REFERENCES `users` (`id`)
);

*
DROP TABLE IF EXISTS `messages`;
CREATE TABLE `messages` (
  `sender_id` bigint(20) unsigned NOT NULL,
  `reciever_id` bigint(20) unsigned NOT NULL,
  `content` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` char(25) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'text',
  KEY `messages_sender_id_index` (`sender_id`),
  KEY `messages_reciever_id_index` (`reciever_id`),
  KEY `messages_content_index` (`content`(768)),
  KEY `messages_type_index` (`type`),
  CONSTRAINT `messages_reciever_id_foreign` FOREIGN KEY (`reciever_id`) REFERENCES `users` (`id`),
  CONSTRAINT `messages_sender_id_foreign` FOREIGN KEY (`sender_id`) REFERENCES `users` (`id`)
);

*
DROP TABLE IF EXISTS `password_resets`;
CREATE TABLE `password_resets` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  KEY `password_resets_email_index` (`email`)
);

*
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `profile_picture` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'avatar.png',
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  KEY `users_name_index` (`name`),
  KEY `users_email_index` (`email`),
  KEY `users_email_verified_at_index` (`email_verified_at`),
  KEY `users_profile_picture_index` (`profile_picture`),
  KEY `users_password_index` (`password`)
);
