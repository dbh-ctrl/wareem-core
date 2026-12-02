<?php
/**
 * Version minimale des jeux classiques (quiz, roue, grattage).
 * Affichage sur la page du jeu, sans enregistrement de participation ni de score :
 * le moteur serveur arrive au Sprint 3.
 * ATTENTION : dans cette version, les bonnes réponses du quiz sont dans la page.
 * Ne pas lancer une vraie campagne avant le Sprint 3.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function wareem_core_quiz_questions() {
	return array(
		array(
			'q'       => 'Quelle est la capitale du Burkina Faso ?',
			'choices' => array( 'Bobo-Dioulasso', 'Ouagadougou', 'Koudougou' ),
			'answer'  => 1,
		),
		array(
			'q'       => 'Combien de régions compte le Burkina Faso ?',
			'choices' => array( '13', '16', '18' ),
			'answer'  => 0,
		),
		array(
			'q'       => 'De quelle couleur est l\'étoile du drapeau du Burkina Faso ?',
			'choices' => array( 'Blanche', 'Jaune', 'Verte' ),
			'answer'  => 1,
		),
	);
}

function wareem_core_game_markup( $type ) {
	switch ( $type ) {
		case 'quiz':
			return wareem_core_quiz_markup();
		case 'wheel':
			return wareem_core_wheel_markup();
		case 'scratch':
			return wareem_core_scratch_markup();
	}
	return '';
}

function wareem_core_quiz_markup() {
	ob_start();
	?>
	<div class="wareem-game wareem-game--quiz" data-wareem-game="quiz">
		<p class="wareem-game__hint">Répondez aux questions, puis découvrez votre score.</p>
		<?php foreach ( wareem_core_quiz_questions() as $i => $question ) : ?>
			<fieldset class="wareem-game__question" data-answer="<?php echo (int) $question['answer']; ?>" hidden>
				<legend><?php echo esc_html( $question['q'] ); ?></legend>
				<?php foreach ( $question['choices'] as $j => $choice ) : ?>
					<button type="button" class="wareem-game__choice" data-choice="<?php echo (int) $j; ?>"><?php echo esc_html( $choice ); ?></button>
				<?php endforeach; ?>
			</fieldset>
		<?php endforeach; ?>
		<p class="wareem-game__result" hidden></p>
		<button type="button" class="wareem-game__next" hidden>Question suivante</button>
		<noscript><p class="wareem-game__noscript">Activez JavaScript pour jouer.</p></noscript>
	</div>
	<?php
	return ob_get_clean();
}

function wareem_core_wheel_markup() {
	$segments = array( 'Bravo', 'Merci', 'Encore un tour', 'Partagez !' );
	ob_start();
	?>
	<div class="wareem-game wareem-game--wheel" data-wareem-game="wheel">
		<p class="wareem-game__hint">Tournez la roue pour participer.</p>
		<div class="wareem-game__wheel-wrap">
			<div class="wareem-game__wheel" data-segments="<?php echo esc_attr( implode( '|', $segments ) ); ?>"></div>
		</div>
		<button type="button" class="wareem-game__spin">Tourner la roue</button>
		<p class="wareem-game__result" hidden></p>
		<noscript><p class="wareem-game__noscript">Activez JavaScript pour jouer.</p></noscript>
	</div>
	<?php
	return ob_get_clean();
}

function wareem_core_scratch_markup() {
	ob_start();
	?>
	<div class="wareem-game wareem-game--scratch" data-wareem-game="scratch">
		<p class="wareem-game__hint">Grattez la carte pour découvrir votre message.</p>
		<div class="wareem-game__scratch-wrap">
			<p class="wareem-game__reveal">Bravo, vous avez participé.</p>
			<canvas class="wareem-game__canvas" width="300" height="180" aria-label="Carte à gratter"></canvas>
		</div>
		<noscript><p class="wareem-game__noscript">Activez JavaScript pour jouer.</p></noscript>
	</div>
	<?php
	return ob_get_clean();
}

function wareem_core_append_game_to_content( $content ) {
	if ( ! is_singular( 'wareem_game' ) || ! in_the_loop() || ! is_main_query() ) {
		return $content;
	}
	$type = sanitize_key( get_post_meta( get_the_ID(), 'wareem_game_type', true ) );
	if ( ! wareem_core_is_valid_game_type( $type ) ) {
		return $content;
	}
	return $content . wareem_core_game_markup( $type );
}

function wareem_core_enqueue_game_assets() {
	if ( ! is_singular( 'wareem_game' ) ) {
		return;
	}
	wp_enqueue_style( 'wareem-games', plugins_url( 'assets/games.css', WAREEM_CORE_FILE ), array(), WAREEM_CORE_VERSION );
	wp_enqueue_script( 'wareem-games', plugins_url( 'assets/games.js', WAREEM_CORE_FILE ), array(), WAREEM_CORE_VERSION, true );
}
