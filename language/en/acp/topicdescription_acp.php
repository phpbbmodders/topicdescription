<?php
/**
*
* @package Topic description
* @copyright (c) 2026, phpBB Modders, https://www.phpbbmodders.com/
* @license GNU General Public License, version 2 (GPL-2.0)
*
*/

/**
* DO NOT CHANGE
*/
if (!defined('IN_PHPBB'))
{
	exit;
}

if (empty($lang) || !is_array($lang))
{
	$lang = [];
}

$lang = array_merge($lang, [
	'TOPIC_DESC_MAX_CHARS'			=> 'Maximum topic description length',
	'TOPIC_DESC_MAX_CHARS_EXPLAIN'	=> 'The number of characters allowed in a topic description. The highest value allowed is 255.',
]);
