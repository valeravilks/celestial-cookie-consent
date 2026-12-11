import { Button, Notice, Panel, PanelBody, SelectControl, Spinner, TextControl } from '@wordpress/components';
import { useSelect } from '@wordpress/data';
import { __ } from '@wordpress/i18n';

export default function BannerSettingsForm( { settings, loading, saving, notice, showForm, onChange, onDismissNotice, onSubmit } ) {
	const pages = useSelect( ( select ) => select( 'core' ).getEntityRecords( 'postType', 'page', { per_page: -1, status: 'publish', _fields: 'id,title' } ), [] );
	const pageOptions = [
		{ label: __( 'Select a page', 'celestial-cookie-consent' ), value: '0' },
		...( pages || [] ).map( ( page ) => ( { label: page.title.rendered || __( '(No title)', 'celestial-cookie-consent' ), value: String( page.id ) } ) ),
	];

	return (
		<>
			{ notice && <Notice status={ notice.status } onRemove={ onDismissNotice }>{ notice.text }</Notice> }
			{ loading && <Spinner /> }
			{ showForm && (
				<form onSubmit={ onSubmit }>
					<Panel>
						<PanelBody title={ __( 'Cookie banner', 'celestial-cookie-consent' ) }>
							<TextControl label={ __( 'Text', 'celestial-cookie-consent' ) } value={ settings.celestial_cookie_consent_message } onChange={ ( value ) => onChange( 'celestial_cookie_consent_message', value ) } disabled={ saving } />
							<TextControl label={ __( 'Link text', 'celestial-cookie-consent' ) } value={ settings.celestial_cookie_consent_link_text } onChange={ ( value ) => onChange( 'celestial_cookie_consent_link_text', value ) } disabled={ saving } />
							<SelectControl label={ __( 'Link page', 'celestial-cookie-consent' ) } value={ String( settings.celestial_cookie_consent_policy_page_id || 0 ) } options={ pageOptions } onChange={ ( value ) => onChange( 'celestial_cookie_consent_policy_page_id', Number( value ) ) } disabled={ saving } />
							{ ! settings.celestial_cookie_consent_policy_page_id && <Notice status="warning" isDismissible={ false }>{ __( 'Select the privacy policy page.', 'celestial-cookie-consent' ) }</Notice> }
							<TextControl label={ __( 'Button text', 'celestial-cookie-consent' ) } value={ settings.celestial_cookie_consent_accept_text } onChange={ ( value ) => onChange( 'celestial_cookie_consent_accept_text', value ) } disabled={ saving } />
							<Button variant="primary" type="submit" isBusy={ saving } disabled={ saving }>{ __( 'Save settings', 'celestial-cookie-consent' ) }</Button>
						</PanelBody>
					</Panel>
				</form>
			) }
		</>
	);
}
