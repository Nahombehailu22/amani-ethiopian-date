<?php
/**
 * Server-side render for the amani-ethiopian-date/today block.
 *
 * Variables provided by WordPress: $attributes, $content, $block.
 *
 * @package AmaniEthiopianDate
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$amani_ethiopian_date_data = amani_ethiopian_date_get_render_data( isset( $attributes ) ? $attributes : array() );

$amani_ethiopian_date_wrapper = get_block_wrapper_attributes(
	array(
		'class' => 'amani-ethiopian-date',
	)
);
?>
<p <?php echo $amani_ethiopian_date_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- get_block_wrapper_attributes() returns escaped attributes. ?>>
	<time class="amani-ethiopian-date__ethiopian" datetime="<?php echo esc_attr( $amani_ethiopian_date_data['datetime'] ); ?>" lang="<?php echo esc_attr( $amani_ethiopian_date_data['language'] ); ?>"><?php echo esc_html( $amani_ethiopian_date_data['ethiopian_text'] ); ?></time>
	<?php if ( '' !== $amani_ethiopian_date_data['gregorian_text'] ) : ?>
		<span class="amani-ethiopian-date__gregorian">(<?php echo esc_html( $amani_ethiopian_date_data['gregorian_text'] ); ?>)</span>
	<?php endif; ?>
</p>
