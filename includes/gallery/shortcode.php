<?php
/**
 * Galerie des jeux : shortcode [wareem_gallery].
 * Fonctionne sans JavaScript : les filtres sont de simples liens (?wareem_type=quiz).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function wareem_core_gallery_shortcode( $atts ) {
	$atts = shortcode_atts(
		array(
			'per_page' => 12,
		),
		$atts,
		'wareem_gallery'
	);

	wp_enqueue_style(
		'wareem-gallery',
		plugins_url( 'assets/gallery.css', WAREEM_CORE_FILE ),
		array(),
		WAREEM_CORE_VERSION
	);

	$types  = wareem_core_game_types();
	$active = '';
	if ( isset( $_GET['wareem_type'] ) ) {
		$requested = sanitize_key( wp_unslash( $_GET['wareem_type'] ) );
		if ( wareem_core_is_valid_game_type( $requested ) ) {
			$active = $requested;
		}
	}

	$query_args = array(
		'post_type'      => 'wareem_game',
		'post_status'    => 'publish',
		'posts_per_page' => max( 1, min( 48, (int) $atts['per_page'] ) ),
		'orderby'        => 'title',
		'order'          => 'ASC',
		'no_found_rows'  => true,
	);
	if ( '' !== $active ) {
		$query_args['meta_query'] = array(
			array(
				'key'   => 'wareem_game_type',
				'value' => $active,
			),
		);
	}

	$games = new WP_Query( $query_args );
	$base  = remove_query_arg( 'wareem_type' );

	ob_start();
	?>
	<div class="wareem-gallery">
		<nav class="wareem-gallery__filters" aria-label="Filtrer les jeux">
			<a class="wareem-gallery__filter<?php echo '' === $active ? ' is-active' : ''; ?>" href="<?php echo esc_url( $base ); ?>">Tous</a>
			<?php foreach ( $types as $slug => $label ) : ?>
				<a class="wareem-gallery__filter<?php echo $active === $slug ? ' is-active' : ''; ?>" href="<?php echo esc_url( add_query_arg( 'wareem_type', $slug, $base ) ); ?>"><?php echo esc_html( $label ); ?></a>
			<?php endforeach; ?>
		</nav>

		<?php if ( $games->have_posts() ) : ?>
			<ul class="wareem-gallery__grid">
				<?php
				while ( $games->have_posts() ) :
					$games->the_post();
					$type = get_post_meta( get_the_ID(), 'wareem_game_type', true );
					?>
					<li class="wareem-gallery__card">
						<?php if ( has_post_thumbnail() ) : ?>
							<a href="<?php the_permalink(); ?>" class="wareem-gallery__media">
								<?php the_post_thumbnail( 'medium', array( 'loading' => 'lazy', 'alt' => esc_attr( get_the_title() ) ) ); ?>
							</a>
						<?php endif; ?>
						<span class="wareem-gallery__type"><?php echo esc_html( $types[ $type ] ?? 'Jeu' ); ?></span>
						<h3 class="wareem-gallery__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
						<p class="wareem-gallery__excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 18 ) ); ?></p>
						<a class="wareem-gallery__cta" href="<?php the_permalink(); ?>">Jouer</a>
					</li>
				<?php endwhile; ?>
			</ul>
		<?php else : ?>
			<p class="wareem-gallery__empty">Aucun jeu pour le moment.</p>
		<?php endif; ?>
	</div>
	<?php
	wp_reset_postdata();

	return ob_get_clean();
}
