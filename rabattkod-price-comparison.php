<?php
/**
 * Plugin Name: Rabattkod Price Comparison
 * Plugin URI: https://github.com/oden-wq/rabattkod-price-comparison-wordpress
 * Description: A private, browser-local rabattkod price comparison tool with shortcode embedding and download support.
 * Version: 1.0.0
 * Requires at least: 6.5
 * Requires PHP: 7.4
 * Author: WebFinance
 * Author URI: https://rabattkod.tips/
 * License: MIT
 * License URI: https://opensource.org/license/mit
 * Text Domain: rabattkod-price-comparison
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
/** Register local assets. */
function rabattkod_comparison_assets() {
 wp_register_style( 'rabattkod-price-comparison', plugins_url( 'assets/tool.css', __FILE__ ), array(), '1.0.0' );
 wp_register_script( 'rabattkod-price-comparison', plugins_url( 'assets/tool.js', __FILE__ ), array(), '1.0.0', true );
}
add_action( 'wp_enqueue_scripts', 'rabattkod_comparison_assets' );
/** Render one independent tool instance. Attribution is opt-in. */
function rabattkod_comparison_render( $attributes = array() ) {
 $attributes = shortcode_atts( array( 'attribution' => 'no' ), $attributes, 'rabattkod_comparison' );
 wp_enqueue_style( 'rabattkod-price-comparison' );
 wp_enqueue_script( 'rabattkod-price-comparison' );
 ob_start();
 ?>
 <div class="wpc-rabattkod-price-comparison wp-exclude-emoji">
 <?php require __DIR__ . '/template.php'; ?>
 <?php if ( 'yes' === $attributes['attribution'] ) : ?>
 <p class="wpc-attribution"><a href="https://rabattkod.tips/">Rabattkod.Tips — discount codes and shopping offers</a></p>
 <?php endif; ?>
 </div>
 <?php
 return ob_get_clean();
}
add_shortcode( 'rabattkod_comparison', 'rabattkod_comparison_render' );
