<?php
/**
 * Enqueue assets
 *
 * @since v1.0.0
 * @package PostDesigner\Enqueue
 * @author <Shewa>
 */

namespace PostDesigner\Enqueue;

use PostDesigner;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Assets enqueue class
 */
class Enqueue {

	/**
	 * Register hooks
	 *
	 * @since 1.0.0
	 */
	public function __construct() {
		add_action( 'wp_enqueue_scripts', __CLASS__ . '::register_frontend_scripts' );
	}

	/**
	 * Register the frontend carousel assets. They are enqueued only when a
	 * carousel block is rendered, see enqueue_carousel_assets().
	 *
	 * @since 1.0.0
	 */
	public static function register_frontend_scripts() {
		$plugin_data = PostDesigner::plugin_data();
		$version     = $plugin_data[0]['Version'] ?? false;
		$lib_path    = $plugin_data['plugin_path'] . 'assets/lib/';
		$lib_url     = $plugin_data['assets'] . 'lib/';

		wp_register_script(
			'pd-slick-slider',
			$lib_url . 'slick-slider.min.js',
			array( 'jquery' ),
			filemtime( $lib_path . 'slick-slider.min.js' ),
			true
		);
		wp_register_script(
			'pd-slick-slider-config',
			$lib_url . 'slick-config.js',
			array( 'jquery', 'pd-slick-slider' ),
			filemtime( $lib_path . 'slick-config.js' ),
			true
		);
		wp_register_style(
			'pd-slick-slider',
			$lib_url . 'slick.css',
			array(),
			$version
		);
		wp_register_style(
			'pd-slick-theme',
			$lib_url . 'slick-theme.css',
			array( 'pd-slick-slider' ),
			$version
		);

		$custom_css = '
			.pd-slick-slider .slick-prev:before, .pd-slick-slider .slick-next:before {
				color: #000;
			}
			.pd-slick-slider .slick-track {
				display: flex;
				gap: 20px;
			}
			.pd-slick-slider .slick-slide {
				height: inherit !important;
			}
		';
		wp_add_inline_style( 'pd-slick-theme', $custom_css );
	}

	/**
	 * Enqueue the carousel assets, called while rendering a carousel block
	 *
	 * @since 1.0.4
	 *
	 * @return void
	 */
	public static function enqueue_carousel_assets() {
		if ( ! wp_script_is( 'pd-slick-slider-config', 'registered' ) ) {
			self::register_frontend_scripts();
		}
		wp_enqueue_script( 'pd-slick-slider-config' );
		wp_enqueue_style( 'pd-slick-theme' );
	}
}
