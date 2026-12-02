<?php
/**
 * Types de contenu : campagnes (wareem_game) et marques clientes (wareem_brand).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function wareem_core_register_post_types() {
	register_post_type(
		'wareem_game',
		array(
			'labels'       => array(
				'name'          => 'Jeux',
				'singular_name' => 'Jeu',
				'add_new_item'  => 'Ajouter un jeu',
				'edit_item'     => 'Modifier le jeu',
			),
			'public'       => true,
			'show_in_rest' => true,
			'supports'     => array( 'title', 'editor', 'thumbnail', 'custom-fields' ),
			'has_archive'  => 'jeux',
			'rewrite'      => array( 'slug' => 'jeu' ),
			'menu_icon'    => 'dashicons-games',
		)
	);

	register_post_type(
		'wareem_brand',
		array(
			'labels'       => array(
				'name'          => 'Marques',
				'singular_name' => 'Marque',
			),
			'public'       => false,
			'show_ui'      => true,
			'show_in_rest' => false,
			'supports'     => array( 'title' ),
			'menu_icon'    => 'dashicons-store',
		)
	);
}
