/**
 * media module
 * SQL updates
 *
 * Part of »Zugzwang Project«
 * https://www.zugzwang.org/modules/media
 *
 * @author Gustaf Mossakowski <gustaf@koenige.org>
 * @copyright Copyright © 2017, 2020-2024, 2026 Gustaf Mossakowski
 * @license http://opensource.org/licenses/lgpl-3.0.html LGPL-3.0
 */


/* 2017-07-21-1 */	ALTER TABLE `filetypes` CHANGE `filetype` `filetype` varchar(7) COLLATE 'latin1_general_ci' NOT NULL AFTER `filetype_id`, CHANGE `mime_content_type` `mime_content_type` varchar(31) COLLATE 'latin1_general_cs' NOT NULL AFTER `filetype`, CHANGE `mime_subtype` `mime_subtype` varchar(127) COLLATE 'latin1_general_cs' NOT NULL AFTER `mime_content_type`, CHANGE `filetype_description` `filetype_description` varchar(63) COLLATE 'utf8mb4_unicode_ci' NULL AFTER `mime_subtype`, COLLATE 'utf8mb4_unicode_ci';
/* 2017-07-21-2 */	ALTER TABLE `media` CHANGE `title` `title` varchar(127) COLLATE 'utf8mb4_unicode_ci' NOT NULL AFTER `main_medium_id`, CHANGE `description` `description` text COLLATE 'utf8mb4_unicode_ci' NULL AFTER `title`, CHANGE `source` `source` varchar(255) COLLATE 'utf8mb4_unicode_ci' NULL AFTER `time`, ADD `clipping` enum('center','top','right','bottom','left') COLLATE 'latin1_general_ci' NOT NULL DEFAULT 'center' AFTER `published`, CHANGE `filename` `filename` varchar(255) COLLATE 'latin1_general_cs' NOT NULL AFTER `sequence`, ADD `width_px` mediumint unsigned NULL AFTER `version`, ADD `height_px` mediumint unsigned NULL AFTER `width_px`, COLLATE 'utf8mb4_unicode_ci';
/* 2020-05-19-1 */	ALTER TABLE `media` ADD `parameters` varchar(255) NULL AFTER `height_px`;
/* 2020-05-19-2 */	INSERT INTO filetypes (`filetype`, `filetype_description`, `mime_content_type`, `mime_subtype`, `extension`) VALUES ('youtube', 'YouTube Video', 'application', 'octet-stream', '');
/* 2020-05-26-1 */	ALTER TABLE `media` CHANGE `parameters` `parameters` varchar(750) COLLATE 'utf8mb4_unicode_ci' NULL AFTER `height_px`;
/* 2020-05-27-1 */	ALTER TABLE `media` CHANGE `parameters` `parameters` text COLLATE 'utf8mb4_unicode_ci' NULL AFTER `height_px`;
/* 2020-12-09-1 */	CREATE TABLE `media_access` (`medium_access_id` int unsigned NOT NULL AUTO_INCREMENT, `medium_id` int unsigned DEFAULT NULL, `usergroup_id` int unsigned NOT NULL, `access_category_id` int unsigned NOT NULL, `last_update` timestamp NOT NULL, PRIMARY KEY (`medium_access_id`), UNIQUE KEY `medium_id_usergroup_id` (`medium_id`,`usergroup_id`), KEY `usergroup_id` (`usergroup_id`), KEY `access_category_id` (`access_category_id`)) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/* 2020-12-09-2 */	INSERT INTO _relations (`master_db`, `master_table`, `master_field`, `detail_db`, `detail_table`, `detail_id_field`, `detail_field`, `delete`) VALUES ((SELECT DATABASE()), 'media', 'medium_id', (SELECT DATABASE()), 'media_access', 'medium_access_id', 'medium_id', 'delete');
/* 2020-12-09-3 */	INSERT INTO _relations (`master_db`, `master_table`, `master_field`, `detail_db`, `detail_table`, `detail_id_field`, `detail_field`, `delete`) VALUES ((SELECT DATABASE()), 'usergroups', 'usergroup_id', (SELECT DATABASE()), 'media_access', 'medium_access_id', 'usergroup_id', 'no-delete');
/* 2020-12-09-4 */	INSERT INTO _relations (`master_db`, `master_table`, `master_field`, `detail_db`, `detail_table`, `detail_id_field`, `detail_field`, `delete`) VALUES ((SELECT DATABASE()), 'categories', 'category_id', (SELECT DATABASE()), 'media_access', 'medium_access_id', 'access_category_id', 'no-delete');
/* 2021-04-24-1 */	ALTER TABLE `media` ADD `alternative_text` varchar(500) COLLATE 'utf8mb4_unicode_ci' NULL AFTER `description`;
/* 2021-10-31-1 */	ALTER TABLE `media` CHANGE `clipping` `clipping` enum('center','top','bottom','right','left','custom') COLLATE 'latin1_general_ci' NOT NULL DEFAULT 'center' AFTER `published`;
/* 2022-09-29-1 */	ALTER TABLE `media` ADD INDEX `filename` (`filename`);
/* 2023-05-13-1 */	INSERT INTO categories (`category`, `description`, `main_category_id`, `path`, `parameters`, `sequence`, `last_update`) VALUES ('Media', NULL, (SELECT category_id FROM categories c WHERE path = 'jobs'), 'jobs/media', '&alias=jobs/media&max_requests=2', NULL, NOW());
/* 2023-07-26-1 */	CREATE TABLE `media_categories` (`medium_category_id` int unsigned NOT NULL AUTO_INCREMENT, `medium_id` int unsigned NOT NULL, `category_id` int unsigned NOT NULL, `type_category_id` int unsigned NOT NULL, `sequence` tinyint DEFAULT NULL, `last_update` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP, PRIMARY KEY (`medium_category_id`), UNIQUE KEY `category_id` (`category_id`,`medium_id`), KEY `medium_id` (`medium_id`), KEY `type_category_id` (`type_category_id`)) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/* 2023-07-26-2 */	INSERT INTO _relations (`master_db`, `master_table`, `master_field`, `detail_db`, `detail_table`, `detail_id_field`, `detail_field`, `delete`) VALUES ((SELECT DATABASE()), 'media', 'medium_id', (SELECT DATABASE()), 'media_categories', 'medium_category_id', 'medium_id', 'delete');
/* 2023-07-26-3 */	INSERT INTO _relations (`master_db`, `master_table`, `master_field`, `detail_db`, `detail_table`, `detail_id_field`, `detail_field`, `delete`) VALUES ((SELECT DATABASE()), 'categories', 'category_id', (SELECT DATABASE()), 'media_categories', 'medium_category_id', 'category_id', 'no-delete');
/* 2023-07-26-4 */	INSERT INTO _relations (`master_db`, `master_table`, `master_field`, `detail_db`, `detail_table`, `detail_id_field`, `detail_field`, `delete`) VALUES ((SELECT DATABASE()), 'categories', 'category_id', (SELECT DATABASE()), 'media_categories', 'medium_category_id', 'type_category_id', 'no-delete');
/* 2023-07-26-5 */	INSERT INTO categories (`category`, `description`, `main_category_id`, `path`, `parameters`, `sequence`, `last_update`) VALUES ('Tags', NULL, NULL, 'tags', '&alias=tags', NULL, NOW());
/* 2023-09-08-1 */	ALTER TABLE `media_categories` ADD `property` varchar(255) NULL AFTER `category_id`;
/* 2023-12-16-1 */	ALTER TABLE `filetypes` CHANGE `filetype` `filetype` varchar(10) COLLATE 'latin1_general_ci' NOT NULL AFTER `filetype_id`;
/* 2024-03-16-1 */	ALTER TABLE `media_access` CHANGE `last_update` `last_update` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP;
/* 2024-08-23-1 */	UPDATE _settings SET setting_key = 'media_embed_path_twitch' WHERE setting_key = 'embed_path_twitch';
/* 2024-08-23-2 */	UPDATE _settings SET setting_key = 'media_embed_path_youtube' WHERE setting_key = 'embed_path_youtube';
/* 2026-01-01-1 */	UPDATE /*_PREFIX_*/media SET `parameters` = CONCAT('&', `parameters`) WHERE NOT ISNULL(`parameters`) AND `parameters` != '' AND `parameters` NOT LIKE '&%';
/* 2026-03-12-1 */	DELETE FROM _settings WHERE setting_key = 'media_download_path';
/* 2026-03-12-2 */	DELETE FROM _settings WHERE setting_key = 'media_import_path';
/* 2026-03-12-3 */	DELETE FROM _settings WHERE setting_key = 'media_internal_path';
/* 2026-03-12-4 */	DELETE FROM _settings WHERE setting_key = 'media_internal_folder_path';
/* 2026-03-16-1 */	UPDATE webpages SET parameters = CONCAT(IFNULL(parameters, ''), '&route=privacy_policy') WHERE CONCAT(identifier, IF(ending = 'none', '', ending)) = '/*_SETTING privacy_policy_url _*/';
/* 2026-03-16-2 */	DELETE FROM _settings WHERE setting_key = 'privacy_policy_url';
/* 2026-10-01-1 */	INSERT INTO redirects (old_url, new_url, code, website_id) SELECT CONCAT('/*_SETTING files_path _*/', '/', m.filename COLLATE latin1_general_ci), CONCAT('/*_SETTING files_path _*/', '/', parent.filename COLLATE latin1_general_ci, '/', m.filename COLLATE latin1_general_ci), 301, 1 FROM /*_PREFIX_*/media m INNER JOIN /*_PREFIX_*/media parent ON m.main_medium_id = parent.medium_id INNER JOIN /*_PREFIX_*/filetypes ft ON m.filetype_id = ft.filetype_id WHERE m.filename NOT LIKE '%/%' AND m.main_medium_id IS NOT NULL AND parent.filename != '' AND ft.filetype IN ('youtube', 'twitch') AND NOT EXISTS (SELECT 1 FROM /*_PREFIX_*/redirects r WHERE r.old_url = CONCAT('/*_SETTING files_path _*/', '/', m.filename COLLATE latin1_general_ci) AND r.website_id = 1);
/* 2026-10-01-2 */	UPDATE /*_PREFIX_*/media m INNER JOIN /*_PREFIX_*/media parent ON m.main_medium_id = parent.medium_id INNER JOIN /*_PREFIX_*/filetypes ft ON m.filetype_id = ft.filetype_id SET m.filename = CONCAT(parent.filename, '/', m.filename) WHERE m.filename NOT LIKE '%/%' AND m.main_medium_id IS NOT NULL AND parent.filename != '' AND ft.filetype IN ('youtube', 'twitch');
/* 2026-10-02-1 */	UPDATE /*_PREFIX_*/media SET parameters = REGEXP_REPLACE(parameters, '&amp;rs=[^&]*', '') WHERE parameters LIKE '%&amp;rs=%';
/* 2026-10-02-2 */	UPDATE /*_PREFIX_*/media SET parameters = NULL WHERE parameters IS NOT NULL AND TRIM(BOTH '&' FROM parameters) = '';
/* 2026-11-18-1 */	CREATE TABLE `downloads` (`download_id` int unsigned NOT NULL AUTO_INCREMENT, `title` varchar(127) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL, `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci, `access_token` varchar(32) CHARACTER SET latin1 COLLATE latin1_general_cs NOT NULL, `valid_from` datetime NOT NULL, `valid_until` datetime NOT NULL, `download_count` int unsigned NOT NULL DEFAULT '0', `last_download` datetime DEFAULT NULL, `created` datetime NOT NULL, `last_update` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP, PRIMARY KEY (`download_id`), UNIQUE KEY `access_token` (`access_token`), KEY `valid_until` (`valid_until`)) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/* 2026-11-18-2 */	CREATE TABLE `downloads_media` (`download_medium_id` int unsigned NOT NULL AUTO_INCREMENT, `download_id` int unsigned NOT NULL, `medium_id` int unsigned NOT NULL, `last_update` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP, PRIMARY KEY (`download_medium_id`), UNIQUE KEY `download_id_medium_id` (`download_id`,`medium_id`), KEY `medium_id` (`medium_id`)) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/* 2026-11-18-3 */	INSERT INTO _relations (`master_db`, `master_table`, `master_field`, `detail_db`, `detail_table`, `detail_id_field`, `detail_field`, `delete`) VALUES ((SELECT DATABASE()), 'downloads', 'download_id', (SELECT DATABASE()), 'downloads_media', 'download_medium_id', 'download_id', 'delete');
/* 2026-11-18-4 */	INSERT INTO _relations (`master_db`, `master_table`, `master_field`, `detail_db`, `detail_table`, `detail_id_field`, `detail_field`, `delete`) VALUES ((SELECT DATABASE()), 'media', 'medium_id', (SELECT DATABASE()), 'downloads_media', 'download_medium_id', 'medium_id', 'delete');
/* 2026-11-21-1 */	UPDATE categories SET `parameters` = REPLACE(`parameters`, '&administer=', '&media_access_administer=') WHERE `parameters` LIKE '%&administer=%';
/* 2026-11-21-2 */	UPDATE categories SET `parameters` = REPLACE(`parameters`, '&delete=', '&media_access_delete=') WHERE `parameters` LIKE '%&delete=%';
/* 2026-11-21-3 */	UPDATE categories SET `parameters` = REPLACE(`parameters`, '&read=', '&media_access_read=') WHERE `parameters` LIKE '%&read=%';
/* 2026-11-21-4 */	UPDATE categories SET `parameters` = REPLACE(`parameters`, '&write=', '&media_access_edit=') WHERE `parameters` LIKE '%&write=%';
/* 2026-11-21-5 */	INSERT INTO categories (`category`, `description`, `main_category_id`, `path`, `parameters`, `sequence`, `last_update`) VALUES ('Access', NULL, NULL, 'access', '&alias=access', NULL, NOW());
