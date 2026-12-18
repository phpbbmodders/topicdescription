<?php
/**
 *
 * Topic Description extension for the phpBB Forum Software package
 *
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
	'TOPIC_DESC_REQUIRED'			=> 'Require a topic description',
	'TOPIC_DESC_REQUIRED_EXPLAIN'	=> 'If set to yes, a new topic or an edited first post cannot be submitted without a topic description. This only applies to users with the “Can describe topics” permission in that forum.',
]);
