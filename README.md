# Topic Description

[![Tests](https://github.com/phpbbmodders/topicdescription/actions/workflows/tests.yml/badge.svg)](https://github.com/phpbbmodders/topicdescription/actions/workflows/tests.yml) [![Lint](https://github.com/phpbbmodders/topicdescription/actions/workflows/lint.yml/badge.svg)](https://github.com/phpbbmodders/topicdescription/actions/workflows/lint.yml)

Lets members add a short description to a topic, shown under its title in topic lists, search results and the topic itself.

## Features

- A description field on the posting page when starting a topic or editing its first post.
- The description shows under the topic title in forum topic lists, the topic page, search results shown as topics, and the MCP forum view.
- A per-forum **Can describe topics** permission decides who can add one.
- A maximum length and an optional "required" setting in ACP Post settings.
- "Used / max" character counters beside the description and topic title fields on the posting page.

## Screenshots

<a href="docs/images/screenshots/topicdescription-topic-list.png"><img src="docs/images/screenshots/topicdescription-topic-list.png" alt="A forum's topic list with a short description under each topic title" width="640" height="86"></a>

<a href="docs/images/screenshots/topicdescription-counter.png"><img src="docs/images/screenshots/topicdescription-counter.png" alt="The new topic form with used / max character counters beside the subject and the topic description" width="640" height="50"></a>

<a href="docs/images/screenshots/topicdescription-acp-setting.png"><img src="docs/images/screenshots/topicdescription-acp-setting.png" alt="The topic description settings in ACP Post settings" width="640" height="582"></a>

More, with captions: [all screenshots](docs/images/screenshots/README.md).

## Requirements

- phpBB 3.3.19 or later
- PHP 8.1 or later

## Installation

1. Download the extension and copy it to `ext/phpbbmodders/topicdescription/`, or clone it there:
   ```
   git clone https://github.com/phpbbmodders/topicdescription.git ext/phpbbmodders/topicdescription/
   ```
2. Enable **Topic Description** in **ACP → Customise → Manage extensions**.
3. Give the **Can describe topics** permission where it's needed (see [Permissions](#permissions)).

## Permissions

Who can add a description is set per forum by the **Can describe topics** forum permission, on the **Post** tab of ACP > Permissions > Forum based permissions > Forum permissions. The Full Access, Standard Access and Standard Access + Polls forum roles get it when the extension is installed. Groups using other roles, or custom permissions, need it set to Yes before the description field shows on the posting page.

## Settings

The maximum length of a topic description is set in ACP > Posting > Post settings, under "Maximum topic description length" (default 120, at most 255). The posting form shows how many characters are left.

To make a description required for new topics and edited first posts, set "Require a topic description" to Yes in the same place. It is off by default, and only applies to users with the **Can describe topics** permission in that forum.

The posting form also shows how many characters are left for the topic title, for everyone who writes one.

## Compatibility

Works with [Custom Topic Title Length](https://github.com/vinny/phpbb-customtitlelength) by vinny. With both installed, the title's character counter uses that extension's title limit. When that extension's own counter is turned on, Topic Description does not add a second one. Tested together on phpBB 3.3.20.

## Updating

1. Disable **Topic Description** in **ACP → Customise → Manage extensions**.
2. Delete the extension's files from `ext/phpbbmodders/topicdescription/`.
3. Upload the new files to the same place.
4. Enable the extension again.

### Upgrading from `rmcgirr83/topicdescription`

Topic Description used to install as `rmcgirr83/topicdescription`. Its settings, permission and topic descriptions carry over:

1. Back up the board and database.
2. In Admin Control Panel > Customise > Manage extensions, disable the old Topic Description. Do not delete its data.
3. Upload this version to `ext/phpbbmodders/topicdescription` and enable it. It refuses to enable while the old one is enabled.
4. Delete the `ext/rmcgirr83/topicdescription` folder and purge the cache.

## Contributing

Contributions are welcome!

- **Bug reports**: [Open an issue](https://github.com/phpbbmodders/topicdescription/issues).
- **Everything else** (questions, feature requests, ideas, general discussion): [Use Discussions](https://github.com/orgs/phpbbmodders/discussions), or the [community forum](https://www.phpbbmodders.com/community/).
- Pull requests are welcome for bug fixes or discussed features.

## Acknowledgments

- Original extension by Rich McGirr ([RMcGirr83](https://github.com/rmcgirr83)), based on the phpBB 3.0 MOD of the same name.
- Code review, bug fixes, and documentation assisted by [Claude](https://www.anthropic.com/claude).

## License

This extension is licensed under the **GNU General Public License v2.0**.

See [license.txt](license.txt) for more information.
