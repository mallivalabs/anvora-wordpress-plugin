( function (
	blocks,
	blockEditor,
	components,
	element,
	i18n,
	ServerSideRender
) {
	'use strict';
	const el = element.createElement;
	const definitions = [
		[
			'enquiry',
			i18n.__( 'Anvora Enquiry', 'anvora' ),
			i18n.__( 'Add a secure enquiry entry point.', 'anvora' ),
		],
		[
			'booking',
			i18n.__( 'Anvora Booking', 'anvora' ),
			i18n.__( 'Add an Anvora booking entry point.', 'anvora' ),
		],
		[
			'join-request',
			i18n.__( 'Anvora Request to Join', 'anvora' ),
			i18n.__( 'Add a session join-request entry point.', 'anvora' ),
		],
		[
			'services',
			i18n.__( 'Anvora Services', 'anvora' ),
			i18n.__( 'Link to published Anvora services.', 'anvora' ),
		],
		[
			'continue',
			i18n.__( 'Continue in Anvora', 'anvora' ),
			i18n.__( 'Add an Anvora dashboard launcher.', 'anvora' ),
		],
		[
			'privacy-badge',
			i18n.__( 'Protected by Anvora Badge', 'anvora' ),
			i18n.__(
				'Explain that sensitive work continues inside Anvora.',
				'anvora'
			),
		],
	];

	definitions.forEach( function ( definition ) {
		const slug = definition[ 0 ];
		blocks.registerBlockType( 'anvora/' + slug, {
			title: definition[ 1 ],
			description: definition[ 2 ],
			icon: 'privacy',
			category: 'widgets',
			edit( props ) {
				const controls = [];
				if ( 'privacy-badge' !== slug ) {
					controls.push(
						el( components.TextControl, {
							label: i18n.__( 'Label', 'anvora' ),
							value: props.attributes.label || '',
							onChange( value ) {
								props.setAttributes( { label: value } );
							},
						} ),
						el( components.SelectControl, {
							label: i18n.__( 'Style variant', 'anvora' ),
							value: props.attributes.variant || 'primary',
							options: [
								{
									label: i18n.__( 'Primary', 'anvora' ),
									value: 'primary',
								},
								{
									label: i18n.__( 'Secondary', 'anvora' ),
									value: 'secondary',
								},
								{
									label: i18n.__( 'Outline', 'anvora' ),
									value: 'outline',
								},
							],
							onChange( value ) {
								props.setAttributes( { variant: value } );
							},
						} ),
						el( components.ToggleControl, {
							label: i18n.__( 'Open in a new tab', 'anvora' ),
							checked: !! props.attributes.newTab,
							onChange( value ) {
								props.setAttributes( { newTab: value } );
							},
						} ),
						el( components.ToggleControl, {
							label: i18n.__( 'Show privacy badge', 'anvora' ),
							checked: !! props.attributes.showBadge,
							onChange( value ) {
								props.setAttributes( { showBadge: value } );
							},
						} )
					);
				}
				return el(
					element.Fragment,
					{},
					controls.length
						? el(
								blockEditor.InspectorControls,
								{},
								el(
									components.PanelBody,
									{
										title: i18n.__(
											'Anvora entry point',
											'anvora'
										),
									},
									controls
								)
						  )
						: null,
					el( ServerSideRender, {
						block: 'anvora/' + slug,
						attributes: props.attributes,
					} )
				);
			},
			save() {
				return null;
			},
		} );
	} );
} )(
	window.wp.blocks,
	window.wp.blockEditor,
	window.wp.components,
	window.wp.element,
	window.wp.i18n,
	window.wp.serverSideRender
);
