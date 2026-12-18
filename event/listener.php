<?php
/**
 *
 * Topic Description extension for the phpBB Forum Software package
 *
 * @copyright (c) 2016 RMcGirr83
 * @copyright (c) 2026, phpBB Modders, https://www.phpbbmodders.com/
 * @license GNU General Public License, version 2 (GPL-2.0)
 *
 */

namespace phpbbmodders\topicdescription\event;

/**
* @ignore
*/
use phpbb\auth\auth;
use phpbb\config\config;
use phpbb\request\request;
use phpbb\template\template;
use phpbb\language\language;
use s9e\TextFormatter\Configurator;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;

/**
* Event listener
*/
class listener implements EventSubscriberInterface
{
	/** @var int Size of the topic_desc column (STEXT_UNI), the most that can be stored */
	const COLUMN_MAX_CHARS = 255;

	/** @var auth */
	protected $auth;

	/** @var config */
	protected $config;

	/** @var request */
	protected $request;

	/** @var template */
	protected $template;

	/** @var language */
	protected $language;

	/** @var \s9e\TextFormatter\Parser|null Autolink parser, built on first use */
	protected $autolink_parser;

	/** @var \s9e\TextFormatter\Renderer|null Renderer for the autolink parser's output */
	protected $autolink_renderer;

	/**
	* Constructor
	*
	* @param auth		$auth				Auth object
	* @param config		$config				Config object
	* @param request	$request			Request object
	* @param template	$template       	Template object
	* @param language	$language          	Language object
	* @access public
	*/
	public function __construct(
		auth $auth,
		config $config,
		request $request,
		template $template,
		language $language)
	{
		$this->auth = $auth;
		$this->config = $config;
		$this->request = $request;
		$this->template = $template;
		$this->language = $language;
	}

	/**
	* Assign functions defined in this class to event listeners in the core
	*
	* @return array
	* @static
	* @access public
	*/
	static public function getSubscribedEvents()
	{
		return array(
			'core.acp_board_config_edit_add'		=> 'acp_board_config_edit_add',
			'core.permissions'						=> 'add_permission',
			'core.user_setup_after'					=> 'user_setup_after',
			'core.posting_modify_message_text'		=> 'modify_message_text',
			'core.posting_modify_submission_errors'		=> 'topic_desc_add_to_post_data',
			'core.posting_modify_submit_post_before'	=> 'topic_desc_add',
			'core.submit_post_modify_sql_data'		=> 'submit_post_modify_sql_data',
			'core.posting_modify_template_vars'		=> 'topic_data_topic_desc',
			'core.viewtopic_modify_page_title'		=> 'topic_desc_add_viewtopic',
			'core.viewforum_modify_topicrow'		=> 'modify_topicrow',
			'core.search_modify_tpl_ary'			=> 'search_modify_tpl_ary',
			'core.mcp_view_forum_modify_topicrow'	=> 'modify_topicrow',
		);
	}

	/**
	* Add the maximum description length and the required setting to ACP > Posting > Post settings
	*
	* @param object $event The event object
	* @return null
	* @access public
	*/
	public function acp_board_config_edit_add($event)
	{
		if ($event['mode'] != 'post')
		{
			return;
		}

		$this->language->add_lang('acp/topicdescription_acp', 'phpbbmodders/topicdescription');

		$display_vars = $event['display_vars'];
		$display_vars['vars'] = phpbb_insert_config_array($display_vars['vars'], [
			'topicdescription_max_chars' => [
				'lang'		=> 'TOPIC_DESC_MAX_CHARS',
				'validate'	=> 'int:1:' . self::COLUMN_MAX_CHARS,
				'type'		=> 'number:1:' . self::COLUMN_MAX_CHARS,
				'explain'	=> true,
			],
			'topicdescription_required' => [
				'lang'		=> 'TOPIC_DESC_REQUIRED',
				'validate'	=> 'bool',
				'type'		=> 'radio:yes_no',
				'explain'	=> true,
			],
		], ['after' => 'max_post_chars']);
		$event['display_vars'] = $display_vars;
	}

	/**
	* The maximum description length set in the ACP, kept within what the column can store
	*
	* @return int
	* @access private
	*/
	private function get_max_chars()
	{
		$max_chars = (int) ($this->config['topicdescription_max_chars'] ?? 120);

		return max(1, min($max_chars, self::COLUMN_MAX_CHARS));
	}

	/**
	* Count the characters of a description as the user typed them.
	* Request values arrive HTML-escaped (&amp; and so on), which must not count extra.
	*
	* @param string $topic_desc Description as returned by the request object
	* @return int
	* @access private
	*/
	private function count_typed_chars($topic_desc)
	{
		return utf8_strlen(htmlspecialchars_decode($topic_desc, ENT_COMPAT));
	}

	/**
	* Whether the posting page is for a topic's title: a new topic, or an edit of its first post
	*
	* @param string	$mode		Posting mode
	* @param array	$post_data	Post data from posting.php
	* @param int	$post_id	ID of the post being edited
	* @return bool
	* @access private
	*/
	private function is_topic_post($mode, $post_data, $post_id)
	{
		return $mode == 'post' || ($mode == 'edit' && (int) $post_data['topic_first_post_id'] == (int) $post_id);
	}

	/**
	* Whether this posting page shows the description field to the poster
	*
	* @param string	$mode		Posting mode
	* @param array	$post_data	Post data from posting.php
	* @param int	$post_id	ID of the post being edited
	* @param int	$forum_id	ID of the forum
	* @return bool
	* @access private
	*/
	private function can_describe($mode, $post_data, $post_id, $forum_id)
	{
		return $this->is_topic_post($mode, $post_data, $post_id) && $this->auth->acl_get('f_topic_desc', $forum_id);
	}

	/**
	* Add administrative permissions to manage forums
	*
	* @param object $event The event object
	* @return null
	* @access public
	*/
	public function add_permission($event)
	{
		$permissions = $event['permissions'];
		$permissions['f_topic_desc'] = ['lang' => 'ACL_F_TOPIC_DESC', 'cat' => 'post'];
		$event['permissions'] = $permissions;
	}

	/**
	 * Add language
	 *
	 * @param object $event The event object
	 * @return null
	 * @access public
	 */
	public function user_setup_after($event)
	{
		$this->language->add_lang('common', 'phpbbmodders/topicdescription');
	}

	public function topic_data_topic_desc($event)
	{
		$mode = $event['mode'];
		$post_data = $event['post_data'];
		$page_data = $event['page_data'];
		$topic_desc = (!empty($post_data['topic_desc'])) ? $post_data['topic_desc'] : '';
		$is_topic_post = $this->is_topic_post($mode, $post_data, $post_data['post_id'] ?? 0);

		// The title counter is for everyone who sets a topic title, with or without the description permission
		$page_data['S_TOPIC_TITLE_COUNTER'] = $is_topic_post;

		if ($is_topic_post && $this->auth->acl_get('f_topic_desc', $event['forum_id']))
		{
			$topic_desc = $this->request->variable('topic_desc', $topic_desc, true);
			$max_chars = $this->get_max_chars();

			$page_data['TOPIC_DESC'] = $topic_desc;
			$page_data['TOPIC_DESC_MAX_CHARS'] = $max_chars;
			$page_data['TOPIC_DESC_CHARS_LEFT'] = $max_chars - $this->count_typed_chars($topic_desc);
			$page_data['S_DESC_TOPIC'] = true;
			$page_data['S_TOPIC_DESC_REQUIRED'] = !empty($this->config['topicdescription_required']);
		}

		$event['page_data']	= $page_data;
	}

	public function topic_desc_add_to_post_data($event)
	{
		// Without the field on the form, keep the topic's current description instead of
		// reading an empty one from the request (that erased it on a moderator's edit)
		if (!$this->can_describe($event['mode'], $event['post_data'], $event['post_id'], $event['forum_id']))
		{
			$event['post_data'] = array_merge($event['post_data'], [
				'topic_desc'	=> $event['post_data']['topic_desc'] ?? '',
			]);

			return;
		}

		$topic_desc = $this->request->variable('topic_desc', '', true);
		$error = [];

		$typed_chars = $this->count_typed_chars($topic_desc);
		$max_chars = $this->get_max_chars();

		if ($typed_chars > $max_chars)
		{
			$error[] = $this->language->lang('TOPIC_DESC_TOO_LONG', $typed_chars, $max_chars);
		}

		// Checked on submit only, like an empty topic title. Posters without the field returned above.
		if (!empty($this->config['topicdescription_required'])
			&& $event['submit']
			&& utf8_clean_string(htmlspecialchars_decode($topic_desc, ENT_COMPAT)) === '')
		{
			$error[] = $this->language->lang('TOPIC_DESC_EMPTY');
		}

		/**
		 * Replace Emojis and other 4bit UTF-8 chars not allowed by MySQL to UCR/NCR.
		 * Using their Numeric Character Reference's Hexadecimal notation.
		 * Check the permissions for posting Emojis first.
		 */
		if ($this->auth->acl_get('u_emoji'))
		{
			$topic_desc = utf8_encode_ucr($topic_desc);
		}
		else
		{
			/**
			 * Check for out-of-bounds characters that are currently
			 * not supported by utf8_bin in MySQL
			 */
			if (preg_match_all('/[\x{10000}-\x{10FFFF}]/u', $topic_desc, $matches))
			{
				$character_list = implode('<br>', $matches[0]);

				$error[] = $this->language->lang('UNSUPPORTED_CHARACTERS_TD', $character_list);
			}
		}

		// Escaped characters and emoji references take extra room in the column
		if (!count($error) && utf8_strlen($topic_desc) > self::COLUMN_MAX_CHARS)
		{
			$error[] = $this->language->lang('TOPIC_DESC_TOO_LONG_STORED');
		}

		if (count($error))
		{
			$event['error'] = array_merge($event['error'], $error);
		}
		else
		{
			$event['post_data'] = array_merge($event['post_data'], [
				'topic_desc'	=> $topic_desc,
			]);
		}
	}

	public function topic_desc_add($event)
	{
		$event['data'] = array_merge($event['data'], [
			'topic_desc'	=> $event['post_data']['topic_desc'],
		]);
	}

	public function modify_message_text($event)
	{
		$post_data = $event['post_data'];
		$can_describe = $this->can_describe($event['mode'], $post_data, $event['post_id'], $event['forum_id']);

		$event['post_data'] = array_merge($post_data, [
			'topic_desc'	=> $can_describe ? $this->request->variable('topic_desc', '', true) : ($post_data['topic_desc'] ?? ''),
		]);
	}

	public function submit_post_modify_sql_data($event)
	{
		$mode = $event['post_mode'];
		$topic_desc = !empty($event['data']['topic_desc']) ? $event['data']['topic_desc'] : '';
		$data_sql = $event['sql_data'];
		// Length is checked before submission; this only guards the column size
		$topic_desc = truncate_string($topic_desc, self::COLUMN_MAX_CHARS);

		if (in_array($mode, ['post', 'edit_topic', 'edit_first_post']))
		{
			$data_sql[TOPICS_TABLE]['sql']['topic_desc'] = $topic_desc;
		}

		$event['sql_data'] = $data_sql;
	}

	public function topic_desc_add_viewtopic($event)
	{
		$topic_data = $event['topic_data'];

		if (!empty($topic_data['topic_desc']))
		{
			$this->template->assign_var('TOPIC_DESC', $this->make_link($topic_data['topic_desc']));
		}
	}

	public function modify_topicrow($event)
	{
		$row = $event['row'];

		if (!empty($row['topic_desc']))
		{
			$topic_row = $event['topic_row'];
			$topic_row['TOPIC_DESC'] = $this->make_link($row['topic_desc']);
			$event['topic_row'] = $topic_row;
		}
	}

	public function search_modify_tpl_ary($event)
	{
		$row = $event['row'];

		if ($event['show_results'] == 'topics' && !empty($row['topic_desc']))
		{
			$tpl_array = $event['tpl_ary'];
			$tpl_array['TOPIC_DESC'] = $this->make_link($row['topic_desc']);
			$event['tpl_ary'] = $tpl_array;
		}
	}

	/**
	* Censor a stored description and turn its web addresses into links
	*
	* The parser is built once per request and reused for every topic row, because
	* building it compiles a new parser and renderer each time.
	*
	* @param string $text Description as stored (HTML-escaped)
	* @return string HTML
	* @access private
	*/
	private function make_link($text)
	{
		if ($this->autolink_parser === null)
		{
			$configurator = new Configurator;
			$configurator->Autolink->matchWww = true;

			$finalized = $configurator->finalize();
			$this->autolink_parser = $finalized['parser'];
			$this->autolink_renderer = $finalized['renderer'];
		}

		$xml = $this->autolink_parser->parse(censor_text($text));

		return $this->autolink_renderer->render($xml);
	}
}
