<?php
/**
 *
 * Topic Description extension for the phpBB Forum Software package
 *
 * @copyright (c) 2026, phpBB Modders, https://www.phpbbmodders.com/
 * @license GNU General Public License, version 2 (GPL-2.0)
 *
 */

namespace phpbbmodders\topicdescription\migrations;

/**
* Adds the setting that makes a topic description required.
* It starts off, so boards keep working as before.
*/
class v5 extends \phpbb\db\migration\migration
{
	public function effectively_installed()
	{
		return isset($this->config['topicdescription_required']);
	}

	static public function depends_on()
	{
		return ['\phpbbmodders\topicdescription\migrations\v4'];
	}

	public function update_data()
	{
		return [
			['config.add', ['topicdescription_required', 0]],
		];
	}
}
