<?php
/*
==========================================================================
 search.php — REZULTATI PRETRAGE
==========================================================================

ŠTO JE OVO?
Stranica koja se prikaže kad posjetitelj nešto upiše u tražilicu
i pritisne Enter. Prikazuje sve članke i stranice koje sadrže
traženi pojam.

KADA SE KORISTI?
Kad adresa izgleda ovako: vase-stranice.com/?s=trazeni-pojam
(?s= znači "search" — sve iza toga je traženi pojam.)

KAKO JE DATOTEKA SLOŽENA?
	get_header();           -> vrh stranice
	naslov                  -> "Rezultati pretrage za: ..."
	...petlja rezultata...  -> svaki rezultat prikazuje content-search.php
	get_sidebar();          -> bočna traka
	get_footer();           -> dno stranice

GDJE UREĐUJEM IZGLED JEDNOG REZULTATA?
U template-parts/content-search.php.
Poruku kad NEMA rezultata uređujete u template-parts/content-none.php.

KAKO KORISTITI PRIMJERE?
Kopirajte primjer i zamijenite njime odgovarajući dio koda ispod
ovog komentara.


--------------------------------------------------------------------------
1) TRAŽENI POJAM I BROJ REZULTATA
--------------------------------------------------------------------------
Pojam koji je posjetitelj upisao:
<?php echo esc_html( get_search_query() ); ?>

Broj pronađenih rezultata:
<?php global $wp_query; ?>
<p>Pronađeno rezultata: <?php echo (int) $wp_query->found_posts; ?></p>

Gotov naslov:
<h1 class="mb-4">Rezultati za: <em><?php echo esc_html( get_search_query() ); ?></em></h1>

NAPOMENA: get_search_query() uvijek ispisujte kroz esc_html() — to je
tekst koji je upisao posjetitelj i ne smije se ispisati "sirov".


--------------------------------------------------------------------------
2) OBRAZAC ZA PRETRAGU
--------------------------------------------------------------------------
WordPressov gotov obrazac (radi bilo gdje: header, sidebar, 404...):
<?php get_search_form(); ?>

Vlastiti obrazac s Bootstrap stilom — kopirajte cijeli blok:
<form role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>" class="d-flex mb-4">
	<input type="search" name="s" class="form-control me-2" placeholder="Pretraži..." value="<?php echo esc_attr( get_search_query() ); ?>">
	<button type="submit" class="btn btn-primary">Traži</button>
</form>

VAŽNO: polje mora imati name="s", inače WordPress neće znati da je
to pretraga.


--------------------------------------------------------------------------
3) PETLJA REZULTATA
--------------------------------------------------------------------------
<?php if ( have_posts() ) : ?>
	<?php while ( have_posts() ) : the_post(); ?>
		<?php get_template_part( 'template-parts/content', 'search' ); ?>
	<?php endwhile; ?>

	<?php the_posts_pagination(); ?>
<?php else : ?>
	<?php get_template_part( 'template-parts/content', 'none' ); ?>
<?php endif; ?>


--------------------------------------------------------------------------
4) REZULTATI + BOČNA TRAKA (Bootstrap)
--------------------------------------------------------------------------
Na dnu ove datoteke get_sidebar() se poziva IZVAN <main>, pa se bočna
traka prikazuje ispod rezultata. Za prikaz sa strane:

<div class="row">
	<div class="col-lg-8">
		... naslov i petlja rezultata ...
	</div>
	<div class="col-lg-4">
		<?php get_sidebar(); ?>
	</div>
</div>

(i tada obrišite get_sidebar(); s dna datoteke).


Dokumentacija: https://developer.wordpress.org/themes/basics/template-hierarchy/#search-result
@package IZM_2027
*/

get_header();
?>

	<main id="primary" class="site-main">

		<?php if ( have_posts() ) : ?>

			<header class="page-header">
				<h1 class="page-title">
					<?php
					printf(
						/* translators: %s: search query. */
						esc_html__( 'Rezultati pretrage za: %s', 'izm' ),
						'<span>' . get_search_query() . '</span>'
					);
					?>
				</h1>
			</header><!-- .page-header -->

			<?php
			while ( have_posts() ) :
				the_post();

				get_template_part( 'template-parts/content', 'search' );

			endwhile;

			the_posts_navigation();

		else :

			get_template_part( 'template-parts/content', 'none' );

		endif;
		?>

	</main><!-- #main -->

<?php
get_sidebar();
get_footer();
