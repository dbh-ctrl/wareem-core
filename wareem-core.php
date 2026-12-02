<?php
/**
 * Plugin Name: WAREEM Core
 * Description: Cœur du plugin WAREEM : jeux, participations, classements, consentement et exports.
 * Version: 0.2.0
 * Requires at least: 6.2
 * Requires PHP: 8.0
 * Author: DBH (Deep Business Hub)
 * Text Domain: wareem-core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'WAREEM_CORE_VERSION', '0.2.0' );
define( 'WAREEM_CORE_FILE', __FILE__ );
define( 'WAREEM_CORE_DIR', plugin_dir_path( __FILE__ ) );
define( 'WAREEM_CORE_DB_VERSION', '1' );

require_once WAREEM_CORE_DIR . 'includes/install.php';
require_once WAREEM_CORE_DIR . 'includes/post-types.php';
require_once WAREEM_CORE_DIR . 'includes/meta.php';
require_once WAREEM_CORE_DIR . 'includes/games-registry.php';
require_once WAREEM_CORE_DIR . 'includes/gallery/shortcode.php';
require_once WAREEM_CORE_DIR . 'includes/games/render.php';

register_activation_hook( __FILE__, 'wareem_core_activate' );
register_deactivation_hook( __FILE__, 'wareem_core_deactivate' );

add_action( 'init', 'wareem_core_register_post_types' );
add_action( 'init', 'wareem_core_register_meta' );
add_action( 'init', 'wareem_core_register_shortcodes' );
add_filter( 'the_content', 'wareem_core_append_game_to_content', 20 );
add_action( 'wp_enqueue_scripts', 'wareem_core_enqueue_game_assets' );
add_action( 'plugins_loaded', 'wareem_core_maybe_upgrade_db' );

function wareem_core_activate() {
	wareem_core_create_tables();
	wareem_core_register_post_types();
	flush_rewrite_rules();
}

function wareem_core_deactivate() {
	flush_rewrite_rules();
}

function wareem_core_register_shortcodes() {
	add_shortcode( 'wareem_gallery', 'wareem_core_gallery_shortcode' );
}
