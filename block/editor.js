( function ( blocks, element, blockEditor, components, i18n ) {
	var el = element.createElement;
	var __ = i18n.__;
	blocks.registerBlockType( 'evolurise-ai-disclosure/notice', {
		edit: function ( props ) {
			var blockProps = blockEditor.useBlockProps( { className: 'evolurise-ai-disclosure evolurise-ai-disclosure--inline' } );
			return el(
				'div',
				blockProps,
				el( 'span', { className: 'evolurise-ai-disclosure__icon', 'aria-hidden': 'true' }, 'AI' ),
				el( blockEditor.RichText, {
					tagName: 'span',
					className: 'evolurise-ai-disclosure__text',
					value: props.attributes.text,
					allowedFormats: [],
					placeholder: __( 'Leave empty to use the site-wide notice text', 'evolurise-ai-disclosure' ),
					onChange: function ( v ) { props.setAttributes( { text: v } ); }
				} )
			);
		},
		save: function () { return null; }
	} );
} )( window.wp.blocks, window.wp.element, window.wp.blockEditor, window.wp.components, window.wp.i18n );
