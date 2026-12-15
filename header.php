<?php
/*
==========================================================================
 header.php — ZAGLAVLJE STRANICE
==========================================================================

ŠTO JE OVO?
Ovo je vrh SVAKE stranice na webu. Ovdje počinje HTML dokument
(<html>, <head>, <body>) i ovdje stavljate sve što se ponavlja na vrhu:
logo, naziv stranice i navigacijski izbornik.

KADA SE UČITAVA?
Svaki predložak (index.php, single.php, page.php...) na početku poziva:
	get_header();
WordPress tada "zalijepi" sadržaj ove datoteke na to mjesto.
Zato ono što napišete ovdje vidite na svim stranicama.

KAKO KORISTITI PRIMJERE IZ OVOG KOMENTARA?
1. Pronađite primjer koji vam treba.
2. Kopirajte ga od prve do zadnje linije.
3. Zalijepite ga u HTML dio ove datoteke — ISPOD linije <?php wp_body_open(); ?>
   (na samom dnu datoteke), nikada unutar ovog komentara.


--------------------------------------------------------------------------
1) OBAVEZNI DIJELOVI — NE BRISATI!
--------------------------------------------------------------------------
Ovi dijelovi već postoje ispod komentara. Bez njih se tema neće
ispravno ponašati (pluginovi, admin traka i CSS neće raditi).

<html <?php language_attributes(); ?>>   jezik stranice (npr. lang="hr")
<meta charset="<?php bloginfo( 'charset' ); ?>">   kodna stranica (UTF-8)
<?php wp_head(); ?>         učitava CSS, JS (Bootstrap!) i kod pluginova
<body <?php body_class(); ?>>   dodaje CSS klase ovisno o stranici
<?php wp_body_open(); ?>    mjesto za kod pluginova odmah nakon <body>


--------------------------------------------------------------------------
2) OSNOVNI PODACI O STRANICI
--------------------------------------------------------------------------
Mijenjaju se u adminu: Postavke → Općenito

Naziv stranice:
<?php bloginfo( 'name' ); ?>

Opis (slogan) stranice:
<?php bloginfo( 'description' ); ?>

Adresa početne stranice (za poveznice):
<?php echo esc_url( home_url( '/' ) ); ?>

Naziv kao poveznica na početnu:
<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?></a>

Slika iz mape teme (npr. /images/logo.png — mapu images napravite sami):
<img src="<?php echo esc_url( get_template_directory_uri() ); ?>/images/logo.png" alt="<?php bloginfo( 'name' ); ?>">


--------------------------------------------------------------------------
3) LOGO IZ ADMINA
--------------------------------------------------------------------------
Logo se postavlja u: Izgled → Prilagodi → Identitet stranice → Logo
Primjer ispod prikazuje logo ako je postavljen, a ako nije — naziv stranice.

<?php if ( has_custom_logo() ) : ?>
	<?php the_custom_logo(); ?>
<?php else : ?>
	<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?></a>
<?php endif; ?>


--------------------------------------------------------------------------
4) NAVIGACIJSKI IZBORNIK
--------------------------------------------------------------------------
Izbornik se slaže u: Izgled → Izbornici
Kad ga napravite, dodijelite mu lokaciju "Primary" (registrirana je u
functions.php pod imenom 'menu-1').

Najjednostavniji izbornik:
<?php wp_nav_menu( array( 'theme_location' => 'menu-1' ) ); ?>

Izbornik s vlastitim klasama (bez dodatnog <div> omotača):
<?php
wp_nav_menu(
	array(
		'theme_location' => 'menu-1',    // koja lokacija izbornika
		'menu_class'     => 'navbar-nav', // klasa na <ul>
		'container'      => false,        // bez <div> oko <ul>
		'depth'          => 1,            // samo prva razina (bez podizbornika)
	)
);
?>

VAŽNO ZA BOOTSTRAP: da bi poveznice izgledale kao Bootstrap izbornik,
u functions.php odkomentirajte filter "dodaj_nav_link_klasu" (dodaje klasu
nav-link na svaku poveznicu).


--------------------------------------------------------------------------
5) GOTOVA BOOTSTRAP NAVIGACIJA — kopirajte cijeli blok
--------------------------------------------------------------------------
Radi na računalu i mobitelu (gumb "hamburger"). Bootstrap JS je već
učitan u functions.php pa sklapanje izbornika radi odmah.

<nav class="navbar navbar-expand-lg bg-body-tertiary">
	<div class="container">

		<a class="navbar-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
			<?php bloginfo( 'name' ); ?>
		</a>

		<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#glavniIzbornik" aria-controls="glavniIzbornik" aria-expanded="false" aria-label="Otvori izbornik">
			<span class="navbar-toggler-icon"></span>
		</button>

		<div class="collapse navbar-collapse" id="glavniIzbornik">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'menu-1',
					'menu_class'     => 'navbar-nav ms-auto',
					'container'      => false,
					'depth'          => 1,
				)
			);
			?>
		</div>

	</div>
</nav>


--------------------------------------------------------------------------
6) SADRŽAJ SAMO NA POČETNOJ STRANICI
--------------------------------------------------------------------------
is_front_page() je "true" samo na početnoj stranici. Korisno za veliki
naslovni blok (hero) koji ne želite na svim podstranicama.

<?php if ( is_front_page() ) : ?>
	<section class="bg-primary text-white text-center py-5">
		<h1><?php bloginfo( 'name' ); ?></h1>
		<p class="lead"><?php bloginfo( 'description' ); ?></p>
	</section>
<?php endif; ?>


--------------------------------------------------------------------------
7) OTVARANJE GLAVNOG KONTEJNERA
--------------------------------------------------------------------------
Ako želite da sav sadržaj bude u Bootstrap kontejneru, otvorite ga
ovdje na dnu datoteke...

<div class="container my-4">

...i OBAVEZNO ga zatvorite u footer.php, prije <?php wp_footer(); ?>:

</div>


Dokumentacija: https://developer.wordpress.org/themes/basics/template-files/#template-partials
@package IZM_2027
*/

?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">

	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>


<header class="site-header" id="site-header">
	<nav class="navbar navbar-expand-lg" aria-label="<?php esc_attr_e( 'Glavna navigacija', 'izm' ); ?>">
		<div class="container">

			<div class="site-brand">
				<?php if ( has_custom_logo() ) : ?>
					<?php the_custom_logo(); ?>
				<?php else : ?>
					<a class="site-brand__text" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a>
				<?php endif; ?>
			</div>

			<button class="navbar-toggler site-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="<?php esc_attr_e( 'Otvori izbornik', 'izm' ); ?>">
				<span class="site-toggler__bar"></span>
				<span class="site-toggler__bar"></span>
				<span class="site-toggler__bar"></span>
			</button>

			<div class="collapse navbar-collapse" id="navbarSupportedContent">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'menu-1',
						'menu_class'     => 'navbar-nav site-nav ms-auto',
						'container'      => false,
						'depth'          => 1,
						'fallback_cb'    => false,
					)
				);
				?>
			</div>

		</div>
	</nav>
</header>


