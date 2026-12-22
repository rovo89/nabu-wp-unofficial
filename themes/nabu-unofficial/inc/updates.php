<?php
/**
 * Updates of the theme from its GitHub releases, through WordPress' own
 * update screens: the `Update URI` header sends the check here instead of to
 * wordpress.org. Whether updates install themselves is the site's choice,
 * as for any theme.
 *
 * The plugin looks for its own updates (inc/updates.php there), so that each
 * gets them while the other is inactive.
 *
 * @package nabu-unofficial
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const NABU_THEME_REPOSITORY = 'https://github.com/rovo89/nabu-wp-unofficial';

/**
 * Answer the update check. WordPress asks for every theme with an update
 * address on github.com and caches the result.
 *
 * The version comes from the update.json that .github/workflows/release.yml
 * attaches to the latest release. A plain download, not GitHub's API: that
 * one allows only a few requests per hour and address, and many sites share
 * a hoster's.
 *
 * @param array|false $update     Update data so far.
 * @param array       $theme_data Theme headers.
 * @param string      $stylesheet Theme directory.
 * @return array|false
 */
function nabu_theme_check_update( $update, $theme_data, $stylesheet ) {
	if ( NABU_THEME_REPOSITORY !== $theme_data['UpdateURI'] ) {
		return $update;
	}

	$response = wp_safe_remote_get( NABU_THEME_REPOSITORY . '/releases/latest/download/update.json', array( 'timeout' => 10 ) );
	if ( 200 !== wp_remote_retrieve_response_code( $response ) ) {
		return $update;
	}

	$release = json_decode( wp_remote_retrieve_body( $response ), true );
	if ( ! is_array( $release ) || ! preg_match( '/^\d+(\.\d+)+$/', (string) ( $release['version'] ?? '' ) ) ) {
		return $update;
	}

	return array(
		'theme'        => $stylesheet,
		'version'      => $release['version'],
		'url'          => admin_url( 'admin-post.php?action=nabu_theme_release' ),
		'package'      => NABU_THEME_REPOSITORY . '/releases/download/v' . $release['version'] . '/nabu-unofficial-theme.zip',
		'requires'     => $release['requires'] ?? '',
		'tested'       => $release['tested'] ?? '',
		'requires_php' => $release['requires_php'] ?? '',
	);
}
add_filter( 'update_themes_github.com', 'nabu_theme_check_update', 10, 3 );

/**
 * The details window of an update. WordPress shows the address in a frame,
 * which GitHub refuses, so the frame gets a link.
 */
function nabu_theme_release_page() {
	if ( ! current_user_can( 'update_themes' ) ) {
		wp_die( esc_html__( 'Sie haben keine Berechtigung für diese Seite.', 'nabu-unofficial' ), 403 );
	}

	wp_die(
		'<h1>NABU Unofficial</h1><p><a href="' . esc_url( NABU_THEME_REPOSITORY . '/releases' ) . '" target="_blank" rel="noopener">Was sich geändert hat, steht auf GitHub.</a></p>',
		'NABU Unofficial',
		array( 'response' => 200 )
	);
}
add_action( 'admin_post_nabu_theme_release', 'nabu_theme_release_page' );
