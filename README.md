# ![Topic Description](https://imattpro.github.io/logo/search.png "Topic Description") Topic Description for phpBB3

Add the possibility of being able to describe topics, in posting page. Based on permissions per forum.  Descriptions are displayed in viewtopic, viewforum, search results (only display results as topic) and MCP forum.  Based on the 3.0 Mod of the same name.

[![Tests](https://github.com/phpbbmodders/topicdescription/actions/workflows/tests.yml/badge.svg)](https://github.com/phpbbmodders/topicdescription/actions/workflows/tests.yml)

## Screenshots

<a href="docs/images/screenshots/topicdescription-topic-list.png"><img src="docs/images/screenshots/topicdescription-topic-list.png" alt="A forum's topic list with a short description under each topic title" width="640" height="86"></a>

<a href="docs/images/screenshots/topicdescription-counter.png"><img src="docs/images/screenshots/topicdescription-counter.png" alt="The new topic form with characters-left counters under the subject and the topic description" width="640" height="64"></a>

<a href="docs/images/screenshots/topicdescription-acp-setting.png"><img src="docs/images/screenshots/topicdescription-acp-setting.png" alt="The topic description settings in ACP Post settings" width="640" height="582"></a>

More, with captions: [all screenshots](docs/images/screenshots/README.md).

## Installation

### 1. clone
Clone (or download and move) the repository into the folder ext/phpbbmodders/topicdescription:

```
cd phpBB3
git clone https://github.com/phpbbmodders/topicdescription.git ext/phpbbmodders/topicdescription/
```

### 2. activate
Go to admin panel -> tab customise -> Manage extensions -> enable Topic Description


## Permissions

Who can add a description is set per forum by the **Can describe topics** forum permission, on the **Post** tab of ACP > Permissions > Forum based permissions > Forum permissions. The Full Access, Standard Access and Standard Access + Polls forum roles get it when the extension is installed. Groups using other roles, or custom permissions, need it set to Yes before the description field shows on the posting page.

## Settings

The maximum length of a topic description is set in ACP > Posting > Post settings, under "Maximum topic description length" (default 120, at most 255). The posting form shows how many characters are left.

To make a description required for new topics and edited first posts, set "Require a topic description" to Yes in the same place. It is off by default, and only applies to users with the **Can describe topics** permission in that forum.

The posting form also shows how many characters are left for the topic title, for everyone who writes one.

## Compatibility

Works with [Custom Topic Title Length](https://github.com/vinny/phpbb-customtitlelength) by vinny. With both installed, the title's "Characters left" counter uses that extension's title limit. When that extension's own counter is turned on, Topic Description does not add a second one. Tested together on phpBB 3.3.20.

## Update instructions:
1. Go to your phpBB-Board > Admin Control Panel > Customise > Manage extensions > Topic Description: disable
2. Delete all files of the extension from ext/phpbbmodders/topicdescription
3. Upload all the new files to the same location
4. Go to your phpBB-Board > Admin Control Panel > Customise > Manage extensions > Topic Description: enable

## Upgrading from `rmcgirr83/topicdescription`

Topic Description used to install as `rmcgirr83/topicdescription`. Its settings, permission and topic descriptions carry over:

1. Back up the board and database.
2. In Admin Control Panel > Customise > Manage extensions, disable the old Topic Description. Do not delete its data.
3. Upload this version to `ext/phpbbmodders/topicdescription` and enable it. It refuses to enable while the old one is enabled.
4. Delete the `ext/rmcgirr83/topicdescription` folder and purge the cache.
