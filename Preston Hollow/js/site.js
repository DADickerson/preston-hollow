/* Preston Hollow - small helpers (UIkit only, no jQuery needed) */
(function () {
	'use strict';
	function ready(fn) { if (document.readyState !== 'loading') fn(); else document.addEventListener('DOMContentLoaded', fn); }

	// Pages the search box knows about. Add a line here when you add a page.
	var PAGES = [
		{ url: 'index.html', title: 'Home', words: 'home capital word municipal finance social impact investing infrastructure services' },
		{ url: 'about.html', title: 'About', words: 'about team leadership executive credit finance legal trading origination history careers jobs faq questions jim thompson' },
		{ url: 'about.html#careers', title: 'Careers', words: 'careers jobs join team openings asset manager hiring' },
		{ url: 'borrowers.html', title: 'Borrowers', words: 'borrowers projects featured investments partnerships municipalities higher ed healthcare non-profits developers video' },
		{ url: 'investors.html', title: 'Investors', words: 'investors returns investment core investing overview areas focus infrastructure housing education healthcare' },
		{ url: 'impact.html', title: 'Impact', words: 'impact community purpose sustainability organizations underserved' },
		{ url: 'news.html', title: 'News', words: 'news stories press updates difference' },
		{ url: 'featured-pages.html', title: 'Roosevelt University', words: 'roosevelt university chicago featured investment debt restructuring' },
		{ url: 'connect.html', title: 'Connect', words: 'connect contact email phone address message help' },
		{ url: 'login.html', title: 'Investor Login', words: 'login sign in investor portal password' }
	];

	ready(function () {
		document.querySelectorAll('[data-current-year]').forEach(function (el) { el.textContent = new Date().getFullYear(); });

		// ---- Search --------------------------------------------------------------------------
		var input = document.getElementById('site-search-input'), list = document.querySelector('.search-results');
		if (input && list) {
			var render = function () {
				var q = input.value.trim().toLowerCase();
				list.innerHTML = '';
				if (!q) return;
				var terms = q.split(/\s+/);
				var hits = PAGES.filter(function (p) {
					var hay = (p.title + ' ' + p.words).toLowerCase();
					return terms.every(function (t) { return hay.indexOf(t) > -1; });
				});
				hits.sort(function (a, b) { return (b.title.toLowerCase().indexOf(terms[0]) > -1) - (a.title.toLowerCase().indexOf(terms[0]) > -1); });
				if (!hits.length) { list.innerHTML = '<li><small>No pages found. Try another word, or <a href="connect.html">contact us</a>.</small></li>'; return; }
				hits.forEach(function (p) {
					var li = document.createElement('li'), a = document.createElement('a');
					a.href = p.url; a.textContent = p.title; li.appendChild(a); list.appendChild(li);
				});
			};
			input.addEventListener('input', render);
			input.addEventListener('keydown', function (e) {
				if (e.key === 'Enter') { var first = list.querySelector('a'); if (first) location.href = first.href; }
			});
			UIkit.util.on('#site-search', 'shown', function () { input.focus(); });
		}

		// ---- Video pop-up: uses the data-video link on the play button, else shows the placeholder
		var frame = document.querySelector('#video-modal .video-frame'), placeholder = frame ? frame.innerHTML : '';
		document.querySelectorAll('.video-link').forEach(function (a) {
			a.addEventListener('click', function () {
				var url = a.getAttribute('data-video');
				frame.innerHTML = url ? '<iframe src="' + url + '" allow="autoplay; fullscreen" allowfullscreen></iframe>' : placeholder;
			});
		});
		if (frame) UIkit.util.on('#video-modal', 'hidden', function () { frame.innerHTML = placeholder; });

		// ---- Connect page: ?topic=careers pre-selects the dropdown ---------------------------------
		var topic = new URLSearchParams(location.search).get('topic'), sel = document.getElementById('c-topic');
		if (topic && sel && sel.querySelector('option[value="' + topic + '"]')) sel.value = topic;

		// ---- Forms: check required fields; data-demo forms show a note instead of sending ---------
		document.querySelectorAll('.site-form').forEach(function (form) {
			var status = form.querySelector('.form-status');
			var valid = function (el) {
				var v = el.value.trim();
				if (!v) return false;
				if (el.type === 'email') return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v);
				return true;
			};
			var show = function (cls, msg) { status.hidden = false; status.className = 'form-status ' + cls; status.textContent = msg; };
			form.addEventListener('submit', function (e) {
				var bad = [];
				form.querySelectorAll('[required]').forEach(function (el) {
					var ok = valid(el); el.classList.toggle('is-invalid', !ok); el.setAttribute('aria-invalid', ok ? 'false' : 'true'); if (!ok) bad.push(el);
				});
				if (bad.length) { e.preventDefault(); show('is-error', 'Please fill in the fields marked * (with a valid email address).'); bad[0].focus(); return; }
				if (form.hasAttribute('data-demo')) {
					e.preventDefault();
					show('is-ok', form.getAttribute('data-demo-message') || 'Thank you! A member of our team will be in touch soon. (Demo: this form is not connected yet.)');
					form.reset();
				}
			});
			form.querySelectorAll('[required]').forEach(function (el) {
				var clear = function () { if (valid(el)) { el.classList.remove('is-invalid'); el.setAttribute('aria-invalid', 'false'); } };
				el.addEventListener('input', clear); el.addEventListener('change', clear);
			});
		});
	});
})();
