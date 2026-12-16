<?php 

/**
 * media module
 * Table definition for 'downloads_media'
 *
 * Part of »Zugzwang Project«
 * https://www.zugzwang.org/modules/media
 *
 * @author Gustaf Mossakowski <gustaf@koenige.org>
 * @copyright Copyright © 2026 Gustaf Mossakowski
 * @license http://opensource.org/licenses/lgpl-3.0.html LGPL-3.0
 */


$zz['title'] = 'Media in Downloads';
$zz['table'] = '/*_PREFIX_*/downloads_media';

$zz['fields'][1]['title'] = 'ID';
$zz['fields'][1]['field_name'] = 'download_medium_id';
$zz['fields'][1]['type'] = 'id';

$zz['fields'][2]['title'] = 'Download';
$zz['fields'][2]['field_name'] = 'download_id';
$zz['fields'][2]['type'] = 'select';
$zz['fields'][2]['sql'] = 'SELECT download_id, title, valid_until
	FROM /*_PREFIX_*/downloads
	ORDER BY valid_until DESC, title';
$zz['fields'][2]['display_field'] = 'download';
$zz['fields'][2]['search'] = '/*_PREFIX_*/downloads.title';

$zz['fields'][3]['title'] = 'Medium';
$zz['fields'][3]['field_name'] = 'medium_id';
$zz['fields'][3]['type'] = 'select';
$zz['fields'][3]['sql'] = 'SELECT /*_PREFIX_*/media.medium_id, folders.title AS folder
		, CONCAT("[", /*_PREFIX_*/media.medium_id, "] ", /*_PREFIX_*/media.title) AS medium
	FROM /*_PREFIX_*/media
	LEFT JOIN /*_PREFIX_*/media folders
		ON /*_PREFIX_*/media.main_medium_id = folders.medium_id
	WHERE /*_PREFIX_*/media.filetype_id != /*_ID filetypes folder _*/
	ORDER BY folders.title, /*_PREFIX_*/media.title';
$zz['fields'][3]['display_field'] = 'medium';
$zz['fields'][3]['group'] = 'folder';
$zz['fields'][3]['exclude_from_search'] = true;

$zz['fields'][4]['title'] = 'Preview';
$zz['fields'][4]['field_name'] = 'image';
$zz['fields'][4]['type'] = 'image';
$zz['fields'][4]['class'] = 'preview';
$zz['fields'][4]['path'] = [
	'root' => wrap_setting('media_folder'), 
	'webroot' => wrap_setting('files_path'),
	'string1' => '/',
	'field1' => 'filename',
	'string2' => '.',
	'string3' => wrap_setting('media_preview_size'),
	'string4' => '.',
	'extension' => 'thumb_extension'
];

$zz['fields'][99]['field_name'] = 'last_update';
$zz['fields'][99]['type'] = 'timestamp';
$zz['fields'][99]['hide_in_list'] = true;


$zz['sql'] = 'SELECT /*_PREFIX_*/downloads_media.*
		, /*_PREFIX_*/downloads.title AS download
		, CONCAT("[", /*_PREFIX_*/media.medium_id, "] ", /*_PREFIX_*/media.title) AS medium
		, /*_PREFIX_*/media.filename
		, t_mime.extension AS thumb_extension
	FROM /*_PREFIX_*/downloads_media
	LEFT JOIN /*_PREFIX_*/downloads USING (download_id)
	LEFT JOIN /*_PREFIX_*/media USING (medium_id)
	LEFT JOIN /*_PREFIX_*/filetypes AS t_mime 
		ON /*_PREFIX_*/media.thumb_filetype_id = t_mime.filetype_id
';
$zz['sqlorder'] = ' ORDER BY /*_PREFIX_*/downloads.valid_until DESC, /*_PREFIX_*/media.filename';
