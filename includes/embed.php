<?php
/**
 * The widget's HTML: the same iframe and credit as the code pasted from /widget-de-quiniela (views/partials/embed.ejs
 * on the site), in a <div>, and the credit in a <div> instead of the pasted <p>: WordPress wraps a shortcode in a
 * paragraph, and a <p> inside it is invalid HTML. The credit shows only when the site's owner turns it on
 * (WordPress.org guideline 10).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The iframe of one quiniela and, if asked, its credit; nothing for a quiniela the catalog doesn't have.
 *
 * @param string $slug   The quiniela's slug, as the catalog names it.
 * @param bool   $credit Whether to show "Datos: QueSalio.com.ar" under it.
 * @return string
 */
function quesalio_widget_embed( $slug, $credit ) {
	$catalog = quesalio_widget_catalog();
	if ( ! isset( $catalog[ $slug ] ) ) {
		return '';
	}
	$widget = $catalog[ $slug ];
	$html   = '<div class="quesalio-widget">' . sprintf(
		'<iframe src="%1$s" title="%2$s" width="100%%" height="%3$d" loading="lazy" style="border:0;max-width:%4$dpx"></iframe>',
		esc_url( $widget['src'] ),
		esc_attr( $widget['title'] ),
		(int) $widget['height'],
		(int) $widget['maxWidth']
	);
	if ( $credit ) {
		$html .= sprintf(
			'<div style="font-size:11px;margin:4px 0">%1$s <a href="%2$s" target="_blank" rel="noopener">%3$s</a></div>',
			esc_html__( 'Datos:', 'quesalio-resultados-de-quiniela' ),
			esc_url( $widget['credit']['href'] ),
			esc_html( $widget['credit']['text'] )
		);
	}
	return $html . '</div>';
}
