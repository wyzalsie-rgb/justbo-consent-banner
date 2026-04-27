/* Justbo Consent Banner — admin.js */
jQuery(function ($) {
	$('.wcc-color-picker').wpColorPicker({
		change: function (event, ui) {
			const color = ui.color.toString();
			const field = event.target.dataset.preview;
			if (field === 'primary') {
				document.documentElement.style.setProperty('--wcc-preview-primary', color);
				document.querySelectorAll('.wcc-preview-btn').forEach(el => el.style.background = color);
			}
		},
	});

	const dismiss = document.querySelector('.wcc-dismiss-donation');
	if (dismiss && window.jcbAdmin) {
		dismiss.addEventListener('click', function (e) {
			e.preventDefault();
			fetch(jcbAdmin.ajaxUrl, {
				method: 'POST',
				headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
				body: 'action=jcb_dismiss_donation&_wpnonce=' + jcbAdmin.dismissNonce,
			});
			this.closest('.wcc-donation-notice').remove();
		});
	}
});
