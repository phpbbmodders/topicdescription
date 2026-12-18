<?php
/**
 *
 * Topic Description extension for the phpBB Forum Software package
 *
 * @copyright (c) 2021 Rich McGirr (RMcGirr83)
 * @copyright (c) 2026, phpBB Modders, https://www.phpbbmodders.com/
 * @license GNU General Public License, version 2 (GPL-2.0)
 *
 */

namespace phpbbmodders\topicdescription\migrations;

class v3 extends \phpbb\db\migration\migration
{
	static public function depends_on()
	{
		return array('\phpbbmodders\topicdescription\migrations\v2');
	}

	public function update_schema()
	{
		return array(
			'change_columns'    => array(
				$this->table_prefix . 'topics'        => array(
					'topic_desc'	=> array('STEXT_UNI', null, 'true_sort'),
				),
			),
		);
	}

	public function revert_schema()
	{
		return array(
			'drop_columns' => array(
				$this->table_prefix . 'topics'	=> array(
					'topic_desc',
				),
			),
		);
	}
}
