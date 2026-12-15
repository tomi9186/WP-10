<?php
/*
==========================================================================
 template-parts/content-search.php — JEDAN REZULTAT PRETRAGE
==========================================================================

ŠTO JE OVO?
"Komadić" predloška koji određuje kako izgleda JEDAN rezultat pretrage:
naslov s poveznicom, datum i kratki opis. Ovaj predložak već ima
gotov kod (ispod komentara) — možete ga mijenjati ili zamijeniti
primjerom 1.

KADA SE KORISTI?
search.php ga poziva u petlji — jednom za SVAKI pronađeni rezultat:
	get_template_part( 'template-parts/content', 'search' );

Rezultat može biti članak ILI stranica. Zato se datum i autor
prikazuju samo za članke (provjera 'post' === get_post_type()).

KAKO KORISTITI PRIMJERE?
Kopirajte primjer i zamijenite njime kod ispod ovog komentara.


--------------------------------------------------------------------------
1) GOTOV REZULTAT U BOOTSTRAP STILU — kopirajte cijeli blok
--------------------------------------------------------------------------
<article id="post-<?php the_ID(); ?>" <?php post_class( 'card mb-3' ); ?>>
	<div class="card-body">

		<h2 class="h5 card-title">
			<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
		</h2>

		<?php if ( 'post' === get_post_type() ) : ?>
			<p class="small text-muted mb-2">
				<?php echo esc_html( get_the_date() ); ?> · <?php the_author(); ?>
			</p>
		<?php else : ?>
			<span class="badge bg-secondary mb-2">Stranica</span>
		<?php endif; ?>

		<div class="card-text"><?php the_excerpt(); ?></div>

		<a href="<?php the_permalink(); ?>" class="btn btn-outline-primary btn-sm">Pogledaj &rarr;</a>
	</div>
</article>


--------------------------------------------------------------------------
2) OSNOVNI PODACI O REZULTATU
--------------------------------------------------------------------------
Naslov:                  <?php the_title(); ?>
Adresa (URL):            <?php the_permalink(); ?>
Kratki opis (excerpt):   <?php the_excerpt(); ?>
ID:                      <?php the_ID(); ?>
Vrsta sadržaja:          <?php echo esc_html( get_post_type() ); ?>   (post = članak, page = stranica)

Naslov kao poveznica:
<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>


--------------------------------------------------------------------------
3) DATUM I AUTOR — SAMO ZA ČLANKE
--------------------------------------------------------------------------
<?php if ( 'post' === get_post_type() ) : ?>
	<?php echo esc_html( get_the_date() ); ?> — <?php the_author(); ?>
<?php endif; ?>


--------------------------------------------------------------------------
4) MALA SLIKA UZ REZULTAT
--------------------------------------------------------------------------
<?php if ( has_post_thumbnail() ) : ?>
	<a href="<?php the_permalink(); ?>">
		<?php the_post_thumbnail( 'thumbnail', array( 'class' => 'img-fluid rounded' ) ); ?>
	</a>
<?php endif; ?>


--------------------------------------------------------------------------
5) TRAŽENI POJAM
--------------------------------------------------------------------------
<?php echo esc_html( get_search_query() ); ?>


--------------------------------------------------------------------------
6) ŠTO SU izm_posted_on() I SLIČNE FUNKCIJE U KODU ISPOD?
--------------------------------------------------------------------------
To su funkcije OVE teme (nisu WordPressove), definirane u
inc/template-tags.php:
	izm_posted_on()       ispisuje datum objave
	izm_posted_by()       ispisuje autora
	izm_post_thumbnail()  ispisuje istaknutu sliku
	izm_entry_footer()    ispisuje kategorije, oznake i "Uredi"
Možete ih koristiti i u drugim predlošcima.


Dokumentacija: https://developer.wordpress.org/themes/basics/template-hierarchy/#search-result
@package IZM_2027
*/
?>

<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
	<header class="entry-header">
		<?php the_title( sprintf( '<h2 class="entry-title"><a href="%s" rel="bookmark">', esc_url( get_permalink() ) ), '</a></h2>' ); ?>

		<?php if ( 'post' === get_post_type() ) : ?>
		<div class="entry-meta">
			<?php
			izm_posted_on();
			izm_posted_by();
			?>
		</div><!-- .entry-meta -->
		<?php endif; ?>
	</header><!-- .entry-header -->

	<?php izm_post_thumbnail(); ?>

	<div class="entry-summary">
		<?php the_excerpt(); ?>
	</div><!-- .entry-summary -->

	<footer class="entry-footer">
		<?php izm_entry_footer(); ?>
	</footer><!-- .entry-footer -->
</article><!-- #post-<?php the_ID(); ?> -->
