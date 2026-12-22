<?php
/**
 * Plugin Name:       NABU Unofficial
 * Plugin URI:        https://github.com/rovo89/nabu-wp-unofficial
 * Description:       Termine mit Berichten, Gruppendaten, Meldungen der NABU-Verbände, Bildnachweise und weitere Zusatzfelder für die Website einer NABU-Gruppe, dazu ein Seitengerüst auf Knopfdruck. Gehört zum Theme „NABU Unofficial“ und ist ein eigenes Plugin, damit die Inhalte einen Theme-Wechsel überleben.
 * Version:           1.2.0
 * Requires at least: 6.9
 * Requires PHP:      7.4
 * Author:            Robert Vollmer
 * Author URI:        https://github.com/rovo89
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       nabu-unofficial-plugin
 * Update URI:        https://github.com/rovo89/nabu-wp-unofficial
 *
 * @package nabu-unofficial-plugin
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Up to 1.1.0 the plugin was called nabu-unofficial-content, with the same
// functions inside: both at once would be a fatal error. While the old copy is
// loaded, this one only switches it off and takes over with the next request.
// The content stays; the old copy can be deleted.
if ( function_exists( 'nabu_content_activate' ) ) {
	require_once ABSPATH . 'wp-admin/includes/plugin.php';
	deactivate_plugins( 'nabu-unofficial-content/nabu-unofficial-content.php', true );
	update_option( 'nabu_group_flush_rewrite', '1' );
	return;
}

require_once __DIR__ . '/inc/group.php';
require_once __DIR__ . '/inc/post-types.php';
require_once __DIR__ . '/inc/event-permalinks.php';
require_once __DIR__ . '/inc/events-page.php';
require_once __DIR__ . '/inc/event-meta.php';
require_once __DIR__ . '/inc/event-report.php';
require_once __DIR__ . '/inc/association-news.php';
require_once __DIR__ . '/inc/image-credit-field.php';
require_once __DIR__ . '/inc/featured-image-fields.php';
require_once __DIR__ . '/inc/subtitle-field.php';
require_once __DIR__ . '/inc/meta-description.php';
require_once __DIR__ . '/inc/updates.php';

if ( is_admin() || ( defined( 'WP_CLI' ) && WP_CLI ) ) {
	require_once __DIR__ . '/inc/scaffold.php';
	require_once __DIR__ . '/inc/scaffold-page.php';
}

/**
 * Build the rewrite rules of the events archive on the next request. Not in
 * this one: while the plugin is being activated, the theme's fallback of
 * nabu_group_get() may be in charge, which knows only the default address.
 */
function nabu_plugin_activate() {
	update_option( 'nabu_group_flush_rewrite', '1' );
}
register_activation_hook( __FILE__, 'nabu_plugin_activate' );

/**
 * Drop the rewrite rules of the events archive. The content stays.
 */
function nabu_plugin_deactivate() {
	unregister_post_type( 'nabu_event' );
	flush_rewrite_rules();
}
register_deactivation_hook( __FILE__, 'nabu_plugin_deactivate' );
