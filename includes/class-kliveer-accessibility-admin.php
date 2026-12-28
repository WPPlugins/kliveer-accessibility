<?php
/**
 * Settings → Kliveer Accessibility: connection to Kliveer and status.
 *
 * @package Kliveer_Accessibility
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Kliveer_Accessibility_Admin {

	const PAGE = 'kliveer-accessibility';

	/**
	 * Hooks.
	 */
	public static function init() {
		add_action( 'admin_menu', array( __CLASS__, 'menu' ) );
		add_action( 'admin_init', array( __CLASS__, 'register' ) );
		add_action( 'admin_init', array( __CLASS__, 'privacy_policy' ) );
		add_filter( 'plugin_action_links_' . plugin_basename( KLIVEER_ACCESSIBILITY_FILE ), array( __CLASS__, 'action_links' ) );
		add_action( 'update_option_' . Kliveer_Accessibility_Settings::OPTION, array( __CLASS__, 'flush_page_cache' ) );
		add_action( 'add_option_' . Kliveer_Accessibility_Settings::OPTION, array( __CLASS__, 'flush_page_cache' ) );
	}

	/**
	 * Menu entry under Settings.
	 */
	public static function menu() {
		add_options_page( __( 'Kliveer Accessibility', 'kliveer-accessibility' ), __( 'Kliveer Accessibility', 'kliveer-accessibility' ), 'manage_options', self::PAGE, array( __CLASS__, 'page' ) );
	}

	/**
	 * "Settings" link in the plugin list.
	 *
	 * @param array<int|string, string> $links Plugin action links.
	 * @return array<int|string, string>
	 */
	public static function action_links( $links ) {
		array_unshift( $links, '<a href="' . esc_url( admin_url( 'options-general.php?page=' . self::PAGE ) ) . '">' . esc_html__( 'Settings', 'kliveer-accessibility' ) . '</a>' );

		return $links;
	}

	/**
	 * Setting, section and fields.
	 */
	public static function register() {
		register_setting(
			self::PAGE,
			Kliveer_Accessibility_Settings::OPTION,
			array(
				'type'              => 'object',
				'sanitize_callback' => array( __CLASS__, 'sanitize' ),
				'default'           => Kliveer_Accessibility_Settings::defaults(),
			)
		);

		add_settings_section( 'kliveer_accessibility_main', '', array( __CLASS__, 'section' ), self::PAGE );
		add_settings_field(
			'enabled',
			__( 'Accessibility button', 'kliveer-accessibility' ),
			array( __CLASS__, 'field_enabled' ),
			self::PAGE,
			'kliveer_accessibility_main'
		);
		add_settings_field(
			'code',
			__( 'Kliveer code', 'kliveer-accessibility' ),
			array( __CLASS__, 'field_code' ),
			self::PAGE,
			'kliveer_accessibility_main',
			array( 'label_for' => 'kliveer-accessibility-code' )
		);
	}

	/**
	 * Keeps only valid values; a wrong code keeps the previous one and says so.
	 *
	 * @param mixed $input Submitted values.
	 * @return array<string, mixed>
	 */
	public static function sanitize( $input ) {
		$before = Kliveer_Accessibility_Settings::all();
		$input  = is_array( $input ) ? $input : array();

		$pasted = isset( $input['code'] ) && is_string( $input['code'] ) ? substr( trim( wp_unslash( $input['code'] ) ), 0, 2000 ) : '';
		$parsed = Kliveer_Accessibility_Code::parse( $pasted );
		if ( '' !== $pasted && null === $parsed ) {
			add_settings_error( Kliveer_Accessibility_Settings::OPTION, 'code', __( 'No valid Kliveer code found. Paste the line copied from Kliveer → Accessibility → External sites (it contains data-kvacc-token="a…"). The previous code has been kept.', 'kliveer-accessibility' ) );
			$parsed = Kliveer_Accessibility_Code::parse( (string) $before['code'] );
		}
		// Only the site code is saved, never the pasted HTML.
		$code = null === $parsed ? '' : $parsed['token'];

		return array(
			'enabled' => ! empty( $input['enabled'] ),
			'code'    => $code,
		);
	}

	/**
	 * After saving, cached pages must be rebuilt, otherwise the change shows up only later.
	 */
	public static function flush_page_cache() {
		if ( function_exists( 'w3tc_flush_all' ) ) {
			w3tc_flush_all();
		}
		if ( function_exists( 'wp_cache_clear_cache' ) ) {
			wp_cache_clear_cache();
		}
		if ( function_exists( 'rocket_clean_domain' ) ) {
			rocket_clean_domain();
		}
		do_action( 'litespeed_purge_all' ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- Purge hook of the LiteSpeed Cache plugin.

		/**
		 * Fires after the Kliveer Accessibility settings change, e.g. to purge another page cache.
		 */
		do_action( 'kliveer_accessibility_settings_updated' );
	}

	/**
	 * Suggested text for the privacy policy (Settings → Privacy).
	 */
	public static function privacy_policy() {
		if ( ! function_exists( 'wp_add_privacy_policy_content' ) ) {
			return;
		}

		$content = '<p>' . esc_html__( 'The accessibility button is provided by Kliveer. The settings you choose in its panel (text size, contrast and so on) are saved only in your browser (local storage) so that they apply on the next pages; they are not sent to anyone. The button loads its settings from Kliveer\'s servers and, to describe images that have no description, may send their addresses to Kliveer.', 'kliveer-accessibility' ) . '</p>';

		wp_add_privacy_policy_content( __( 'Kliveer Accessibility', 'kliveer-accessibility' ), wp_kses_post( $content ) );
	}

	/* ------------------------------------------------------------------ Page */

	/**
	 * The administrator reads WordPress in Italian (the Kliveer guides are in Italian only).
	 *
	 * @return bool
	 */
	private static function italian() {
		return 0 === strpos( get_user_locale(), 'it' );
	}

	/**
	 * Settings page.
	 */
	public static function page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		?>
		<div class="wrap">
			<h1><?php esc_html_e( 'Kliveer Accessibility', 'kliveer-accessibility' ); ?></h1>
			<p style="max-width:780px">
				<?php esc_html_e( 'Connect this site to your Kliveer account. The button needs a Kliveer subscription: in Kliveer, add this site\'s domain to Accessibility → External sites, copy the line it gives you and paste it here.', 'kliveer-accessibility' ); ?>
				<a href="<?php echo esc_url( 'https://kliveer.cloud/' . ( self::italian() ? '' : 'en/' ) ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Open Kliveer', 'kliveer-accessibility' ); ?></a>
			</p>
			<?php settings_errors( Kliveer_Accessibility_Settings::OPTION ); ?>
			<form method="post" action="options.php">
				<?php
				settings_fields( self::PAGE );
				do_settings_sections( self::PAGE );
				submit_button();
				?>
			</form>
		</div>
		<?php
	}

	/**
	 * Description and status.
	 */
	public static function section() {
		echo '<p style="max-width:780px">' . esc_html__( 'A button that lets visitors adapt the page: ready-made profiles, text size and spacing, contrast, readable font, reading aloud, highlighted links, animations stopped, page map. Colours, position, image descriptions and the accessibility statement are managed in Kliveer. The panel speaks the language of the page.', 'kliveer-accessibility' ) . '</p>';
		echo '<p style="max-width:780px"><em>' . esc_html__( 'The button helps visitors but does not make the site compliant with accessibility laws by itself.', 'kliveer-accessibility' ) . '</em>';
		if ( self::italian() ) {
			echo ' <a href="' . esc_url( 'https://kliveer.cloud/manuale/accessibilita-negozio-e-siti-esterni' ) . '" target="_blank" rel="noopener">' . esc_html__( 'Guide', 'kliveer-accessibility' ) . '</a>';
		}
		echo '</p>';

		$code    = Kliveer_Accessibility_Settings::code();
		$enabled = (bool) Kliveer_Accessibility_Settings::get( 'enabled' );
		if ( $enabled && $code ) {
			$color = '#008a20';
			$text  = __( 'Active: the button is on every page of the site.', 'kliveer-accessibility' );
		} elseif ( $code ) {
			$color = '#996800';
			$text  = __( 'Off: the code is ready, tick the box below and save.', 'kliveer-accessibility' );
		} elseif ( $enabled ) {
			$color = '#d63638';
			$text  = __( 'Code missing: without the Kliveer line nothing is loaded.', 'kliveer-accessibility' );
		} else {
			$color = '#50575e';
			$text  = __( 'Not connected: paste the Kliveer line below.', 'kliveer-accessibility' );
		}
		echo '<p><strong style="color:' . esc_attr( $color ) . '">' . esc_html( $text ) . '</strong>';
		if ( $code ) {
			echo '<br>' . esc_html__( 'Kliveer server:', 'kliveer-accessibility' ) . ' <code>' . esc_html( $code['server'] ) . '</code> &nbsp; ';
			echo esc_html__( 'Site code:', 'kliveer-accessibility' ) . ' <code>' . esc_html( $code['token'] ) . '</code>';
		}
		echo '</p>';
		echo '<p class="description">' . esc_html__( 'If the domain registered in Kliveer does not match this site, or the subscription has ended, the button simply does not show up.', 'kliveer-accessibility' ) . '</p>';
	}

	/* ------------------------------------------------------------------ Fields */

	/**
	 * On/off field.
	 */
	public static function field_enabled() {
		printf(
			'<label><input type="checkbox" name="%1$s[enabled]" value="1" %2$s> %3$s</label>',
			esc_attr( Kliveer_Accessibility_Settings::OPTION ),
			checked( (bool) Kliveer_Accessibility_Settings::get( 'enabled' ), true, false ),
			esc_html__( 'Show the accessibility button on every page', 'kliveer-accessibility' )
		);
		echo '<p class="description">' . esc_html__( 'No cookie consent is needed: the visitor\'s choices stay in their browser.', 'kliveer-accessibility' ) . '</p>';
	}

	/**
	 * Kliveer code field.
	 */
	public static function field_code() {
		printf(
			'<textarea id="kliveer-accessibility-code" name="%1$s[code]" rows="3" class="large-text code" placeholder="%2$s">%3$s</textarea>',
			esc_attr( Kliveer_Accessibility_Settings::OPTION ),
			esc_attr( 'data-kvacc-token="a12.…"' ),
			esc_textarea( (string) Kliveer_Accessibility_Settings::get( 'code' ) )
		);
		echo '<p class="description">' . esc_html__( 'In Kliveer: Accessibility → External sites → add your domain and copy the line. The site code alone (a12.…) works too. The site uses only the code and the Kliveer address: the rest of the line is not printed in the pages.', 'kliveer-accessibility' ) . '</p>';
	}
}
