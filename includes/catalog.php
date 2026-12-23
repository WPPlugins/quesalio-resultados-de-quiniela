<?php
/**
 * The widget catalog (specs/QR-090): each quiniela's iframe and its height, read from QueSalio.com.ar at most every 12
 * hours. A failed or malformed answer falls back to the last good copy, then to the copy bundled with the plugin, so
 * the host page never breaks and never shows an error.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'QUESALIO_WIDGET_SITE', 'https://quesalio.com.ar/' );
define( 'QUESALIO_WIDGET_CATALOG_URL', QUESALIO_WIDGET_SITE . 'api/widgets' );
define( 'QUESALIO_WIDGET_CACHE', 'quesalio_widget_catalog' );
define( 'QUESALIO_WIDGET_LAST_GOOD', 'quesalio_widget_catalog_last' );
// A good catalog is kept 12 hours: it changes only with a deploy of the site.
define( 'QUESALIO_WIDGET_TTL', 12 * HOUR_IN_SECONDS );
// After a failed request the fallback is kept an hour, so a site down on our side costs one request an hour, not one per page view.
define( 'QUESALIO_WIDGET_RETRY', HOUR_IN_SECONDS );
define( 'QUESALIO_WIDGET_MAX_HEIGHT', 2000 );
// The widget's width limit when an entry doesn't carry it, as the site's WIDGET_MAX_WIDTH.
define( 'QUESALIO_WIDGET_MAX_WIDTH', 420 );

/**
 * The catalog's widgets, keyed by slug.
 *
 * @return array<string, array> Each widget: slug, name, fullName, src, title, height, maxWidth, credit.
 */
function quesalio_widget_catalog() {
	$cached = get_transient( QUESALIO_WIDGET_CACHE );
	if ( is_array( $cached ) ) {
		return $cached;
	}
	$fresh = quesalio_widget_fetch_catalog();
	if ( $fresh ) {
		set_transient( QUESALIO_WIDGET_CACHE, $fresh, QUESALIO_WIDGET_TTL );
		update_option( QUESALIO_WIDGET_LAST_GOOD, $fresh, false );
		return $fresh;
	}
	$fallback = get_option( QUESALIO_WIDGET_LAST_GOOD );
	if ( ! is_array( $fallback ) || ! $fallback ) {
		$fallback = quesalio_widget_bundled_catalog();
	}
	set_transient( QUESALIO_WIDGET_CACHE, $fallback, QUESALIO_WIDGET_RETRY );
	return $fallback;
}

/**
 * The catalog from QueSalio.com.ar, or null when the request fails or the answer isn't a catalog.
 *
 * @return array|null
 */
function quesalio_widget_fetch_catalog() {
	$response = wp_remote_get( QUESALIO_WIDGET_CATALOG_URL, array( 'timeout' => 5 ) );
	if ( is_wp_error( $response ) || 200 !== wp_remote_retrieve_response_code( $response ) ) {
		return null;
	}
	return quesalio_widget_parse_catalog( json_decode( wp_remote_retrieve_body( $response ), true ) );
}

/**
 * The copy bundled with the plugin, refreshed on each release.
 *
 * @return array
 */
function quesalio_widget_bundled_catalog() {
	$json = file_get_contents( QUESALIO_WIDGET_DIR . 'catalog.json' ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- a local file of the plugin.
	return (array) quesalio_widget_parse_catalog( json_decode( (string) $json, true ) );
}

/**
 * The catalog's valid widgets keyed by slug, or null when none is valid. Every URL must point at QueSalio.com.ar,
 * so a tampered answer can never put another site's iframe on the page.
 *
 * @param mixed $data The decoded JSON.
 * @return array|null
 */
function quesalio_widget_parse_catalog( $data ) {
	if ( ! is_array( $data ) || ! isset( $data['widgets'] ) || ! is_array( $data['widgets'] ) ) {
		return null;
	}
	$widgets = array();
	foreach ( $data['widgets'] as $widget ) {
		$valid = is_array( $widget )
			&& isset( $widget['slug'], $widget['fullName'], $widget['src'], $widget['title'], $widget['height'], $widget['credit']['text'], $widget['credit']['href'] )
			&& is_string( $widget['slug'] ) && sanitize_key( $widget['slug'] ) === $widget['slug']
			&& quesalio_widget_is_ours( $widget['src'] ) && quesalio_widget_is_ours( $widget['credit']['href'] )
			&& is_int( $widget['height'] ) && $widget['height'] > 0 && $widget['height'] <= QUESALIO_WIDGET_MAX_HEIGHT;
		if ( $valid ) {
			$widgets[ $widget['slug'] ] = array(
				'slug'     => $widget['slug'],
				'fullName' => (string) $widget['fullName'],
				'src'      => $widget['src'],
				'title'    => (string) $widget['title'],
				'height'   => $widget['height'],
				'maxWidth' => isset( $widget['maxWidth'] ) && is_int( $widget['maxWidth'] ) ? $widget['maxWidth'] : QUESALIO_WIDGET_MAX_WIDTH,
				'credit'   => array(
					'text' => (string) $widget['credit']['text'],
					'href' => $widget['credit']['href'],
				),
			);
		}
	}
	return $widgets ? $widgets : null;
}

/**
 * Whether a URL is on QueSalio.com.ar, over HTTPS.
 *
 * @param mixed $url The URL.
 * @return bool
 */
function quesalio_widget_is_ours( $url ) {
	return is_string( $url ) && 0 === strpos( $url, QUESALIO_WIDGET_SITE );
}

/**
 * The quinielas as the selectors list them: value and label, in the catalog's order.
 *
 * @return array<int, array{value: string, label: string}>
 */
function quesalio_widget_options() {
	$options = array();
	foreach ( quesalio_widget_catalog() as $slug => $widget ) {
		$options[] = array(
			'value' => $slug,
			'label' => $widget['fullName'],
		);
	}
	return $options;
}
