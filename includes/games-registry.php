<?php
/**
 * Registre des types de jeux (quiz, roue, grattage).
 * Ajouter un type ici suffit pour qu'il apparaisse dans la galerie.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function wareem_core_game_types() {
	return array(
		'quiz'     => 'Quiz',
		'wheel'    => 'Roue',
		'scratch'  => 'Grattage',
	);
}

function wareem_core_is_valid_game_type( $type ) {
	return array_key_exists( $type, wareem_core_game_types() );
}
