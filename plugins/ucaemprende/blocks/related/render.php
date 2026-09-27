<?php
/**
 * Relacionados (ActividadDetalle.jsx :228-280, ProgramaPage.jsx :185-208, ArticuloPage.jsx :131-148).
 *
 * @package MwmUcaEmprende
 *
 * @var array    $attributes
 * @var WP_Block $block
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'mwm_uca_related_excerpt' ) ) {
	/**
	 * Texto corto de una tarjeta: meta «lead», extracto manual o recorte del contenido.
	 */
	function mwm_uca_related_excerpt( int $id, int $words = 18 ): string {
		$lead = (string) mwm_uca_meta( $id, 'lead' );
		if ( '' === $lead ) {
			$lead = has_excerpt( $id ) ? get_the_excerpt( $id ) : wp_strip_all_tags( strip_shortcodes( (string) get_post_field( 'post_content', $id ) ) );
		}
		return wp_trim_words( $lead, $words, '…' );
	}
}

$mwm_source = in_array( $attributes['source'] ?? '', array( 'actividad', 'programa', 'post' ), true ) ? $attributes['source'] : 'actividad';
$mwm_cur    = (int) ( ( isset( $block ) && $block instanceof WP_Block && ! empty( $block->context['postId'] ) ) ? $block->context['postId'] : get_the_ID() );
$mwm_items  = \MwmUcaEmprende\Queries::related( $mwm_cur, $mwm_source, 3 );

if ( ! $mwm_items ) {
	if ( defined( 'REST_REQUEST' ) && REST_REQUEST ) {
		echo '<p class="mwm-empty">' . esc_html__( 'No hay contenidos relacionados que mostrar.', 'ucaemprende' ) . '</p>';
	}
	return;
}

$mwm_auto    = array(
	'actividad' => __( 'Sigue explorando', 'ucaemprende' ),
	'programa'  => __( 'Otros programas', 'ucaemprende' ),
	'post'      => __( 'Sigue leyendo', 'ucaemprende' ),
);
$mwm_title   = trim( (string) ( $attributes['title'] ?? '' ) );
$mwm_eyebrow = trim( (string) ( $attributes['eyebrow'] ?? '' ) );
if ( '' === $mwm_eyebrow ) {
	$mwm_eyebrow = $mwm_auto[ $mwm_source ];
}
if ( '-' === $mwm_eyebrow || 0 === strcasecmp( $mwm_eyebrow, $mwm_title ) ) {
	$mwm_eyebrow = '';
}
$mwm_link_label = trim( (string) ( $attributes['linkLabel'] ?? '' ) );

$mwm_wrapper = get_block_wrapper_attributes( array( 'class' => 'mwm-related mwm-section is-bg-alt alignfull is-' . $mwm_source ) );
?>
<section <?php echo $mwm_wrapper; // phpcs:ignore ?>>
	<div class="mwm-container">
		<div class="mwm-related__head">
			<div>
				<?php if ( '' !== $mwm_eyebrow ) : ?>
					<span class="mwm-eyebrow is-primary"><?php echo esc_html( $mwm_eyebrow ); ?></span>
				<?php endif; ?>
				<?php if ( '' !== $mwm_title ) : ?>
					<h2 class="mwm-related__title"><?php echo mwm_uca_title( $mwm_title ); // phpcs:ignore ?></h2>
				<?php endif; ?>
			</div>
			<?php if ( '' !== $mwm_link_label ) : ?>
				<a class="mwm-link-arrow" href="<?php echo esc_url( mwm_uca_url( $attributes['linkUrl'] ?? '' ) ); ?>"><?php echo esc_html( $mwm_link_label ); ?> <?php echo mwm_uca_icon( 'arrowRight', 16 ); // phpcs:ignore ?></a>
			<?php endif; ?>
		</div>

		<ul class="mwm-related__grid">
			<?php
			foreach ( $mwm_items as $mwm_item ) :
				if ( 'actividad' === $mwm_source ) :
					$mwm_a = $mwm_item;
					?>
					<li>
						<a class="mwm-related__card mwm-related__card--activity<?php echo $mwm_a['featured'] ? ' is-featured' : ''; ?>" href="<?php echo esc_url( $mwm_a['url'] ); ?>">
							<div class="mwm-related__media<?php echo $mwm_a['image_id'] ? '' : ' is-empty'; ?>">
								<?php
								if ( $mwm_a['image_id'] ) {
									echo wp_get_attachment_image( $mwm_a['image_id'], 'medium_large', false, array( 'alt' => '', 'loading' => 'lazy' ) );
								} else {
									echo '<span class="mwm-related__fallback">' . mwm_uca_icon( mwm_uca_activity_icon( $mwm_a['category'] ), 48, 1.5 ) . '</span>'; // phpcs:ignore
								}
								?>
								<?php if ( $mwm_a['date']['ts'] ) : ?>
									<span class="mwm-related__date">
										<span class="mwm-related__date-day"><?php echo esc_html( $mwm_a['date']['day'] ); ?></span>
										<span class="mwm-related__date-dow"><?php echo esc_html( $mwm_a['date']['dow'] ); ?></span>
									</span>
								<?php endif; ?>
							</div>
							<div class="mwm-related__body">
								<?php if ( $mwm_a['category'] ) : ?>
									<span class="mwm-badge mwm-related__badge"><?php echo esc_html( $mwm_a['category'] ); ?></span>
								<?php endif; ?>
								<h3 class="mwm-related__card-title"><?php echo esc_html( $mwm_a['title'] ); ?></h3>
								<?php if ( $mwm_a['location'] ) : ?>
									<span class="mwm-related__place"><?php echo mwm_uca_icon( 'mapPin', 13 ); // phpcs:ignore ?> <?php echo esc_html( $mwm_a['location'] ); ?></span>
								<?php endif; ?>
							</div>
						</a>
					</li>
					<?php
				elseif ( 'programa' === $mwm_source ) :
					$mwm_pid  = (int) $mwm_item->ID;
					$mwm_tone = (string) mwm_uca_meta( $mwm_pid, 'tono' );
					$mwm_icon = (string) mwm_uca_meta( $mwm_pid, 'icono' );
					$mwm_tag  = (string) mwm_uca_meta( $mwm_pid, 'tag' );
					?>
					<li>
						<a class="mwm-related__card mwm-related__card--program" href="<?php echo esc_url( get_permalink( $mwm_pid ) ); ?>">
							<span class="mwm-related__icon is-<?php echo esc_attr( sanitize_html_class( $mwm_tone ? $mwm_tone : 'primary' ) ); ?>"><?php echo mwm_uca_icon( $mwm_icon ? $mwm_icon : 'graduationCap', 26, 1.75 ); // phpcs:ignore ?></span>
							<?php if ( '' !== $mwm_tag ) : ?>
								<span class="mwm-related__tag"><?php echo esc_html( $mwm_tag ); ?></span>
							<?php endif; ?>
							<h3 class="mwm-related__card-title"><?php echo esc_html( get_the_title( $mwm_pid ) ); ?></h3>
							<p class="mwm-related__desc"><?php echo esc_html( mwm_uca_related_excerpt( $mwm_pid ) ); ?></p>
							<span class="mwm-related__more"><?php esc_html_e( 'Ver programa', 'ucaemprende' ); ?> <?php echo mwm_uca_icon( 'arrowRight', 15 ); // phpcs:ignore ?></span>
						</a>
					</li>
					<?php
				else :
					$mwm_pid  = (int) $mwm_item->ID;
					$mwm_cats = get_the_category( $mwm_pid );
					$mwm_img  = (int) get_post_thumbnail_id( $mwm_pid );
					?>
					<li>
						<a class="mwm-related__card mwm-related__card--post" href="<?php echo esc_url( get_permalink( $mwm_pid ) ); ?>">
							<div class="mwm-related__media<?php echo $mwm_img ? '' : ' is-gradient'; ?>">
								<?php
								if ( $mwm_img ) {
									echo wp_get_attachment_image( $mwm_img, 'medium_large', false, array( 'alt' => '', 'loading' => 'lazy' ) );
								}
								?>
							</div>
							<div class="mwm-related__body is-post">
								<?php if ( $mwm_cats ) : ?>
									<span class="mwm-eyebrow"><?php echo esc_html( $mwm_cats[0]->name ); ?></span>
								<?php endif; ?>
								<h3 class="mwm-related__card-title"><?php echo esc_html( get_the_title( $mwm_pid ) ); ?></h3>
								<p class="mwm-related__desc"><?php echo esc_html( mwm_uca_related_excerpt( $mwm_pid, 16 ) ); ?></p>
								<div class="mwm-related__foot">
									<span class="mwm-related__post-date"><?php echo esc_html( mwm_uca_date_short( (string) get_the_date( 'Y-m-d', $mwm_pid ) ) ); ?></span>
									<span class="mwm-related__read"><?php esc_html_e( 'Leer →', 'ucaemprende' ); ?></span>
								</div>
							</div>
						</a>
					</li>
					<?php
				endif;
			endforeach;
			?>
		</ul>
	</div>
</section>
