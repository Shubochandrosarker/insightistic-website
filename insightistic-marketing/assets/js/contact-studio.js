(() => {
	const form = document.querySelector('[data-ins-contact-preview]');
	if (!form) return;
	const picker = form.querySelector('#contact-topic');
	const status = form.querySelector('[data-contact-status]');
	const submit = form.querySelector('[type="submit"]');
	for (const card of document.querySelectorAll('[data-contact-topic]')) {
		card.addEventListener('click', () => {
			picker.value = card.dataset.contactTopic;
			picker.focus({ preventScroll: true });
			for (const peer of document.querySelectorAll('[data-contact-topic]')) {
				peer.classList.toggle('is-selected', peer === card);
			}
		});
	}
	form.addEventListener('submit', async (event) => {
		event.preventDefault();
		if (submit.disabled || !form.reportValidity()) return;
		const destination = new URL(form.getAttribute('action'), window.location.href);
		if (destination.origin !== window.location.origin) {
			status.textContent = status.dataset.defaultError;
			status.dataset.result = 'error';
			return;
		}
		status.textContent = '';
		status.removeAttribute('data-result');
		for (const control of form.querySelectorAll('[aria-invalid]')) control.removeAttribute('aria-invalid');
		submit.disabled = true;
		try {
			const response = await fetch(destination, {
				method: 'POST', body: new FormData(form), credentials: 'same-origin',
				headers: { Accept: 'application/json' }, redirect: 'error'
			});
			const result = await response.json();
			status.textContent = result.data?.message || status.dataset.defaultError;
			const success = response.ok && result.success;
			status.dataset.result = success ? 'ok' : 'error';
			for (const field of result.data?.fields || []) {
				if (['name', 'email', 'topic', 'message'].includes(field)) {
					form.elements.namedItem(field)?.setAttribute('aria-invalid', 'true');
				}
			}
			if (success) form.reset();
		} catch {
			status.textContent = status.dataset.defaultError;
			status.dataset.result = 'error';
		} finally {
			submit.disabled = false;
		}
	});
})();
