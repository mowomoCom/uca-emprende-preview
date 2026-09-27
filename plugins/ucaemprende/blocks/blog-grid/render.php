<?php
/**
 * Rejilla del blog (BlogPage.jsx → FILTROS + GRID, BlogCard de Cards.jsx).
 *
 * Modo propio: filtra con ?categoria=slug y pagina con ?pag=N (enlaces reales; view.js
 * solo evita la recarga). Modo consulta principal (archivos, búsqueda): usa $wp_query y la
 * paginación nativa.
 *
 * @package MwmUcaEmprende
 *
 * @var array $attributes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/card.php';
require_once MWM_UCA_BLOCKS_DIR . 'blog-featured/query.php';

if ( ! function_exists( 'mwm_uca_blog_grid_pagination' ) ) {
	/**
	 * Paginación accesible a partir de paginate_links().
	 */
	function mwm_uca_blog_grid_pagination( array $args ): string {
		$links = paginate_links(
			array_merge(
				array(
					'type'      => 'array',
					'mid_size'  => 1,
					'end_size'  => 1,
					'prev_text' => mwm_uca_icon( 'chevronLeft', 18 ) . '<span class="mwm-sr-only">' . esc_html__( 'Página anterior', 'ucaemprende' ) . '</span>',
					'next_text' => '<span class="mwm-sr-only">' . esc_html__( 'Página siguiente', 'ucaemprende' ) . '</span>' . mwm_uca_icon( 'chevronRight', 18 ),
					'before_page_number' => '<span class="mwm-sr-only">' . esc_html__( 'Página', 'ucaemprende' ) . ' </span>',
				),
				$args
			)
		);
		if ( ! $links ) {
			return '';
		}
		$html = '<nav class="mwm-blog-grid__pagination" aria-label="' . esc_attr__( 'Paginación del blog', 'ucaemprende' ) . '"><ul>';
		foreach ( $links as $link ) {
			// Marca los enlaces para view.js.
			$link  = str_replace( '<a ', '<a data-mwm-blog-nav ', $link );
			$html .= '<li>' . $link . '</li>';
		}
		return $html . '</ul></nav>';
	}
}

$mwm_is_rest   = defined( 'REST_REQUEST' ) && REST_REQUEST;
$mwm_main      = ! empty( $attributes['useMainQuery'] ) && ! $mwm_is_rest;
$mwm_per_page  = max( 1, (int) ( $attributes['perPage'] ?? 9 ) );
$mwm_read      = (string) ( $attributes['readLabel'] ?? 'Leer' );
$mwm_anchor    = ! empty( $attributes['anchor'] ) ? sanitize_html_class( $attributes['anchor'] ) : 'mwm-blog';
$mwm_cat_slug  = '';
$mwm_paged     = 1;
$mwm_total     = 1;
$mwm_posts     = array();
$mwm_blog_url  = get_option( 'page_for_posts' ) ? get_permalink( (int) get_option( 'page_for_posts' ) ) : mwm_uca_page_url( 'blog' );

if ( $mwm_main ) {
	global $wp_query;
	$mwm_posts = $wp_query instanceof WP_Query ? $wp_query->posts : array();
	$mwm_total = $wp_query instanceof WP_Query ? (int) $wp_query->max_num_pages : 1;
	$mwm_paged = max( 1, (int) get_query_var( 'paged' ) );
	if ( is_category() ) {
		$mwm_cat_slug = (string) get_queried_object()->slug;
	}
	$mwm_base_url = $mwm_blog_url;
} else {
	$mwm_page_id  = (int) get_the_ID();
	$mwm_base_url = $mwm_page_id ? get_permalink( $mwm_page_id ) : $mwm_blog_url;
	// phpcs:disable WordPress.Security.NonceVerification.Recommended -- filtros públicos de solo lectura.
	$mwm_cat_slug = isset( $_GET['categoria'] ) ? sanitize_title( wp_unslash( $_GET['categoria'] ) ) : '';
	$mwm_paged    = isset( $_GET['pag'] ) ? max( 1, absint( $_GET['pag'] ) ) : 1;
	// phpcs:enable
	if ( $mwm_cat_slug && ! get_category_by_slug( $mwm_cat_slug ) ) {
		$mwm_cat_slug = '';
	}

	$mwm_args = array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'posts_per_page'      => $mwm_per_page,
		'paged'               => $mwm_paged,
		'ignore_sticky_posts' => true,
	);
	if ( $mwm_cat_slug ) {
		$mwm_args['category_name'] = $mwm_cat_slug;
	}
	if ( ! empty( $attributes['excludeFeatured'] ) ) {
		$mwm_featured = mwm_uca_blog_featured_post();
		if ( $mwm_featured ) {
			$mwm_args['post__not_in'] = array( (int) $mwm_featured->ID );
		}
	}
	$mwm_query = new WP_Query( $mwm_args );
	$mwm_posts = $mwm_query->posts;
	$mwm_total = (int) $mwm_query->max_num_pages;
}

// URL de un filtro/página en modo propio.
$mwm_link = static function ( string $cat = '', int $page = 1 ) use ( $mwm_base_url, $mwm_anchor ): string {
	$url = remove_query_arg( array( 'categoria', 'pag' ), $mwm_base_url );
	if ( $cat ) {
		$url = add_query_arg( 'categoria', rawurlencode( $cat ), $url );
	}
	if ( $page > 1 ) {
		$url = add_query_arg( 'pag', $page, $url );
	}
	return $url . '#' . $mwm_anchor;
};

// Píldoras de categoría (solo categorías con artículos).
$mwm_pills = array();
if ( ! empty( $attributes['showFilters'] ) ) {
	$mwm_cats = get_categories(
		array(
			'hide_empty' => true,
			'orderby'    => 'term_id',
			'order'      => 'ASC',
		)
	);
	$mwm_pills[] = array(
		'label'  => (string) ( $attributes['allLabel'] ?? 'Todas' ),
		'url'    => $mwm_main ? $mwm_blog_url : $mwm_link(),
		'active' => '' === $mwm_cat_slug,
	);
	foreach ( $mwm_cats as $mwm_c ) {
		$mwm_pills[] = array(
			'label'  => $mwm_c->name,
			'url'    => $mwm_main ? get_category_link( $mwm_c ) : $mwm_link( $mwm_c->slug ),
			'active' => $mwm_cat_slug === $mwm_c->slug,
		);
	}
}

// Paginación.
$mwm_pagination = '';
if ( $mwm_total > 1 ) {
	if ( $mwm_main ) {
		$mwm_pagination = mwm_uca_blog_grid_pagination(
			array(
				'total'   => $mwm_total,
				'current' => $mwm_paged,
			)
		);
	} else {
		$mwm_pag_base   = remove_query_arg( array( 'pag' ), $mwm_link( $mwm_cat_slug ) );
		$mwm_pag_base   = preg_replace( '/#.*$/', '', $mwm_pag_base );
		$mwm_pagination = mwm_uca_blog_grid_pagination(
			array(
				'base'    => add_query_arg( 'pag', '%#%', $mwm_pag_base ) . '#' . $mwm_anchor,
				'format'  => '',
				'total'   => $mwm_total,
				'current' => $mwm_paged,
			)
		);
		// paginate_links() arrastra la query actual: se limpia ?categoria no válida y la página 1 va sin ?pag.
		$mwm_pagination = preg_replace_callback(
			'/href="([^"]*)"/',
			static function ( $m ) use ( $mwm_cat_slug ) {
				$url = html_entity_decode( $m[1] );
				$parts = explode( '#', $url, 2 );
				$url   = $parts[0];
				wp_parse_str( (string) wp_parse_url( $url, PHP_URL_QUERY ), $q );
				if ( ( $q['categoria'] ?? '' ) !== $mwm_cat_slug ) {
					$url = remove_query_arg( 'categoria', $url );
				}
				if ( isset( $q['pag'] ) && (int) $q['pag'] <= 1 ) {
					$url = remove_query_arg( 'pag', $url );
				}
				return 'href="' . esc_url( $url . ( isset( $parts[1] ) ? '#' . $parts[1] : '' ) ) . '"';
			},
			$mwm_pagination
		);
	}
}

$mwm_extra = array( 'class' => 'mwm-blog-grid alignfull' . ( $mwm_pills ? ' has-filters' : '' ) );
if ( empty( $attributes['anchor'] ) ) {
	$mwm_extra['id'] = $mwm_anchor;
}
$mwm_wrapper = get_block_wrapper_attributes( $mwm_extra );
?>
<section <?php echo $mwm_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo $mwm_main ? '' : ' data-mwm-blog-grid'; ?> aria-label="<?php esc_attr_e( 'Artículos del blog', 'ucaemprende' ); ?>">
	<div class="mwm-container">
		<?php if ( $mwm_pills ) : ?>
			<nav class="mwm-blog-grid__filters" aria-label="<?php esc_attr_e( 'Filtrar por categoría', 'ucaemprende' ); ?>">
				<ul role="list">
					<?php foreach ( $mwm_pills as $mwm_pill ) : ?>
						<li>
							<a class="mwm-pill<?php echo $mwm_pill['active'] ? ' is-active' : ''; ?>" href="<?php echo esc_url( $mwm_pill['url'] ); ?>"<?php echo $mwm_pill['active'] ? ' aria-current="page"' : ''; ?> data-mwm-blog-nav><?php echo esc_html( $mwm_pill['label'] ); ?></a>
						</li>
					<?php endforeach; ?>
				</ul>
			</nav>
		<?php endif; ?>

		<div class="mwm-blog-grid__results" aria-live="polite">
			<?php if ( $mwm_posts ) : ?>
				<ul class="mwm-blog-grid__grid" role="list">
					<?php foreach ( $mwm_posts as $mwm_post ) : ?>
						<li><?php echo mwm_uca_blog_card( get_post( $mwm_post ), array( 'readLabel' => $mwm_read, 'heading' => ! empty( $attributes['useMainQuery'] ) ? 'h2' : 'h3' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></li>
					<?php endforeach; ?>
				</ul>
				<?php echo $mwm_pagination; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<?php else : ?>
				<div class="mwm-blog-grid__empty">
					<p><?php echo esc_html( (string) ( $attributes['emptyText'] ?? '' ) ); ?></p>
					<?php if ( is_search() ) : ?>
						<form class="mwm-blog-grid__search" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
							<label class="mwm-sr-only" for="mwm-blog-grid-s"><?php esc_html_e( 'Buscar de nuevo', 'ucaemprende' ); ?></label>
							<input type="search" id="mwm-blog-grid-s" name="s" value="<?php echo esc_attr( get_search_query() ); ?>">
							<button type="submit" class="mwm-btn mwm-btn--secondary"><?php esc_html_e( 'Buscar', 'ucaemprende' ); ?></button>
						</form>
					<?php endif; ?>
					<?php echo mwm_uca_button( (string) ( $attributes['emptyButton'] ?? '' ), ! empty( $attributes['emptyUrl'] ) ? mwm_uca_url( $attributes['emptyUrl'] ) : ( $mwm_main ? $mwm_blog_url : $mwm_link() ), 'outline', 'md', array( 'attrs' => ( $mwm_main || ! empty( $attributes['emptyUrl'] ) ) ? array() : array( 'data-mwm-blog-nav' => '' ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>
