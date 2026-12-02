<?php
/**
 * Provide static utility methods
 *
 * @since v1.0.0
 * @package PostDesigner\Utilities
 * @author <Shewa>
 */

namespace PostDesigner\Utilities;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Utilities class
 */
class Utilities {

	/**
	 * Allowed orderby values
	 *
	 * @var array
	 */
	const ALLOWED_ORDER_BY = array( 'ID', 'title', 'date', 'rand', 'comment_count' );

	/**
	 * Maximum posts per page.
	 *
	 * @var int
	 */
	const MAX_POSTS_PER_PAGE = 100;

	/**
	 * Style handle that carries each block's re-scoped "Additional CSS".
	 *
	 * @since 1.0.5
	 */
	const CUSTOM_CSS_HANDLE = 'post-designer-custom-css';

	/**
	 * How many times the per-block class repeats in the custom CSS selector.
	 * Five classes plus the block class outrank the plugin's own card rules.
	 *
	 * @since 1.0.5
	 */
	const CUSTOM_CSS_WEIGHT = 5;

	/**
	 * Prepare args for WP_Query from the block attributes
	 *
	 * @since v1.0.0
	 *
	 * @param array $attrs blocks attrs.
	 *
	 * @return array
	 */
	public static function prepare_args( array $attrs ): array {
		$args = self::query_args(
			array(
				'post_type'      => $attrs['postType'] ?? 'post',
				'posts_per_page' => $attrs['postPerPage'] ?? 10,
				'paged'          => self::current_page(),
				'nopaging'       => ! empty( $attrs['noPagination'] ),
				'orderby'        => $attrs['orderBy'] ?? 'ID',
				'order'          => $attrs['order'] ?? 'DESC',
				'authors'        => self::extract_ids( $attrs['authors'] ?? array(), array( 'id', 'ID', 'value' ) ),
				'taxonomy'       => $attrs['taxonomy'] ?? '',
				'terms'          => self::extract_ids( $attrs['selectedTerms'] ?? array(), array( 'term_id', 'value' ) ),
			)
		);

		return $args;
	}

	/**
	 * Build sanitized WP_Query args, shared by the frontend & the REST API
	 *
	 * @since 1.0.4
	 *
	 * @param array $raw raw args: post_type, posts_per_page, paged, nopaging,
	 * orderby, order, authors (int[]), taxonomy, terms (int[]).
	 *
	 * @return array
	 */
	public static function query_args( array $raw ): array {
		$post_type = sanitize_key( $raw['post_type'] );
		if ( ! self::is_allowed_post_type( $post_type ) ) {
			$post_type = 'post';
		}

		$orderby = in_array( $raw['orderby'], self::ALLOWED_ORDER_BY, true ) ? $raw['orderby'] : 'ID';
		$order   = 'ASC' === strtoupper( (string) $raw['order'] ) ? 'ASC' : 'DESC';

		$per_page = absint( $raw['posts_per_page'] );
		$per_page = max( 1, min( $per_page ? $per_page : 10, self::MAX_POSTS_PER_PAGE ) );

		$args = array(
			'post_type'           => $post_type,
			'post_status'         => 'publish',
			'ignore_sticky_posts' => true,
			'orderby'             => $orderby,
			'order'               => $order,
			'posts_per_page'      => $per_page,
			'paged'               => max( 1, absint( $raw['paged'] ) ),
		);

		// "No pagination" shows everything on one page, within a hard limit.
		if ( ! empty( $raw['nopaging'] ) ) {
			$args['posts_per_page'] = self::MAX_POSTS_PER_PAGE;
			$args['paged']          = 1;
			$args['no_found_rows']  = true;
		}

		$authors = array_filter( array_map( 'absint', (array) $raw['authors'] ) );
		if ( count( $authors ) ) {
			$args['author__in'] = $authors;
		}

		$taxonomy = sanitize_key( $raw['taxonomy'] );
		$terms    = array_filter( array_map( 'absint', (array) $raw['terms'] ) );
		if ( $taxonomy && count( $terms ) && is_object_in_taxonomy( $post_type, $taxonomy ) ) {
			$args['tax_query'] = array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
				array(
					'taxonomy' => $taxonomy,
					'field'    => 'term_id',
					'terms'    => $terms,
				),
			);
		}

		return $args;
	}

	/**
	 * Whether a post type can be queried by the blocks
	 *
	 * @since 1.0.4
	 *
	 * @param string $post_type post type.
	 *
	 * @return bool
	 */
	public static function is_allowed_post_type( string $post_type ): bool {
		return '' !== $post_type
			&& 'attachment' !== $post_type
			&& post_type_exists( $post_type )
			&& is_post_type_viewable( $post_type );
	}

	/**
	 * Pull integer ids out of a list of ids or objects/arrays
	 *
	 * @since 1.0.4
	 *
	 * @param mixed $items list of ids, or of arrays holding an id.
	 * @param array $keys  keys to look for, in order.
	 *
	 * @return int[]
	 */
	public static function extract_ids( $items, array $keys ): array {
		if ( ! is_array( $items ) ) {
			$items = '' === $items || null === $items ? array() : explode( ',', (string) $items );
		}

		$ids = array();
		foreach ( $items as $item ) {
			if ( is_object( $item ) ) {
				$item = (array) $item;
			}
			if ( is_array( $item ) ) {
				foreach ( $keys as $key ) {
					if ( isset( $item[ $key ] ) ) {
						$ids[] = absint( $item[ $key ] );
						break;
					}
				}
			} else {
				$ids[] = absint( $item );
			}
		}

		return array_values( array_filter( $ids ) );
	}

	/**
	 * Current page number of the frontend request
	 *
	 * Static front pages use the "page" query var instead of "paged".
	 *
	 * @since 1.0.4
	 *
	 * @return int
	 */
	public static function current_page(): int {
		$paged = absint( get_query_var( 'paged' ) );
		if ( ! $paged ) {
			$paged = absint( get_query_var( 'page' ) );
		}
		return max( 1, $paged );
	}

	/**
	 * Convert a BorderBoxControl value (linked or split) into 4 border shorthands
	 *
	 * @since 1.0.4
	 *
	 * @param mixed $border border value.
	 *
	 * @return array top, right, bottom, left.
	 */
	public static function avatar_border( $border ): array {
		$border   = is_array( $border ) ? $border : array();
		$sides    = array( 'top', 'right', 'bottom', 'left' );
		$is_split = false;

		foreach ( $sides as $side ) {
			if ( isset( $border[ $side ] ) && is_array( $border[ $side ] ) ) {
				$is_split = true;
			}
		}

		$result = array();
		foreach ( $sides as $side ) {
			$value = $is_split ? ( $border[ $side ] ?? array() ) : $border;
			$width = $value['width'] ?? '';

			if ( '' === $width || null === $width ) {
				$result[ $side ] = 'none';
				continue;
			}

			$result[ $side ] = trim( $width . ' ' . ( $value['style'] ?? 'solid' ) . ' ' . ( $value['color'] ?? '' ) );
		}

		return $result;
	}

	/**
	 * Convert a BoxControl value to a CSS padding shorthand
	 *
	 * @since 1.0.4
	 *
	 * @param mixed $padding box value.
	 *
	 * @return string
	 */
	public static function padding( $padding ): string {
		$padding = is_array( $padding ) ? $padding : array();
		$values  = array();
		foreach ( array( 'top', 'right', 'bottom', 'left' ) as $side ) {
			$values[] = ! empty( $padding[ $side ] ) ? $padding[ $side ] : '0px';
		}
		return implode( ' ', $values );
	}

	/**
	 * Build the inline CSS variables of a block from its attributes
	 *
	 * Mirrors src/utilities/styleVars.js. The variables are set on the block
	 * wrapper so several blocks on a page keep their own styles.
	 *
	 * @since 1.0.4
	 *
	 * @param string $prefix list | carousel.
	 * @param array  $attrs block attributes.
	 *
	 * @return string style attribute value.
	 */
	public static function style_vars( string $prefix, array $attrs ): string {
		$px = function ( $key ) use ( $attrs ) {
			return isset( $attrs[ $key ] ) && '' !== $attrs[ $key ] ? (float) $attrs[ $key ] . 'px' : '';
		};

		$border = self::avatar_border( $attrs['avatarBorder'] ?? array() );

		$vars = array(
			'card-background-color'    => $attrs['cardBackgroundColor'] ?? '',
			'card-border'              => $px( 'cardBorder' ),
			'card-border-radius'       => $px( 'cardBorderRadius' ),
			'title-color'              => $attrs['titleColor'] ?? '',
			'title-padding'            => self::padding( $attrs['titlePadding'] ?? array() ),
			'title-font-size'          => $px( 'titleFontSize' ),
			'meta-key-color'           => $attrs['metaKeyColor'] ?? '',
			'meta-key-font-size'       => $px( 'metaKeyFontSize' ),
			'meta-value-color'         => $attrs['metaValueColor'] ?? '',
			'meta-value-font-size'     => $px( 'metaValueFontSize' ),
			'category-label-color'     => $attrs['categoryLabelColor'] ?? '',
			'category-label-font-size' => $px( 'categoryLabelFontSize' ),
			'category-value-color'     => $attrs['categoryValueColor'] ?? '',
			'category-value-font-size' => $px( 'categoryValueFontSize' ),
			'excerpt-color'            => $attrs['excerptColor'] ?? '',
			'excerpt-font-size'        => $px( 'excerptFontSize' ),
			'read-more-color'          => $attrs['readMoreColor'] ?? '',
			'read-more-font-size'      => $px( 'readMoreFontSize' ),
			'avatar-size'              => $px( 'avatarSize' ),
			'avatar-border-top'        => $border['top'],
			'avatar-border-right'      => $border['right'],
			'avatar-border-bottom'     => $border['bottom'],
			'avatar-border-left'       => $border['left'],
			'avatar-border-radius'     => isset( $attrs['avatarBorderRadius'] ) ? (float) $attrs['avatarBorderRadius'] . '%' : '',
			'author-name-color'        => $attrs['authorNameColor'] ?? '',
			'author-name-font-size'    => $px( 'authorNameFontSize' ),
			'author-label-color'       => $attrs['authorLabelColor'] ?? '',
			'author-label-font-size'   => $px( 'authorLabelFontSize' ),
		);

		$style = '';
		foreach ( $vars as $key => $value ) {
			$value = is_scalar( $value ) ? trim( (string) $value ) : '';
			// Drop anything that could break out of the declaration.
			if ( '' === $value || preg_match( '/[;{}<>"\\\\]/', $value ) ) {
				continue;
			}
			$style .= "--pd-{$prefix}-{$key}:{$value};";
		}

		return $style;
	}

	/**
	 * Apply the block's "Additional CSS" (block editor → Advanced) with enough weight.
	 *
	 * WordPress scopes block custom CSS as `:root :where(.wp-custom-css-x …)`,
	 * which has almost no specificity, so it loses to this plugin's card rules.
	 * The same CSS is printed again here, nested under the block class plus a
	 * class repeated CUSTOM_CSS_WEIGHT times. src/utilities/customCss.js does
	 * the same in the editor.
	 *
	 * @since 1.0.5
	 *
	 * @param string $prefix list | carousel.
	 * @param array  $attrs  Block attributes.
	 *
	 * @return string Class to add to the block wrapper ('' when there is no custom CSS).
	 */
	public static function custom_css_class( string $prefix, array $attrs ): string {
		$css = self::block_custom_css( $attrs );
		if ( '' === $css ) {
			return '';
		}

		$class    = 'pd-css-' . substr( md5( $prefix . '|' . $css ), 0, 10 );
		$selector = '.wp-block-post-designer-' . sanitize_key( $prefix ) . str_repeat( '.' . $class, self::CUSTOM_CSS_WEIGHT );
		$rule     = $selector . '{' . $css . '}';

		if ( ! wp_style_is( self::CUSTOM_CSS_HANDLE, 'registered' ) ) {
			wp_register_style( self::CUSTOM_CSS_HANDLE, false, array(), null ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion -- Inline-only style.
		}

		$added = wp_styles()->get_data( self::CUSTOM_CSS_HANDLE, 'after' );
		if ( ! is_array( $added ) || ! in_array( $rule, $added, true ) ) {
			wp_add_inline_style( self::CUSTOM_CSS_HANDLE, $rule );
		}

		// Rendered inside the content: block themes print it in <head>, classic themes in the footer.
		wp_enqueue_style( self::CUSTOM_CSS_HANDLE );

		return $class;
	}

	/**
	 * The block's custom CSS, or '' when missing or unsafe to wrap.
	 *
	 * Saving custom CSS already requires the edit_css capability (core strips it
	 * otherwise). This only guards the wrapper: no HTML markup (core's own check)
	 * and braces must balance without closing the wrapper early.
	 *
	 * @since 1.0.5
	 *
	 * @param array $attrs Block attributes.
	 *
	 * @return string
	 */
	private static function block_custom_css( array $attrs ): string {
		$css = $attrs['style']['css'] ?? '';
		if ( ! is_string( $css ) ) {
			return '';
		}

		$css = trim( $css );
		if ( '' === $css || preg_match( '#</?\w+#', $css ) ) {
			return '';
		}

		$depth  = 0;
		$length = strlen( $css );
		for ( $i = 0; $i < $length; $i++ ) {
			if ( '{' === $css[ $i ] ) {
				++$depth;
			} elseif ( '}' === $css[ $i ] && --$depth < 0 ) {
				return '';
			}
		}

		return 0 === $depth ? $css : '';
	}
}
