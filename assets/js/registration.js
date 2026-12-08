document.addEventListener('DOMContentLoaded', () => {
	const form = document.getElementById('fc-multistep-form');
	if (!form || typeof fcConfig === 'undefined') return;

	const steps = form.querySelectorAll('.fc-step');
	const bars = document.querySelectorAll('.fc-progress__bar');
	const progressbar = document.getElementById('fc-reg-progressbar');
	const stepCounter = document.getElementById('fc-step-counter');
	const stepLabel = document.getElementById('fc-step-label');
	const alertBox = document.getElementById('fc-reg-alert');
	const submitBtn = document.getElementById('fc-ms-submit-btn');
	const submitText = submitBtn.querySelector('.fc-btn__text');

	const flowWrap = document.getElementById('fc-reg-flow');
	const successWrap = document.getElementById('fc-reg-success');
	const resetBtn = document.getElementById('fc-reg-reset-btn');

	const stepNames = {
		1: 'Kebutuhan Pelatihan',
		2: 'Data Kontak / PIC',
		3: 'Konfirmasi Pendaftaran',
	};

	let currentStep = 1;

	const setFieldError = (name, msg) => {
		const errEl = form.querySelector(`[data-error-for="${name}"]`);
		const wrap = errEl ? errEl.closest('.fc-ms-field') : null;
		if (errEl) errEl.textContent = msg;
		if (wrap) wrap.classList.toggle('is-invalid', Boolean(msg));
	};

	const validateInput = (input) => {
		const val = input.value.trim();
		const name = input.name;

		if (input.required && !val) {
			setFieldError(name, 'Field ini wajib diisi.');
			return false;
		}
		if (name === 'email' && val && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(val)) {
			setFieldError(name, 'Format email tidak valid.');
			return false;
		}
		if (name === 'no_hp' && val && val.replace(/[^0-9]/g, '').length < 9) {
			setFieldError(name, 'Nomor HP minimal 9 digit angka.');
			return false;
		}

		setFieldError(name, '');
		return true;
	};

	const validateStep = (stepNum) => {
		const stepEl = form.querySelector(`.fc-step[data-step="${stepNum}"]`);
		if (!stepEl) return true;

		let valid = true;
		stepEl.querySelectorAll('input, select').forEach((input) => {
			if (!validateInput(input)) valid = false;
		});
		return valid;
	};

	const populateSummary = () => {
		const getVal = (id, fallback = '-') => {
			const el = document.getElementById(id);
			return el && el.value.trim() ? el.value.trim() : fallback;
		};

		const map = {
			judul_pelatihan: getVal('fc_ms_judul'),
			nama_perusahaan: getVal('fc_ms_perusahaan'),
			jumlah_peserta: getVal('fc_ms_peserta', '1 Peserta'),
			nama_lengkap: getVal('fc_ms_nama'),
			kontak: `${getVal('fc_ms_email')} / ${getVal('fc_ms_hp')}`,
		};

		Object.entries(map).forEach(([key, val]) => {
			const target = document.querySelector(`[data-summary="${key}"]`);
			if (target) target.textContent = val;
		});
	};

	const goToStep = (targetStep) => {
		currentStep = targetStep;
		alertBox.hidden = true;

		steps.forEach((stepEl) => {
			const num = parseInt(stepEl.dataset.step, 10);
			const active = num === currentStep;
			stepEl.hidden = !active;
			stepEl.classList.toggle('is-active', active);
		});

		bars.forEach((bar) => {
			const barNum = parseInt(bar.dataset.bar, 10);
			bar.classList.toggle('is-active', barNum <= currentStep);
		});

		progressbar.setAttribute('aria-valuenow', String(currentStep));
		stepCounter.textContent = `Langkah ${currentStep} dari 3`;
		stepLabel.textContent = stepNames[currentStep] || '';

		if (currentStep === 3) {
			populateSummary();
		}
	};

	// Validasi langsung saat user memperbaiki field yang error
	form.querySelectorAll('input[required]').forEach((input) => {
		input.addEventListener('blur', () => validateInput(input));
		input.addEventListener('input', () => {
			if (input.closest('.fc-ms-field')?.classList.contains('is-invalid')) {
				validateInput(input);
			}
		});
	});

	// Tombol Selanjutnya & Sebelumnya
	form.addEventListener('click', (e) => {
		const nextBtn = e.target.closest('[data-next]');
		if (nextBtn) {
			if (!validateStep(currentStep)) {
				if (window.fcShowToast) {
					window.fcShowToast('Mohon lengkapi data wajib pada langkah ini.', 'error');
				}
				return;
			}
			goToStep(parseInt(nextBtn.dataset.next, 10));
			return;
		}

		const prevBtn = e.target.closest('[data-prev]');
		if (prevBtn) {
			goToStep(parseInt(prevBtn.dataset.prev, 10));
		}
	});

	// Submit akhir Langkah 3 via AJAX
	form.addEventListener('submit', async (e) => {
		e.preventDefault();
		if (!validateStep(1) || !validateStep(2)) {
			goToStep(!validateStep(1) ? 1 : 2);
			return;
		}

		alertBox.hidden = true;
		submitBtn.disabled = true;
		submitText.textContent = 'Mengirim Pendaftaran...';

		const body = new FormData(form);
		body.append('action', 'fc_submit_pendaftaran');
		body.append('nonce', fcConfig.nonce);

		try {
			const res = await fetch(fcConfig.ajaxUrl, { method: 'POST', body });
			const json = await res.json();

			if (!json.success) {
				const errMsg = json.data?.message || 'Gagal mengirim pendaftaran.';
				alertBox.textContent = errMsg;
				alertBox.hidden = false;
				if (window.fcShowToast) window.fcShowToast(errMsg, 'error');
				return;
			}

			flowWrap.hidden = true;
			successWrap.hidden = false;
			if (window.fcShowToast) window.fcShowToast(json.data.message, 'success');
		} catch (err) {
			const errMsg = 'Koneksi bermasalah. Silakan coba lagi.';
			alertBox.textContent = errMsg;
			alertBox.hidden = false;
			if (window.fcShowToast) window.fcShowToast(errMsg, 'error');
		} finally {
			submitBtn.disabled = false;
			submitText.textContent = 'Kirim Pendaftaran';
		}
	});

	// Tombol "Daftarkan Pelatihan Lain" pada layar sukses
	if (resetBtn) {
		resetBtn.addEventListener('click', () => {
			form.reset();
			successWrap.hidden = true;
			flowWrap.hidden = false;
			goToStep(1);
		});
	}
});