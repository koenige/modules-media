<?php 

/**
 * media module
 * Table definition for 'downloads_recipients'
 * adding a recipient sends the download link by mail
 *
 * Part of »Zugzwang Project«
 * https://www.zugzwang.org/modules/media
 *
 * @author Gustaf Mossakowski <gustaf@koenige.org>
 * @copyright Copyright © 2026 Gustaf Mossakowski
 * @license http://opensource.org/licenses/lgpl-3.0.html LGPL-3.0
 */


$zz['title'] = 'Recipients of Downloads';
$zz['table'] = '/*_PREFIX_*/downloads_recipients';

$zz['fields'][1]['title'] = 'ID';
$zz['fields'][1]['field_name'] = 'download_recipient_id';
$zz['fields'][1]['type'] = 'id';

$zz['fields'][2]['title'] = 'Download';
$zz['fields'][2]['field_name'] = 'download_id';
$zz['fields'][2]['type'] = 'select';
$zz['fields'][2]['sql'] = 'SELECT download_id, title, valid_until
	FROM /*_PREFIX_*/downloads
	ORDER BY valid_until DESC, title';
$zz['fields'][2]['display_field'] = 'download';
$zz['fields'][2]['search'] = '/*_PREFIX_*/downloads.title';
$zz['fields'][2]['if']['where']['hide_in_form'] = true;
$zz['fields'][2]['if']['where']['hide_in_list'] = true;

$zz['fields'][3]['title'] = 'Name';
$zz['fields'][3]['field_name'] = 'recipient';
$zz['fields'][3]['typo_cleanup'] = true;
$zz['fields'][3]['list_append_next'] = true;

$zz['fields'][4]['title'] = 'E-Mail';
$zz['fields'][4]['field_name'] = 'e_mail';
$zz['fields'][4]['type'] = 'mail';
$zz['fields'][4]['list_prefix'] = '<br>';

$zz['fields'][5]['title'] = 'Personal Message';
$zz['fields'][5]['field_name'] = 'message';
$zz['fields'][5]['type'] = 'memo';
$zz['fields'][5]['rows'] = 4;
$zz['fields'][5]['explanation'] = [
	['Appears in the mail above the link.'],
	['The salutation and sign-off are already included in the email!']
];

$zz['fields'][6]['title'] = 'Sent';
$zz['fields'][6]['field_name'] = 'sent';
$zz['fields'][6]['type'] = 'write_once';
$zz['fields'][6]['if']['add']['type'] = 'hidden';
$zz['fields'][6]['type_detail'] = 'datetime';
$zz['fields'][6]['default'] = 'current_date';

$zz['fields'][99]['field_name'] = 'last_update';
$zz['fields'][99]['type'] = 'timestamp';
$zz['fields'][99]['hide_in_list'] = true;


$zz['sql'] = 'SELECT /*_PREFIX_*/downloads_recipients.*
		, /*_PREFIX_*/downloads.title AS download
	FROM /*_PREFIX_*/downloads_recipients
	LEFT JOIN /*_PREFIX_*/downloads USING (download_id)
';
$zz['sqlorder'] = ' ORDER BY sent DESC';

$zz['record']['edit'] = false;
$zz['hooks']['before_insert'][] = 'mf_media_hook_downloadlink_mail';
