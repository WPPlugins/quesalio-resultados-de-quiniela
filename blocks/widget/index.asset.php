<?php
/**
 * The editor script's dependencies, WordPress's own packages so the plugin bundles no library, and the plugin's version.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

return array(
	'dependencies' => array( 'wp-blocks', 'wp-element', 'wp-components', 'wp-block-editor', 'wp-server-side-render', 'wp-i18n' ),
	'version'      => QUESALIO_WIDGET_VERSION,
);
