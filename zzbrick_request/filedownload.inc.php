<?php

/**
 * media module
 * download sets of files via folder name or tag
 *
 * Part of »Zugzwang Project«
 * https://www.zugzwang.org/modules/media
 *
 * @author Gustaf Mossakowski <gustaf@koenige.org>
 * @copyright Copyright © 2023-2026 Gustaf Mossakowski
 * @license http://opensource.org/licenses/lgpl-3.0.html LGPL-3.0
 */


/**
 * download sets of files via folder name or tag
 *
 * @param array $params URL as given by zzwrap (language, identifier parts)
 *		[0] type folder or tag
 *		[1..n] identifier
 * @param array $settings
 * @return mixed false or exit if successful
 * @todo check maximum execution time, send message if creation of archive
 *		probably exceeds max execution time
 */
function mod_media_filedownload($params, $settings) {
	if (empty($params)) return false;
	// download from main folder uses -media as string
	if ($params[0] === '-media') unset($params[0]);

	$page['query_strings'] = ['mode', 'size', 'q', 'scope'];
	// downloading different sizes than original file
	if (!empty($_GET['size']) AND in_array($_GET['size'], array_keys(wrap_setting('media_sizes'))))
		$settings['size'] = wrap_setting('media_sizes')[$_GET['size']]['path'];
	// flat mode, i. e. all folder names are incorporated into filenames
	if (!empty($_GET['mode'])) $settings['mode'] = $_GET['mode'];

	// get files
	$files = mod_media_filedownload_files($params);

	$archive_filename = str_replace('/', '-', implode('/', $params));
	$archive_filename = trim($archive_filename, '-');
	if (!empty($_GET['q']))
		$archive_filename .= ' '.wrap_filename($_GET['q']);
	$archive_filename = trim($archive_filename);

	wrap_include('download', 'media');
	return mf_media_download_zip($files, $archive_filename, $settings);
}

/**
 * get files via URL
 *
 * @param array $files
 * @return array
 */
function mod_media_filedownload_files($params) {
	$join = [];
	$where = [];
	// @todo add rights check on a per folder basis
	if (!wrap_access('media_preview'))
		$where[] = 'published = "yes"';
	
	if (reset($params) === '-tags') {
		$category_id = wrap_category_id('tags/'.$params[1]);
		if (!$category_id) wrap_quit(404);
		$join[] = 'LEFT JOIN media_categories USING (medium_id)';
		$where[] = sprintf('media_categories.category_id = %d', $category_id);
	} elseif ($params) {
		$where[] = sprintf('filename LIKE "%s/%%"', wrap_db_escape(implode('/', $params)));
	}
	if (!empty($_GET['q'])) {
		$fields = ['title', 'description', 'source'];
		$or = [];
		foreach ($fields as $field)
			$or[] = sprintf('%s LIKE "%%%s%%"', $field, wrap_db_escape($_GET['q']));
		$where[] = implode(' OR ', $or);
		// @todo support scope
		// @todo support search for date if q looks like a date
	}
	$sql = 'SELECT medium_id, title, description, date, time, source
			, filename, extension, md5_hash, main_medium_id, filesize
			, media.last_update
		FROM media
		LEFT JOIN filetypes USING (filetype_id)
		%s
		WHERE filetype_id != /*_ID filetypes folder _*/
		%s';
	$sql = sprintf($sql
		, implode("\n", $join)
		, $where ? sprintf(' AND %s', implode(" AND ", $where)) : ''
	);
	$files = wrap_db_fetch($sql, 'medium_id');
	return $files;
}
