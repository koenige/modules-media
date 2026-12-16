<?php 

/**
 * media module
 * hooks
 *
 * Part of »Zugzwang Project«
 * https://www.zugzwang.org/modules/media
 *
 * @author Gustaf Mossakowski <gustaf@koenige.org>
 * @copyright Copyright © 2020-2021, 2025-2026 Gustaf Mossakowski
 * @license http://opensource.org/licenses/lgpl-3.0.html LGPL-3.0
 */


function mf_media_hook_embed($ops) {
	$change = [];
	foreach ($ops['planned'] as $index => $table) {
		if ($table['table'] !== 'media') continue;
		if ($table['action'] !== 'insert') continue;
		if ($ops['record_new'][$index]['filetype_id'] !== wrap_filetype_id('youtube')) continue;

		$video = mf_media_youtube_video_id($ops['record_new'][$index]['title']);
		$change['record_replace'][$index]['title'] = $video;
		$meta = mf_media_get_embed_youtube($video);
		if (!$meta) {
			$change['no_validation'] = true;
			$change['validation_fields'][$index]['title']['class'] = 'error';
			$change['validation_fields'][$index]['title']['explanation']
				= wrap_text('There’s no YouTube video with this code');
			continue;
		}

		if (!empty($meta['og:title']) AND !$ops['record_new'][$index]['description'])
			$change['record_replace'][$index]['description'] = $meta['og:title'];
		if (!$ops['record_new'][$index]['source'])
			$change['record_replace'][$index]['source'] = 'YouTube';
		if (!empty($meta['og:image:width']) AND !$ops['record_new'][$index]['width_px'])
			$change['record_replace'][$index]['width_px'] = $meta['og:image:width'];
		if (!empty($meta['og:image:height']) AND !$ops['record_new'][$index]['height_px'])
			$change['record_replace'][$index]['height_px'] = $meta['og:image:height'];
		$parameters = mf_media_opengraph_parameters($meta);
		if ($parameters)
			$change['record_replace'][$index]['parameters'] = $parameters;
	}
	return $change;
}

/**
 * check if filetype allows thumbnails
 *
 * @param array $ops
 * @return array
 */
function mf_media_hook_thumb($ops) {
	if (empty($ops['record_new'][0]['thumb_filetype_id'])) return [];
	
	$filetypes = wrap_filetype_id(false, 'list');
	$filetypes = array_flip($filetypes);
	$filetype = $filetypes[$ops['record_new'][0]['filetype_id']];
	$filetype_def = wrap_filetypes($filetype);
	// does filetype allow thumbnail?
	if (!empty($filetype_def['thumbnail'])) return [];

	$change['record_replace'][0]['thumb_filetype_id'] = NULL;
	return $change;
}

/**
 * rename all files and folders inside a top folder if it is renamed
 *
 * @param array $ops
 * @return array
 */
function mf_media_hook_rename_folder($ops) {
	foreach ($ops['return'] as $index => $table) {
		if ($table['table'] !== 'media') continue;
		if ($ops['record_diff'][$index]['filename'] !== 'diff') continue;
		if ($ops['record_new'][$index]['filetype_id'] !== wrap_id('filetypes', 'folder')) continue;
		
		$data = [$ops['record_new'][$index]['medium_id'] => $ops['record_new'][$index]['medium_id']];
		$sql = 'SELECT medium_id, main_medium_id
			FROM /*_PREFIX_*/media
			WHERE main_medium_id IN (%s)';
		$children = wrap_db_children($data, $sql);
		foreach ($children as $medium_id)
			zzform_update('media', ['medium_id' => $medium_id]);
	}
}

/**
 * send download link to recipient, record is only saved if mail was sent
 *
 * @param array $ops
 * @return array
 */
function mf_media_hook_downloadlink_mail($ops) {
	$recipient = $ops['record_new'][0];
	$sql = 'SELECT download_id, title, access_token, valid_until
			, DATE(valid_until) AS valid_until_date
			, TIME_FORMAT(valid_until, "%%H:%%i") AS valid_until_time
		FROM /*_PREFIX_*/downloads
		WHERE download_id = %d';
	$sql = sprintf($sql, $recipient['download_id']);
	$download = wrap_db_fetch($sql);
	if (!$download) return [];
	if ($download['valid_until'] < date('Y-m-d H:i:s')) {
		$change['no_validation'] = true;
		$change['validation_fields'][0]['e_mail'] = [
			'class' => 'error',
			'_msg' => 'This download link has expired.'
		];
		return $change;
	}

	$download['recipient'] = $recipient['recipient'] ?? '';
	$download['message'] = $recipient['message'] ?? '';
	$download['url'] = wrap_path('media_downloadlink', $download['access_token'], ['absolute' => true]);
	$download['valid_until_date'] = wrap_date_plain($download['valid_until_date']);

	$mail['to']['e_mail'] = $recipient['e_mail'];
	if ($download['recipient'])
		$mail['to']['name'] = $download['recipient'];
	$mail['message'] = wrap_template('downloadlink-mail', $download);
	if (!wrap_mail($mail)) {
		$change['no_validation'] = true;
		$change['validation_fields'][0]['e_mail'] = [
			'class' => 'error',
			'_msg' => 'The mail could not be sent.'
		];
		return $change;
	}
	return [];
}
