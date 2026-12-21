/* Preston Hollow - small helpers (UIkit only) */
(function () {
	'use strict';
	function ready(fn) { if (document.readyState !== 'loading') fn(); else document.addEventListener('DOMContentLoaded', fn); }

	ready(function () {
		// ---- Search: focus the box when the overlay opens
		var input = document.getElementById('site-search-input');
		if (input && window.UIkit) UIkit.util.on('#site-search', 'shown', function () { input.focus(); });

		// ---- Video pop-up: plays the row's embed link, else shows "Video coming soon"
		var frame = document.querySelector('#video-modal .video-frame'), placeholder = frame ? frame.innerHTML : '';
		document.querySelectorAll('.video-link').forEach(function (a) {
			a.addEventListener('click', function () {
				var url = a.getAttribute('data-video');
				if (!frame) return;
				if (url && /^https:\/\//.test(url)) {
					var iframe = document.createElement('iframe');
					iframe.src = url;
					iframe.allow = 'autoplay; fullscreen';
					iframe.allowFullscreen = true;
					iframe.title = a.textContent.trim() || 'Video';
					frame.innerHTML = '';
					frame.appendChild(iframe);
				} else {
					frame.innerHTML = placeholder;
				}
			});
		});
		if (frame && window.UIkit) UIkit.util.on('#video-modal', 'hidden', function () { frame.innerHTML = placeholder; });

		// ---- Forms: check required fields before sending; data-demo forms only show a note
		document.querySelectorAll('.site-form').forEach(function (form) {
			var status = form.querySelector('.form-status');
			var valid = function (el) {
				var v = el.value.trim();
				if (!v) return false;
				if (el.type === 'email') return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v);
				return true;
			};
			var show = function (cls, msg) { if (!status) return; status.hidden = false; status.className = 'form-status ' + cls; status.textContent = msg; };
			form.addEventListener('submit', function (e) {
				var bad = [];
				form.querySelectorAll('[required]').forEach(function (el) {
					var ok = valid(el); el.classList.toggle('is-invalid', !ok); el.setAttribute('aria-invalid', ok ? 'false' : 'true'); if (!ok) bad.push(el);
				});
				if (bad.length) { e.preventDefault(); show('is-error', 'Please fill in the fields marked * (with a valid email address).'); bad[0].focus(); return; }
				if (form.hasAttribute('data-demo')) {
					e.preventDefault();
					show('is-ok', form.getAttribute('data-demo-message') || 'Thank you!');
					form.reset();
					return;
				}
				var btn = form.querySelector('[type="submit"]');
				if (btn) { btn.disabled = true; btn.textContent = 'Sending...'; }
			});
			form.querySelectorAll('[required]').forEach(function (el) {
				var clear = function () { if (valid(el)) { el.classList.remove('is-invalid'); el.setAttribute('aria-invalid', 'false'); } };
				el.addEventListener('input', clear); el.addEventListener('change', clear);
			});
		});
	});
})();
