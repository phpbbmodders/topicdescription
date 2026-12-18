<?php
/**
 *
 * Topic Description extension for the phpBB Forum Software package
 *
 * Extension enablement requirements [English].
 *
 * @copyright (c) 2026, phpBB Modders, https://www.phpbbmodders.com/
 * @license GNU General Public License, version 2 (GPL-2.0)
 *
 */

if (!defined('IN_PHPBB'))
{
	exit;
}

if (empty($lang) || !is_array($lang))
{
	$lang = array();
}

$lang = array_merge($lang, array(
	'TOPICDESCRIPTION_NOT_ENABLEABLE' => 'Topic Description could not be enabled. It requires phpBB 3.3.19 or later and PHP 8.1 or later.',
	'TOPICDESCRIPTION_DISABLE_OLD'    => 'Disable the old Topic Description extension (%s) first, without deleting its data. Its settings and descriptions are kept when this one is enabled.',
));
