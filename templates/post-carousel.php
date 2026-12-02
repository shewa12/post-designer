<?php
/**
 * Post carousel template
 *
 * @package PostDesigner\Carousel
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
		'class' => Utilities::custom_css_class( 'carousel', $attrs ),
		'style' => Utilities::style_vars( 'carousel', $attrs ),
	)
);

$is_rtl  = ! empty( $attrs['rtl'] );
$to_bool = function ( $key ) use ( $attrs ) {
	return ! empty( $attrs[ $key ] ) ? '1' : '0';
};
?>
<div <?php echo $wrapper_attributes; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped by get_block_wrapper_attributes(). ?>>
<?php if ( $the_query->have_posts() ) : ?>

	<div class="pd-card-row pd-slick-slider"
		<?php echo $is_rtl ? 'dir="rtl"' : ''; ?>
		data-slides-to-show="<?php echo esc_attr( max( 1, absint( $attrs['postPerPage'] ?? 3 ) ) ); ?>"
		data-slides-to-scroll="<?php echo esc_attr( max( 1, absint( $attrs['slidesToScroll'] ?? 1 ) ) ); ?>"
		data-initial-slide="<?php echo esc_attr( absint( $attrs['initialSlide'] ?? 0 ) ); ?>"
		data-speed="<?php echo esc_attr( absint( $attrs['speed'] ?? 500 ) ); ?>"
		data-dots="<?php echo esc_attr( $to_bool( 'dots' ) ); ?>"
		data-infinite="<?php echo esc_attr( $to_bool( 'infinite' ) ); ?>"
		data-autoplay="<?php echo esc_attr( $to_bool( 'autoplay' ) ); ?>"
		data-center-mode="<?php echo esc_attr( $to_bool( 'centerMode' ) ); ?>"
		data-arrows="<?php echo esc_attr( $to_bool( 'arrows' ) ); ?>"
		data-focus-on-select="<?php echo esc_attr( $to_bool( 'focusOnSelect' ) ); ?>"
		data-rtl="<?php echo esc_attr( $is_rtl ? '1' : '0' ); ?>">
		<?php
		while ( $the_query->have_posts() ) :
			$the_query->the_post();
			require trailingslashit( __DIR__ ) . 'card/card.php';
		endwhile;
		?>
	</div>

<?php else : ?>
	<p>
		<?php esc_html_e( 'No posts found', 'post-designer' ); ?>
	</p>
<?php endif; ?>
</div>
<?php
wp_reset_postdata();
