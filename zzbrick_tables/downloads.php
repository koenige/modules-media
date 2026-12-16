<?php 

/**
 * media module
 * Table definition for 'downloads'
 *
 * Part of »Zugzwang Project«
 * https://www.zugzwang.org/modules/media
 *
 * @author Gustaf Mossakowski <gustaf@koenige.org>
 * @copyright Copyright © 2026 Gustaf Mossakowski
 * @license http://opensource.org/licenses/lgpl-3.0.html LGPL-3.0
 */


$zz['title'] = 'Downloads';
$zz['table'] = '/*_PREFIX_*/downloads';

$zz['fields'][1]['title'] = 'ID';
$zz['fields'][1]['field_name'] = 'download_id';
$zz['fields'][1]['type'] = 'id';

$zz['fields'][2]['field_name'] = 'title';
$zz['fields'][2]['typo_cleanup'] = true;
$zz['fields'][2]['list_append_next'] = true;

$zz['fields'][3]['field_name'] = 'description';
$zz['fields'][3]['type'] = 'memo';
$zz['fields'][3]['rows'] = 3;
$zz['fields'][3]['format'] = 'markdown';
$zz['fields'][3]['list_prefix'] = '<div style="font-size: 90%;">';
$zz['fields'][3]['list_suffix'] = '</div>';

$zz['fields'][4]['title'] = 'Access Token';
$zz['fields'][4]['field_name'] = 'access_token';
$zz['fields'][4]['type'] = 'identifier';
$zz['fields'][4]['fields'] = ['access_token'];
$zz['fields'][4]['identifier']['random_hash'] = 16;
$zz['fields'][4]['character_set'] = 'latin1';
$zz['fields'][4]['hide_in_list'] = true;

$zz['fields'][5]['title'] = 'Valid From';
$zz['fields'][5]['field_name'] = 'valid_from';
$zz['fields'][5]['type'] = 'datetime';
$zz['fields'][5]['default'] = date('Y-m-d H:i:s');
$zz['fields'][5]['list_append_next'] = true;
$zz['fields'][5]['list_suffix'] = ' – ';

$zz['fields'][6]['title'] = 'Valid Until';
$zz['fields'][6]['field_name'] = 'valid_until';
$zz['fields'][6]['type'] = 'datetime';
$zz['fields'][6]['default'] = date('Y-m-d 23:59:59', strtotime(sprintf('+%d days', wrap_setting('media_downloads_validity_days'))));
$zz['fields'][6]['validate']['>'] = ['valid_from'];
$zz['fields'][6]['validate_msg']['>'] = 'The download period must end after it starts.';

$zz['fields'][7] = zzform_include('downloads-media');
$zz['fields'][7]['title'] = 'Media';
$zz['fields'][7]['type'] = 'subtable';
$zz['fields'][7]['table_name'] = 'downloads_media';
$zz['fields'][7]['min_records'] = 1;
$zz['fields'][7]['form_display'] = 'lines';
$zz['fields'][7]['fields'][2]['type'] = 'foreign_key';
$zz['fields'][7]['hide_in_list'] = true;

$zz['fields'][8]['title'] = 'Downloads';
$zz['fields'][8]['field_name'] = 'download_count';
$zz['fields'][8]['type'] = 'display';
$zz['fields'][8]['if']['add']['hide_in_form'] = true;
$zz['fields'][8]['list_append_next'] = true;

$zz['fields'][9]['title'] = 'Last Download';
$zz['fields'][9]['field_name'] = 'last_download';
$zz['fields'][9]['type'] = 'display';
$zz['fields'][9]['type_detail'] = 'datetime';
$zz['fields'][9]['if']['add']['hide_in_form'] = true;
$zz['fields'][9]['list_prefix'] = '<br><small>';
$zz['fields'][9]['list_suffix'] = '</small>';

$zz['fields'][10]['field_name'] = 'created';
$zz['fields'][10]['type'] = 'write_once';
$zz['fields'][10]['if']['add']['type'] = 'hidden';
$zz['fields'][10]['type_detail'] = 'datetime';
$zz['fields'][10]['default'] = 'current_date';
$zz['fields'][10]['hide_in_list'] = true;

$zz['fields'][99]['field_name'] = 'last_update';
$zz['fields'][99]['type'] = 'timestamp';
$zz['fields'][99]['hide_in_list'] = true;


$zz['sql'] = 'SELECT /*_PREFIX_*/downloads.*
	FROM /*_PREFIX_*/downloads
';
$zz['sqlorder'] = ' ORDER BY valid_until DESC, title';

$zz['details'][1]['title'] = 'Send by Mail';
$zz['details'][1]['link'] = 'downloads-recipients?where[download_id]=';
$zz['details'][1]['referer'] = true;
