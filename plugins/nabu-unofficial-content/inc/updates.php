<?php
/**
 * Updates of the plugin from its GitHub releases, through WordPress' own
 * update screens: the `Update URI` header sends the check here instead of to
 * wordpress.org. Whether updates install themselves is the site's choice,
 * as for any plugin.
 *
 * The theme looks for its own updates (inc/updates.php there), so that each
 * gets them while the other is inactive.
 *
 * @package nabu-unofficial-content
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const NABU_CONTENT_REPOSITORY = 'https://github.com/rovo89/nabu-wp-unofficial';

/**
 * The latest release, from the update.json that .github/workflows/release.yml
 * attaches to it. A plain download, not GitHub's API: that one allows only a
 * few requests per hour and address, and many sites share a hoster's.
 *
 * @return array|false version, requires, tested and requires_php.
 */
function nabu_content_latest_release() {
	$response = wp_safe_remote_get( NABU_CONTENT_REPOSITORY . '/releases/latest/download/update.json', array( 'timeout' => 10 ) );
	if ( 200 !== wp_remote_retrieve_response_code( $response ) ) {
		return false;
	}

	$release = json_decode( wp_remote_retrieve_body( $response ), true );
	if ( ! is_array( $release ) || ! preg_match( '/^\d+(\.\d+)+$/', (string) ( $release['version'] ?? '' ) ) ) {
		return false;
	}

	return $release;
}

/**
 * Answer the update check. WordPress asks for every plugin with an update
 * address on github.com and caches the result.
 *
 * @param array|false $update      Update data so far.
 * @param array       $plugin_data Plugin headers.
 * @return array|false
 */
function nabu_content_check_update( $update, $plugin_data ) {
	if ( NABU_CONTENT_REPOSITORY !== $plugin_data['UpdateURI'] ) {
		return $update;
	}

	$release = nabu_content_latest_release();
	if ( ! $release ) {
		return $update;
	}

	// "Tested up to: 7.2" covers 7.2.1, but WordPress compares the numbers as
	// they are and would warn about an untested version.
	$tested  = $release['tested'] ?? '';
	$running = wp_get_wp_version();
	if ( $tested && 0 === strpos( $running, $tested . '.' ) ) {
		$tested = $running;
	}

	return array(
		'slug'         => 'nabu-unofficial-content',
		'version'      => $release['version'],
		'url'          => NABU_CONTENT_REPOSITORY,
		'package'      => NABU_CONTENT_REPOSITORY . '/releases/download/v' . $release['version'] . '/nabu-unofficial-content.zip',
		'requires'     => $release['requires'] ?? '',
		'tested'       => $tested,
		'requires_php' => $release['requires_php'] ?? '',
	);
}
add_filter( 'update_plugins_github.com', 'nabu_content_check_update', 10, 2 );

/**
 * Fill the details window, which would otherwise look the plugin up on
 * wordpress.org.
 *
 * @param false|object|array $result Result so far.
 * @param string             $action Type of request.
 * @param object             $args   Request, with the slug.
 * @return false|object|array
 */
function nabu_content_plugin_information( $result, $action, $args ) {
	if ( 'plugin_information' !== $action || 'nabu-unofficial-content' !== ( $args->slug ?? '' ) ) {
		return $result;
	}

	$plugin  = get_file_data(
		dirname( __DIR__ ) . '/nabu-unofficial-content.php',
		array(
			'name'        => 'Plugin Name',
			'version'     => 'Version',
			'description' => 'Description',
			'author'      => 'Author',
		)
	);
	$updates = get_site_transient( 'update_plugins' );
	$update  = $updates->response['nabu-unofficial-content/nabu-unofficial-content.php'] ?? null;

	return (object) array(
		'name'          => $plugin['name'],
		'slug'          => 'nabu-unofficial-content',
		'version'       => $update ? $update->new_version : $plugin['version'],
		'author'        => esc_html( $plugin['author'] ),
		'homepage'      => NABU_CONTENT_REPOSITORY,
		'download_link' => $update ? $update->package : '',
		'requires'      => $update->requires ?? '',
		'tested'        => $update->tested ?? '',
		'requires_php'  => $update->requires_php ?? '',
		'sections'      => array(
			'description' => '<p>' . esc_html( $plugin['description'] ) . '</p>',
			'changelog'   => '<p><a href="' . esc_url( NABU_CONTENT_REPOSITORY . '/releases' ) . '">Was sich geändert hat, steht auf GitHub.</a></p>',
		),
	);
}
add_filter( 'plugins_api', 'nabu_content_plugin_information', 10, 3 );
