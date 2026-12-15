<?php
/*
==========================================================================
 index.php — GLAVNI (ZADANI) PREDLOŽAK
==========================================================================

ŠTO JE OVO?
Najvažniji predložak teme i jedan od dva OBAVEZNA (drugi je style.css).
WordPress ga koristi kao "rezervu": ako za neku stranicu ne postoji
specifičniji predložak (single.php, page.php, archive.php...), prikazat
će se index.php.

KADA SE KORISTI?
- Blog stranica s listom članaka (ako ne postoji home.php)
- Početna stranica (ako ne postoji front-page.php)
- Sve ostalo za što nema posebnog predloška

KAKO JE DATOTEKA SLOŽENA?
	get_header();    -> učitava header.php (vrh stranice)
	...petlja...     -> ispisuje članke jedan po jedan
	get_footer();    -> učitava footer.php (dno stranice)

Izgled JEDNOG članka u listi ne uređujete ovdje, nego u
template-parts/content.php. Ovdje uređujete ono OKO članaka
(naslov, raspored u stupce, paginaciju).


--------------------------------------------------------------------------
1) ŠTO JE "PETLJA" (THE LOOP)?
--------------------------------------------------------------------------
Petlja je srce svakog WordPress predloška. Prolazi kroz sve pronađene
članke i za svaki nešto ispiše. Objašnjenje red po red:

<?php if ( have_posts() ) : ?>              ima li uopće članaka?
	<?php while ( have_posts() ) : ?>       dok ima članaka...
		<?php the_post(); ?>                pripremi sljedeći članak
		<?php get_template_part( 'template-parts/content', get_post_type() ); ?>
		                                    ...i prikaži ga (content.php)
	<?php endwhile; ?>                      kraj petlje
<?php else : ?>                             nema članaka:
	<?php get_template_part( 'template-parts/content', 'none' ); ?>
<?php endif; ?>

Nakon the_post() možete koristiti funkcije poput the_title(),
the_content(), the_permalink() — one uvijek prikazuju TRENUTNI članak.


--------------------------------------------------------------------------
2) ČLANCI U BOOTSTRAP STUPCIMA (3 u redu) — kopirajte cijeli blok
--------------------------------------------------------------------------
Zamijenite postojeću petlju ispod ovim kodom. Tada u content.php
napravite Bootstrap karticu (card) — primjer je u content-loop.php.

<?php if ( have_posts() ) : ?>
	<div class="row g-4">
		<?php while ( have_posts() ) : the_post(); ?>
			<div class="col-md-6 col-lg-4">
				<?php get_template_part( 'template-parts/content', get_post_type() ); ?>
			</div>
		<?php endwhile; ?>
	</div>

	<?php the_posts_pagination(); ?>
<?php else : ?>
	<?php get_template_part( 'template-parts/content', 'none' ); ?>
<?php endif; ?>


--------------------------------------------------------------------------
3) NAVIGACIJA KROZ STRANICE ČLANAKA
--------------------------------------------------------------------------
Koliko članaka po stranici — admin: Postavke → Čitanje.

Samo "Stariji / Noviji članci":
<?php the_posts_navigation(); ?>

Brojevi stranica (1, 2, 3...):
<?php
the_posts_pagination(
	array(
		'prev_text' => '&larr; Prethodna',
		'next_text' => 'Sljedeća &rarr;',
	)
);
?>


--------------------------------------------------------------------------
4) NASLOV BLOG STRANICE
--------------------------------------------------------------------------
Ispisuje naziv stranice koja je u Postavke → Čitanje odabrana kao
"Stranica s objavama":
<?php single_post_title( '<h1 class="mb-4">', '</h1>' ); ?>


--------------------------------------------------------------------------
5) KORISNE PROVJERE (gdje se trenutno nalazimo?)
--------------------------------------------------------------------------
is_front_page()   početna stranica weba
is_home()         stranica s listom blog članaka
is_single()       pojedinačni članak
is_page()         statička stranica
is_archive()      arhiva (kategorija, oznaka, datum...)
is_search()       rezultati pretrage

Primjer:
<?php if ( is_home() ) : ?>
	<p>Dobrodošli na naš blog!</p>
<?php endif; ?>


--------------------------------------------------------------------------
6) STRANICA S BOČNOM TRAKOM (sidebar)
--------------------------------------------------------------------------
<div class="row">
	<div class="col-lg-8">
		... ovdje ide petlja ...
	</div>
	<div class="col-lg-4">
		<?php get_sidebar(); ?>
	</div>
</div>


Dokumentacija: https://developer.wordpress.org/themes/basics/the-loop/
@package IZM_2027
*/

get_header();
?>

	<main id="primary" class="site-main">

		<?php
		if ( have_posts() ) :

			if ( is_home() && ! is_front_page() ) :
				?>
				<header>
					<h1 class="page-title screen-reader-text"><?php single_post_title(); ?></h1>
				</header>
				<?php
			endif;

			/* Petlja kroz sve pronađene objave */
			while ( have_posts() ) :
				the_post();

				/*
				 * Učitava template-part za prikaz sadržaja.
				 * Za članke (post) koristi: template-parts/content.php
				 */
				get_template_part( 'template-parts/content', get_post_type() );

			endwhile;

			the_posts_navigation();

		else :

			/* Nema objava — prikaži poruku "ništa nije pronađeno" */
			get_template_part( 'template-parts/content', 'none' );

		endif;
		?>

	</main><!-- #main -->

<?php
get_footer();
