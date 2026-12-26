<?php
/**
 * Plugin Name:       Brasa Delivery Rates for Lalamove
 * Description:       Same-day delivery at the WooCommerce checkout: the price is the quote of your own Lalamove account for the customer's address.
 * Version:           0.2.0
 * Requires at least: 6.8
 * Requires PHP:      8.1
 * Requires Plugins:  woocommerce
 * WC requires at least: 8.9
 * WC tested up to:     11.4
 * Author:            Design Master
 * Author URI:        https://www.designmaster.com.br
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       brasa-cotacao-de-frete-para-lalamove
 * Domain Path:       /languages
 *
 * @package Brasa\LalamoveRates
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'before_woocommerce_init',
	static function () {
		if ( class_exists( \Automattic\WooCommerce\Utilities\FeaturesUtil::class ) ) {
			\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', __FILE__, true );
			\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'cart_checkout_blocks', __FILE__, true );
		}
	}
);

add_action(
	'plugins_loaded',
	static function () {
		// The paid Brasa Lalamove registers the same method with the same settings: it takes over the zones.
		if ( ! class_exists( 'WC_Shipping_Method' ) || defined( 'BRASA_LALAMOVE_VERSAO' ) ) {
			return;
		}
		require_once __DIR__ . '/includes/class-lalamove.php';
		require_once __DIR__ . '/includes/class-metodo.php';
		add_filter( 'woocommerce_shipping_methods', [ \Brasa\LalamoveRates\Metodo::class, 'registrar' ] );
	}
);

// Plugins screen: the method is added per shipping zone, so the link opens the zones list.
add_filter(
	'plugin_action_links_' . plugin_basename( __FILE__ ),
	static function ( $links ) {
		$url = admin_url( 'admin.php?page=wc-settings&tab=shipping' );
		array_unshift( $links, '<a href="' . esc_url( $url ) . '">' . esc_html__( 'Set up', 'brasa-cotacao-de-frete-para-lalamove' ) . '</a>' );
		return $links;
	}
);
