<?php
/*
==========================================================================
 template-parts/content-page.php — IZGLED STATIČKE STRANICE
==========================================================================

ŠTO JE OVO?
"Komadić" predloška koji određuje kako izgleda sadržaj JEDNE stranice
(Page), npr. "O nama" ili "Kontakt". Stranice obično nemaju datum,
autora ni kategorije — samo naslov, sliku i tekst.

KADA SE KORISTI?
page.php ga učitava ovako:
	get_template_part( 'template-parts/content', 'page' );

KAKO KORISTITI PRIMJERE?
Kopirajte primjer i zalijepite ga ispod ovog komentara, na mjesto
linije <!-- Ovdje pišemo izgled stranice -->.


--------------------------------------------------------------------------
1) GOTOVA STRANICA — kopirajte cijeli blok
--------------------------------------------------------------------------
<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>

	<?php the_title( '<h1 class="mb-4">', '</h1>' ); ?>

	<?php if ( has_post_thumbnail() ) : ?>
		<?php the_post_thumbnail( 'full', array( 'class' => 'img-fluid rounded mb-4' ) ); ?>
	<?php endif; ?>

	<div class="entry-content">
		<?php the_content(); ?>
	</div>

	<?php edit_post_link( 'Uredi stranicu', '<p class="mt-4">', '</p>' ); ?>

</article>


--------------------------------------------------------------------------
2) OSNOVNI PODACI O STRANICI
--------------------------------------------------------------------------
Naslov:                  <?php the_title(); ?>
Naslov u <h1>:           <?php the_title( '<h1 class="entry-title">', '</h1>' ); ?>
Sadržaj iz editora:      <?php the_content(); ?>
Adresa (URL) stranice:   <?php the_permalink(); ?>
ID stranice:             <?php the_ID(); ?>

the_content() ispisuje SVE što je upisano u editoru stranice
(tekst, slike, blokove). Bez nje se sadržaj iz admina neće vidjeti!

Obavezni omotač (dodaje ID i CSS klase):
<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
	...
</article>


--------------------------------------------------------------------------
3) NASLOVNA SLIKA PREKO CIJELE ŠIRINE (hero) — kopirajte cijeli blok
--------------------------------------------------------------------------
Istaknuta slika postaje pozadina, a naslov stoji preko nje.

<?php if ( has_post_thumbnail() ) : ?>
	<header class="text-white text-center py-5 mb-4 rounded" style="background: url('<?php echo esc_url( get_the_post_thumbnail_url( null, 'full' ) ); ?>') center / cover;">
		<?php the_title( '<h1 class="display-4 fw-bold">', '</h1>' ); ?>
	</header>
<?php else : ?>
	<?php the_title( '<h1 class="mb-4">', '</h1>' ); ?>
<?php endif; ?>


--------------------------------------------------------------------------
4) PODSTRANICE (npr. "Usluge" → "Web dizajn", "SEO"...)
--------------------------------------------------------------------------
Podstranica se postavlja u editoru: Stranica → "Roditelj".
Ovaj primjer ispisuje popis podstranica trenutne stranice:

<ul>
	<?php
	wp_list_pages(
		array(
			'child_of' => get_the_ID(),
			'title_li' => '',
		)
	);
	?>
</ul>


--------------------------------------------------------------------------
5) VIŠESTRANIČNI SADRŽAJ
--------------------------------------------------------------------------
Ako u editoru dodate blok "Prijelom stranice" (Page Break), ispod
the_content() dodajte poveznice na dijelove:

<?php
wp_link_pages(
	array(
		'before' => '<div class="page-links">Stranice: ',
		'after'  => '</div>',
	)
);
?>


--------------------------------------------------------------------------
6) POVEZNICA ZA UREĐIVANJE (vidi je samo prijavljeni urednik)
--------------------------------------------------------------------------
<?php edit_post_link( 'Uredi stranicu', '<p class="edit-link">', '</p>' ); ?>


Dokumentacija: https://developer.wordpress.org/themes/basics/template-tags/
@package IZM_2027
*/
?>

<!-- Ovdje pišemo izgled stranice -->
<div class="bg-light">
	<div class="bg-primary">
		<div class="container py-5">
			<h1 class="text-white">
				<?php the_title(); ?>
			</h1>
		</div>
	</div>
	<div class="container py-5">
		<div class="row">
			<div class="col-lg-9">
				<div class="mb-4">
					<?php the_content(); ?>
				</div>
			</div>
		</div>
	</div>
</div>