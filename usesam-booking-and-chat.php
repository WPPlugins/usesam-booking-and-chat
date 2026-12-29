<?php
/**
 * Plugin Name:       UseSam Booking and Chat
 * Plugin URI:        https://usesam.com/
 * Description:       Add your free UseSam booking page to any post or page, a "Book now" button across your site, and UseSam's website chat.
 * Version:           0.1.1
 * Requires at least: 6.4
 * Requires PHP:      7.4
 * Author:            UseSam
 * Author URI:        https://usesam.com
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       usesam-booking-and-chat
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'USESAMBC_VERSION', '0.1.1' );
define( 'USESAMBC_OPTION', 'usesambc_settings' );
define( 'USESAMBC_ORIGIN', 'https://usesam.com' );

/** Saved settings merged over defaults. */
function usesambc_settings() {
	$defaults = array(
		'handle'       => '',
		'float_button' => 0,
		'button_label' => __( 'Book now', 'usesam-booking-and-chat' ),
		'button_color' => '#c2410c',
		'chat_key'     => '',
	);
	$saved = get_option( USESAMBC_OPTION, array() );
	return wp_parse_args( is_array( $saved ) ? $saved : array(), $defaults );
}

/** The public booking page URL for a handle, or '' if none is set. */
function usesambc_booking_url( $handle ) {
	$handle = sanitize_title( $handle );
	return $handle ? USESAMBC_ORIGIN . '/book/' . rawurlencode( $handle ) : '';
}

/* ---------- Settings ---------- */

add_action( 'admin_menu', function () {
	add_options_page(
		__( 'UseSam', 'usesam-booking-and-chat' ),
		__( 'UseSam', 'usesam-booking-and-chat' ),
		'manage_options',
		'usesam-booking-and-chat',
		'usesambc_render_settings'
	);
} );

add_action( 'admin_init', function () {
	register_setting(
		'usesambc',
		USESAMBC_OPTION,
		array(
			'type'              => 'array',
			'sanitize_callback' => 'usesambc_sanitize',
			'default'           => array(),
		)
	);
} );

/**
 * Reads a connect code from UseSam (Settings → WordPress): sam1.{handle}.{chatKey}, chat key optional.
 * Same format as apps/shell/src/wordpressCode.ts. Returns null if it isn't one.
 */
function usesambc_parse_connect_code( $code ) {
	if ( ! preg_match( '/^sam1\.([a-z0-9-]+)\.([A-Za-z0-9_-]*)$/', trim( (string) $code ), $m ) ) {
		return null;
	}
	return array(
		'handle'   => $m[1],
		'chat_key' => $m[2],
	);
}

function usesambc_sanitize( $input ) {
	$input = is_array( $input ) ? $input : array();
	if ( ! empty( $input['connect_code'] ) ) {
		$parsed = usesambc_parse_connect_code( $input['connect_code'] );
		if ( $parsed ) {
			$input = array_merge( $input, $parsed );
		} else {
			add_settings_error( USESAMBC_OPTION, 'usesambc-code', __( 'That connect code doesn\'t look right. Copy it again from Settings → WordPress in UseSam.', 'usesam-booking-and-chat' ) );
		}
	}
	$color = isset( $input['button_color'] ) ? sanitize_hex_color( $input['button_color'] ) : '';
	return array(
		'handle'       => isset( $input['handle'] ) ? sanitize_title( $input['handle'] ) : '',
		'float_button' => empty( $input['float_button'] ) ? 0 : 1,
		'button_label' => isset( $input['button_label'] ) ? sanitize_text_field( $input['button_label'] ) : '',
		'button_color' => $color ? $color : '#c2410c',
		// Chat keys are opaque tokens: keep letters, digits, - and _ only.
		'chat_key'     => isset( $input['chat_key'] ) ? preg_replace( '/[^A-Za-z0-9_-]/', '', (string) $input['chat_key'] ) : '',
	);
}

function usesambc_render_settings() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$s = usesambc_settings();
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'UseSam', 'usesam-booking-and-chat' ); ?></h1>
		<p>
			<?php esc_html_e( 'This plugin connects your site to UseSam, an online service at usesam.com. Bookings and chats are handled by UseSam, under its terms and privacy policy.', 'usesam-booking-and-chat' ); ?>
			<a href="https://usesam.com/terms/" target="_blank" rel="noopener"><?php esc_html_e( 'Terms', 'usesam-booking-and-chat' ); ?></a> ·
			<a href="https://usesam.com/privacy/" target="_blank" rel="noopener"><?php esc_html_e( 'Privacy', 'usesam-booking-and-chat' ); ?></a>
		</p>
		<form method="post" action="options.php">
			<?php settings_fields( 'usesambc' ); ?>
			<h2><?php esc_html_e( 'Connect', 'usesam-booking-and-chat' ); ?></h2>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><label for="usesambc-code"><?php esc_html_e( 'Connect code', 'usesam-booking-and-chat' ); ?></label></th>
					<td>
						<input id="usesambc-code" name="<?php echo esc_attr( USESAMBC_OPTION ); ?>[connect_code]" type="text" class="regular-text code" value="" placeholder="sam1.…" autocomplete="off" />
						<p class="description"><?php esc_html_e( 'Copy it from Settings → WordPress in UseSam and save: it fills in your booking page and chat below.', 'usesam-booking-and-chat' ); ?></p>
					</td>
				</tr>
			</table>
			<h2><?php esc_html_e( 'Online booking', 'usesam-booking-and-chat' ); ?></h2>
			<p><?php esc_html_e( 'Included on every UseSam plan, including Free.', 'usesam-booking-and-chat' ); ?></p>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><label for="usesambc-handle"><?php esc_html_e( 'Booking page handle', 'usesam-booking-and-chat' ); ?></label></th>
					<td>
						<code><?php echo esc_html( USESAMBC_ORIGIN . '/book/' ); ?></code>
						<input id="usesambc-handle" name="<?php echo esc_attr( USESAMBC_OPTION ); ?>[handle]" type="text" class="regular-text" value="<?php echo esc_attr( $s['handle'] ); ?>" autocomplete="off" />
						<p class="description">
							<?php esc_html_e( 'Filled in by the connect code, or the last part of your booking link.', 'usesam-booking-and-chat' ); ?>
							<a href="https://usesam.com/?utm_source=wordpress&amp;utm_medium=plugin" target="_blank" rel="noopener"><?php esc_html_e( 'No UseSam account yet? Start free.', 'usesam-booking-and-chat' ); ?></a>
						</p>
					</td>
				</tr>
				<tr>
					<th scope="row"><?php esc_html_e( 'Book now button', 'usesam-booking-and-chat' ); ?></th>
					<td>
						<label><input name="<?php echo esc_attr( USESAMBC_OPTION ); ?>[float_button]" type="checkbox" value="1" <?php checked( 1, (int) $s['float_button'] ); ?> /> <?php esc_html_e( 'Show a floating button on every page', 'usesam-booking-and-chat' ); ?></label>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="usesambc-label"><?php esc_html_e( 'Button text', 'usesam-booking-and-chat' ); ?></label></th>
					<td><input id="usesambc-label" name="<?php echo esc_attr( USESAMBC_OPTION ); ?>[button_label]" type="text" class="regular-text" value="<?php echo esc_attr( $s['button_label'] ); ?>" /></td>
				</tr>
				<tr>
					<th scope="row"><label for="usesambc-color"><?php esc_html_e( 'Button colour', 'usesam-booking-and-chat' ); ?></label></th>
					<td><input id="usesambc-color" name="<?php echo esc_attr( USESAMBC_OPTION ); ?>[button_color]" type="color" value="<?php echo esc_attr( $s['button_color'] ); ?>" /></td>
				</tr>
			</table>
			<p><?php esc_html_e( 'Put the booking page on any post or page with the "UseSam booking" block or the [usesam_booking] shortcode. Use [usesam_booking button="1"] for a button instead.', 'usesam-booking-and-chat' ); ?></p>

			<h2><?php esc_html_e( 'Website chat', 'usesam-booking-and-chat' ); ?></h2>
			<p><?php esc_html_e( 'Website chat is a UseSam service included with the Starter plan and above. It does not appear on your site on the Free plan.', 'usesam-booking-and-chat' ); ?></p>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><label for="usesambc-chat"><?php esc_html_e( 'Chat key', 'usesam-booking-and-chat' ); ?></label></th>
					<td>
						<input id="usesambc-chat" name="<?php echo esc_attr( USESAMBC_OPTION ); ?>[chat_key]" type="text" class="regular-text" value="<?php echo esc_attr( $s['chat_key'] ); ?>" autocomplete="off" />
						<p class="description"><?php esc_html_e( 'Filled in by the connect code. Leave empty for no chat.', 'usesam-booking-and-chat' ); ?></p>
					</td>
				</tr>
			</table>
			<?php submit_button(); ?>
		</form>
	</div>
	<?php
}

add_filter( 'plugin_action_links_' . plugin_basename( __FILE__ ), function ( $links ) {
	array_unshift( $links, '<a href="' . esc_url( admin_url( 'options-general.php?page=usesam-booking-and-chat' ) ) . '">' . esc_html__( 'Settings', 'usesam-booking-and-chat' ) . '</a>' );
	return $links;
} );

/* ---------- Booking: shortcode and block ---------- */

/**
 * Booking page markup. $atts: handle (defaults to the saved one), button (1 = a link button
 * instead of the inline page), height (inline only, px).
 */
function usesambc_booking_markup( $atts ) {
	$s    = usesambc_settings();
	$atts = shortcode_atts(
		array(
			'handle' => $s['handle'],
			'button' => '0',
			'height' => '760',
		),
		$atts,
		'usesam_booking'
	);
	$url = usesambc_booking_url( $atts['handle'] );
	if ( ! $url ) {
		return current_user_can( 'manage_options' )
			? '<p>' . esc_html__( 'UseSam booking: add your booking page handle in Settings → UseSam.', 'usesam-booking-and-chat' ) . '</p>'
			: '';
	}
	if ( '1' === (string) $atts['button'] ) {
		wp_enqueue_style( 'usesambc' );
		return sprintf(
			'<a class="usesambc-button" href="%1$s" target="_blank" rel="noopener" style="background:%2$s">%3$s</a>',
			esc_url( $url ),
			esc_attr( $s['button_color'] ),
			esc_html( $s['button_label'] )
		);
	}
	$height = max( 400, min( 2000, absint( $atts['height'] ) ) );
	return sprintf(
		'<iframe class="usesambc-frame" src="%1$s" title="%2$s" loading="lazy" style="width:100%%;height:%3$dpx;border:0"></iframe>',
		esc_url( $url ),
		esc_attr__( 'Book an appointment', 'usesam-booking-and-chat' ),
		$height
	);
}

add_shortcode( 'usesam_booking', 'usesambc_booking_markup' );

add_action( 'init', function () {
	wp_register_style( 'usesambc', plugins_url( 'assets/usesam.css', __FILE__ ), array(), USESAMBC_VERSION );
	wp_register_script(
		'usesambc-block',
		plugins_url( 'assets/block.js', __FILE__ ),
		array( 'wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-i18n', 'wp-server-side-render' ),
		USESAMBC_VERSION,
		true
	);
	register_block_type(
		'usesam/booking',
		array(
			'api_version'     => 3,
			'editor_script'   => 'usesambc-block',
			'render_callback' => function ( $attributes ) {
				return usesambc_booking_markup(
					array(
						'button' => ! empty( $attributes['button'] ) ? '1' : '0',
						'height' => isset( $attributes['height'] ) ? (string) $attributes['height'] : '760',
					)
				);
			},
			'attributes'      => array(
				'button' => array( 'type' => 'boolean', 'default' => false ),
				'height' => array( 'type' => 'number', 'default' => 760 ),
			),
		)
	);
} );

/* ---------- Front end: floating button and chat ---------- */

add_action( 'wp_footer', function () {
	$s   = usesambc_settings();
	$url = usesambc_booking_url( $s['handle'] );
	if ( $s['float_button'] && $url ) {
		wp_enqueue_style( 'usesambc' );
		printf(
			'<a class="usesambc-button usesambc-float" href="%1$s" target="_blank" rel="noopener" style="background:%2$s">%3$s</a>',
			esc_url( $url ),
			esc_attr( $s['button_color'] ),
			esc_html( $s['button_label'] )
		);
	}
} );

/*
 * UseSam's own chat script, loaded from the UseSam service (Guideline 6). UseSam decides what it shows:
 * the chat on plans that include it, nothing otherwise. The plugin makes no plan checks.
 */
add_action( 'wp_enqueue_scripts', function () {
	$s = usesambc_settings();
	if ( '' === $s['chat_key'] ) {
		return;
	}
	wp_enqueue_script( 'usesambc-chat', USESAMBC_ORIGIN . '/chat.js', array(), USESAMBC_VERSION, array( 'in_footer' => true, 'strategy' => 'async' ) );
} );

add_filter( 'script_loader_tag', function ( $tag, $handle ) {
	if ( 'usesambc-chat' !== $handle ) {
		return $tag;
	}
	$key = usesambc_settings()['chat_key'];
	return str_replace( ' src=', ' data-sam="' . esc_attr( $key ) . '" src=', $tag );
}, 10, 2 );
