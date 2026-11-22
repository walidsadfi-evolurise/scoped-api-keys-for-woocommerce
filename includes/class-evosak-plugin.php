<?php
/**
 * Bootstrap.
 *
 * @package ScopedApiKeys
 */

defined( 'ABSPATH' ) || exit;

/**
 * Wires everything once WooCommerce is loaded.
 */
class EVOSAK_Plugin {

	const CRON_PURGE = 'evosak_purge_usage';

	/**
	 * Singleton.
	 *
	 * @var EVOSAK_Plugin|null
	 */
	private static $instance = null;

	/**
	 * Instance.
	 *
	 * @return EVOSAK_Plugin
	 */
	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Constructor.
	 */
	private function __construct() {
		if ( ! class_exists( 'WooCommerce' ) || ! function_exists( 'wc_api_hash' ) ) {
			add_action( 'admin_notices', array( $this, 'missing_woocommerce_notice' ) );
			return;
		}

		if ( get_option( 'evosak_db_version' ) !== EVOSAK_VERSION ) {
			EVOSAK_Store::install();
		}

		EVOSAK_Enforcer::init();

		add_action( self::CRON_PURGE, array( $this, 'purge' ) );
		if ( ! wp_next_scheduled( self::CRON_PURGE ) ) {
			wp_schedule_event( time() + HOUR_IN_SECONDS, 'daily', self::CRON_PURGE );
		}

		// Clean up when WooCommerce deletes a key.
		add_action( 'woocommerce_api_key_deleted', array( 'EVOSAK_Store', 'delete_policy' ) );

		if ( is_admin() ) {
			require_once EVOSAK_DIR . 'admin/class-evosak-admin.php';
			EVOSAK_Admin::init();
		}

		if ( defined( 'WP_CLI' ) && WP_CLI ) {
			require_once EVOSAK_DIR . 'includes/class-evosak-cli.php';
			WP_CLI::add_command( 'wc scoped-keys', 'EVOSAK_CLI' );
		}
	}

	/**
	 * Notice.
	 */
	public function missing_woocommerce_notice() {
		echo '<div class="notice notice-error"><p>' . esc_html__( 'Evolurise Scoped API Keys for WooCommerce needs WooCommerce 8.0 or newer to be active.', 'evolurise-scoped-api-keys-for-woocommerce' ) . '</p></div>';
	}

	/**
	 * Daily purge.
	 */
	public function purge() {
		EVOSAK_Store::purge( (int) EVOSAK_Settings::get( 'retention_days' ) );
	}

	/**
	 * Activation.
	 */
	public static function activate() {
		EVOSAK_Store::install();
	}

	/**
	 * Deactivation.
	 */
	public static function deactivate() {
		$ts = wp_next_scheduled( self::CRON_PURGE );
		if ( $ts ) {
			wp_unschedule_event( $ts, self::CRON_PURGE );
		}
	}
}
