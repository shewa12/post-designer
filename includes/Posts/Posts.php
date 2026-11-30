<?php
/**
 * Manage Post API callback
 *
 * @since v1.0.0
 * @package PostDesigner\Posts
 * @author <Shewa>
 */

namespace PostDesigner\Posts;

use PostDesigner;
use PostDesigner\Blocks\Blocks;
use PostDesigner\Utilities\Utilities;
use PostDesigner\Validation\Validation;
use WP_Error;
use WP_Query;
use WP_REST_Request;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Post API endpoints method
 */
class Posts {

	/**
	 * Get posts for the block editor preview
	 *
	 * @since v1.0.0
	 *
	 * @param WP_REST_Request $request post arguments.
	 *
	 * @return array|WP_Error posts, found_posts & max_num_pages.
	 */
	public static function get_posts( WP_REST_Request $request ) {
		$params = $request->get_query_params();

		$post_type = sanitize_key( self::param( $params, 'post-type', 'post' ) );
		if ( ! Utilities::is_allowed_post_type( $post_type ) ) {
			return new WP_Error( 'post_designer_invalid_post_type', __( 'Invalid post type', 'post-designer' ), array( 'status' => 400 ) );
		}

		$args = Utilities::query_args(
			array(
				'post_type'      => $post_type,
				'posts_per_page' => self::param( $params, 'post_per_page', 10 ),
				'paged'          => self::param( $params, 'paged', 1 ),
				'nopaging'       => 'true' === self::param( $params, 'no_pagination', 'false' ),
				'orderby'        => self::param( $params, 'order_by', 'ID' ),
				'order'          => self::param( $params, 'order', 'DESC' ),
				'authors'        => Utilities::extract_ids( self::param( $params, 'authors', '' ), array() ),
				'taxonomy'       => self::param( $params, 'taxonomy', '' ),
				'terms'          => Utilities::extract_ids( self::param( $params, 'terms', '' ), array() ),
			)
		);

		$plugin_data           = PostDesigner::plugin_data();
		$thumbnail_placeholder = $plugin_data['assets'] . 'images/thumbnail.svg';

		$posts     = array();
		$the_query = new WP_Query( $args );

		// Filter excerpt's length & read more only while building this response.
		Blocks::add_excerpt_filters(
			absint( self::param( $params, 'excerpt_length', 20 ) ),
			sanitize_text_field( self::param( $params, 'read_more_text', '' ) )
		);

		while ( $the_query->have_posts() ) {
			$the_query->the_post();
			$author_id = (int) get_the_author_meta( 'ID' );
			$author    = array(
				'ID'           => $author_id,
				'display_name' => get_the_author_meta( 'display_name' ),
				'description'  => get_the_author_meta( 'description' ),
				'avatar'       => get_avatar_url(
					$author_id,
					array(
						'size'    => 50,
						'default' => 'mysteryman',
					)
				),
			);
			$thumbnail = get_the_post_thumbnail_url();
			$post      = array(
				'ID'           => get_the_ID(),
				'post_title'   => get_the_title(),
				'post_excerpt' => get_the_excerpt(),
				'post_date'    => get_the_date(),
				'thumbnail'    => $thumbnail ? $thumbnail : $thumbnail_placeholder,
				'author'       => $author,
			);

			if ( 'post' === get_post_type() ) {
				$post['categories'] = (string) get_the_category_list( ', ' );
			} else {
				$post['categories'] = self::get_custom_post_categories(
					array(
						'object_type' => array( $post_type ),
						'public'      => true,
						'show_ui'     => true,
					),
					', '
				);
			}

			/**
			 * Add additional HTML content after wrapper
			 *
			 * Content could be anything, it is for extending list or
			 * carousel card.
			 *
			 * For ex: if post is WC product then we can show product price
			 * & add to cart button using below filter hook
			 *
			 * @since 1.0.0
			 */
			$post['after_footer'] = apply_filters( 'pd_post_after_footer', '', get_the_ID() );

			$posts[] = $post;
		}

		Blocks::remove_excerpt_filters();
		wp_reset_postdata();

		return array(
			'posts'         => $posts,
			'found_posts'   => (int) $the_query->found_posts,
			'max_num_pages' => ! empty( $args['no_found_rows'] ) ? 1 : (int) $the_query->max_num_pages,
		);
	}

	/**
	 * Get terms
	 *
	 * @since v1.0.0
	 *
	 * @param WP_REST_Request $request  post type.
	 *
	 * @return mixed
	 */
	public static function get_terms( WP_REST_Request $request ) {
		$data = array(
			'post-type' => sanitize_key( self::param( $request->get_query_params(), 'post-type', '' ) ),
			'taxonomy'  => sanitize_key( self::param( $request->get_query_params(), 'taxonomy', '' ) ),
		);

		$validate = Validation::validate(
			array(
				'post-type' => 'required',
				'taxonomy'  => 'required',
			),
			$data
		);

		if ( ! $validate->success ) {
			return new WP_Error( 'post_designer_invalid_params', implode( ', ', $validate->errors ), array( 'status' => 400 ) );
		}

		if ( ! Utilities::is_allowed_post_type( $data['post-type'] ) || ! is_object_in_taxonomy( $data['post-type'], $data['taxonomy'] ) ) {
			return new WP_Error( 'post_designer_invalid_taxonomy', __( 'Invalid taxonomy', 'post-designer' ), array( 'status' => 400 ) );
		}

		return rest_ensure_response( self::get_terms_by_post_type( $data['post-type'], $data['taxonomy'] ) );
	}

	/**
	 * Get terms of a taxonomy that belongs to the post type
	 *
	 * @param string $post_type  post type.
	 * @param string $taxonomy taxonomy name.
	 *
	 * @return array term_id & name pairs.
	 */
	public static function get_terms_by_post_type( string $post_type, string $taxonomy ): array {
		$terms = get_terms(
			array(
				'taxonomy'   => $taxonomy,
				'hide_empty' => false,
			)
		);

		if ( is_wp_error( $terms ) ) {
			return array();
		}

		return array_map(
			function ( $term ) {
				return array(
					'term_id' => (int) $term->term_id,
					'name'    => $term->name,
				);
			},
			$terms
		);
	}

	/**
	 * Get available post types
	 *
	 * @since v1.0.0
	 *
	 * @return array
	 */
	public static function get_post_types(): array {
		$types = array();
		foreach ( get_post_types( array( 'public' => true ), 'objects' ) as $type ) {
			if ( 'page' === $type->name || 'attachment' === $type->name ) {
				continue;
			}
			$types[] = array(
				'label' => $type->label,
				'value' => $type->name,
			);
		}
		return $types;
	}

	/**
	 * Get post taxonomies by post type
	 *
	 * @since v1.0.0
	 *
	 * @param WP_REST_Request $request query params.
	 *
	 * @return mixed
	 */
	public static function get_post_taxonomies( WP_REST_Request $request ) {
		$post_type = sanitize_key( self::param( $request->get_query_params(), 'post-type', '' ) );

		if ( ! Utilities::is_allowed_post_type( $post_type ) ) {
			return new WP_Error( 'post_designer_invalid_post_type', __( 'Invalid post type', 'post-designer' ), array( 'status' => 400 ) );
		}

		$taxonomies = get_taxonomies(
			array(
				'object_type' => array( $post_type ),
				'public'      => true,
				'show_ui'     => true,
			),
			'objects'
		);

		$response = array();
		foreach ( $taxonomies as $taxonomy ) {
			$response[] = array(
				'value' => $taxonomy->name,
				'label' => $taxonomy->label,
			);
		}
		return $response;
	}

	/**
	 * Get authors who published posts of the post type
	 *
	 * @since 1.0.0
	 *
	 * @param WP_REST_Request $request post type.
	 *
	 * @return array|WP_Error
	 */
	public static function get_post_authors( WP_REST_Request $request ) {
		$post_type = sanitize_key( self::param( $request->get_query_params(), 'post-type', '' ) );

		if ( ! Utilities::is_allowed_post_type( $post_type ) ) {
			return new WP_Error( 'post_designer_invalid_post_type', __( 'Invalid post type', 'post-designer' ), array( 'status' => 400 ) );
		}

		$users = get_users(
			array(
				'has_published_posts' => array( $post_type ),
				'fields'              => array( 'ID', 'display_name' ),
				'orderby'             => 'display_name',
			)
		);

		return array_map(
			function ( $user ) {
				return array(
					'id'           => (int) $user->ID,
					'display_name' => $user->display_name,
				);
			},
			is_array( $users ) ? $users : array()
		);
	}

	/**
	 * Get categories (terms of the first category like taxonomy) for a custom post type
	 *
	 * @since 1.0.0
	 *
	 * @param array  $args arguments to retrieve taxonomies.
	 * @param string $separator separator between cats.
	 *
	 * @return string HTML links, empty string if none.
	 */
	public static function get_custom_post_categories( array $args, $separator = ', ' ): string {
		$taxonomies = get_taxonomies( $args, 'objects' );
		$post_id    = get_the_ID();

		foreach ( $taxonomies as $taxonomy ) {
			if ( false === strpos( $taxonomy->name, 'cat' ) && ! $taxonomy->hierarchical ) {
				continue;
			}

			$categories = get_the_terms( $post_id, $taxonomy->name );
			if ( ! is_array( $categories ) || ! count( $categories ) ) {
				continue;
			}

			$links = array();
			foreach ( $categories as $category ) {
				$link = get_term_link( $category );
				if ( is_wp_error( $link ) ) {
					continue;
				}
				$links[] = '<a href="' . esc_url( $link ) . '">' . esc_html( $category->name ) . '</a>';
			}

			if ( count( $links ) ) {
				return implode( esc_html( $separator ), $links );
			}
		}

		return '';
	}

	/**
	 * Permission callback for API: only users who can edit posts use the block editor
	 *
	 * @return bool
	 */
	public static function permission(): bool {
		return current_user_can( 'edit_posts' );
	}

	/**
	 * Read a scalar query param
	 *
	 * @param array  $params query params.
	 * @param string $key param key.
	 * @param mixed  $default default value.
	 *
	 * @return string
	 */
	private static function param( array $params, string $key, $default = '' ): string {
		if ( ! isset( $params[ $key ] ) || ! is_scalar( $params[ $key ] ) ) {
			return (string) $default;
		}
		return (string) $params[ $key ];
	}
}
