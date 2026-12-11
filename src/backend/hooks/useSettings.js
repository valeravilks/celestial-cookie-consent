import apiFetch from '@wordpress/api-fetch';
import { useEffect, useState } from '@wordpress/element';
import { __ } from '@wordpress/i18n';

const keys = [
	'celestial_cookie_consent_message',
	'celestial_cookie_consent_link_text',
	'celestial_cookie_consent_policy_page_id',
	'celestial_cookie_consent_accept_text',
];
const settingsPath = '/wp/v2/settings?_fields=' + keys.join( ',' );

export default function useSettings() {
	const [ settings, setSettings ] = useState( null );
	const [ loading, setLoading ] = useState( true );
	const [ saving, setSaving ] = useState( false );
	const [ notice, setNotice ] = useState( null );

	useEffect( () => {
		apiFetch( { path: settingsPath } )
			.then( setSettings )
			.catch( () => setNotice( {
				status: 'error',
				text: __( 'Could not load settings.', 'celestial-cookie-consent' ),
			} ) )
			.finally( () => setLoading( false ) );
	}, [] );

	function setSetting( key, value ) {
		setSettings( ( current ) => ( { ...current, [ key ]: value } ) );
	}

	async function saveSettings() {
		setSaving( true );
		setNotice( null );
		try {
			const savedSettings = await apiFetch( {
				path: settingsPath,
				method: 'POST',
				data: settings,
			} );
			setSettings( savedSettings );
			setNotice( { status: 'success', text: __( 'Settings saved.', 'celestial-cookie-consent' ) } );
		} catch {
			setNotice( { status: 'error', text: __( 'Could not save settings.', 'celestial-cookie-consent' ) } );
		} finally {
			setSaving( false );
		}
	}

	return { settings, setSetting, loading, saving, notice, setNotice, saveSettings };
}
