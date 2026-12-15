<?php
/*
==========================================================================
 sidebar.php — BOČNA TRAKA (SIDEBAR)
==========================================================================

ŠTO JE OVO?
Uski stupac sa strane glavnog sadržaja. Obično sadrži tražilicu,
kategorije, najnovije članke ili kratki tekst "O meni".

KADA SE PRIKAZUJE?
Samo kad je neki predložak pozove s:
	get_sidebar();
(u ovoj temi to radi search.php). Možete je dodati i u single.php,
page.php ili index.php — primjeri su u tim datotekama.

ODAKLE DOLAZI SADRŽAJ?
Iz WIDGETA koje slažete u adminu: Izgled → Widgeti → "Sidebar".
Widget područje je registrirano u functions.php (funkcija
izm_widgets_init, ID 'sidebar-1').

PAZITE: kod ispod ovog komentara prvo provjerava ima li widgeta.
Ako u "Sidebar" nema nijednog widgeta, bočna traka se uopće ne prikaže!

KAKO KORISTITI PRIMJERE?
Kopirajte primjer i zalijepite ga unutar <aside> ... </aside> ispod
ovog komentara.


--------------------------------------------------------------------------
1) PRIKAZ WIDGETA
--------------------------------------------------------------------------
<?php if ( is_active_sidebar( 'sidebar-1' ) ) : ?>
	<?php dynamic_sidebar( 'sidebar-1' ); ?>
<?php endif; ?>


--------------------------------------------------------------------------
2) RUČNO SLOŽENA BOČNA TRAKA (bez widgeta) — kopirajte cijeli blok
--------------------------------------------------------------------------
Ako ovo želite koristiti, obrišite provjeru is_active_sidebar(...)
s vrha koda ispod komentara (inače se ništa neće prikazati dok ne
dodate widget).

<div class="card mb-4">
	<div class="card-body">
		<h5 class="card-title">Pretraga</h5>
		<?php get_search_form(); ?>
	</div>
</div>

<div class="card mb-4">
	<div class="card-body">
		<h5 class="card-title">Kategorije</h5>
		<ul class="list-unstyled mb-0">
			<?php wp_list_categories( array( 'title_li' => '' ) ); ?>
		</ul>
	</div>
</div>

<div class="card mb-4">
	<div class="card-body">
		<h5 class="card-title">Arhiva</h5>
		<ul class="list-unstyled mb-0">
			<?php wp_get_archives( array( 'type' => 'monthly' ) ); ?>
		</ul>
	</div>
</div>


--------------------------------------------------------------------------
3) KORISNE FUNKCIJE ZA BOČNU TRAKU
--------------------------------------------------------------------------
Popis kategorija (s brojem članaka):
<?php wp_list_categories( array( 'title_li' => '', 'show_count' => true ) ); ?>

Arhiva po mjesecima:
<?php wp_get_archives( array( 'type' => 'monthly' ) ); ?>

Oblak oznaka (tagova):
<?php wp_tag_cloud(); ?>

Tražilica:
<?php get_search_form(); ?>


--------------------------------------------------------------------------
4) BOOTSTRAP IZGLED WIDGETA
--------------------------------------------------------------------------
HTML oko svakog widgeta određuje se u functions.php, u funkciji
izm_widgets_init. Da svaki widget bude Bootstrap kartica, promijenite:

'before_widget' => '<section id="%1$s" class="widget card card-body mb-4 %2$s">',
'after_widget'  => '</section>',
'before_title'  => '<h5 class="widget-title card-title">',
'after_title'   => '</h5>',


Dokumentacija: https://developer.wordpress.org/themes/functionality/sidebars/
@package IZM_2027
*/

if ( ! is_active_sidebar( 'sidebar-1' ) ) {
	return;
}
?>

<aside id="secondary" class="widget-area">

	<?php dynamic_sidebar( 'sidebar-1' ); ?>
</aside><!-- #secondary -->
