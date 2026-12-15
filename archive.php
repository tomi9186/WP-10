<?php
/*
==========================================================================
 archive.php — ARHIVA (LISTA ČLANAKA PO KATEGORIJI, OZNACI, DATUMU...)
==========================================================================

ŠTO JE OVO?
Prikazuje listu članaka koji pripadaju nečemu zajedničkom:
	- kategoriji        npr. vase-stranice.com/category/novosti/
	- oznaci (tagu)     npr. vase-stranice.com/tag/tehnologija/
	- datumu            npr. vase-stranice.com/2027/06/
	- autoru            npr. vase-stranice.com/author/ivan/

Do arhive posjetitelj obično dođe klikom na naziv kategorije ili oznake
ispod članka.

KAKO JE DATOTEKA SLOŽENA?
	get_header();          -> vrh stranice
	naslov arhive          -> npr. "Kategorija: Novosti"
	...petlja članaka...   -> svaki članak prikazuje content-loop.php
	paginacija             -> stranice 1, 2, 3...
	get_footer();          -> dno stranice

GDJE UREĐUJEM IZGLED JEDNOG ČLANKA U LISTI?
U template-parts/content-loop.php (naslov, slika, kratki opis,
"Pročitaj više").

KAKO KORISTITI PRIMJERE?
Kopirajte primjer i zamijenite njime odgovarajući dio koda ispod
ovog komentara (između <main> i </main>).


--------------------------------------------------------------------------
1) NASLOV I OPIS ARHIVE
--------------------------------------------------------------------------
Naslov (npr. "Kategorija: Novosti"):
<?php the_archive_title( '<h1 class="page-title">', '</h1>' ); ?>

Opis kategorije (upisuje se u adminu: Članci → Kategorije → Uredi):
<?php the_archive_description( '<div class="archive-description">', '</div>' ); ?>

Samo naziv kategorije, bez riječi "Kategorija:":
<h1><?php single_cat_title(); ?></h1>

Samo naziv oznake, bez riječi "Oznaka:":
<h1><?php single_tag_title(); ?></h1>


--------------------------------------------------------------------------
2) PETLJA ČLANAKA U ARHIVI
--------------------------------------------------------------------------
<?php while ( have_posts() ) : the_post(); ?>
	<?php get_template_part( 'template-parts/content-loop', get_post_type() ); ?>
<?php endwhile; ?>


--------------------------------------------------------------------------
3) ARHIVA KAO MREŽA KARTICA (Bootstrap) — kopirajte cijeli blok
--------------------------------------------------------------------------
Zamijenite cijeli sadržaj između <main> i </main> ovim kodom.
U content-loop.php zatim napravite karticu (primjer je tamo).

<?php if ( have_posts() ) : ?>

	<header class="page-header mb-4">
		<?php the_archive_title( '<h1 class="page-title">', '</h1>' ); ?>
		<?php the_archive_description( '<div class="archive-description text-muted">', '</div>' ); ?>
	</header>

	<div class="row g-4">
		<?php while ( have_posts() ) : the_post(); ?>
			<div class="col-md-6 col-lg-4">
				<?php get_template_part( 'template-parts/content-loop', get_post_type() ); ?>
			</div>
		<?php endwhile; ?>
	</div>

	<div class="mt-4">
		<?php the_posts_pagination(); ?>
	</div>

<?php else : ?>
	<?php get_template_part( 'template-parts/content', 'none' ); ?>
<?php endif; ?>


--------------------------------------------------------------------------
4) NAVIGACIJA KROZ STRANICE ARHIVE
--------------------------------------------------------------------------
"Stariji / Noviji članci":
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
5) KOJA JE VRSTA ARHIVE OTVORENA?
--------------------------------------------------------------------------
is_category()               bilo koja kategorija
is_category( 'novosti' )    točno kategorija "novosti"
is_tag()                    oznaka
is_author()                 arhiva autora
is_date()                   arhiva po datumu

Primjer:
<?php if ( is_category( 'novosti' ) ) : ?>
	<div class="alert alert-info">Najnovije vijesti iz naše škole!</div>
<?php endif; ?>


--------------------------------------------------------------------------
6) POSEBAN PREDLOŽAK ZA JEDNU KATEGORIJU
--------------------------------------------------------------------------
WordPress traži predloške ovim redom:
	category-{slug}.php -> category.php -> archive.php -> index.php
	tag-{slug}.php      -> tag.php      -> archive.php -> index.php
Npr. za kategoriju "novosti" napravite category-novosti.php
(najlakše tako da kopirate ovu datoteku i preimenujete je).


Dokumentacija: https://developer.wordpress.org/themes/basics/template-hierarchy/#category
@package IZM_2027
*/

get_header();
?>

	<main id="primary" class="site-main">

		<?php if ( have_posts() ) : ?>

			<nav class="container py-5" aria-label="breadcrumb">
			    <ol class="breadcrumb small mb-3">
					<li class="breadcrumb-item">
						<a href="#">Početna</a>
					</li>
				</ol>
			</nav>

			<header class="page-header text-center mb-5">
				<?php
				the_archive_title( '<h1 class="page-title fw-bold display-5">', '</h1>' );
				the_archive_description( '<div class="archive-description lead text-muted">', '</div>' );
				?>
			</header><!-- .page-header -->

			<div class="container">
				<div class="row">
					<?php
					while ( have_posts() ) :
						the_post();
						
						get_template_part( 'template-parts/content-loop', get_post_type() );

					endwhile; ?>
				</div> <!-- .row -->
			</div> <!-- .container -->

			<div class="mt-5">
			<?php
				the_posts_pagination(
					array(
					'prev_text' => '&larr; Prethodna',
					'next_text' => 'Sljedeća &rarr;',
					)
				);
				?>
			</div>
			
			
			<?php

		else :

			get_template_part( 'template-parts/content', 'none' );

		endif;
		?>

	</main><!-- #main -->

<?php
get_footer();
