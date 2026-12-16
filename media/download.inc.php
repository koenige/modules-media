<?php

/**
 * media module
 * create ZIP archives from media
 *
 * Part of »Zugzwang Project«
 * https://www.zugzwang.org/modules/media
 *
 * @author Gustaf Mossakowski <gustaf@koenige.org>
 * @copyright Copyright © 2023-2026 Gustaf Mossakowski
 * @license http://opensource.org/licenses/lgpl-3.0.html LGPL-3.0
 */


/**
 * send a list of media as ZIP archive
 *
 * @param array $files media, indexed by medium_id
 * @param string $archive_filename filename of ZIP archive, without extension
 * @param array $settings
 *		string 'size' (optional) path of media size, defaults to original
 *		string 'mode' (optional) 'flat': folder names become part of filenames
 *		bool 'folders' (optional) false: put all files in top level of archive
 *		bool 'metadata' (optional) false: do not add Metadata.csv
 * @return array error page if restrictions apply, otherwise exit
 */
function mf_media_download_zip($files, $archive_filename, $settings = []) {
	$with_folders = $settings['folders'] ?? true;
	$folders = $with_folders ? mf_media_download_folders($files) : [];

	$files_to_zip = [];
	$local_filenames = [];
	foreach ($files as $file_id => $file) {
		if (!$file['extension']) {
			// embeds
			unset($files[$file_id]);
			continue;
		}
		$filename = mf_media_filename($file, $settings['size'] ?? 'original', true);
		if (!file_exists($filename)) {
			wrap_error(['Download: File %s does not exist', ['values' => [$filename]]], E_USER_NOTICE);
			unset($files[$file_id]);
			continue;
		}
		$folder = '';
		if ($with_folders) {
			$folder = dirname($file['filename']);
			$folder = explode('/', $folder);
			$my_folders = [];
			while ($folder) {
				$my_folders[] = $folders[implode('/', $folder)]['title'];
				array_pop($folder);
			}
			$folder = implode('/', array_reverse($my_folders));
			if ($folder) $folder = sprintf('%s/', $folder);
			$title = $file['title'];
		} else {
			$title = str_replace('/', '-', $file['title']);
		}
		$local_filename = sprintf('%s%s.%s', $folder, $title, $file['extension']);
		if (!empty($settings['mode']) AND $settings['mode'] == 'flat')
			$local_filename = str_replace('/', '_', $local_filename);
		$local_filename = mf_media_download_unique_filename($local_filename, $local_filenames);
		$file_to_zip = [
			'filename' => $filename,
			'local_filename' => $local_filename
		];
		if ($settings['metadata'] ?? true) {
			$file_to_zip['meta'] = [
				wrap_text('Folder') => trim($folder, '/'),
				wrap_text('Title') => $file['title'],
				wrap_text('Description') => $file['description'],
				wrap_text('Source') => $file['source'],
				wrap_text('Date') => $file['date'],
				wrap_text('Time') => $file['time'],
				wrap_text('MD5 Hash') => $file['md5_hash'],
			];
		}
		$files_to_zip[] = $file_to_zip;
	}

	wrap_include('download', 'default');
	$page = mf_default_download_restrictions($files);
	if ($page) return $page;

	return mf_default_download_zip($files_to_zip, $archive_filename);
}

/**
 * get folder titles for all files
 *
 * @param array $files
 * @return array
 */
function mf_media_download_folders($files) {
	$folder_idfs = [];
	foreach ($files as $file_id => $file) {
		$folder = dirname($file['filename']);
		$folders = explode('/', $folder);
		while ($folders) {
			$folder_idfs[] = implode('/', $folders);
			array_pop($folders);
		}
	}
	$folder_idfs = array_unique($folder_idfs);
	$sql = 'SELECT filename, title
		FROM media
		WHERE filename IN ("%s")';
	$sql = sprintf($sql, implode('","', $folder_idfs));
	return wrap_db_fetch($sql, 'filename');
}

/**
 * make filename inside archive unique, add counter if it is already in use
 *
 * @param string $local_filename
 * @param array $local_filenames filenames already in use (will be changed)
 * @return string
 */
function mf_media_download_unique_filename($local_filename, &$local_filenames) {
	$unique_filename = $local_filename;
	$extension = pathinfo($local_filename, PATHINFO_EXTENSION);
	$basename = substr($local_filename, 0, -strlen($extension) - 1);
	$counter = 2;
	while (in_array($unique_filename, $local_filenames)) {
		$unique_filename = sprintf('%s (%d).%s', $basename, $counter, $extension);
		$counter++;
	}
	$local_filenames[] = $unique_filename;
	return $unique_filename;
}
