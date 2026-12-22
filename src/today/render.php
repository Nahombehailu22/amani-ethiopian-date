<?php
/**
 * Server-side render for the ethiopian-date-block/today block.
 *
 * Variables provided by WordPress: $attributes, $content, $block.
 *
 * @package EthiopianDateBlock
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$ethiopian_date_block_data = ethiopian_date_block_get_render_data( isset( $attributes ) ? $attributes : array() );

$ethiopian_date_block_wrapper = get_block_wrapper_attributes(
	array(
		'class' => 'ethiopian-date-block',
	)
);
?>
<p <?php echo $ethiopian_date_block_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- get_block_wrapper_attributes() returns escaped attributes. ?>>
	<time class="ethiopian-date-block__ethiopian" datetime="<?php echo esc_attr( $ethiopian_date_block_data['datetime'] ); ?>" lang="<?php echo esc_attr( $ethiopian_date_block_data['language'] ); ?>"><?php echo esc_html( $ethiopian_date_block_data['ethiopian_text'] ); ?></time>
	<?php if ( '' !== $ethiopian_date_block_data['gregorian_text'] ) : ?>
		<span class="ethiopian-date-block__gregorian">(<?php echo esc_html( $ethiopian_date_block_data['gregorian_text'] ); ?>)</span>
	<?php endif; ?>
</p>
