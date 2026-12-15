<?php
/*
==========================================================================
 single.php — POJEDINAČNI ČLANAK
==========================================================================

ŠTO JE OVO?
Predložak koji se prikazuje kad posjetitelj otvori JEDAN blog članak
(npr. vase-stranice.com/moj-prvi-clanak/). Prikazuje članak u cijelosti.

KAKO JE DATOTEKA SLOŽENA?
	get_header();    -> vrh stranice (header.php)
	...petlja...     -> ovdje je uvijek samo JEDAN članak
	get_footer();    -> dno stranice (footer.php)

GDJE UREĐUJEM IZGLED ČLANKA?
Naslov, sliku, tekst, datum i komentare uređujete u
template-parts/content.php. Ovdje uređujete samo raspored OKO članka
(npr. dodavanje bočne trake ili širinu stupca).

KAKO KORISTITI PRIMJERE?
Kopirajte primjer i zamijenite njime dio koda ispod ovog komentara
(između <main> i </main>).


--------------------------------------------------------------------------
1) PETLJA ZA JEDAN ČLANAK
--------------------------------------------------------------------------
Iako je članak samo jedan, WordPress i dalje koristi petlju — tek nakon
the_post() rade funkcije poput the_title() i the_content().

<?php while ( have_posts() ) : the_post(); ?>
	<?php get_template_part( 'template-parts/content', get_post_type() ); ?>
<?php endwhile; ?>


--------------------------------------------------------------------------
2) ČLANAK + BOČNA TRAKA (Bootstrap) — kopirajte cijeli blok
--------------------------------------------------------------------------
Članak zauzima 2/3 širine, bočna traka 1/3. Na mobitelu idu jedno
ispod drugog.

<div class="row">
	<div class="col-lg-8">
		<?php while ( have_posts() ) : the_post(); ?>
			<?php get_template_part( 'template-parts/content', get_post_type() ); ?>
		<?php endwhile; ?>
	</div>

	<div class="col-lg-4">
		<?php get_sidebar(); ?>
	</div>
</div>


--------------------------------------------------------------------------
3) ČLANAK UŽI I CENTRIRAN (ugodnije za čitanje)
--------------------------------------------------------------------------
<div class="row justify-content-center">
	<div class="col-lg-8">
		<?php while ( have_posts() ) : the_post(); ?>
			<?php get_template_part( 'template-parts/content', get_post_type() ); ?>
		<?php endwhile; ?>
	</div>
</div>


--------------------------------------------------------------------------
4) PRETHODNI / SLJEDEĆI ČLANAK
--------------------------------------------------------------------------
Stavite UNUTAR petlje, ispod get_template_part(...):

<?php
the_post_navigation(
	array(
		'prev_text' => '&larr; %title',
		'next_text' => '%title &rarr;',
	)
);
?>

(%title WordPress automatski zamijeni naslovom članka.)


--------------------------------------------------------------------------
5) KOMENTARI
--------------------------------------------------------------------------
Komentare učitajte UNUTAR petlje (ovdje ili u content.php):

<?php if ( comments_open() || get_comments_number() ) : ?>
	<?php comments_template(); ?>
<?php endif; ?>

Izgled komentara uređujete u comments.php.
Komentare uključujete u adminu: Postavke → Rasprava.


--------------------------------------------------------------------------
6) POSEBAN PREDLOŽAK ZA ODREĐENU VRSTU SADRŽAJA
--------------------------------------------------------------------------
WordPress traži predloške ovim redom:
	single-{tip}-{slug}.php -> single-{tip}.php -> single.php -> index.php
Npr. za vlastiti tip sadržaja "projekt" napravite single-projekt.php.


Dokumentacija: https://developer.wordpress.org/themes/basics/template-hierarchy/#single-post
@package IZM_2027
*/

get_header();
?>

	<main id="primary" class="site-main">

		<?php
		while ( have_posts() ) :
			the_post();

			get_template_part( 'template-parts/content', get_post_type() );

		endwhile;
		?>

	</main><!-- #main -->

<?php
get_footer();
