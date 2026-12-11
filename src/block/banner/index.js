import { useBlockProps } from '@wordpress/block-editor';
import { registerBlockType } from '@wordpress/blocks';
import { Button } from '@wordpress/components';
import { __ } from '@wordpress/i18n';

import metadata from './block.json';
import './style.css';

function Edit() {
	const blockProps = useBlockProps( { className: 'ccc-editor-preview' } );

	return (
		<div { ...blockProps }>
			<p>{ __( 'The live banner uses the text configured in Cookie Consent settings.', 'celestial-cookie-consent' ) }</p>
			<Button variant="primary" tabIndex={ -1 }>{ __( 'Accept', 'celestial-cookie-consent' ) }</Button>
		</div>
	);
}

registerBlockType( metadata.name, {
	edit: Edit,
	save: () => null,
} );
