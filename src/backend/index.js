import domReady from '@wordpress/dom-ready';
import { createRoot } from '@wordpress/element';

import BannerSettingsForm from './components/BannerSettingsForm';
import useSettings from './hooks/useSettings';

function BannerSettings() {
	const { message, setMessage, loading, saving, notice, setNotice, saveSettings } = useSettings();

	function handleSubmit( event ) {
		event.preventDefault();
		if ( ! saving ) {
			saveSettings();
		}
	}

	return (
		<BannerSettingsForm
			message={ message }
			loading={ loading }
			saving={ saving }
			notice={ notice }
			showForm={ typeof message === 'string' }
			onMessageChange={ setMessage }
			onDismissNotice={ () => setNotice( null ) }
			onSubmit={ handleSubmit }
		/>
	);
}

domReady( () => {
	const container = document.getElementById( 'celestial-cookie-consent-settings' );
	createRoot( container ).render( <BannerSettings /> );
} );
