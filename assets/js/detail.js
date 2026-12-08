document.addEventListener('DOMContentLoaded', () => {
	// 1. Accordion Modul Pelatihan
	document.querySelectorAll('.fc-accordion__trigger').forEach((trigger) => {
		trigger.addEventListener('click', () => {
			const item = trigger.closest('.fc-accordion');
			const isOpen = item.classList.toggle('is-open');
			trigger.setAttribute('aria-expanded', String(isOpen));
		});
	});

	// 2. Scroll-Spy pada Sticky Anchor Tabs
	const tabs = document.querySelectorAll('.fc-detail-tab');
	const sections = document.querySelectorAll('.fc-scroll-section');

	if (tabs.length && sections.length && 'IntersectionObserver' in window) {
		const tabObserver = new IntersectionObserver(
			(entries) => {
				entries.forEach((entry) => {
					if (entry.isIntersecting) {
						const id = entry.target.getAttribute('id');
						tabs.forEach((tab) => {
							tab.classList.toggle('is-active', tab.getAttribute('href') === `#${id}`);
						});
					}
				});
			},
			{ rootMargin: '-30% 0px -60% 0px' }
		);

		sections.forEach((sec) => tabObserver.observe(sec));
	}

	// 3. Fokus input pertama saat klik CTA "Daftar Pelatihan Sekarang"
	const scrollCta = document.getElementById('fc-scroll-to-form');
	if (scrollCta) {
		scrollCta.addEventListener('click', () => {
			setTimeout(() => {
				const firstInput = document.getElementById('fc_det_nama');
				if (firstInput) firstInput.focus();
			}, 450);
		});
	}

	// 4. Validasi & Submit AJAX Form Sidebar
	const form = document.getElementById('fc-detail-reg-form');
	if (!form || typeof fcConfig === 'undefined') return;

	const alertBox = document.getElementById('fc-detail-form-alert');
	const submitBtn = document.getElementById('fc-detail-submit-btn');
	const btnText = submitBtn.querySelector('.fc-btn__text');

	const setFieldError = (name, msg) => {
		const errEl = form.querySelector(`[data-error-for="${name}"]`);
		const fieldWrap = errEl ? errEl.closest('.fc-field') : null;
		if (errEl) errEl.textContent = msg;
		if (fieldWrap) fieldWrap.classList.toggle('is-invalid', Boolean(msg));
	};

	const validateField = (input) => {
		const val = input.value.trim();
		const name = input.name;

		if (input.required && !val) {
			setFieldError(name, 'Field ini wajib diisi.');
			return false;
		}
		if (name === 'email' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(val)) {
			setFieldError(name, 'Format email tidak valid.');
			return false;
		}
		if (name === 'no_hp' && val.replace(/[^0-9]/g, '').length < 9) {
			setFieldError(name, 'Nomor HP minimal 9 digit angka.');
			return false;
		}
		setFieldError(name, '');
		return true;
	};

	// Validasi langsung saat user selesai mengetik di field
	form.querySelectorAll('input[required], textarea[required]').forEach((input) => {
		input.addEventListener('blur', () => validateField(input));
		input.addEventListener('input', () => {
			if (input.closest('.fc-field')?.classList.contains('is-invalid')) {
				validateField(input);
			}
		});
	});

	form.addEventListener('submit', async (e) => {
		e.preventDefault();
		alertBox.hidden = true;

		let isValid = true;
		form.querySelectorAll('input[required], textarea[required]').forEach((input) => {
			if (!validateField(input)) isValid = false;
		});

		if (!isValid) {
			if (window.fcShowToast) {
				window.fcShowToast('Mohon lengkapi semua field yang wajib diisi.', 'error');
			}
			return;
		}

		submitBtn.disabled = true;
		btnText.textContent = 'Mengirim Pendaftaran...';

		const body = new FormData(form);
		body.append('action', 'fc_submit_pendaftaran');
		body.append('nonce', fcConfig.nonce);

		try {
			const res = await fetch(fcConfig.ajaxUrl, { method: 'POST', body });
			const json = await res.json();

			if (!json.success) {
				if (json.data?.errors) {
					Object.entries(json.data.errors).forEach(([k, v]) => setFieldError(k, v));
				}
				const errMsg = json.data?.message || 'Gagal mengirim pendaftaran.';
				alertBox.className = 'fc-form-alert fc-form-alert--error';
				alertBox.textContent = errMsg;
				alertBox.hidden = false;
				if (window.fcShowToast) window.fcShowToast(errMsg, 'error');
				return;
			}

			const okMsg = json.data.message;
			alertBox.className = 'fc-form-alert fc-form-alert--success';
			alertBox.textContent = okMsg;
			alertBox.hidden = false;
			if (window.fcShowToast) window.fcShowToast(okMsg, 'success');

			// Reset input kecuali judul pelatihan
			const savedTitle = form.querySelector('#fc_det_judul').value;
			form.reset();
			form.querySelector('#fc_det_judul').value = savedTitle;
		} catch (err) {
			const errMsg = 'Koneksi bermasalah. Silakan coba beberapa saat lagi.';
			alertBox.className = 'fc-form-alert fc-form-alert--error';
			alertBox.textContent = errMsg;
			alertBox.hidden = false;
			if (window.fcShowToast) window.fcShowToast(errMsg, 'error');
		} finally {
			submitBtn.disabled = false;
			btnText.textContent = 'Daftar Pelatihan Sekarang';
		}
	});
});