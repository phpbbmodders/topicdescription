/**
 * Topic description: show how many characters are left while typing.
 *
 * The visible count updates on every key. Screen readers get the count
 * through a polite live region only after typing pauses, so they are not
 * interrupted on each keystroke.
 */
(function () {
	'use strict';

	var input = document.getElementById('topic_desc');
	var counter = document.getElementById('topic_desc_chars_left');
	var status = document.getElementById('topic_desc_chars_left_status');

	if (!input || !counter) {
		return;
	}

	var maxChars = parseInt(input.getAttribute('data-max-chars'), 10);
	var template = input.getAttribute('data-chars-left-text') || '%d';
	var announceTimer = null;

	/**
	 * Count characters the way the server does: emoji count as one.
	 *
	 * @param {string} text
	 * @returns {number}
	 */
	function countChars(text) {
		return Array.from(text).length;
	}

	function update() {
		var text = template.replace('%d', String(maxChars - countChars(input.value)));

		counter.textContent = text;

		if (status) {
			clearTimeout(announceTimer);
			announceTimer = setTimeout(function () {
				status.textContent = text;
			}, 1000);
		}
	}

	input.addEventListener('input', update);
})();
