<?php
/**
 * Post list template
 *
 * @package PostDesigner\List
 * @author Shewa <shewa12kpi@gmail.com>
 * @link https://shewazone.com
 * @since 1.0.0
 *
 * @var array $attrs block attributes.
 */

use PostDesigner\Utilities\Utilities;

$args      = Utilities::prepare_args( $attrs );
$the_query = new WP_Query( $args );

$wrapper_attributes = get_block_wrapper_attributes(
	array(
		'class' => Utilities::custom_css_class( 'list', $attrs ),
		'style' => Utilities::style_vars( 'list', $attrs ),
	)
);
?>
<div <?php echo $wrapper_attributes; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped by get_block_wrapper_attributes(). ?>>
<?php if ( $the_query->have_posts() ) : ?>

	<div class="pd-card-row pd-<?php echo esc_attr( absint( $attrs['columnPerRow'] ?? 3 ) ); ?>-col">
		<?php
		while ( $the_query->have_posts() ) :
			$the_query->the_post();
			require trailingslashit( __DIR__ ) . 'card/card.php';
		endwhile;
		?>
	</div>

	<?php
	if ( empty( $args['nopaging'] ) && empty( $args['no_found_rows'] ) && $the_query->max_num_pages > 1 ) :
		$big             = 999999999;
		$pagination_args = array(
			'base'    => str_replace( $big, '%#%', esc_url( get_pagenum_link( $big ) ) ),
			'format'  => '?paged=%#%',
			'current' => Utilities::current_page(),
			'total'   => $the_query->max_num_pages,
		);
		?>
		<div class="pd-pagination">
			<?php echo wp_kses_post( paginate_links( $pagination_args ) ); ?>
		</div>
	<?php endif; ?>

<?php else : ?>
	<p>
		<?php esc_html_e( 'No posts found', 'post-designer' ); ?>
	</p>
<?php endif; ?>
</div>
<?php
wp_reset_postdata();
