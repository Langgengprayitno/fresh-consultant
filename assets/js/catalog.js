document.addEventListener('DOMContentLoaded', () => {
	// 1. Scroll-Reveal Animation dengan stagger halus
	const initRevealObserver = (scope = document) => {
		const elements = scope.querySelectorAll('.fc-reveal');
		if (!elements.length) return;

		if (!('IntersectionObserver' in window)) {
			elements.forEach((el) => el.classList.add('is-visible'));
			return;
		}

		const observer = new IntersectionObserver(
			(entries, obs) => {
				entries.forEach((entry, idx) => {
					if (entry.isIntersecting) {
						entry.target.style.transitionDelay = `${Math.min(idx * 60, 240)}ms`;
						entry.target.classList.add('is-visible');
						obs.unobserve(entry.target);
					}
				});
			},
			{ threshold: 0.08 }
		);

		elements.forEach((el) => observer.observe(el));
	};

	initRevealObserver();

	// 2. AJAX Filter, Search, & Pagination Katalog
	const form = document.getElementById('fc-catalog-filter-form');
	if (!form || typeof fcConfig === 'undefined') return;

	const qInput = document.getElementById('fc-filter-q');
	const kategoriSelect = document.getElementById('fc-filter-kategori');
	const metodeSelect = document.getElementById('fc-filter-metode');
	const sertifikasiSelect = document.getElementById('fc-filter-sertifikasi');
	const lokasiSelect = document.getElementById('fc-filter-lokasi');
	const urutkanSelect = document.getElementById('fc-filter-urutkan');
	const resetBtn = document.getElementById('fc-filter-reset');

	const secSert = document.getElementById('program-sertifikasi');
	const secNonSert = document.getElementById('program-non-sertifikasi');
	const gridSert = document.getElementById('fc-grid-sertifikasi');
	const gridNonSert = document.getElementById('fc-grid-non-sertifikasi');

	const state = {
		page_sertifikasi: 1,
		page_non_sertifikasi: 1,
	};

	const updateResetVisibility = () => {
		const hasFilter =
			qInput.value.trim() !== '' ||
			kategoriSelect.value !== '' ||
			metodeSelect.value !== '' ||
			sertifikasiSelect.value !== '' ||
			lokasiSelect.value !== '';
		resetBtn.hidden = !hasFilter;
	};

	const fetchCatalog = async () => {
		updateResetVisibility();
		gridSert.classList.add('is-loading');
		gridNonSert.classList.add('is-loading');

		const body = new FormData();
		body.append('action', 'fc_filter_pelatihan');
		body.append('nonce', fcConfig.nonce);
		body.append('q', qInput.value.trim());
		body.append('kategori', kategoriSelect.value);
		body.append('metode', metodeSelect.value);
		body.append('sertifikasi', sertifikasiSelect.value);
		body.append('lokasi', lokasiSelect.value);
		body.append('urutkan', urutkanSelect.value);
		body.append('page_sertifikasi', state.page_sertifikasi);
		body.append('page_non_sertifikasi', state.page_non_sertifikasi);

		try {
			const res = await fetch(fcConfig.ajaxUrl, { method: 'POST', body });
			const json = await res.json();

			if (!json.success) {
				throw new Error('Gagal memuat data pelatihan.');
			}

			gridSert.innerHTML = json.data.sertifikasi.html;
			gridNonSert.innerHTML = json.data.non_sertifikasi.html;

			// Tampilkan/sembunyikan seksi berdasarkan filter Sertifikasi
			const sertFilter = json.data.sertifikasi_filter;
			secSert.hidden = sertFilter === 'non-sertifikasi';
			secNonSert.hidden = sertFilter === 'sertifikasi';

			initRevealObserver(gridSert);
			initRevealObserver(gridNonSert);
		} catch (err) {
			if (window.fcShowToast) {
				window.fcShowToast('Terjadi kesalahan saat memuat daftar pelatihan.', 'error');
			}
		} finally {
			gridSert.classList.remove('is-loading');
			gridNonSert.classList.remove('is-loading');
		}
	};

	// Submit form pencarian
	form.addEventListener('submit', (e) => {
		e.preventDefault();
		state.page_sertifikasi = 1;
		state.page_non_sertifikasi = 1;
		fetchCatalog();
	});

	// Perubahan dropdown langsung memicu filter AJAX
	[kategoriSelect, metodeSelect, sertifikasiSelect, lokasiSelect, urutkanSelect].forEach((sel) => {
		sel.addEventListener('change', () => {
			state.page_sertifikasi = 1;
			state.page_non_sertifikasi = 1;
			fetchCatalog();
		});
	});

	// Tombol Reset Filter
	resetBtn.addEventListener('click', () => {
		form.reset();
		state.page_sertifikasi = 1;
		state.page_non_sertifikasi = 1;
		fetchCatalog();
	});

	// Event delegation untuk tombol pagination di kedua seksi
	document.addEventListener('click', (e) => {
		const btn = e.target.closest('.fc-page-btn');
		if (!btn || btn.disabled) return;

		const nav = btn.closest('.fc-pagination');
		if (!nav) return;

		const group = nav.dataset.group;
		const page = parseInt(btn.dataset.page, 10) || 1;

		if (group === 'sertifikasi') {
			state.page_sertifikasi = page;
			secSert.scrollIntoView({ behavior: 'smooth', block: 'start' });
		} else {
			state.page_non_sertifikasi = page;
			secNonSert.scrollIntoView({ behavior: 'smooth', block: 'start' });
		}

		fetchCatalog();
	});
});