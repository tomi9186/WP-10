
<?php
/*
==========================================================================
 template-parts/content.php — IZGLED BLOG ČLANKA
==========================================================================

ŠTO JE OVO?
"Komadić" predloška koji određuje kako izgleda JEDAN blog članak:
naslov, slika, tekst, datum, autor, kategorije i komentari.

KADA SE KORISTI?
Učitavaju ga dvije datoteke:
	- single.php  -> kad je otvoren JEDAN članak (prikaži sve)
	- index.php   -> lista članaka na blogu (prikaži skraćeno)

Zato je dobro razlikovati ta dva slučaja s is_singular():
	is_singular() je "true" kad je otvoren jedan članak.
Gotov primjer koji to radi je primjer 1 ispod.

KAKO KORISTITI PRIMJERE?
Kopirajte primjer i zalijepite ga ispod ovog komentara, na mjesto
linije <!-- Ovdje pišemo izgled članka -->.


--------------------------------------------------------------------------
1) GOTOV ČLANAK (cijeli na single.php, skraćeno na index.php)
   — kopirajte cijeli blok
--------------------------------------------------------------------------
<article id="post-<?php the_ID(); ?>" <?php post_class( 'mb-5' ); ?>>

	<?php if ( is_singular() ) : ?>

		<!-- ===== JEDAN ČLANAK (single.php) ===== -->
		<?php the_title( '<h1 class="mb-2">', '</h1>' ); ?>

		<p class="text-muted small">
			<?php echo esc_html( get_the_date() ); ?> · <?php the_author(); ?> · <?php the_category( ', ' ); ?>
		</p>

		<?php if ( has_post_thumbnail() ) : ?>
			<?php the_post_thumbnail( 'large', array( 'class' => 'img-fluid rounded mb-4' ) ); ?>
		<?php endif; ?>

		<div class="entry-content">
			<?php the_content(); ?>
		</div>

		<p class="mt-4"><?php the_tags( 'Oznake: ', ', ' ); ?></p>

		<?php
		the_post_navigation(
			array(
				'prev_text' => '&larr; %title',
				'next_text' => '%title &rarr;',
			)
		);
		?>

		<?php if ( comments_open() || get_comments_number() ) : ?>
			<?php comments_template(); ?>
		<?php endif; ?>

	<?php else : ?>

		<!-- ===== ČLANAK U LISTI (index.php) ===== -->
		<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
		<p class="text-muted small"><?php echo esc_html( get_the_date() ); ?></p>
		<?php the_excerpt(); ?>
		<a href="<?php the_permalink(); ?>" class="btn btn-primary btn-sm">Pročitaj više</a>

	<?php endif; ?>

</article>


--------------------------------------------------------------------------
2) OSNOVNI PODACI O ČLANKU
--------------------------------------------------------------------------
Naslov:                  <?php the_title(); ?>
Naslov u <h1>:           <?php the_title( '<h1 class="entry-title">', '</h1>' ); ?>
Cijeli tekst članka:     <?php the_content(); ?>
Kratki opis (excerpt):   <?php the_excerpt(); ?>
Adresa (URL) članka:     <?php the_permalink(); ?>
ID članka:               <?php the_ID(); ?>

Obavezni omotač članka (dodaje ID i CSS klase):
<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
	...
</article>


--------------------------------------------------------------------------
3) the_... ILI get_the_... ? (česta zabuna!)
--------------------------------------------------------------------------
the_title()       ODMAH ISPISUJE naslov na stranicu.
get_the_title()   VRAĆA naslov (ne ispisuje) — korisno kad ga želite
                  spremiti u varijablu ili dodatno obraditi.

Kad koristite get_..., ispis radite sami, uz "escape" funkciju:
<?php echo esc_html( get_the_title() ); ?>

Isto vrijedi za the_permalink() / get_permalink(),
the_date() / get_the_date() itd.


--------------------------------------------------------------------------
4) META PODACI (datum, autor, kategorije...)
--------------------------------------------------------------------------
Datum objave:            <?php echo esc_html( get_the_date() ); ?>
Datum u svom obliku:     <?php echo esc_html( get_the_date( 'd.m.Y.' ) ); ?>
Vrijeme objave:          <?php the_time(); ?>
Autor:                   <?php the_author(); ?>
Autor kao poveznica:     <?php the_author_posts_link(); ?>
Kategorije:              <?php the_category( ', ' ); ?>
Oznake (tagovi):         <?php the_tags( 'Oznake: ', ', ' ); ?>
Broj komentara:          <?php comments_number( '0 komentara', '1 komentar', '% komentara' ); ?>


--------------------------------------------------------------------------
5) ISTAKNUTA SLIKA (Featured image)
--------------------------------------------------------------------------
<?php if ( has_post_thumbnail() ) : ?>
	<div class="featured-image mb-4">
		<?php the_post_thumbnail( 'large', array( 'class' => 'img-fluid rounded' ) ); ?>
	</div>
<?php endif; ?>


--------------------------------------------------------------------------
6) OKVIR "O AUTORU"
--------------------------------------------------------------------------
Opis autora upisuje se u adminu: Korisnici → Profil → "Biografski podaci".

<div class="d-flex align-items-center border rounded p-3 my-4">
	<?php echo get_avatar( get_the_author_meta( 'ID' ), 64, '', '', array( 'class' => 'rounded-circle me-3' ) ); ?>
	<div>
		<strong><?php the_author(); ?></strong>
		<p class="mb-0 small"><?php echo esc_html( get_the_author_meta( 'description' ) ); ?></p>
	</div>
</div>


--------------------------------------------------------------------------
7) VIŠESTRANIČNI ČLANAK
--------------------------------------------------------------------------
Ako u editoru dodate blok "Prijelom stranice" (Page Break), članak se
dijeli na više stranica. Poveznice 1, 2, 3 ispisujete ispod the_content():

<?php
wp_link_pages(
	array(
		'before' => '<div class="page-links">Stranice: ',
		'after'  => '</div>',
	)
);
?>


--------------------------------------------------------------------------
8) PRETHODNI / SLJEDEĆI ČLANAK I KOMENTARI
--------------------------------------------------------------------------
<?php
the_post_navigation(
	array(
		'prev_text' => '&larr; %title',
		'next_text' => '%title &rarr;',
	)
);
?>

<?php if ( comments_open() || get_comments_number() ) : ?>
	<?php comments_template(); ?>
<?php endif; ?>


--------------------------------------------------------------------------
9) POVEZNICA ZA UREĐIVANJE (vidi je samo prijavljeni urednik)
--------------------------------------------------------------------------
<?php edit_post_link( 'Uredi članak', '<p class="edit-link">', '</p>' ); ?>


Dokumentacija: https://developer.wordpress.org/themes/basics/template-tags/
@package IZM_2027
*/
?>

<!-- Ovdje pišemo izgled članka -->

<div class="bg-light">
	<div class="container py-5">

		<div class="row g-4 g-lg-5">

			<!-- GLAVNI SADRŽAJ -->
			<div class="col-lg-8">

				<article id="post-<?php the_ID(); ?>" <?php post_class( 'card border-0 shadow-sm p-4 rounded-4 bg-white mb-4' ); ?>>

					<!-- KATEGORIJA -->
					<?php
					$categories = get_the_category();

					if ( ! empty( $categories ) ) :
					?>
						<a href="<?php echo esc_url( get_category_link( $categories[0]->term_id ) ); ?>"
						   class="badge bg-success-subtle text-success mb-2 text-decoration-none">
							<?php echo esc_html( $categories[0]->name ); ?>
						</a>
					<?php endif; ?>

					<!-- NASLOV -->
					<?php the_title( '<h1 class="fw-bold display-5 mt-2 mb-3">', '</h1>' ); ?>

					<!-- DATUM I AUTOR -->
					<p class="text-muted small mb-3">
						<?php echo esc_html( get_the_date( 'd.m.Y.' ) ); ?>
						-
						<?php the_author_posts_link(); ?>
					</p>

					<!-- ISTAKNUTA SLIKA -->
					<?php if ( has_post_thumbnail() ) : ?>
						<?php the_post_thumbnail( 'large', array( 'class' => 'img-fluid rounded-3 w-100 mb-4' ) ); ?>
					<?php endif; ?>

					<!-- SADRŽAJ ČLANKA -->
					<div class="post-content h-relaxed">
						<?php the_content(); ?>
					</div>

					<!-- OZNAKE (TAGOVI) -->
					<div class="mt-4">
						<?php the_tags( 'Oznake: ', ' ', '' ); ?>
					</div>

					<!-- O AUTORU -->
					<div class="card border-0 bg-light p-3 mt-4">

						<div class="d-flex align-items-center gap-3">

							<?php echo get_avatar( get_the_author_meta( 'ID' ), 64, '', '', array( 'class' => 'rounded-circle' ) ); ?>

							<div>
								<h5 class="mb-1"><?php the_author(); ?></h5>

								<p class="mb-0 small text-muted">
									<?php echo esc_html( get_the_author_meta( 'description' ) ); ?>
								</p>
							</div>

						</div>

					</div>

					<!-- PRETHODNI I SLJEDEĆI ČLANAK -->
					<div class="d-flex justify-content-between gap-3 mt-4">

						<div>
							<?php previous_post_link( '%link', '&larr; Prethodni članak' ); ?>
						</div>

						<div>
							<?php next_post_link( '%link', 'Sljedeći članak &rarr;' ); ?>
						</div>

					</div>

				</article>

			</div>


			<!-- BOČNA TRAKA (SIDEBAR) -->
			<div class="col-lg-4">

				<!-- O BLOGU -->
				<div class="card border-0 shadow-sm p-4 rounded-4 bg-white mb-4">

					<h4>O blogu</h4>

					<p class="mb-0">
						Studentski portal za učenje web razvoja i WordPress programiranja.
					</p>

				</div>


				<!-- NOVE OBJAVE -->
				<div class="card border-0 shadow-sm p-4 rounded-4 bg-white mb-4">

					<h4>Nove objave</h4>

					<ul class="list-group list-group-flush">

						<?php
						$recent_posts = wp_get_recent_posts( array(
							'numberposts' => 3,
							'post_status' => 'publish',
							'post__not_in' => array( get_the_ID() ),
						) );

						foreach ( $recent_posts as $post_item ) :
						?>

							<li class="list-group-item px-0">
								<a href="<?php echo esc_url( get_permalink( $post_item['ID'] ) ); ?>">
									<?php echo esc_html( $post_item['post_title'] ); ?>
								</a>
							</li>

						<?php endforeach; ?>

					</ul>

				</div>


				<!-- KATEGORIJE -->
				<div class="card border-0 shadow-sm p-4 rounded-4 bg-white mb-4">

					<h4>Kategorije</h4>

					<ul class="list-group list-group-flush">

						<?php
						wp_list_categories( array(
							'title_li' => '',
							'hide_empty' => true,
							'show_count' => true,
						) );
						?>

					</ul>

				</div>

			</div>

		</div>

	</div>
</div>
