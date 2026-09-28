<?php
/**
 * Hero de las páginas interiores.
 *
 * Maqueta: ActividadesPageNueva.jsx :100-153 (buscador), ProgramasPage.jsx :50-72, BlogPage.jsx :28-49,
 * SobrePage.jsx :39-61, ContactoPage.jsx :31-52 (simple) y LegalPages.jsx :118-136 (legal).
 *
 * @package MwmUcaEmprende
 *
 * @var array $attributes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'mwm_uca_hero_interior_default' ) ) {
	/**
	 * Default declarado en block.json para un attribute (para saber si el editor lo ha tocado).
	 */
	function mwm_uca_hero_interior_default( string $key ) {
		$type = WP_Block_Type_Registry::get_instance()->get_registered( 'mwm/hero-interior' );
		return $type && isset( $type->attributes[ $key ]['default'] ) ? $type->attributes[ $key ]['default'] : '';
	}
}

if ( ! function_exists( 'mwm_uca_hero_interior_context' ) ) {
	/**
	 * Título, entradilla y migas intermedias según la vista actual (archivo, búsqueda, single…).
	 *
	 * @param bool $archive true = modo fromArchive; false = modo fromPost.
	 * @return array{title:string,lead:string,crumbs:array,current:string}
	 */
	function mwm_uca_hero_interior_context( bool $archive ): array {
		$out = array( 'title' => '', 'lead' => '', 'crumbs' => array(), 'current' => '' );

		if ( $archive ) {
			if ( is_search() ) {
				global $wp_query;
				/* translators: %s: término buscado. */
				$out['title'] = sprintf( __( 'Resultados para «%s»', 'ucaemprende' ), get_search_query( false ) );
				$n            = (int) ( $wp_query->found_posts ?? 0 );
				/* translators: %d: número de resultados. */
				$out['lead']    = sprintf( _n( '%d resultado encontrado.', '%d resultados encontrados.', $n, 'ucaemprende' ), $n );
				$out['current'] = __( 'Búsqueda', 'ucaemprende' );
			} elseif ( is_home() ) {
				// Índice del blog: textos de la maqueta (BlogPage.jsx) salvo que la página de entradas tenga extracto.
				$page_id        = (int) get_option( 'page_for_posts' );
				$out['title']   = __( 'Ideas, guías y ==aprendizajes==.', 'ucaemprende' );
				$out['lead']    = $page_id && has_excerpt( $page_id ) ? get_the_excerpt( $page_id ) : __( 'Todo lo que aprendemos acompañando a emprendedores, en artículos cortos y prácticos. Sin postureo.', 'ucaemprende' );
				$out['current'] = $page_id ? get_the_title( $page_id ) : __( 'Blog', 'ucaemprende' );
			} elseif ( is_category() || is_tag() || is_tax() ) {
				$term           = get_queried_object();
				$out['title']   = $term ? $term->name : '';
				$out['lead']    = $term ? wp_strip_all_tags( term_description( $term ) ) : '';
				$out['current'] = $out['title'];
				if ( is_category() || is_tag() ) {
					$out['crumbs'][] = array( __( 'Blog', 'ucaemprende' ), mwm_uca_page_url( 'blog' ) );
				}
			} elseif ( is_post_type_archive() ) {
				$out['title']   = post_type_archive_title( '', false );
				$out['current'] = $out['title'];
			} elseif ( is_archive() ) {
				$out['title']   = wp_strip_all_tags( get_the_archive_title() );
				$out['lead']    = wp_strip_all_tags( get_the_archive_description() );
				$out['current'] = $out['title'];
			}
			return $out;
		}

		$post = get_post();
		if ( ! $post ) {
			return $out;
		}
		$out['title']   = get_the_title( $post );
		$out['lead']    = has_excerpt( $post ) ? get_the_excerpt( $post ) : '';
		$out['current'] = $out['title'];

		// Niveles intermedios: CPT → su página de listado; páginas hijas → ancestros.
		$parents = array(
			'actividad' => array( __( 'Actividades', 'ucaemprende' ), 'actividades' ),
			'programa'  => array( __( 'Programas', 'ucaemprende' ), 'programas' ),
			'post'      => array( __( 'Blog', 'ucaemprende' ), 'blog' ),
		);
		if ( isset( $parents[ $post->post_type ] ) ) {
			$out['crumbs'][] = array( $parents[ $post->post_type ][0], mwm_uca_page_url( $parents[ $post->post_type ][1] ) );
		} elseif ( 'page' === $post->post_type ) {
			foreach ( array_reverse( get_post_ancestors( $post ) ) as $anc ) {
				$out['crumbs'][] = array( get_the_title( $anc ), get_permalink( $anc ) );
			}
		}
		return $out;
	}
}

$mwm_variant = in_array( $attributes['variant'] ?? 'simple', array( 'simple', 'buscador', 'legal' ), true ) ? $attributes['variant'] : 'simple';
$mwm_size    = $attributes['size'] ?? 'auto';
if ( ! in_array( $mwm_size, array( 'm', 'l', 'xl' ), true ) ) {
	$mwm_size = array( 'simple' => 'l', 'buscador' => 'xl', 'legal' => 'm' )[ $mwm_variant ];
}

$mwm_eyebrow = (string) ( $attributes['eyebrow'] ?? '' );
$mwm_title   = (string) ( $attributes['title'] ?? '' );
$mwm_lead    = (string) ( $attributes['lead'] ?? '' );
$mwm_crumbs  = array();
$mwm_current = '';

// fromPost / fromArchive: el título y la entradilla de la vista actual sustituyen a los campos vacíos o con el texto por defecto.
if ( ! empty( $attributes['fromPost'] ) || ! empty( $attributes['fromArchive'] ) ) {
	$mwm_ctx = mwm_uca_hero_interior_context( ! empty( $attributes['fromArchive'] ) && ! is_singular() );
	if ( '' !== $mwm_ctx['title'] && ( '' === trim( $mwm_title ) || mwm_uca_hero_interior_default( 'title' ) === $mwm_title ) ) {
		$mwm_title = $mwm_ctx['title'];
	}
	if ( '' === trim( $mwm_lead ) || mwm_uca_hero_interior_default( 'lead' ) === $mwm_lead ) {
		$mwm_lead = esc_html( $mwm_ctx['lead'] );
	}
	$mwm_crumbs  = $mwm_ctx['crumbs'];
	$mwm_current = $mwm_ctx['current'];
	// En el editor de plantillas (archivo, búsqueda) no hay consulta real: marcador explícito
	// en lugar de mostrar el título por defecto del bloque como si fuera el definitivo.
	if ( ! empty( $attributes['fromArchive'] ) && mwm_uca_is_editor_preview() && '' === $mwm_ctx['title'] && ( '' === trim( $mwm_title ) || mwm_uca_hero_interior_default( 'title' ) === $mwm_title ) ) {
		$mwm_title   = __( 'Título del archivo o de la búsqueda (automático)', 'ucaemprende' );
		$mwm_lead    = esc_html__( 'En la web se muestra el nombre de la categoría, etiqueta o los resultados de la búsqueda.', 'ucaemprende' );
		$mwm_current = __( 'Archivo', 'ucaemprende' );
	}
} else {
	$mwm_post = get_post();
	if ( $mwm_post && 'page' === $mwm_post->post_type ) {
		foreach ( array_reverse( get_post_ancestors( $mwm_post ) ) as $mwm_anc ) {
			$mwm_crumbs[] = array( get_the_title( $mwm_anc ), get_permalink( $mwm_anc ) );
		}
	}
}
if ( '' === $mwm_current ) {
	$mwm_current = is_singular() ? get_the_title() : wp_strip_all_tags( preg_replace( '/==|\*/', '', $mwm_title ) );
}

// Legal: "Última actualización: julio de 2026" con la fecha de modificación del post.
$mwm_updated = '';
if ( 'legal' === $mwm_variant ) {
	$mwm_modified = get_post_modified_time( 'U', false, get_post() );
	if ( $mwm_modified ) {
		$mwm_updated = trim( (string) ( $attributes['updatedLabel'] ?? '' ) . ' ' . mwm_uca_month( (int) wp_date( 'n', $mwm_modified ) ) . ' de ' . wp_date( 'Y', $mwm_modified ) );
	}
}

$mwm_cta1 = mwm_uca_button( (string) ( $attributes['ctaLabel'] ?? '' ), mwm_uca_url( $attributes['ctaUrl'] ?? '' ), 'primary', 'lg', array( 'iconRight' => 'arrowRight' ) );
$mwm_cta2 = mwm_uca_button( (string) ( $attributes['cta2Label'] ?? '' ), mwm_uca_url( $attributes['cta2Url'] ?? '' ), 'outline', 'lg' );

$mwm_uid     = wp_unique_id( 'mwm-hero-interior-' );
$mwm_wrapper = get_block_wrapper_attributes(
	array(
		'class' => 'mwm-hero-interior mwm-grid-bg alignfull is-' . $mwm_variant . ' is-size-' . $mwm_size,
	)
);
?>
<section <?php echo $mwm_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="mwm-container">
		<?php
		if ( ! empty( $attributes['breadcrumb'] ) ) {
			echo mwm_uca_breadcrumb( $mwm_crumbs, $mwm_current ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}
		?>
		<div class="mwm-hero-interior__grid">
			<div class="mwm-hero-interior__text">
				<?php if ( '' !== $mwm_eyebrow ) : ?>
					<span class="mwm-eyebrow is-primary"><?php echo esc_html( $mwm_eyebrow ); ?></span>
				<?php endif; ?>
				<h1 class="mwm-hero-interior__title"><?php echo mwm_uca_title( $mwm_title ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h1>
				<?php if ( '' !== trim( wp_strip_all_tags( $mwm_lead ) ) ) : ?>
					<p class="mwm-hero-interior__lead"><?php echo mwm_uca_kses( $mwm_lead ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
				<?php endif; ?>
				<?php if ( '' !== $mwm_updated ) : ?>
					<p class="mwm-hero-interior__updated"><?php echo esc_html( $mwm_updated ); ?></p>
				<?php endif; ?>
				<?php if ( $mwm_cta1 || $mwm_cta2 ) : ?>
					<div class="mwm-btn-group mwm-hero-interior__ctas">
						<?php echo $mwm_cta1 . $mwm_cta2; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</div>
				<?php endif; ?>
			</div>

			<?php if ( 'buscador' === $mwm_variant ) : ?>
				<?php
				$mwm_suggestions = array_filter( array_map( 'trim', (array) ( $attributes['suggestions'] ?? array() ) ) );
				// phpcs:ignore WordPress.Security.NonceVerification.Recommended
				$mwm_q = isset( $_GET['q'] ) ? sanitize_text_field( wp_unslash( $_GET['q'] ) ) : '';
				?>
				<form class="mwm-hero-interior__search" role="search" method="get" action="<?php echo esc_url( mwm_uca_page_url( 'actividades' ) ); ?>" data-mwm-hero-search>
					<label class="mwm-hero-interior__search-label" for="<?php echo esc_attr( $mwm_uid ); ?>-q"><?php echo esc_html( (string) ( $attributes['searchLabel'] ?? '' ) ); ?></label>
					<div class="mwm-hero-interior__search-field">
						<?php echo mwm_uca_icon( 'search', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<input type="search" id="<?php echo esc_attr( $mwm_uid ); ?>-q" name="q" value="<?php echo esc_attr( $mwm_q ); ?>" placeholder="<?php echo esc_attr( (string) ( $attributes['searchPlaceholder'] ?? '' ) ); ?>" autocomplete="off">
					</div>
					<?php if ( $mwm_suggestions ) : ?>
						<div class="mwm-hero-interior__suggestions">
							<span class="mwm-hero-interior__suggestions-label"><?php echo esc_html( (string) ( $attributes['suggestionsLabel'] ?? '' ) ); ?></span>
							<?php foreach ( $mwm_suggestions as $mwm_s ) : ?>
								<a href="<?php echo esc_url( add_query_arg( 'q', rawurlencode( $mwm_s ), mwm_uca_page_url( 'actividades' ) ) ); ?>" data-mwm-suggestion="<?php echo esc_attr( $mwm_s ); ?>"><?php echo esc_html( $mwm_s ); ?></a>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
				</form>
			<?php endif; ?>
		</div>
	</div>
</section>
