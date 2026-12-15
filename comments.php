<?php
/*
==========================================================================
 comments.php — KOMENTARI
==========================================================================

ŠTO JE OVO?
Područje ispod članka s popisom komentara i obrascem za novi komentar.

KADA SE PRIKAZUJE?
Samo kad ga predložak učita funkcijom comments_template() — najčešće
u template-parts/content.php ili single.php:

<?php if ( comments_open() || get_comments_number() ) : ?>
	<?php comments_template(); ?>
<?php endif; ?>

Komentari se uključuju/isključuju u adminu:
	- za cijeli web:      Postavke → Rasprava
	- za jedan članak:    editor članka → desno "Rasprava"

DOBRA VIJEST: većinu HTML-a generira WordPress sam (popis komentara i
obrazac). Vi uglavnom samo mijenjate naslove, tekstove i CSS klase.

KAKO KORISTITI PRIMJERE?
Kopirajte primjer i zamijenite njime odgovarajući dio koda ispod
ovog komentara.


--------------------------------------------------------------------------
1) BROJ KOMENTARA
--------------------------------------------------------------------------
<?php comments_number( 'Nema komentara', '1 komentar', '% komentara' ); ?>

(% WordPress zamijeni brojem komentara.)


--------------------------------------------------------------------------
2) POPIS KOMENTARA
--------------------------------------------------------------------------
<ol class="comment-list list-unstyled">
	<?php
	wp_list_comments(
		array(
			'style'       => 'ol',   // komentari su u <ol> listi
			'short_ping'  => true,   // kraći prikaz pingbackova
			'avatar_size' => 48,     // veličina slike autora u px
		)
	);
	?>
</ol>


--------------------------------------------------------------------------
3) OBRAZAC ZA NOVI KOMENTAR — s Bootstrap stilom
--------------------------------------------------------------------------
Zamijenite comment_form(); na dnu koda ovim blokom:

<?php
comment_form(
	array(
		'title_reply'   => 'Ostavite komentar',
		'label_submit'  => 'Pošalji komentar',
		'class_submit'  => 'btn btn-primary',
		'comment_field' => '<p><label for="comment" class="form-label">Komentar</label><textarea id="comment" name="comment" class="form-control" rows="5" required></textarea></p>',
	)
);
?>

Polja za ime i email dobivaju Bootstrap izgled ako u style.css dodate:

.comment-form input[type="text"],
.comment-form input[type="email"],
.comment-form input[type="url"] {
	display: block;
	width: 100%;
	padding: .375rem .75rem;
	border: 1px solid #dee2e6;
	border-radius: .375rem;
}


--------------------------------------------------------------------------
4) NAVIGACIJA KROZ STRANICE KOMENTARA
--------------------------------------------------------------------------
Kad komentara ima mnogo (Postavke → Rasprava → "Podijeli komentare
na stranice"):
<?php the_comments_navigation(); ?>


--------------------------------------------------------------------------
5) KORISNE PROVJERE
--------------------------------------------------------------------------
have_comments()          postoji li barem jedan komentar?
comments_open()          može li se komentirati?
get_comments_number()    broj komentara (kao broj, za usporedbe)

<?php if ( ! comments_open() ) : ?>
	<p class="text-muted">Komentari su zatvoreni.</p>
<?php endif; ?>


Dokumentacija: https://developer.wordpress.org/themes/template-files-section/partial-and-miscellaneous-template-files/comments/
@package IZM_2027
*/

if ( post_password_required() ) {
	return;
}
?>

<div id="comments" class="comments-area">

	<?php
	if ( have_comments() ) :
		?>
		<h2 class="comments-title">
			<?php
			$izm_comment_count = get_comments_number();
			if ( '1' === $izm_comment_count ) {
				printf(
					/* translators: 1: title. */
					esc_html__( 'Jedan komentar na &ldquo;%1$s&rdquo;', 'izm' ),
					'<span>' . wp_kses_post( get_the_title() ) . '</span>'
				);
			} else {
				printf(
					/* translators: 1: comment count number, 2: title. */
					esc_html( _nx( '%1$s komentar na &ldquo;%2$s&rdquo;', '%1$s komentara na &ldquo;%2$s&rdquo;', $izm_comment_count, 'comments title', 'izm' ) ),
					number_format_i18n( $izm_comment_count ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					'<span>' . wp_kses_post( get_the_title() ) . '</span>'
				);
			}
			?>
		</h2><!-- .comments-title -->

		<?php the_comments_navigation(); ?>

		<ol class="comment-list">
			<?php
			wp_list_comments(
				array(
					'style'      => 'ol',
					'short_ping' => true,
				)
			);
			?>
		</ol><!-- .comment-list -->

		<?php
		the_comments_navigation();

		if ( ! comments_open() ) :
			?>
			<p class="no-comments"><?php esc_html_e( 'Komentari su zatvoreni.', 'izm' ); ?></p>
			<?php
		endif;

	endif;

	comment_form();
	?>

</div><!-- #comments -->
