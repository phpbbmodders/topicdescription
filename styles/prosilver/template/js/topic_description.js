/**
 * Topic description: show how many characters are left while typing, for the
 * topic description and for the topic title.
 *
 * The visible count updates on every key. Screen readers get the count
 * through a polite live region only after typing pauses, so they are not
 * interrupted on each keystroke.
 */
(function () {
	'use strict';

	/**
	 * Count characters the way the server does: emoji count as one.
	 *
	 * @param {string} text
	 * @returns {number}
	 */
	function countChars(text) {
		return Array.from(text).length;
	}

	/**
	 * Keep a characters-left counter in step with a text field.
	 *
	 * @param {HTMLInputElement} input    Field being typed in
	 * @param {HTMLElement}      counter  Visible count
	 * @param {HTMLElement|null} status   Polite live region for screen readers
	 * @param {number}           maxChars Most characters allowed
	 * @param {string}           template Text with %d for the number left
	 */
	function attachCounter(input, counter, status, maxChars, template) {
		var announceTimer = null;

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

		return update;
	}

	// Topic description: the counter and its text come from the template.
	var descInput = document.getElementById('topic_desc');
	var descCounter = document.getElementById('topic_desc_chars_left');

	if (descInput && descCounter) {
		attachCounter(
			descInput,
			descCounter,
			document.getElementById('topic_desc_chars_left_status'),
			parseInt(descInput.getAttribute('data-max-chars'), 10),
			descInput.getAttribute('data-chars-left-text') || '%d'
		);
	}

	// Topic title: phpBB's own field, so the counter is added after it here.
	// Its limit is the field's own maxlength (120 for a new topic).
	var titleInput = document.getElementById('subject');
	var titleData = document.getElementById('topic_title_chars_left_data');
	var titleMax = titleInput ? titleInput.maxLength : -1;

	// Custom Topic Title Length (vinny/customtitlelength) changes the title limit
	// after this script has run. Use its limit, and leave the counting to it when
	// its own counter is turned on, so only one counter shows.
	var customLength = titleInput && titleInput.form ? titleInput.form.querySelector('[data-customtitlelength-max]') : null;

	if (customLength) {
		titleMax = customLength.getAttribute('data-customtitlelength-counter') === '1'
			? -1
			: parseInt(customLength.getAttribute('data-customtitlelength-max'), 10);
	}

	if (titleInput && titleData && titleMax > 0) {
		var titleCounter = document.createElement('span');
		var titleStatus = document.createElement('span');
		var describedBy = titleInput.getAttribute('aria-describedby');

		titleCounter.className = 'explain';
		titleCounter.id = 'topic_title_chars_left';
		titleStatus.className = 'sr-only';
		titleStatus.id = 'topic_title_chars_left_status';
		titleStatus.setAttribute('aria-live', 'polite');

		titleInput.parentNode.insertBefore(titleStatus, titleInput.nextSibling);
		titleInput.parentNode.insertBefore(titleCounter, titleInput.nextSibling);
		titleInput.parentNode.insertBefore(document.createElement('br'), titleInput.nextSibling);
		titleInput.setAttribute('aria-describedby', describedBy ? describedBy + ' topic_title_chars_left' : 'topic_title_chars_left');

		attachCounter(
			titleInput,
			titleCounter,
			titleStatus,
			titleMax,
			titleData.getAttribute('data-chars-left-text') || '%d'
		)();
	}
})();
