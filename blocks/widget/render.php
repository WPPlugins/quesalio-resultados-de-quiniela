<?php
/**
 * The block on the site and in the editor's preview. An unknown or unchosen quiniela prints nothing to visitors; the
 * editor's preview, which WordPress renders through the REST API in its edit context, asks to choose one.
 *
 * @var array $attributes The block's attributes: quiniela and credit.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$quesalio_widget_html = quesalio_widget_embed( sanitize_key( isset( $attributes['quiniela'] ) ? $attributes['quiniela'] : '' ), ! empty( $attributes['credit'] ) );

if ( '' !== $quesalio_widget_html ) {
	printf( '<div %1$s>%2$s</div>', get_block_wrapper_attributes(), $quesalio_widget_html ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- WordPress escapes the wrapper's attributes, and quesalio_widget_embed every value.
} elseif ( defined( 'REST_REQUEST' ) && REST_REQUEST && isset( $_GET['context'] ) && 'edit' === $_GET['context'] && current_user_can( 'edit_posts' ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read only, to choose a message.
	printf( '<p %1$s>%2$s</p>', get_block_wrapper_attributes(), esc_html__( 'Elegí una quiniela en la configuración del bloque.', 'quesalio-resultados-de-quiniela' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- WordPress escapes the wrapper's attributes.
}
