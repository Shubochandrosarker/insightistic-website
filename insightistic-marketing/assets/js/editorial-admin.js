document.addEventListener('click', function (event) {
	const button = event.target.closest('[data-ins-editorial-image]');
	if (!button || !window.wp || !window.wp.media) return;
	const input = document.getElementById(button.dataset.insEditorialImage);
	if (!input) return;
	const picker = window.wp.media({ library: { type: 'image' }, multiple: false });
	picker.on('select', function () {
		const selection = picker.state().get('selection').first();
		if (selection) {
			input.value = selection.id;
			input.dispatchEvent(new Event('change', { bubbles: true }));
		}
	});
	picker.open();
});
