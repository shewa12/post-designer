<?php
/**
 * Register blocks
 *
 * @since v1.0.0
 * @package PostDesigner\Blocks
 * @author <Shewa>
 */

namespace PostDesigner\Blocks;

use PostDesigner;
use PostDesigner\Enqueue\Enqueue;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register blocks
 */
class Blocks {

	/**
	 * Plugin meta data
	 *
	 * @var array
	 */
	private static $plugin_data;

	/**
	 * Excerpt length used by the active excerpt filter
	 *
	 * @var int
	 */
	private static $excerpt_length = 20;

	/**
	 * Read more text used by the active excerpt filter
	 *
	 * @var string
	 */
	private static $read_more_text = '';

	/**
	 * Register hooks
	 *
	 * @since v1.0.0
	 */
	public function __construct() {
		self::$plugin_data = PostDesigner::plugin_data();
		add_action( 'init', __CLASS__ . '::register_blocks' );
		add_filter( 'block_categories_all', __CLASS__ . '::filter_block_categories', 10, 2 );
	}

	/**
	 * Register all blocks
	 *
	 * @since v1.0.0
	 *
	 * @return void
	 */
	public static function register_blocks() {
		$array_blocks = array(
			'list',
			'carousel',
		);
		foreach ( $array_blocks as $block ) {
			register_block_type(
				self::$plugin_data['plugin_path'] . 'build/' . $block,
				array(
					'render_callback' => __CLASS__ . "::render_{$block}",
				)
			);
		}
	}

	/**
	 * Add custom category
	 *
	 * @param array  $block_categories available categories.
	 * @param object $editor_context editor context.
	 *
	 * @return array   modified categories
	 */
	public static function filter_block_categories( $block_categories, $editor_context ) {
		array_push(
			$block_categories,
			array(
				'slug'  => 'post-designer',
				'title' => __( 'Post Designer', 'post-designer' ),
				'icon'  => null,
			)
		);
		return $block_categories;
	}

	/**
	 * Render list block on the frontend
	 *
	 * @since 1.0.0
	 *
	 * @param array $attrs attributes of block.
	 *
	 * @return string
	 */
	public static function render_list( $attrs ) {
		return apply_filters(
			'post_designer_list_template',
			self::render_template( 'post-list.php', $attrs )
		);
	}

	/**
	 * Render carousel block on the frontend
	 *
	 * @since 1.0.0
	 *
	 * @param array $attrs attributes of block.
	 *
	 * @return string
	 */
	public static function render_carousel( $attrs ) {
		Enqueue::enqueue_carousel_assets();

		return apply_filters(
			'post_designer_carousel_template',
			self::render_template( 'post-carousel.php', $attrs )
		);
	}

	/**
	 * Include a template with the excerpt filters applied only while rendering
	 *
	 * @since 1.0.4
	 *
	 * @param string $template template file name.
	 * @param array  $attrs block attributes.
	 *
	 * @return string
	 */
	private static function render_template( string $template, $attrs ): string {
		$attrs = is_array( $attrs ) ? $attrs : array();
		$file  = trailingslashit( self::$plugin_data['templates'] ) . $template;

		if ( ! file_exists( $file ) ) {
			return esc_html( $file ) . ' ' . esc_html__( 'not found', 'post-designer' );
		}

		self::add_excerpt_filters( $attrs['excerptLength'] ?? 20, $attrs['readMoreText'] ?? '' );

		ob_start();
		include $file;
		$html = ob_get_clean();

		self::remove_excerpt_filters();

		return $html;
	}

	/**
	 * Filter excerpt length & read more text
	 *
	 * Call remove_excerpt_filters() once done, so that excerpts outside
	 * of the block are not affected.
	 *
	 * @since 1.0.4
	 *
	 * @param int    $length excerpt word length.
	 * @param string $read_more_text read more text.
	 *
	 * @return void
	 */
	public static function add_excerpt_filters( $length = 20, $read_more_text = '' ) {
		self::$excerpt_length = absint( $length );
		self::$read_more_text = '' === (string) $read_more_text ? __( 'Read More...', 'post-designer' ) : (string) $read_more_text;

		add_filter( 'excerpt_length', __CLASS__ . '::filter_excerpt_length', PHP_INT_MAX );
		add_filter( 'excerpt_more', __CLASS__ . '::filter_excerpt_more', PHP_INT_MAX );
	}

	/**
	 * Remove excerpt filters added by add_excerpt_filters()
	 *
	 * @since 1.0.4
	 *
	 * @return void
	 */
	public static function remove_excerpt_filters() {
		remove_filter( 'excerpt_length', __CLASS__ . '::filter_excerpt_length', PHP_INT_MAX );
		remove_filter( 'excerpt_more', __CLASS__ . '::filter_excerpt_more', PHP_INT_MAX );
	}

	/**
	 * Excerpt length filter callback
	 *
	 * @since 1.0.4
	 *
	 * @return int
	 */
	public static function filter_excerpt_length() {
		return self::$excerpt_length;
	}

	/**
	 * Excerpt more filter callback
	 *
	 * @since 1.0.4
	 *
	 * @return string
	 */
	public static function filter_excerpt_more() {
		return sprintf(
			' <a class="pd-read-more" href="%1$s">%2$s</a>',
			esc_url( get_permalink( get_the_ID() ) ),
			esc_html( self::$read_more_text )
		);
	}
}
