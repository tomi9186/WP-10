<?php
/*
==========================================================================
 template-parts/content-loop.php — JEDAN ČLANAK U LISTI ARHIVE
==========================================================================

ŠTO JE OVO?
"Komadić" predloška koji određuje kako izgleda JEDAN članak u listi
na stranici arhive (kategorija, oznaka, datum). Obično je to SKRAĆENI
prikaz: slika, naslov, datum, kratki opis i "Pročitaj više".

KADA SE KORISTI?
archive.php ga poziva u petlji — jednom za SVAKI članak:
	get_template_part( 'template-parts/content-loop', get_post_type() );
Dakle, ono što ovdje napišete ponovit će se onoliko puta koliko
članaka ima u arhivi.

KAKO KORISTITI PRIMJERE?
Kopirajte primjer i zalijepite ga ispod ovog komentara, na mjesto
linije <!-- Ovdje pišemo izgled članka u listi arhive -->.
Najlakše je krenuti od gotove kartice (primjer 1) pa je mijenjati.


--------------------------------------------------------------------------
1) GOTOVA BOOTSTRAP KARTICA — kopirajte cijeli blok
--------------------------------------------------------------------------
<article id="post-<?php the_ID(); ?>" <?php post_class( 'card h-100' ); ?>>

	<?php if ( has_post_thumbnail() ) : ?>
		<a href="<?php the_permalink(); ?>">
			<?php the_post_thumbnail( 'medium_large', array( 'class' => 'card-img-top img-fluid' ) ); ?>
		</a>
	<?php endif; ?>

	<div class="card-body">
		<p class="small text-muted mb-1">
			<?php echo esc_html( get_the_date() ); ?> · <?php the_category( ', ' ); ?>
		</p>

		<h2 class="h5 card-title">
			<a href="<?php the_permalink(); ?>" class="text-decoration-none"><?php the_title(); ?></a>
		</h2>

		<div class="card-text"><?php the_excerpt(); ?></div>
	</div>

	<div class="card-footer bg-transparent border-0">
		<a href="<?php the_permalink(); ?>" class="btn btn-outline-primary btn-sm">Pročitaj više &rarr;</a>
	</div>

</article>

Da kartice budu u 3 stupca, u archive.php petlju omotajte u
<div class="row"> i svaki članak u <div class="col-md-4"> (primjer 3
u archive.php).


--------------------------------------------------------------------------
2) OSNOVNI PODACI O ČLANKU
--------------------------------------------------------------------------
Naslov:                  <?php the_title(); ?>
Adresa (URL) članka:     <?php the_permalink(); ?>
Kratki opis (excerpt):   <?php the_excerpt(); ?>
ID članka:               <?php the_ID(); ?>

Naslov kao poveznica:
<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>

Obavezni omotač članka (dodaje ID i CSS klase, npr. "sticky",
"category-novosti"):
<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
	...
</article>


--------------------------------------------------------------------------
3) META PODACI (datum, autor, kategorije...)
--------------------------------------------------------------------------
Datum objave:          <?php echo esc_html( get_the_date() ); ?>
Datum u svom obliku:   <?php echo esc_html( get_the_date( 'd.m.Y.' ) ); ?>
Autor:                 <?php the_author(); ?>
Kategorije:            <?php the_category( ', ' ); ?>
Oznake (tagovi):       <?php the_tags( 'Oznake: ', ', ' ); ?>
Broj komentara:        <?php comments_number( '0 komentara', '1 komentar', '% komentara' ); ?>

ZAŠTO get_the_date() A NE the_date()?
the_date() u listi ispiše datum samo za PRVI članak tog dana — ostali
članci istog dana ostanu bez datuma. get_the_date() radi uvijek.


--------------------------------------------------------------------------
4) ISTAKNUTA SLIKA (Featured image)
--------------------------------------------------------------------------
Postavlja se u editoru članka → desno "Istaknuta slika".

<?php if ( has_post_thumbnail() ) : ?>
	<a href="<?php the_permalink(); ?>">
		<?php the_post_thumbnail( 'medium', array( 'class' => 'img-fluid rounded' ) ); ?>
	</a>
<?php endif; ?>

Veličine: 'thumbnail' (mala), 'medium', 'medium_large', 'large', 'full'.
Klasa 'img-fluid' (Bootstrap) sliku prilagođava širini stupca.


--------------------------------------------------------------------------
5) ISTAKNUTI (STICKY) ČLANAK
--------------------------------------------------------------------------
Članak se "prilijepi" u editoru: Objava → "Zalijepi na vrh bloga".

<?php if ( is_sticky() ) : ?>
	<span class="badge bg-warning text-dark">Istaknuto</span>
<?php endif; ?>


--------------------------------------------------------------------------
6) DULJINA KRATKOG OPISA (excerpt)
--------------------------------------------------------------------------
the_excerpt() po defaultu ispisuje prvih 55 riječi. Za kraći opis
dodajte ovo u functions.php (ispod komentara "Ovdje mi pišemo svoj kod"):

function izm_duljina_opisa( $broj_rijeci ) {
	return 20;
}
add_filter( 'excerpt_length', 'izm_duljina_opisa' );


--------------------------------------------------------------------------
7) POVEZNICA ZA UREĐIVANJE (vidi je samo prijavljeni urednik)
--------------------------------------------------------------------------
<?php edit_post_link( 'Uredi', '<span class="edit-link">', '</span>' ); ?>


Dokumentacija: https://developer.wordpress.org/themes/basics/template-tags/
@package IZM_2027
*/
?>

<!-- Ovdje pišemo izgled članka u listi arhive -->
<div class="col-md-4 post-card">
	<div class="card border-0 shadow-sm h-100 rounded-4">
		<div class="ratio ratio-16x9">
			<?php if ( has_post_thumbnail() ) : ?>
				<a href="<?php the_permalink(); ?>">
					<?php the_post_thumbnail( 'medium', array( 'class' => 'card-img-top rounded-top-4' ) ); ?>
				</a>
			<?php endif; ?>
		</div>
		<div class="card-body d-flex flex-column">
				<?php
					$categories = get_the_category();

					if ( ! empty( $categories ) ) :
						$category = $categories[0];
					?>
						<a href="<?php echo esc_url( get_category_link( $category->term_id ) ); ?>"
						class="badge bg-success-subtle text-success mb-2 text-decoration-none">
							<?php echo esc_html( $category->name ); ?>
						</a>
				<?php endif; ?>
				<h2 class="card-title h5 fw-bold">
					<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
				</h2>
				<p class="text-muted small mb-2">
					<?php echo esc_html( get_the_date() ); ?> - <?php the_author(); ?>
				</p>
				<div class="card-text text-secondary small mb-3">
					<?php the_excerpt(); ?>
				</div>
				<a href="<?php the_permalink(); ?>" class="btn btn-outline-success btn-sm mt-auto">Pročitaj više</a>
		</div>
	</div> <!-- .card -->
</div> <!-- .col-md-4 -->
