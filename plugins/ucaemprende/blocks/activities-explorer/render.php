<?php
/**
 * Explorador de actividades (ActividadesPageNueva.jsx :169-245 y :304-565).
 *
 * SSR: la lista completa de próximas actividades agrupada por mes (SEO / sin JS).
 * view.js: filtros de fecha y categoría, búsqueda (evento mwm:activity-search y ?q=), vistas lista/calendario,
 * selector próximas/anteriores (?ver=anteriores) y paginación por meses, todo en cliente sobre el JSON que se emite aquí.
 *
 * @package MwmUcaEmprende
 *
 * @var array $attributes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'mwm_uca_activities_explorer_month_label' ) ) {
	/**
	 * "2026-10" → "Octubre 2026".
	 */
	function mwm_uca_activities_explorer_month_label( string $ym ): string {
		list( $y, $m ) = array_map( 'intval', explode( '-', $ym ) );
		$name          = mwm_uca_month( $m );
		return mb_strtoupper( mb_substr( $name, 0, 1 ) ) . mb_substr( $name, 1 ) . ' ' . $y;
	}
}

if ( ! function_exists( 'mwm_uca_activities_explorer_row' ) ) {
	/**
	 * Fila de la línea temporal (ActTimelineRow). view.js genera exactamente el mismo marcado.
	 *
	 * @param array  $a   mwm_uca_activity().
	 * @param string $cta Texto del enlace.
	 */
	function mwm_uca_activities_explorer_row( array $a, string $cta, string $cta_info = '' ): string {
		if ( '' !== $cta_info && 'abierta' !== ( $a['status'] ?? 'abierta' ) ) {
			$cta = $cta_info;
		}
		$place = implode( ' · ', array_filter( array( $a['location'], $a['duration'] ) ) );
		ob_start();
		?>
		<article class="mwm-activities-explorer__row<?php echo $a['featured'] ? ' is-featured' : ''; ?>">
			<?php echo mwm_uca_activity_thumb( $a, 88, 'mwm-activities-explorer__thumb' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<div class="mwm-activities-explorer__when">
				<span class="mwm-activities-explorer__dow"><?php echo esc_html( $a['date']['dow'] ); ?></span>
				<span class="mwm-activities-explorer__day"><?php echo esc_html( $a['date']['day'] ); ?></span>
				<span class="mwm-activities-explorer__time"><?php echo esc_html( $a['time'] ); ?></span>
			</div>
			<div class="mwm-activities-explorer__info">
				<div class="mwm-activities-explorer__meta">
					<?php if ( '' !== $a['category'] ) : ?>
						<span class="mwm-badge"><?php echo esc_html( $a['category'] ); ?></span>
					<?php endif; ?>
					<?php if ( $a['featured'] ) : ?>
						<span class="mwm-badge mwm-badge--ribbon"><?php esc_html_e( '★ Destacada', 'ucaemprende' ); ?></span>
					<?php endif; ?>
					<?php if ( ! empty( $a['status_label'] ) ) : ?>
						<span class="mwm-badge mwm-activities-explorer__status is-<?php echo esc_attr( $a['status'] ); ?>"><span class="mwm-sr-only"><?php esc_html_e( 'Estado de inscripción:', 'ucaemprende' ); ?> </span><?php echo esc_html( $a['status_label'] ); ?></span>
					<?php endif; ?>
					<?php if ( '' !== $place ) : ?>
						<span class="mwm-activities-explorer__place"><?php echo mwm_uca_icon( 'mapPin', 13 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> <?php echo esc_html( $place ); ?></span>
					<?php endif; ?>
				</div>
				<h3 class="mwm-activities-explorer__title"><a class="mwm-activities-explorer__link" href="<?php echo esc_url( $a['url'] ); ?>"><?php echo esc_html( wp_strip_all_tags( html_entity_decode( $a['title'], ENT_QUOTES, 'UTF-8' ) ) ); ?></a></h3>
				<?php if ( '' !== $a['excerpt'] ) : ?>
					<p class="mwm-activities-explorer__desc"><?php echo esc_html( wp_strip_all_tags( $a['excerpt'] ) ); ?></p>
				<?php endif; ?>
			</div>
			<div class="mwm-activities-explorer__side">
				<?php if ( '' !== $a['seats'] && $a['seats'] !== ( $a['status_label'] ?? '' ) ) : ?>
					<span class="mwm-activities-explorer__seats"><?php echo esc_html( $a['seats'] ); ?></span>
				<?php endif; ?>
				<span class="mwm-activities-explorer__cta" aria-hidden="true"><?php echo esc_html( $cta ); ?> <?php echo mwm_uca_icon( 'arrowRight', 15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			</div>
		</article>
		<?php
		return (string) ob_get_clean();
	}
}

// Ventana de 12 meses (tope 150): la agenda embebida no crece sin límite.
$mwm_acts = \MwmUcaEmprende\Queries::upcoming_activities( 150, array( 'to' => wp_date( 'Y-m-d', strtotime( '+12 months' ) ) ) );

// Actividades ya celebradas (selector «Anteriores»): solo viajan en el JSON, view.js las pinta al elegirlas.
$mwm_show_past  = ! array_key_exists( 'showPast', $attributes ) || ! empty( $attributes['showPast'] );
$mwm_past       = $mwm_show_past ? \MwmUcaEmprende\Queries::past_activities( 1000 ) : array();
$mwm_past_label = trim( (string) ( $attributes['pastLabel'] ?? '' ) );
$mwm_past_label = '' !== $mwm_past_label ? $mwm_past_label : __( 'Finalizada', 'ucaemprende' );
$mwm_tab_next   = trim( (string) ( $attributes['upcomingTabLabel'] ?? '' ) );
$mwm_tab_past   = trim( (string) ( $attributes['pastTabLabel'] ?? '' ) );
$mwm_tab_next   = '' !== $mwm_tab_next ? $mwm_tab_next : __( 'Próximas', 'ucaemprende' );
$mwm_tab_past   = '' !== $mwm_tab_past ? $mwm_tab_past : __( 'Anteriores', 'ucaemprende' );

// Agrupación por mes (Y-m).
$mwm_months = array();
foreach ( $mwm_acts as $mwm_a ) {
	if ( empty( $mwm_a['date']['ymd'] ) ) {
		continue;
	}
	$mwm_ym                  = substr( $mwm_a['date']['ymd'], 0, 7 );
	$mwm_months[ $mwm_ym ][] = $mwm_a;
}

$mwm_terms = array();
if ( ! empty( $attributes['showCategories'] ) ) {
	$mwm_terms = get_terms(
		array(
			'taxonomy'   => 'tipo-actividad',
			'hide_empty' => true, // Sin píldoras que llevan a un listado vacío.
			'orderby'    => 'term_id',
		)
	);
	$mwm_terms = is_wp_error( $mwm_terms ) ? array() : $mwm_terms;
}

$mwm_view  = 'calendario' === ( $attributes['defaultView'] ?? 'lista' ) ? 'calendario' : 'lista';
$mwm_cta   = (string) ( $attributes['ctaLabel'] ?? '' );
$mwm_total = count( $mwm_acts );
$mwm_uid   = wp_unique_id( 'mwm-ae-' );

// Iconos que necesita view.js (trazados SVG de helpers.php).
$mwm_icon_names = array( 'mapPin', 'arrowRight', 'x', 'calendar', 'chevronDown', 'chevronLeft', 'chevronRight', 'lightbulb', 'play', 'sparkles', 'users', 'award', 'target', 'graduationCap' );
$mwm_icons      = array_intersect_key( mwm_uca_icon_paths(), array_flip( $mwm_icon_names ) );

$mwm_data = array(
	// JSON público + estado de inscripción (Rest::public_activity() no lo incluye).
	'activities' => array_values(
		array_merge(
			array_map(
				function ( $a ) {
					return array_merge(
						\MwmUcaEmprende\Rest::public_activity( $a ),
						array(
							'status'      => (string) ( $a['status'] ?? '' ),
							'statusLabel' => (string) ( $a['status_label'] ?? '' ),
						)
					);
				},
				$mwm_acts
			),
			// Celebradas: estado «finalizada» y sin plazas (ya no aplica).
			array_map(
				function ( $a ) use ( $mwm_past_label ) {
					return array_merge(
						\MwmUcaEmprende\Rest::public_activity( $a ),
						array(
							'seats'       => '',
							'status'      => 'finalizada',
							'statusLabel' => $mwm_past_label,
							'past'        => true,
						)
					);
				},
				$mwm_past
			)
		)
	),
	'icons'      => $mwm_icons,
	'view'       => $mwm_view,
	// Sin próximas pero con celebradas: se abre directamente en «Anteriores».
	'mode'       => ( ! $mwm_acts && $mwm_past ) ? 'past' : 'upcoming',
	'step'       => max( 1, (int) ( $attributes['monthsStep'] ?? 2 ) ),
	'labels'     => array(
		'allDates'     => (string) ( $attributes['allDatesLabel'] ?? '' ),
		'cta'          => $mwm_cta,
		'ctaInfo'      => (string) ( $attributes['ctaInfoLabel'] ?? '' ),
		'loadMore'     => (string) ( $attributes['loadMoreLabel'] ?? '' ),
		'emptyTitle'   => (string) ( $attributes['emptyTitle'] ?? '' ),
		'emptyText'    => (string) ( $attributes['emptyText'] ?? '' ),
		'noneTitle'    => (string) ( $attributes['noneTitle'] ?? '' ),
		'noneText'     => (string) ( $attributes['noneText'] ?? '' ),
		'clearFilters' => __( 'Limpiar filtros', 'ucaemprende' ),
		'featured'     => __( '★ Destacada', 'ucaemprende' ),
		'statusPrefix' => __( 'Estado de inscripción:', 'ucaemprende' ),
	),
);

$mwm_wrapper = get_block_wrapper_attributes( array( 'class' => 'mwm-activities-explorer alignfull is-view-' . $mwm_view ) );
?>
<section <?php echo $mwm_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> data-mwm-activities-explorer aria-label="<?php esc_attr_e( 'Agenda de actividades', 'ucaemprende' ); ?>">
	<div class="mwm-activities-explorer__bar">
		<div class="mwm-container mwm-activities-explorer__bar-inner">
			<div class="mwm-activities-explorer__bar-row">
				<?php if ( $mwm_past ) : ?>
					<div class="mwm-activities-explorer__views mwm-activities-explorer__tense" role="group" aria-label="<?php esc_attr_e( 'Periodo', 'ucaemprende' ); ?>">
						<button type="button" class="mwm-activities-explorer__view" data-ae-mode="upcoming" aria-pressed="true"><?php echo esc_html( $mwm_tab_next ); ?></button>
						<button type="button" class="mwm-activities-explorer__view" data-ae-mode="past" aria-pressed="false"><?php echo esc_html( $mwm_tab_past ); ?></button>
					</div>
				<?php endif; ?>
				<div class="mwm-activities-explorer__date" data-ae-date>
					<button type="button" class="mwm-activities-explorer__date-toggle" aria-expanded="false" aria-haspopup="dialog" aria-controls="<?php echo esc_attr( $mwm_uid ); ?>-pop" data-ae-date-toggle>
						<?php echo mwm_uca_icon( 'calendar', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<span data-ae-date-label><?php echo esc_html( (string) ( $attributes['allDatesLabel'] ?? '' ) ); ?></span>
						<?php echo mwm_uca_icon( 'chevronDown', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</button>
					<div class="mwm-activities-explorer__pop" id="<?php echo esc_attr( $mwm_uid ); ?>-pop" role="dialog" aria-label="<?php esc_attr_e( 'Filtrar por fecha', 'ucaemprende' ); ?>" hidden data-ae-pop></div>
				</div>

				<?php if ( $mwm_terms ) : ?>
					<div class="mwm-activities-explorer__cats" role="group" aria-labelledby="<?php echo esc_attr( $mwm_uid ); ?>-cats">
						<span class="mwm-activities-explorer__label" id="<?php echo esc_attr( $mwm_uid ); ?>-cats"><?php echo esc_html( (string) ( $attributes['categoryLabel'] ?? '' ) ); ?></span>
						<div class="mwm-activities-explorer__cats-list">
							<button type="button" class="mwm-activities-explorer__cat" aria-pressed="true" data-ae-cat=""><?php echo esc_html( (string) ( $attributes['allCategoriesLabel'] ?? '' ) ); ?></button>
							<?php foreach ( $mwm_terms as $mwm_term ) : ?>
								<button type="button" class="mwm-activities-explorer__cat" aria-pressed="false" data-ae-cat="<?php echo esc_attr( $mwm_term->slug ); ?>" data-ae-cat-slug="<?php echo esc_attr( $mwm_term->slug ); ?>"><?php echo esc_html( $mwm_term->name ); ?></button>
							<?php endforeach; ?>
						</div>
					</div>
				<?php endif; ?>

				<div class="mwm-activities-explorer__right">
					<span class="mwm-activities-explorer__count" aria-live="polite" data-ae-count>
						<?php
						/* translators: %d: número de actividades. */
						echo esc_html( sprintf( _n( '%d resultado', '%d resultados', $mwm_total, 'ucaemprende' ), $mwm_total ) );
						?>
					</span>
					<div class="mwm-activities-explorer__views" role="group" aria-label="<?php esc_attr_e( 'Vista', 'ucaemprende' ); ?>">
						<button type="button" class="mwm-activities-explorer__view" data-ae-view="lista" aria-pressed="<?php echo 'lista' === $mwm_view ? 'true' : 'false'; ?>"><?php esc_html_e( 'Lista', 'ucaemprende' ); ?></button>
						<button type="button" class="mwm-activities-explorer__view" data-ae-view="calendario" aria-pressed="<?php echo 'calendario' === $mwm_view ? 'true' : 'false'; ?>"><?php esc_html_e( 'Calendario', 'ucaemprende' ); ?></button>
					</div>
				</div>
			</div>
			<div class="mwm-activities-explorer__applied" data-ae-applied hidden></div>
		</div>
	</div>

	<div class="mwm-container mwm-activities-explorer__body" data-ae-body>
		<?php if ( ! $mwm_months ) : ?>
			<div class="mwm-activities-explorer__empty">
				<?php echo mwm_uca_icon( 'calendar', 40, 1.5 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<h3 class="mwm-activities-explorer__empty-title"><?php echo esc_html( (string) ( $attributes['noneTitle'] ?? '' ) ); ?></h3>
				<p class="mwm-activities-explorer__empty-text"><?php echo esc_html( (string) ( $attributes['noneText'] ?? '' ) ); ?></p>
			</div>
		<?php else : ?>
			<?php foreach ( $mwm_months as $mwm_ym => $mwm_list ) : ?>
				<div class="mwm-activities-explorer__month" data-ae-month="<?php echo esc_attr( $mwm_ym ); ?>">
					<div class="mwm-activities-explorer__month-head">
						<h2 class="mwm-activities-explorer__month-title" tabindex="-1"><?php echo esc_html( mwm_uca_activities_explorer_month_label( $mwm_ym ) ); ?></h2>
						<span class="mwm-activities-explorer__month-count">
							<?php
							/* translators: %d: número de actividades del mes. */
							echo esc_html( sprintf( _n( '%d actividad', '%d actividades', count( $mwm_list ), 'ucaemprende' ), count( $mwm_list ) ) );
							?>
						</span>
					</div>
					<div class="mwm-activities-explorer__rows">
						<?php
						foreach ( $mwm_list as $mwm_a ) {
							echo mwm_uca_activities_explorer_row( $mwm_a, $mwm_cta, (string) ( $attributes['ctaInfoLabel'] ?? '' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
						}
						?>
					</div>
				</div>
			<?php endforeach; ?>
		<?php endif; ?>
	</div>

	<script type="application/json" data-ae-data><?php echo wp_json_encode( $mwm_data, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP ); ?></script>
</section>
