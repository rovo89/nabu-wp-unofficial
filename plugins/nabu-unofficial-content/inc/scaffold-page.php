<?php
/**
 * The scaffold in the back end: a box on Settings → NABU Gruppe with the
 * button that runs nabu_scaffold_run(), a notice on a site that has none
 * yet, and the plugins the theme is meant to run with.
 *
 * @package nabu-unofficial-content
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Plugins from wordpress.org the theme is meant to run with; it works
 * without them.
 *
 * @return array[] Keyed by slug: name, file and what it is for.
 */
function nabu_scaffold_recommended_plugins() {
	return array(
		'wp-nested-pages' => array(
			'name' => 'Nested Pages',
			'file' => 'wp-nested-pages/nestedpages.php',
			'for'  => 'den Seitenbaum zum Ziehen; die Navigation folgt seiner Reihenfolge',
		),
		'embed-privacy'   => array(
			'name' => 'Embed Privacy',
			'file' => 'embed-privacy/embed-privacy.php',
			'for'  => 'Karten und Videos erst nach einem Klick; ohne das Plugin zeigen Termine keine Karte',
		),
		'safe-svg'        => array(
			'name' => 'Safe SVG',
			'file' => 'safe-svg/safe-svg.php',
			'for'  => 'das NABU-Logo als SVG in der Mediathek',
		),
	);
}

/**
 * Why the scaffold cannot run yet: the front page comes from a pattern of
 * the theme.
 *
 * @return string Empty when it can run.
 */
function nabu_scaffold_blocker() {
	if ( 'nabu-unofficial' !== get_template() ) {
		return 'Das Seitengerüst braucht das Theme „NABU Unofficial“. Bitte zuerst unter Design → Themes aktivieren.';
	}

	return '';
}

/**
 * The button that runs the scaffold.
 *
 * @param string $label Button text.
 * @param bool   $primary Primary or secondary button.
 */
function nabu_scaffold_button( $label, $primary = true ) {
	echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '">';
	echo '<input type="hidden" name="action" value="nabu_scaffold">';
	wp_nonce_field( 'nabu_scaffold' );
	submit_button( $label, $primary ? 'primary' : 'secondary', 'submit', false );
	echo '</form>';
}

/**
 * The box below the group settings.
 */
function nabu_scaffold_render_box() {
	$done    = (int) get_option( 'nabu_scaffold_done' );
	$blocker = nabu_scaffold_blocker();

	echo '<hr><h2 id="seitengeruest">Seitengerüst</h2>';
	echo '<p>Legt die Seiten an, die jede Gruppen-Website braucht: Startseite, Über uns, Aktuelles, Termine, Aktivitäten, Mitmachen, Kontakt, Impressum und Datenschutzerklärung – mit Platzhaltertexten, die die Gruppendaten oben einsetzen. Dazu Startseite und Beitragsseite, Permalinks, Zeitzone und Datumsformat.</p>';
	echo '<p>Es legt nur an, was fehlt: Seiten, die es unter derselben Adresse schon gibt, und Einstellungen, die schon jemand gesetzt hat, bleiben, wie sie sind. Ein zweiter Klick schadet also nicht und ergänzt gelöschte Seiten.</p>';

	if ( $done ) {
		printf(
			'<p>Zuletzt ausgeführt am %s.</p>',
			esc_html( wp_date( get_option( 'date_format' ) . ', ' . get_option( 'time_format' ), $done ) )
		);
	}

	if ( $blocker ) {
		echo '<p><strong>' . esc_html( $blocker ) . '</strong></p>';
	} else {
		echo '<div style="margin:1em 0 2em">';
		nabu_scaffold_button( $done ? 'Fehlende Seiten ergänzen' : 'Seitengerüst anlegen', ! $done );
		echo '</div>';
	}

	echo '<h2>Empfohlene Plugins</h2><p>Das Theme läuft auch ohne sie.</p><ul style="list-style:disc;padding-left:1.5em">';
	foreach ( nabu_scaffold_recommended_plugins() as $slug => $plugin ) {
		if ( is_plugin_active( $plugin['file'] ) ) {
			$state = 'aktiv';
		} elseif ( file_exists( WP_PLUGIN_DIR . '/' . $plugin['file'] ) ) {
			$state = '<a href="' . esc_url( admin_url( 'plugins.php' ) ) . '">installiert, nicht aktiv</a>';
		} else {
			$state = '<a href="' . esc_url( admin_url( 'plugin-install.php?tab=plugin-information&plugin=' . $slug . '&TB_iframe=true&width=772&height=600' ) ) . '" class="thickbox open-plugin-details-modal">installieren</a>';
		}
		printf(
			'<li><strong>%s</strong> – %s: %s</li>',
			esc_html( $plugin['name'] ),
			esc_html( $plugin['for'] ),
			wp_kses(
				$state,
				array(
					'a' => array(
						'href'  => array(),
						'class' => array(),
					),
				)
			)
		);
	}
	echo '</ul>';
	add_thickbox();
}

/**
 * Run the scaffold from the button, then show what it did.
 */
function nabu_scaffold_handle_request() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Sie haben keine Berechtigung für diese Aktion.', 'nabu-unofficial-content' ), 403 );
	}
	check_admin_referer( 'nabu_scaffold' );

	$blocker = nabu_scaffold_blocker();
	if ( $blocker ) {
		$messages = array(
			array(
				'message' => $blocker,
				'level'   => 'warning',
			),
		);
	} else {
		nabu_scaffold_run();
		$messages = nabu_scaffold_log();
	}

	set_transient( 'nabu_scaffold_result_' . get_current_user_id(), $messages, 10 * MINUTE_IN_SECONDS );
	wp_safe_redirect( admin_url( 'options-general.php?page=nabu_group#seitengeruest' ) );
	exit;
}
add_action( 'admin_post_nabu_scaffold', 'nabu_scaffold_handle_request' );

/**
 * What the last run did, once, on the settings page; and on a site without
 * a scaffold, on every other screen, the offer to build one.
 */
function nabu_scaffold_admin_notice() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$screen      = get_current_screen();
	$on_settings = $screen && 'settings_page_nabu_group' === $screen->id;

	if ( $on_settings ) {
		$key      = 'nabu_scaffold_result_' . get_current_user_id();
		$messages = get_transient( $key );
		if ( ! is_array( $messages ) ) {
			return;
		}
		delete_transient( $key );

		$warnings = wp_list_filter( $messages, array( 'level' => 'warning' ) );
		echo '<div class="notice ' . ( $warnings ? 'notice-warning' : 'notice-success' ) . ' is-dismissible"><p><strong>Seitengerüst: ';
		echo $messages ? 'erledigt.' : 'Es war schon alles da.';
		echo '</strong></p>';
		if ( $messages ) {
			echo '<ul style="list-style:disc;padding-left:1.5em">';
			foreach ( $messages as $entry ) {
				echo '<li>' . esc_html( $entry['message'] ) . '</li>';
			}
			echo '</ul>';
		}
		echo '<p><a href="' . esc_url( home_url( '/' ) ) . '">Website ansehen</a> · <a href="' . esc_url( admin_url( 'edit.php?post_type=page' ) ) . '">Seiten bearbeiten</a></p></div>';
		return;
	}

	// Only on a site that never had one: no scaffold run, no static front page.
	if ( get_option( 'nabu_scaffold_done' ) || 'page' === get_option( 'show_on_front' ) ) {
		return;
	}

	echo '<div class="notice notice-info"><p><strong>NABU Unofficial:</strong> Die Website hat noch keine Seiten. Das Seitengerüst legt Startseite, Über uns, Termine, Kontakt, Impressum und die übrigen Seiten der Navigation an. ';
	echo '<a href="' . esc_url( admin_url( 'options-general.php?page=nabu_group#seitengeruest' ) ) . '">Was genau?</a></p>';
	$blocker = nabu_scaffold_blocker();
	if ( $blocker ) {
		echo '<p>' . esc_html( $blocker ) . ' <a href="' . esc_url( admin_url( 'themes.php' ) ) . '">Zu den Themes</a></p>';
	} else {
		echo '<div style="margin:0.5em 0 1em">';
		nabu_scaffold_button( 'Seitengerüst anlegen' );
		echo '</div>';
	}
	echo '</div>';
}
add_action( 'admin_notices', 'nabu_scaffold_admin_notice' );
