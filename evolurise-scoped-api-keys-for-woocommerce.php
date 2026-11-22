<?php
/**
 * Plugin Name:       Evolurise Scoped API Keys for WooCommerce
 * Plugin URI:        https://github.com/walidsadfi-evolurise/scoped-api-keys-for-woocommerce
 * Description:       Give each WooCommerce REST API key a scope (orders, products, customers… read or write), an IP allowlist, an expiry date, a rate limit and a usage log. Made for integrations, agencies and AI agents that should not hold the keys to the whole store.
 * Version:           1.0.0
 * Requires at least: 6.4
 * Requires PHP:      7.4
 * Requires Plugins:  woocommerce
 * Author:            Evolurise
 * Author URI:        https://evolurise.com
 * License:           GPLv2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       evolurise-scoped-api-keys-for-woocommerce
 * WC requires at least: 8.0
 * WC tested up to:   11.3
 *
 * @package ScopedApiKeys
 */

defined( 'ABSPATH' ) || exit;

define( 'EVOSAK_VERSION', '1.0.0' );
define( 'EVOSAK_FILE', __FILE__ );
define( 'EVOSAK_DIR', plugin_dir_path( __FILE__ ) );

require_once EVOSAK_DIR . 'includes/class-evosak-scope.php';
require_once EVOSAK_DIR . 'includes/class-evosak-settings.php';
require_once EVOSAK_DIR . 'includes/class-evosak-store.php';
require_once EVOSAK_DIR . 'includes/class-evosak-enforcer.php';
require_once EVOSAK_DIR . 'includes/class-evosak-plugin.php';

register_activation_hook( __FILE__, array( 'EVOSAK_Plugin', 'activate' ) );
register_deactivation_hook( __FILE__, array( 'EVOSAK_Plugin', 'deactivate' ) );

add_action(
	'before_woocommerce_init',
	function () {
		if ( class_exists( \Automattic\WooCommerce\Utilities\FeaturesUtil::class ) ) {
			\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', __FILE__, true );
		}
	}
);

add_action( 'plugins_loaded', array( 'EVOSAK_Plugin', 'instance' ), 20 );
