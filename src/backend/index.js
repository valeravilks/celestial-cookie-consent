import domReady from '@wordpress/dom-ready';
import { createRoot } from '@wordpress/element';

import BannerSettingsForm from './components/BannerSettingsForm';
import useSettings from './hooks/useSettings';

function BannerSettings() {
	const { settings, setSetting, loading, saving, notice, setNotice, saveSettings } = useSettings();

	function handleSubmit( event ) {
		event.preventDefault();
		if ( ! saving ) {
			saveSettings();
		}
	}

	return (
		<BannerSettingsForm
			settings={ settings }
			loading={ loading }
			saving={ saving }
			notice={ notice }
			showForm={ settings !== null }
			onChange={ setSetting }
			onDismissNotice={ () => setNotice( null ) }
			onSubmit={ handleSubmit }
		/>
	);
}

domReady( () => {
	const container = document.getElementById( 'celestial-cookie-consent-settings' );
	createRoot( container ).render( <BannerSettings /> );
} );
