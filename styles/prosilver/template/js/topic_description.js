/**
 * Topic description: show a "used / max" character counter beside the topic
 * description and the topic title while typing.
 *
 * The visible count updates on every key and is hidden from screen readers.
 * Screen readers get the count in words ("12 of 200 characters used") through
 * a polite live region, updated only after typing pauses, so they are not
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
	 * Fill a language string that has %1$d (characters used) and %2$d (limit).
	 *
	 * @param {string} template Language string
	 * @param {number} used     Characters typed
	 * @param {number} maxChars Most characters allowed
	 * @returns {string}
	 */
	function formatCount(template, used, maxChars) {
		return template.replace('%1$d', String(used)).replace('%2$d', String(maxChars));
	}

	/**
	 * Keep a "used / max" counter in step with a text field.
	 *
	 * @param {HTMLInputElement} input     Field being typed in
	 * @param {HTMLElement}      counter   Visible count
	 * @param {HTMLElement}      status    Polite live region for screen readers
	 * @param {number}           maxChars  Most characters allowed
	 * @param {string}           countText Visible text, e.g. "%1$d / %2$d"
	 * @param {string}           usedText  Spoken text, e.g. "%1$d of %2$d characters used"
	 * @returns {function} Updates the counter now
	 */
	function attachCounter(input, counter, status, maxChars, countText, usedText) {
		var announceTimer = null;

		function update() {
			var used = countChars(input.value);

			counter.textContent = formatCount(countText, used, maxChars);
			counter.classList.toggle('topic-desc-counter-limit', used >= maxChars);

			clearTimeout(announceTimer);
			announceTimer = setTimeout(function () {
				status.textContent = formatCount(usedText, used, maxChars);
			}, 1000);
		}

		input.addEventListener('input', update);

		return update;
	}

	var texts = document.getElementById('topic_chars_counter_data');
	var countText = texts ? texts.getAttribute('data-count-text') : '%1$d / %2$d';
	var usedText = texts ? texts.getAttribute('data-used-text') : '%1$d / %2$d';

	// Topic description: the counter and its live region come from the template.
	var descInput = document.getElementById('topic_desc');
	var descCounter = document.getElementById('topic_desc_chars_counter');
	var descStatus = document.getElementById('topic_desc_chars_status');

	if (descInput && descCounter && descStatus) {
		attachCounter(
			descInput,
			descCounter,
			descStatus,
			parseInt(descInput.getAttribute('data-max-chars'), 10),
			countText,
			usedText
		);
	}

	// Topic title: phpBB's own field, so the counter is added beside it here.
	// Its limit is the field's own maxlength (120 for a new topic).
	var titleInput = document.getElementById('subject');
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

	if (titleInput && texts && titleMax > 0) {
		var titleCounter = document.createElement('span');
		var titleStatus = document.createElement('span');
		var describedBy = titleInput.getAttribute('aria-describedby');

		titleCounter.className = 'topic-desc-counter';
		titleCounter.id = 'topic_title_chars_counter';
		titleCounter.setAttribute('aria-hidden', 'true');
		titleStatus.className = 'sr-only';
		titleStatus.id = 'topic_title_chars_status';
		titleStatus.setAttribute('aria-live', 'polite');
		titleStatus.textContent = formatCount(usedText, countChars(titleInput.value), titleMax);

		titleInput.insertAdjacentElement('afterend', titleStatus);
		titleInput.insertAdjacentElement('afterend', titleCounter);
		titleInput.setAttribute('aria-describedby', describedBy ? describedBy + ' topic_title_chars_status' : 'topic_title_chars_status');

		attachCounter(
			titleInput,
			titleCounter,
			titleStatus,
			titleMax,
			countText,
			usedText
		)();
	}
})();
