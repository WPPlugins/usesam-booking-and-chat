/* UseSam booking block (editor). No build step: uses the WordPress globals. GPL-2.0-or-later. */
( function ( wp ) {
	var el = wp.element.createElement;
	var __ = wp.i18n.__;
	var InspectorControls = wp.blockEditor.InspectorControls;
	var useBlockProps = wp.blockEditor.useBlockProps;
	var PanelBody = wp.components.PanelBody;
	var ToggleControl = wp.components.ToggleControl;
	var RangeControl = wp.components.RangeControl;
	var ServerSideRender = wp.serverSideRender;

	wp.blocks.registerBlockType( 'usesam/booking', {
		apiVersion: 3,
		title: __( 'UseSam booking', 'usesam-booking-and-chat' ),
		description: __( 'Your UseSam booking page, or a button that opens it.', 'usesam-booking-and-chat' ),
		icon: 'calendar-alt',
		category: 'widgets',
		attributes: {
			button: { type: 'boolean', default: false },
			height: { type: 'number', default: 760 },
		},
		edit: function ( props ) {
			var a = props.attributes;
			return el(
				'div',
				useBlockProps(),
				el(
					InspectorControls,
					null,
					el(
						PanelBody,
						{ title: __( 'Booking', 'usesam-booking-and-chat' ) },
						el( ToggleControl, {
							label: __( 'Show as a button', 'usesam-booking-and-chat' ),
							checked: a.button,
							onChange: function ( v ) { props.setAttributes( { button: v } ); },
						} ),
						! a.button && el( RangeControl, {
							label: __( 'Height (px)', 'usesam-booking-and-chat' ),
							value: a.height,
							min: 400,
							max: 2000,
							step: 20,
							onChange: function ( v ) { props.setAttributes( { height: v } ); },
						} )
					)
				),
				el( ServerSideRender, { block: 'usesam/booking', attributes: a } )
			);
		},
		save: function () { return null; },
	} );
} )( window.wp );
