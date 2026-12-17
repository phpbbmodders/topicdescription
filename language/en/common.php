<?php
/**
*
* @package Topic description
* @copyright (c) 2016 Rich McGirr (RMcGirr83)
* @license http://opensource.org/licenses/gpl-2.0.php GNU General Public License v2
*
*/

/**
* @ignore
*/
if (!defined('IN_PHPBB'))
{
	exit;
}

/**
* DO NOT CHANGE
*/
if (empty($lang) || !is_array($lang))
{
	$lang = [];
}

$lang = array_merge($lang, [
	'TOPIC_DESC'				=> 'Topic description',
	'UNSUPPORTED_CHARACTERS_TD'	=> 'The topic description contains the following unsupported characters:<br />%s',
	'TOPIC_DESC_CHARS_LEFT'		=> 'Characters left: %d',
	'TOPIC_DESC_EMPTY'			=> 'You must enter a topic description.',
	'TOPIC_TITLE_CHARS_LEFT'	=> 'Characters left: %d',
	'TOPIC_DESC_TOO_LONG'		=> 'The topic description is %1$d characters long. The maximum allowed is %2$d.',
	'TOPIC_DESC_TOO_LONG_STORED'	=> 'The topic description is too long to save. Emoji and the characters &amp; &lt; &gt; &quot; take extra room, so please shorten it.',
]);
