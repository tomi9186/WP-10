<?php
/*
==========================================================================
 template-parts/content-none.php — "NIŠTA NIJE PRONAĐENO"
==========================================================================

ŠTO JE OVO?
Poruka koja se prikaže kad WordPress ne pronađe nijedan članak:
	- blog je još prazan (nema objavljenih članaka)
	- pretraga nema rezultata
	- kategorija ili oznaka nema članaka
Ovaj predložak već ima gotov kod (ispod komentara) koji prikazuje
različitu poruku za svaki slučaj.

KADA SE KORISTI?
index.php, archive.php i search.php ga učitavaju u dijelu "else"
(kad petlja nema članaka):
	get_template_part( 'template-parts/content', 'none' );

KAKO KORISTITI PRIMJERE?
Kopirajte primjer i zamijenite njime kod ispod ovog komentara,
ili samo promijenite tekstove u postojećem kodu.


--------------------------------------------------------------------------
1) GOTOVA PORUKA U BOOTSTRAP STILU — kopirajte cijeli blok
--------------------------------------------------------------------------
<section class="text-center py-5">

	<h1 class="h3 mb-3">Ništa nije pronađeno</h1>

	<?php if ( is_search() ) : ?>
		<p>Za pojam <strong><?php echo esc_html( get_search_query() ); ?></strong> nema rezultata. Pokušajte s drugom riječi.</p>
	<?php else : ?>
		<p>Ovdje još nema sadržaja.</p>
	<?php endif; ?>

	<div class="row justify-content-center my-4">
		<div class="col-md-6">
			<?php get_search_form(); ?>
		</div>
	</div>

	<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn btn-primary">Povratak na početnu</a>

</section>


--------------------------------------------------------------------------
2) GDJE SE NALAZIMO? (različita poruka za različite stranice)
--------------------------------------------------------------------------
is_home()      prazna blog stranica (još nema članaka)
is_search()    pretraga bez rezultata
is_archive()   prazna kategorija, oznaka ili arhiva

<?php if ( is_search() ) : ?>
	<p>Pretraga nema rezultata.</p>
<?php elseif ( is_archive() ) : ?>
	<p>U ovoj kategoriji još nema članaka.</p>
<?php else : ?>
	<p>Još nema objavljenih članaka.</p>
<?php endif; ?>


--------------------------------------------------------------------------
3) KORISNI DIJELOVI
--------------------------------------------------------------------------
Tražilica:
<?php get_search_form(); ?>

Poveznica na početnu:
<a href="<?php echo esc_url( home_url( '/' ) ); ?>">Povratak na početnu</a>

Traženi pojam:
<?php echo esc_html( get_search_query() ); ?>

Poveznica "Dodaj prvi članak" — vidi je samo prijavljeni autor:
<?php if ( current_user_can( 'publish_posts' ) ) : ?>
	<a href="<?php echo esc_url( admin_url( 'post-new.php' ) ); ?>" class="btn btn-success">Dodaj prvi članak</a>
<?php endif; ?>


Dokumentacija: https://developer.wordpress.org/themes/basics/conditional-tags/
@package IZM_2027
*/
?>

<section class="no-results not-found">
	<header class="page-header">
		<h1 class="page-title"><?php esc_html_e( 'Ništa nije pronađeno', 'izm' ); ?></h1>
	</header><!-- .page-header -->

	<div class="page-content">
		<?php
		if ( is_home() && current_user_can( 'publish_posts' ) ) :

			printf(
				'<p>' . wp_kses(
					/* translators: 1: link to WP admin new post page. */
					__( 'Spremni objaviti prvi članak? <a href="%1$s">Krenite ovdje</a>.', 'izm' ),
					array(
						'a' => array(
							'href' => array(),
						),
					)
				) . '</p>',
				esc_url( admin_url( 'post-new.php' ) )
			);

		elseif ( is_search() ) :
			?>

			<p><?php esc_html_e( 'Nažalost, nijedan rezultat ne odgovara vašoj pretrazi. Pokušajte s drugim pojmovima.', 'izm' ); ?></p>
			<?php
			get_search_form();

		else :
			?>

			<p><?php esc_html_e( 'Čini se da ne možemo pronaći ono što tražite. Pokušajte pretražiti stranicu.', 'izm' ); ?></p>
			<?php
			get_search_form();

		endif;
		?>
	</div><!-- .page-content -->
</section><!-- .no-results -->
