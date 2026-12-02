<?php
/**
 * Création et mise à jour des tables personnalisées (dbDelta).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function wareem_core_create_tables() {
	global $wpdb;
	require_once ABSPATH . 'wp-admin/includes/upgrade.php';

	$charset = $wpdb->get_charset_collate();

	$participations = $wpdb->prefix . 'wareem_participations';
	$contacts       = $wpdb->prefix . 'wareem_contacts';
	$events         = $wpdb->prefix . 'wareem_events';
	$orders         = $wpdb->prefix . 'wareem_orders';

	$sql = "CREATE TABLE {$participations} (
		id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
		game_id BIGINT UNSIGNED NOT NULL,
		created_at DATETIME NOT NULL,
		device_hash CHAR(64) NOT NULL,
		score INT NOT NULL DEFAULT 0,
		pseudonym VARCHAR(40) NOT NULL DEFAULT '',
		result VARCHAR(190) NOT NULL DEFAULT '',
		status VARCHAR(20) NOT NULL DEFAULT 'valid',
		PRIMARY KEY  (id),
		KEY game_score (game_id, score),
		KEY device_game (device_hash, game_id)
	) {$charset};

	CREATE TABLE {$contacts} (
		id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
		participation_id BIGINT UNSIGNED NOT NULL,
		contact_value VARCHAR(190) NOT NULL,
		consent_at DATETIME NOT NULL,
		consent_text_version VARCHAR(20) NOT NULL,
		deleted_at DATETIME NULL,
		PRIMARY KEY  (id),
		KEY participation_id (participation_id)
	) {$charset};

	CREATE TABLE {$events} (
		day DATE NOT NULL,
		game_id BIGINT UNSIGNED NOT NULL,
		event VARCHAR(20) NOT NULL,
		total BIGINT UNSIGNED NOT NULL DEFAULT 0,
		PRIMARY KEY  (day, game_id, event)
	) {$charset};

	CREATE TABLE {$orders} (
		id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
		game_id BIGINT UNSIGNED NOT NULL,
		amount INT UNSIGNED NOT NULL DEFAULT 0,
		status VARCHAR(20) NOT NULL DEFAULT 'pending',
		provider_ref VARCHAR(100) NOT NULL DEFAULT '',
		created_at DATETIME NOT NULL,
		PRIMARY KEY  (id),
		KEY game_id (game_id)
	) {$charset};";

	dbDelta( $sql );
	update_option( 'wareem_core_db_version', WAREEM_CORE_DB_VERSION );
}

function wareem_core_maybe_upgrade_db() {
	if ( get_option( 'wareem_core_db_version' ) !== WAREEM_CORE_DB_VERSION ) {
		wareem_core_create_tables();
	}
}
