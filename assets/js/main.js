document.addEventListener('DOMContentLoaded', () => {
	const header = document.getElementById('fc-site-header');
	const mobileToggle = document.getElementById('fc-mobile-toggle');
	const mobileMenu = document.getElementById('fc-mobile-menu');
	const searchToggle = document.getElementById('fc-search-toggle');
	const searchBar = document.getElementById('fc-header-search');
	const searchClose = document.getElementById('fc-search-close');
	const dropdownTrigger = document.querySelector('.fc-nav__dropdown-trigger');

	// Efek background gelap saat header transparan di-scroll
	if (header && header.classList.contains('fc-header--transparent')) {
		const onScroll = () => {
			header.classList.toggle('is-scrolled', window.scrollY > 30);
		};
		window.addEventListener('scroll', onScroll, { passive: true });
		onScroll();
	}

	// Toggle menu mobile
	if (mobileToggle && mobileMenu) {
		mobileToggle.addEventListener('click', () => {
			const isHidden = mobileMenu.hasAttribute('hidden');
			if (isHidden) {
				mobileMenu.removeAttribute('hidden');
				mobileToggle.setAttribute('aria-expanded', 'true');
			} else {
				mobileMenu.setAttribute('hidden', '');
				mobileToggle.setAttribute('aria-expanded', 'false');
			}
		});
	}

	// Toggle dropdown Pelatihan (untuk klik di desktop/tablet)
	if (dropdownTrigger) {
		dropdownTrigger.addEventListener('click', () => {
			const parent = dropdownTrigger.closest('.fc-nav__item--dropdown');
			const isOpen = parent.classList.toggle('is-open');
			dropdownTrigger.setAttribute('aria-expanded', String(isOpen));
		});
	}

	// Toggle search bar header
	if (searchToggle && searchBar) {
		searchToggle.addEventListener('click', () => {
			const isHidden = searchBar.hasAttribute('hidden');
			if (isHidden) {
				searchBar.removeAttribute('hidden');
				const input = searchBar.querySelector('input');
				if (input) input.focus();
			} else {
				searchBar.setAttribute('hidden', '');
			}
		});
	}

	if (searchClose && searchBar) {
		searchClose.addEventListener('click', () => {
			searchBar.setAttribute('hidden', '');
		});
	}
});

/**
 * Helper global untuk menampilkan notifikasi toast (sukses / gagal).
 *
 * @param {string} message Pesan notifikasi.
 * @param {'success'|'error'} type Jenis notifikasi.
 */
window.fcShowToast = function (message, type = 'success') {
	const container = document.getElementById('fc-toast-container');
	if (!container) return;

	const toast = document.createElement('div');
	toast.className = `fc-toast fc-toast--${type}`;
	toast.textContent = message;
	container.appendChild(toast);

	setTimeout(() => {
		toast.style.opacity = '0';
		toast.style.transform = 'translateY(10px)';
		toast.style.transition = 'opacity 0.25s ease, transform 0.25s ease';
		setTimeout(() => toast.remove(), 260);
	}, 4500);
};