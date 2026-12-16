<?php

/**
 * media module
 * download selected files via time-limited link
 *
 * Part of »Zugzwang Project«
 * https://www.zugzwang.org/modules/media
 *
 * @author Gustaf Mossakowski <gustaf@koenige.org>
 * @copyright Copyright © 2026 Gustaf Mossakowski
 * @license http://opensource.org/licenses/lgpl-3.0.html LGPL-3.0
 */


/**
 * show files of a download link, send them as ZIP archive on request
 *
 * @param array $params
 *		[0]: access token
 * @return mixed
 */
function mod_media_downloadlink($params) {
	if (count($params) !== 1) return false;
	if (!preg_match('/^[A-Za-z0-9]+$/', $params[0])) return false;
	wrap_setting('cache', false);

	$sql = 'SELECT download_id, title, description, valid_from, valid_until
			, DATE(valid_until) AS valid_until_date
			, TIME_FORMAT(valid_until, "%%H:%%i") AS valid_until_time
		FROM /*_PREFIX_*/downloads
		WHERE access_token = "%s"';
	$sql = sprintf($sql, wrap_db_escape($params[0]));
	$download = wrap_db_fetch($sql);
	if (!$download) return false;

	$now = date('Y-m-d H:i:s');
	if ($download['valid_until'] < $now)
		wrap_quit(410, wrap_text('This download link has expired.'));
	if ($download['valid_from'] > $now)
		wrap_quit(403, wrap_text('This download link is not valid yet.'));

	$download['files'] = mod_media_downloadlink_files($download['download_id']);

	if ($_SERVER['REQUEST_METHOD'] === 'POST' AND $download['files']) {
		$sql = 'UPDATE /*_PREFIX_*/downloads
			SET download_count = download_count + 1, last_download = "%s"
			WHERE download_id = %d';
		$sql = sprintf($sql, $now, $download['download_id']);
		wrap_db_query($sql);

		wrap_include('download', 'media');
		return mf_media_download_zip($download['files'], wrap_filename($download['title']), [
			'folders' => false, 'metadata' => false
		]);
	}

	$download['filesize_total'] = array_sum(array_column($download['files'], 'filesize'));
	$page['title'] = $download['title'];
	$page['dont_show_h1'] = true;
	$page['meta'][] = ['name' => 'robots', 'content' => 'noindex, nofollow'];
	$page['text'] = wrap_template('downloadlink', $download);
	return $page;
}

/**
 * get files of a download link
 *
 * files from the downloads folder are never published, all other files
 * are only included as long as they are published
 *
 * @param int $download_id
 * @return array
 */
function mod_media_downloadlink_files($download_id) {
	$sql = 'SELECT medium_id, title, description, date, time, source
			, filename, extension, md5_hash, filesize, version
			, /*_PREFIX_*/media.last_update
		FROM /*_PREFIX_*/downloads_media
		LEFT JOIN /*_PREFIX_*/media USING (medium_id)
		LEFT JOIN /*_PREFIX_*/filetypes USING (filetype_id)
		WHERE download_id = %d
		AND filetype_id != /*_ID filetypes folder _*/
		AND extension != ""
		AND (published = "yes" OR filename LIKE "%s/%%")
		ORDER BY title, filename';
	$sql = sprintf($sql
		, $download_id
		, wrap_db_escape(wrap_setting('media_downloads_folder'))
	);
	return wrap_db_fetch($sql, 'medium_id');
}
