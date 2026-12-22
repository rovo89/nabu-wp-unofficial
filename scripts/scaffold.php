<?php
/**
 * Site scaffold from the command line, for every group, test instance and
 * production alike:
 *
 *   wp eval-file scripts/scaffold.php [path/to/group.json]
 *
 * The same as the button on Settings → NABU Gruppe; the scaffold itself is
 * nabu_scaffold_run() in the plugin (inc/scaffold.php), which this script
 * also hands its helpers to scripts/demo-content.php.
 *
 * What the command line adds is the group data: the first argument, else
 * group.json next to this script, else — on a site without group settings —
 * group.example.json is written over Settings → NABU Gruppe, and site_title
 * and site_tagline over the site's title and tagline.
 *
 * @package nabu-unofficial-content
 */

if ( ! defined( 'WP_CLI' ) || ! WP_CLI ) {
	exit( 1 );
}

if ( ! function_exists( 'nabu_scaffold_run' ) ) {
	WP_CLI::error( 'Plugin "NABU Unofficial: Inhalte" is not active.' );
}

$nabu_group_file = '';
if ( ! empty( $args[0] ) ) {
	$nabu_group_file = $args[0];
} elseif ( file_exists( __DIR__ . '/group.json' ) ) {
	$nabu_group_file = __DIR__ . '/group.json';
} elseif ( ! get_option( 'nabu_group' ) ) {
	$nabu_group_file = __DIR__ . '/group.example.json';
}

$nabu_group_data = array();
if ( $nabu_group_file && file_exists( $nabu_group_file ) ) {
	$nabu_group_data = json_decode( (string) file_get_contents( $nabu_group_file ), true );
	$nabu_group_data = is_array( $nabu_group_data ) ? $nabu_group_data : array();
	WP_CLI::log( 'Group data from ' . basename( $nabu_group_file ) . '.' );
} elseif ( $nabu_group_file ) {
	WP_CLI::warning( "$nabu_group_file not found — the group settings stay as they are." );
}

nabu_scaffold_run( $nabu_group_data );

WP_CLI::success( 'Scaffold done.' );
