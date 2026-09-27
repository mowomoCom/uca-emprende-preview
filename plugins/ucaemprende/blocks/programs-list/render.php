<?php
/**
 * Listado de programas en filas (ProgramasPage.jsx → LISTADO + ProgramRow).
 *
 * @package MwmUcaEmprende
 *
 * @var array $attributes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$mwm_args = array(
	'post_type'           => 'programa',
	'post_status'         => 'publish',
	'posts_per_page'      => (int) ( $attributes['count'] ?? -1 ) ?: -1,
	'orderby'             => array( 'menu_order' => 'ASC', 'title' => 'ASC' ),
	'no_found_rows'       => true,
	'ignore_sticky_posts' => true,
);
$mwm_tipos = array_filter( array_map( 'sanitize_title', explode( ',', (string) ( $attributes['tipo'] ?? '' ) ) ) );
if ( $mwm_tipos ) {
	$mwm_args['tax_query'] = array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
		array(
			'taxonomy' => 'tipo-programa',
			'field'    => 'slug',
			'terms'    => $mwm_tipos,
		),
	);
}
$mwm_programs = get_posts( $mwm_args );

$mwm_classes = 'mwm-programs-list mwm-section ' . ( 'white' === ( $attributes['background'] ?? 'alt' ) ? 'is-bg-white' : 'is-bg-alt' );
$mwm_wrapper = get_block_wrapper_attributes( array( 'class' => $mwm_classes ) );
$mwm_eyebrow = (string) ( $attributes['eyebrow'] ?? '' );
$mwm_title   = (string) ( $attributes['title'] ?? '' );
$mwm_lead    = (string) ( $attributes['lead'] ?? '' );
$mwm_link    = (string) ( $attributes['linkLabel'] ?? '' );
$mwm_ribbon  = (string) ( $attributes['ribbonLabel'] ?? '' );
?>
<section <?php echo $mwm_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="mwm-container">
		<?php if ( '' !== $mwm_eyebrow || '' !== $mwm_title || '' !== $mwm_lead ) : ?>
			<header class="mwm-section-head mwm-programs-list__head">
				<div class="mwm-section-head__text">
					<?php if ( '' !== $mwm_eyebrow ) : ?>
						<p class="mwm-eyebrow is-primary"><?php echo esc_html( $mwm_eyebrow ); ?></p>
					<?php endif; ?>
					<?php if ( '' !== $mwm_title ) : ?>
						<h2 class="mwm-section-head__title is-sm"><?php echo mwm_uca_title( $mwm_title ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h2>
					<?php endif; ?>
					<?php if ( '' !== $mwm_lead ) : ?>
						<p class="mwm-section-head__lead"><?php echo esc_html( $mwm_lead ); ?></p>
					<?php endif; ?>
				</div>
			</header>
		<?php endif; ?>

		<?php if ( $mwm_programs ) : ?>
			<ul class="mwm-programs-list__list" role="list">
				<?php
				foreach ( $mwm_programs as $mwm_p ) :
					$mwm_pid      = (int) $mwm_p->ID;
					$mwm_tone     = (string) mwm_uca_meta( $mwm_pid, 'tono' );
					$mwm_featured = (bool) mwm_uca_meta( $mwm_pid, 'destacado' );
					$mwm_icon     = (string) mwm_uca_meta( $mwm_pid, 'icono' );
					$mwm_tag      = (string) mwm_uca_meta( $mwm_pid, 'tag' );
					$mwm_desc     = (string) mwm_uca_meta( $mwm_pid, 'lead' );
					if ( '' === $mwm_desc ) {
						$mwm_desc = get_the_excerpt( $mwm_p );
					}
					$mwm_datos = array_slice(
						array_values(
							array_filter(
								(array) mwm_uca_meta( $mwm_pid, 'datos' ),
								static function ( $d ) {
									return is_array( $d ) && ( ! empty( $d['clave'] ) || ! empty( $d['valor'] ) );
								}
							)
						),
						0,
						3
					);
					$mwm_url      = get_permalink( $mwm_p );
					$mwm_title_id = wp_unique_id( 'mwm-prg-' . $mwm_pid . '-' );
					$mwm_row_cls  = 'mwm-programs-list__row' . ( 'accent' === $mwm_tone ? ' is-accent' : '' ) . ( $mwm_featured ? ' is-featured' : '' );
					?>
					<li class="<?php echo esc_attr( $mwm_row_cls ); ?>">
						<article class="mwm-programs-list__card" aria-labelledby="<?php echo esc_attr( $mwm_title_id ); ?>">
							<span class="mwm-programs-list__icon" aria-hidden="true"><?php echo mwm_uca_icon( $mwm_icon ? $mwm_icon : 'graduationCap', 34, 1.75 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
							<div class="mwm-programs-list__body">
								<?php if ( '' !== $mwm_tag || ( $mwm_featured && '' !== $mwm_ribbon ) ) : ?>
									<div class="mwm-programs-list__tags">
										<?php if ( '' !== $mwm_tag ) : ?>
											<span class="mwm-programs-list__tag"><?php echo esc_html( $mwm_tag ); ?></span>
										<?php endif; ?>
										<?php if ( $mwm_featured && '' !== $mwm_ribbon ) : ?>
											<span class="mwm-badge mwm-badge--ribbon"><?php echo esc_html( $mwm_ribbon ); ?></span>
										<?php endif; ?>
									</div>
								<?php endif; ?>
								<h3 class="mwm-programs-list__title" id="<?php echo esc_attr( $mwm_title_id ); ?>"><?php echo esc_html( get_the_title( $mwm_p ) ); ?></h3>
								<?php if ( '' !== $mwm_desc ) : ?>
									<p class="mwm-programs-list__desc"><?php echo esc_html( $mwm_desc ); ?></p>
								<?php endif; ?>
								<?php if ( $mwm_datos ) : ?>
									<dl class="mwm-programs-list__meta">
										<?php foreach ( $mwm_datos as $mwm_d ) : ?>
											<div class="mwm-programs-list__meta-item">
												<dt><?php echo esc_html( $mwm_d['clave'] ?? '' ); ?></dt>
												<dd><?php echo esc_html( $mwm_d['valor'] ?? '' ); ?></dd>
											</div>
										<?php endforeach; ?>
									</dl>
								<?php endif; ?>
							</div>
							<div class="mwm-programs-list__cta">
								<?php
								echo mwm_uca_button( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
									$mwm_link,
									$mwm_url,
									'outline',
									'md',
									array(
										'iconRight' => 'arrowRight',
										'attrs'     => array( 'aria-describedby' => $mwm_title_id ),
									)
								);
								?>
							</div>
						</article>
					</li>
				<?php endforeach; ?>
			</ul>
		<?php else : ?>
			<div class="mwm-empty">
				<?php echo mwm_uca_icon( 'graduationCap', 32, 1.75 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<p class="mwm-empty__title"><?php esc_html_e( 'No hay programas publicados todavía.', 'ucaemprende' ); ?></p>
			</div>
		<?php endif; ?>
	</div>
</section>
