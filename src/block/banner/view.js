import { store } from '@wordpress/interactivity';

const key = 'celestial_cookie_consent_choice';

function cookieAttributes() {
	return '; Path=/; SameSite=Lax' + ( location.protocol === 'https:' ? '; Secure' : '' );
}

function hasConsentCookie() {
	try {
		return document.cookie.split( /;\s*/ ).some( ( entry ) => entry.startsWith( key + '=accepted' ) );
	} catch {
		return false;
	}
}

function saveConsentCookie() {
	try {
		document.cookie = key + '=accepted; Max-Age=15552000' + cookieAttributes();
		return hasConsentCookie();
	} catch {
		return false;
	}
}

const { state } = store( 'celestial-cookie-consent', {
	state: {
		isInitializing: true,
		get isBannerVisible() {
			return ! state.isInitializing && ! state.hasConsent;
		},
		hasConsent: false,
	},
	callbacks: {
		initialize() {
			state.hasConsent = hasConsentCookie();
			state.isInitializing = false;
		},
	},
	actions: {
		accept() {
			if ( saveConsentCookie() ) {
				state.hasConsent = true;
			}
		},
	},
} );
