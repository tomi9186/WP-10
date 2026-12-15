<?php
/*
==========================================================================
 page.php — STATIČKA STRANICA
==========================================================================

ŠTO JE OVO?
Predložak za WordPress STRANICE (Pages), npr. "O nama", "Kontakt",
"Usluge". Stranice se razlikuju od članaka (Posts):
	- nemaju datum, kategorije ni oznake
	- ne pojavljuju se u listi blog članaka
	- mogu imati podstranice (roditelj -> dijete)

KAKO JE DATOTEKA SLOŽENA?
	get_header();    -> vrh stranice (header.php)
	...petlja...     -> uvijek samo JEDNA stranica
	get_footer();    -> dno stranice (footer.php)

GDJE UREĐUJEM IZGLED STRANICE?
Naslov, sliku i tekst uređujete u template-parts/content-page.php.
Ovdje uređujete samo raspored OKO sadržaja.

KAKO KORISTITI PRIMJERE?
Kopirajte primjer i zamijenite njime dio koda ispod ovog komentara
(između <main> i </main>).


--------------------------------------------------------------------------
1) PETLJA ZA JEDNU STRANICU
--------------------------------------------------------------------------
<?php while ( have_posts() ) : the_post(); ?>
	<?php get_template_part( 'template-parts/content', 'page' ); ?>
<?php endwhile; ?>

'page' u get_template_part znači: učitaj template-parts/content-page.php


--------------------------------------------------------------------------
2) STRANICA + BOČNA TRAKA (Bootstrap) — kopirajte cijeli blok
--------------------------------------------------------------------------
<div class="row">
	<div class="col-lg-8">
		<?php while ( have_posts() ) : the_post(); ?>
			<?php get_template_part( 'template-parts/content', 'page' ); ?>
		<?php endwhile; ?>
	</div>

	<div class="col-lg-4">
		<?php get_sidebar(); ?>
	</div>
</div>


--------------------------------------------------------------------------
3) POSEBAN IZGLED ZA JEDNU STRANICU (npr. samo za "Kontakt")
--------------------------------------------------------------------------
NAČIN A — po slugu (adresi) stranice:
Ako je adresa stranice vase-stranice.com/kontakt/, napravite datoteku
page-kontakt.php. WordPress će je automatski koristiti umjesto page.php.

Redoslijed kojim WordPress traži predložak:
	page-{slug}.php -> page-{id}.php -> page.php -> index.php

NAČIN B — predložak koji se bira u editoru:
Napravite novu datoteku (npr. predlozak-puna-sirina.php) i na sam vrh
stavite ovo:

<?php
// Template Name: Puna širina
get_header();
?>

	<main class="container-fluid">
		<?php while ( have_posts() ) : the_post(); ?>
			<?php get_template_part( 'template-parts/content', 'page' ); ?>
		<?php endwhile; ?>
	</main>

<?php
get_footer();

Zatim u editoru stranice desno: Stranica → Predložak → "Puna širina".


--------------------------------------------------------------------------
4) PROVJERA KOJA JE STRANICA OTVORENA
--------------------------------------------------------------------------
<?php if ( is_page( 'kontakt' ) ) : ?>
	<p>Ovo se vidi samo na stranici Kontakt.</p>
<?php endif; ?>

is_page( 'kontakt' ) — po slugu, is_page( 12 ) — po ID-u stranice.


Dokumentacija: https://developer.wordpress.org/themes/template-files-section/page-template-files/
@package IZM_2027
*/

get_header();
?>

	<main id="primary" class="site-main">

		<?php
		while ( have_posts() ) :
			the_post();

			get_template_part( 'template-parts/content', 'page' );

		endwhile;
		?>

	</main><!-- #main -->

<?php
get_footer();
