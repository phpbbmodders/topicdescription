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
* Adds the configurable maximum topic description length.
* The default of 120 keeps the limit the extension enforced before.
*/
class v4 extends \phpbb\db\migration\migration
{
	public function effectively_installed()
	{
		return isset($this->config['topicdescription_max_chars']);
	}

	static public function depends_on()
	{
		return ['\phpbbmodders\topicdescription\migrations\v3'];
	}

	public function update_data()
	{
		return [
			['config.add', ['topicdescription_max_chars', 120]],
		];
	}
}
