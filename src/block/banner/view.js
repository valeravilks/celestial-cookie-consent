import { getContext, getElement, store } from '@wordpress/interactivity';

const key = 'celestial_cookie_consent_choice';
const started = new Set();
const preferencesHash = '#cookie-preferences';

function cookieAttributes() {
	return '; Path=/; SameSite=Lax' + (location.protocol === 'https:' ? '; Secure' : '');
}

function readConsentCookie() {
	try {
		const stored = document.cookie.split(/;\s*/).find((entry) => entry.startsWith(key + '='));
		return stored?.slice(key.length + 1);
	} catch {
		return null;
	}
}

function writeConsentCookie(value, maxAge) {
	try {
		document.cookie = key + '=' + value + '; Max-Age=' + maxAge + cookieAttributes();
		return readConsentCookie() === (maxAge === 0 ? undefined : value);
	} catch {
		return false;
	}
}

function showStorageError(banner) {
	const container = banner;
	let notice = container.querySelector(':scope > [data-ccc-storage-error]');

	if (!notice) {
		notice = document.createElement('p');
		notice.setAttribute('role', 'alert');
		notice.setAttribute('data-ccc-storage-error', '');
		container.appendChild(notice);
	}

	notice.textContent = state.labels.storageError;
}

function startAllowedScripts() {
	state.scripts.forEach(({ code, index }) => {
		if (state.selection?.[index] !== '1' || started.has(index)) {
			return;
		}

		started.add(index);
		const script = document.createElement('script');
		script.textContent = code;
		document.head.appendChild(script);
	});
}

function getBanner() {
	return getElement().ref.closest('[data-wp-interactive="celestial-cookie-consent"]');
}

const { state } = store('celestial-cookie-consent', {
	state: {
		isInitializing: true,
		debug: false,
		selection: null,
		get isPanelVisible() {
			return state.selection === null;
		},
		get hideBanner() {
			return state.isInitializing || !state.isPanelVisible;
		},
		get hidePanel() {
			return !state.isPanelVisible;
		},
		get hidePolicy() {
			return !state.policyUrl;
		},
	},
	callbacks: {
		initialize() {
			state.debug = Boolean(state.debug);
			const [choice, version = ''] = (readConsentCookie() || '').split('.');
			const count = state.scripts.length;

			if (version === state.version) {
				if (choice === 'accepted' || choice === 'rejected') {
					state.selection = (choice === 'accepted' ? '1' : '0').repeat(count);
				} else if (choice.startsWith('custom-')) {
					const bits = choice.slice(7);
					if (bits.length === count && /^[01]*$/.test(bits)) {
						state.selection = bits;
					}
				}
			}

			state.isInitializing = false;
			startAllowedScripts();
		},
	},
	actions: {
		reset() {
			if (!writeConsentCookie('', 0)) {
				showStorageError(getBanner());
				return;
			}
			location.reload();
		},
		accept() {
			const banner = getBanner();
			const selection = '1'.repeat(state.scripts.length);
			const value = 'accepted.' + state.version;
			if (!writeConsentCookie(value, 15552000)) {
				showStorageError(banner);
				return;
			}

			state.selection = selection;
			banner.querySelectorAll('[data-ccc-storage-error]').forEach((notice) => notice.remove());

			if (Array.from(started).some((index) => state.selection[index] !== '1')) {
				location.reload();
			} else {
				startAllowedScripts();
			}
		},
	},
});
