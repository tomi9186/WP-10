<?php
/*
==========================================================================
 404.php — STRANICA NIJE PRONAĐENA
==========================================================================

ŠTO JE OVO?
Stranica koja se prikaže kad posjetitelj otvori adresu koja ne postoji
(npr. krivo upisan URL ili obrisan članak). "404" je broj greške koju
web poslužitelj vraća za "nije pronađeno".

KADA SE KORISTI?
Automatski — WordPress je sam prikaže kad ne pronađe traženi sadržaj.
Isprobajte: otvorite vase-stranice.com/ova-stranica-ne-postoji/

ŠTO DOBRA 404 STRANICA TREBA IMATI?
	1. jasnu poruku da stranica ne postoji
	2. poveznicu na početnu stranicu
	3. tražilicu
	4. (po želji) popis najnovijih članaka

KAKO KORISTITI PRIMJERE?
Kopirajte primjer i zamijenite njime dio koda ispod ovog komentara
(između <main> i </main>).


--------------------------------------------------------------------------
1) POVEZNICA NA POČETNU I TRAŽILICA
--------------------------------------------------------------------------
<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn btn-primary">Povratak na početnu</a>

<?php get_search_form(); ?>


--------------------------------------------------------------------------
2) GOTOVA BOOTSTRAP 404 STRANICA — kopirajte cijeli blok
--------------------------------------------------------------------------
<section class="text-center py-5">
	<h1 class="display-1 fw-bold">404</h1>
	<p class="fs-4">Ups! Ta stranica ne postoji.</p>
	<p class="text-muted">Možda je obrisana ili ste krivo upisali adresu.</p>

	<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn btn-primary mb-4">
		Povratak na početnu
	</a>

	<div class="row justify-content-center">
		<div class="col-md-6">
			<?php get_search_form(); ?>
		</div>
	</div>
</section>


--------------------------------------------------------------------------
3) POPIS 5 NAJNOVIJIH ČLANAKA
--------------------------------------------------------------------------
Ovo je "vlastita petlja" (WP_Query) — koristi se kad želite prikazati
članke koje WordPress sam nije pronašao. Uvijek je zatvorite s
wp_reset_postdata().

<?php
$najnoviji = new WP_Query(
	array(
		'posts_per_page' => 5,
	)
);
?>
<?php if ( $najnoviji->have_posts() ) : ?>
	<h2>Najnoviji članci</h2>
	<ul>
		<?php while ( $najnoviji->have_posts() ) : $najnoviji->the_post(); ?>
			<li><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></li>
		<?php endwhile; ?>
	</ul>
	<?php wp_reset_postdata(); ?>
<?php endif; ?>


--------------------------------------------------------------------------
4) POPIS KATEGORIJA
--------------------------------------------------------------------------
<ul>
	<?php wp_list_categories( array( 'title_li' => '' ) ); ?>
</ul>


Dokumentacija: https://developer.wordpress.org/themes/functionality/404-pages/
@package IZM_2027
*/

get_header();
?>

	<main id="primary" class="site-main">

		<section class="error-404 not-found">
			<header class="page-header">
				<h1 class="page-title"><?php esc_html_e( 'Ups! Ta stranica ne postoji.', 'izm' ); ?></h1>
			</header><!-- .page-header -->

			<div class="page-content">
				<p><?php esc_html_e( 'Čini se da tražena stranica ne postoji. Pokušajte pretražiti ili se vratite na početnu.', 'izm' ); ?></p>
				<?php get_search_form(); ?>
			</div>
		</section>

	</main><!-- #main -->

<?php
get_footer();
