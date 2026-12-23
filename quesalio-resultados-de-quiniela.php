<?php
/**
 * Plugin Name:       QueSalio Resultados de Quiniela
 * Plugin URI:        https://quesalio.com.ar/widget-de-quiniela
 * Description:       Las cabezas de hoy de la quiniela de tu provincia y de la Nacional, actualizadas solas. Un bloque, un widget y un shortcode.
 * Version:           1.0.0
 * Requires at least: 6.3
 * Requires PHP:      7.4
 * Author:            QueSalio
 * Author URI:        https://quesalio.com.ar
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       quesalio-resultados-de-quiniela
 *
 * The QueSalio.com.ar results widget (specs/QR-090): the same iframe as the code pasted from /widget-de-quiniela, sized
 * by the catalog the site serves at /api/widgets, so a change on the site reaches every install.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'QUESALIO_WIDGET_VERSION', '1.0.0' );
define( 'QUESALIO_WIDGET_DIR', plugin_dir_path( __FILE__ ) );

require_once QUESALIO_WIDGET_DIR . 'includes/catalog.php';
require_once QUESALIO_WIDGET_DIR . 'includes/embed.php';
require_once QUESALIO_WIDGET_DIR . 'includes/class-widget.php';

/**
 * The block: its editor script reads the catalog's quinielas, passed inline only to the editor.
 */
function quesalio_widget_register_block() {
	register_block_type( QUESALIO_WIDGET_DIR . 'blocks/widget' );
}
add_action( 'init', 'quesalio_widget_register_block' );

/**
 * The quinielas the block's selector lists, read only when an editor opens.
 */
function quesalio_widget_editor_data() {
	$handle = generate_block_asset_handle( 'quesalio/resultados-de-quiniela', 'editorScript' );
	wp_add_inline_script( $handle, 'window.quesalioWidgetOptions = ' . wp_json_encode( quesalio_widget_options() ) . ';', 'before' );
}
add_action( 'enqueue_block_editor_assets', 'quesalio_widget_editor_data' );

/**
 * The shortcode: [quesalio_widget quiniela="cordoba" credito="si"].
 *
 * @param array|string $atts The shortcode's attributes.
 * @return string The widget's HTML, or nothing for an unknown quiniela.
 */
function quesalio_widget_shortcode( $atts ) {
	$atts = shortcode_atts(
		array(
			'quiniela' => '',
			'credito'  => 'no',
		),
		$atts,
		'quesalio_widget'
	);
	$credit = in_array( strtolower( (string) $atts['credito'] ), array( 'si', 'sí', '1', 'true' ), true );
	return quesalio_widget_embed( sanitize_key( $atts['quiniela'] ), $credit );
}
add_shortcode( 'quesalio_widget', 'quesalio_widget_shortcode' );

/**
 * The classic widget, for sites with the Classic Widgets plugin or an old theme.
 */
function quesalio_widget_register_widget() {
	register_widget( 'Quesalio_Widget_Classic' );
}
add_action( 'widgets_init', 'quesalio_widget_register_widget' );
