<?php
/**
 * Banda de boletín (StoriesAndNewsletter.jsx → NewsletterBand) con formulario propio
 * conectado al plugin Newsletter (ver includes/class-newsletter.php).
 *
 * Sin JavaScript: POST a /?na=s (el plugin redirige de vuelta con ?mwm_nl=ok|email|privacy…).
 * Con JavaScript (view.js): POST a /?na=ajaxsub y mensaje en la región aria-live.
 *
 * @package MwmUcaEmprende
 *
 * @var array $attributes
 */

use MwmUcaEmprende\Newsletter_Band;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$mwm_is_preview = mwm_uca_is_editor_preview();
$mwm_available  = Newsletter_Band::is_available();
$mwm_uid        = wp_unique_id( 'mwm-nl-' );
$mwm_messages   = Newsletter_Band::messages();
$mwm_texts      = Newsletter_Band::plugin_texts();
$mwm_success    = (string) ( $attributes['successMessage'] ?? '' );
$mwm_label      = (string) ( $attributes['formLabel'] ?? '' );
$mwm_consent    = (string) ( $attributes['consentText'] ?? '' );
$mwm_link_text  = (string) ( $attributes['privacyLinkText'] ?? '' );
$mwm_link_url   = (string) ( $attributes['privacyUrl'] ?? '' );

// Vuelta del flujo sin JavaScript (?mwm_nl=ok|email|privacy|spam).
// phpcs:ignore WordPress.Security.NonceVerification.Recommended
$mwm_state = ( ! $mwm_is_preview && isset( $_GET[ Newsletter_Band::QUERY_VAR ] ) ) ? sanitize_key( wp_unslash( $_GET[ Newsletter_Band::QUERY_VAR ] ) ) : '';
$mwm_error = in_array( $mwm_state, array( 'email', 'privacy' ), true ) ? $mwm_state : '';
$mwm_note  = '';
$mwm_note_type = '';
if ( 'ok' === $mwm_state ) {
	// Sin JS no sabemos si el plugin exige confirmar por correo (doble opt-in): mensaje neutro y veraz.
	$mwm_note      = __( 'Hemos recibido tu suscripción. Si hace falta confirmarla, te hemos enviado un correo electrónico.', 'ucaemprende' );
	$mwm_note_type = 'success';
} elseif ( 'spam' === $mwm_state ) {
	$mwm_note      = $mwm_messages['spam'];
	$mwm_note_type = 'error';
}

$mwm_extra = array( 'class' => 'mwm-newsletter-band mwm-section is-bg-brand alignfull' );
if ( empty( $attributes['anchor'] ) ) {
	$mwm_extra['id'] = 'newsletter';
}
$mwm_wrapper = get_block_wrapper_attributes( $mwm_extra );

$mwm_return = is_singular() ? (string) get_permalink() : home_url( "/" );
$mwm_config = array(
	'ajaxUrl'  => home_url( '/?na=ajaxsub' ),
	'success'  => $mwm_success,
	'exists'   => $mwm_texts['exists'],
	'pending'  => $mwm_texts['pending'],
	'confirmed' => $mwm_texts['confirmed'],
	'messages' => $mwm_messages,
);
?>
<section <?php echo $mwm_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="mwm-container">
		<?php
		// Aviso solo en el editor: la casilla obligatoria remite a una página aún sin contenido real.
		if ( $mwm_is_preview && $mwm_link_url ) {
			$mwm_target = get_page_by_path( trim( (string) wp_parse_url( mwm_uca_url( $mwm_link_url ), PHP_URL_PATH ), "/" ) );
			if ( $mwm_target && false !== strpos( (string) $mwm_target->post_content, "pendiente de migrar" ) ) {
				echo "<p class=\"mwm-empty\">" . esc_html__( "Atención: la página de información sobre protección de datos del boletín aún no tiene su contenido definitivo. Revísala antes de publicar.", "ucaemprende" ) . "</p>";
			}
		}
		?>
		<div class="mwm-newsletter-band__grid">
			<div class="mwm-newsletter-band__text">
				<?php if ( ! empty( $attributes['eyebrow'] ) ) : ?>
					<p class="mwm-eyebrow"><?php echo esc_html( $attributes['eyebrow'] ); ?></p>
				<?php endif; ?>
				<?php if ( ! empty( $attributes['title'] ) ) : ?>
					<h2 class="mwm-newsletter-band__title" id="<?php echo esc_attr( $mwm_uid ); ?>-title"><?php echo mwm_uca_title( (string) $attributes['title'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h2>
				<?php endif; ?>
				<?php if ( ! empty( $attributes['text'] ) ) : ?>
					<p class="mwm-newsletter-band__lead"><?php echo esc_html( $attributes['text'] ); ?></p>
				<?php endif; ?>
			</div>

			<div class="mwm-newsletter-band__action">
				<?php if ( ! $mwm_available && ! $mwm_is_preview ) : ?>
					<?php echo mwm_uca_form_unavailable( 'is-inverse' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<?php else : ?>
					<form
						class="mwm-form mwm-form--inverse mwm-newsletter-band__form"
						action="<?php echo esc_url( home_url( '/?na=s' ) ); ?>"
						method="post"
						novalidate
						<?php if ( ! empty( $attributes['title'] ) ) : ?>
							aria-labelledby="<?php echo esc_attr( $mwm_uid ); ?>-title"
						<?php else : ?>
							aria-label="<?php esc_attr_e( 'Suscripción al boletín', 'ucaemprende' ); ?>"
						<?php endif; ?>
						<?php if ( $mwm_is_preview ) : ?>
							onsubmit="return false;"
						<?php else : ?>
							data-mwm-newsletter="<?php echo esc_attr( wp_json_encode( $mwm_config ) ); ?>"
						<?php endif; ?>
					>
						<input type="hidden" name="nfid" value="<?php echo esc_attr( Newsletter_Band::FORM_ID ); ?>">
						<input type="hidden" name="nr" value="mwm-newsletter-band">
						<?php if ( '' !== Newsletter_Band::language() ) : ?>
							<input type="hidden" name="nlang" value="<?php echo esc_attr( Newsletter_Band::language() ); ?>">
						<?php endif; ?>
						<input type="hidden" name="mwm_nl_return" value="<?php echo esc_url( $mwm_return ); ?>">
						<div class="mwm-newsletter-band__hp" aria-hidden="true">
							<label for="<?php echo esc_attr( $mwm_uid ); ?>-hp"><?php esc_html_e( 'No rellenes este campo', 'ucaemprende' ); ?></label>
							<input type="text" id="<?php echo esc_attr( $mwm_uid ); ?>-hp" name="<?php echo esc_attr( Newsletter_Band::HONEYPOT ); ?>" value="" tabindex="-1" autocomplete="off">
						</div>

						<div class="mwm-newsletter-band__field">
							<label class="mwm-newsletter-band__label" for="<?php echo esc_attr( $mwm_uid ); ?>-email"><?php echo esc_html( $mwm_label ? $mwm_label : __( 'Correo electrónico', 'ucaemprende' ) ); ?></label>
							<div class="mwm-form__inline mwm-newsletter-band__inline">
								<input
									type="email"
									id="<?php echo esc_attr( $mwm_uid ); ?>-email"
									name="ne"
									required
									aria-required="true"
									autocomplete="email"
									inputmode="email"
									spellcheck="false"
									<?php if ( ! empty( $attributes['placeholder'] ) ) : ?>
										placeholder="<?php echo esc_attr( $attributes['placeholder'] ); ?>"
									<?php endif; ?>
									<?php if ( 'email' === $mwm_error ) : ?>
										aria-invalid="true" aria-describedby="<?php echo esc_attr( $mwm_uid ); ?>-email-error"
									<?php endif; ?>
								>
								<button type="submit" class="mwm-btn mwm-btn--primary mwm-btn--lg mwm-newsletter-band__submit">
									<span class="mwm-newsletter-band__submit-label"><?php echo esc_html( (string) ( $attributes['buttonLabel'] ?? '' ) ); ?></span>
								</button>
							</div>
							<p class="mwm-newsletter-band__error" id="<?php echo esc_attr( $mwm_uid ); ?>-email-error" data-mwm-nl-error="email" <?php echo 'email' === $mwm_error ? '' : 'hidden'; ?>><?php echo 'email' === $mwm_error ? esc_html( $mwm_messages['email'] ) : ''; ?></p>
						</div>

						<div class="mwm-form__legal mwm-newsletter-band__consent">
							<input
								type="checkbox"
								id="<?php echo esc_attr( $mwm_uid ); ?>-ny"
								name="ny"
								value="1"
								required
								aria-required="true"
								<?php if ( 'privacy' === $mwm_error ) : ?>
									aria-invalid="true" aria-describedby="<?php echo esc_attr( $mwm_uid ); ?>-ny-error"
								<?php endif; ?>
							>
							<div class="mwm-newsletter-band__consent-text">
								<label for="<?php echo esc_attr( $mwm_uid ); ?>-ny"><?php echo esc_html( $mwm_consent ); ?></label>
								<?php if ( '' !== $mwm_link_text ) : ?>
									<a href="<?php echo esc_url( mwm_uca_url( $mwm_link_url ) ); ?>"><?php echo esc_html( $mwm_link_text ); ?></a>
								<?php endif; ?>
							</div>
						</div>
						<p class="mwm-newsletter-band__error" id="<?php echo esc_attr( $mwm_uid ); ?>-ny-error" data-mwm-nl-error="privacy" <?php echo 'privacy' === $mwm_error ? '' : 'hidden'; ?>><?php echo 'privacy' === $mwm_error ? esc_html( $mwm_messages['privacy'] ) : ''; ?></p>

						<div class="mwm-newsletter-band__status<?php echo $mwm_note_type ? ' is-' . esc_attr( $mwm_note_type ) : ''; ?>" role="status" aria-live="polite" aria-atomic="true" data-mwm-nl-status tabindex="-1"><?php echo esc_html( $mwm_note ); ?></div>
					</form>
				<?php endif; ?>
			</div>
		</div>
	</div>
</section>
