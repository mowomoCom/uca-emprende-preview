<?php
/**
 * Ajustes del front: sección activa del menú en fichas/archivos, SEO básico y limpieza de <head>.
 *
 * @package MwmUcaEmprende
 */

namespace MwmUcaEmprende;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Front {

	/**
	 * Clases de WordPress que marcan a los ancestros del ítem actual.
	 */
	private const ANCESTOR_CLASSES = array( 'current-menu-ancestor', 'current-menu-parent', 'current_page_parent', 'current_page_ancestor' );

	/**
	 * Páginas que no deben salir en el buscador (legales y avisos de protección de datos).
	 */
	private const SEARCH_EXCLUDED_SLUGS = array( 'aviso-legal', 'privacidad', 'politica-de-privacidad', 'politica-de-cookies', 'accesibilidad', 'consentimiento-informado-boletin-electronico' );

	/**
	 * Campos de texto de las fichas (actividad, programa, entrada) en los que también se busca:
	 * gran parte del contenido de actividades y programas vive en metadatos, no en post_content.
	 */
	private const SEARCH_META_KEYS = array( 'lead', 'agenda', 'aprendizajes', 'ponente_nombre', 'lugar', 'tag', 'dirigido', 'incluye', 'fases', 'mentores' );

	/**
	 * Metadato con el texto aplanado de SEARCH_META_KEYS (sin claves de arrays serializados, que daban
	 * falsos positivos: buscar «titulo» o «etiqueta» coincidía con s:6:"titulo").
	 */
	const SEARCH_INDEX_KEY = '_mwm_search_text';

	/** Versión del índice: si cambia, se reconstruye una vez para todo el contenido. */
	const SEARCH_INDEX_VERSION = '1';

	public function init(): void {
		add_filter( 'wp_nav_menu_objects', array( $this, 'menu_objects' ), 10, 2 );
		add_filter( 'nav_menu_link_attributes', array( $this, 'current_section_aria' ), 10, 2 );
		add_action( 'pre_get_posts', array( $this, 'search_query' ) );
		add_filter( 'posts_search', array( $this, 'search_meta' ), 10, 2 );
		add_action( 'added_post_meta', array( $this, 'maybe_reindex' ), 10, 3 );
		add_action( 'updated_post_meta', array( $this, 'maybe_reindex' ), 10, 3 );
		add_action( 'deleted_post_meta', array( $this, 'maybe_reindex' ), 10, 3 );
		add_action( 'before_delete_post', array( $this, 'mark_deleting' ) );
		add_action( 'init', array( $this, 'maybe_build_index' ), 99 );
		add_action( 'template_redirect', array( $this, 'redirect_old_slugs' ), 1 );
		add_filter( 'wp_robots', array( $this, 'noindex_placeholders' ) );
		add_action( 'template_redirect', array( $this, 'disable_author_archives' ) );
		add_filter( 'wp_sitemaps_posts_query_args', array( $this, 'sitemap_exclude_placeholders' ), 10, 2 );
		add_filter( 'wp_sitemaps_add_provider', array( $this, 'sitemap_without_users' ), 10, 2 );
		add_action( 'wp_head', array( $this, 'meta_tags' ), 2 );
		add_action( 'init', array( $this, 'disable_emojis' ) );
		// Contact Form 7 carga sus CSS/JS en todas las páginas: se retiran donde no hay formulario.
		add_action( 'wp_enqueue_scripts', array( $this, 'dequeue_cf7' ), 100 );
	}

	/**
	 * Slugs de página candidatos a «sección actual» para la vista actual, por orden de preferencia
	 * (se marca el primero que esté en el menú). Las páginas del menú ya las marca WordPress.
	 *
	 * @return string[]
	 */
	private function section_slugs(): array {
		if ( is_singular( 'actividad' ) || is_tax( 'tipo-actividad' ) || is_post_type_archive( 'actividad' ) ) {
			return array( 'actividades' );
		}
		if ( is_singular( 'programa' ) || is_post_type_archive( 'programa' ) || is_page( 'programas' ) ) {
			// «Programas» no está en el menú principal: cuelga de Asesoramiento.
			return array( 'programas', 'asesoramiento' );
		}
		if ( is_singular( 'post' ) || is_category() || is_tag() || is_author() || is_date() ) {
			return array( 'blog' );
		}
		return array();
	}

	/**
	 * Índice ID de ítem → ítem.
	 *
	 * @param \WP_Post[] $items Ítems del menú.
	 * @return array<int,\WP_Post>
	 */
	private function index_items( array $items ): array {
		$by_id = array();
		foreach ( $items as $item ) {
			$by_id[ (int) $item->ID ] = $item;
		}
		return $by_id;
	}

	/**
	 * IDs de los ancestros de un ítem (padre, abuelo…).
	 *
	 * @param \WP_Post             $item  Ítem.
	 * @param array<int,\WP_Post> $by_id Índice de ítems.
	 * @return int[]
	 */
	private function ancestor_ids( $item, array $by_id ): array {
		$ids    = array();
		$parent = (int) $item->menu_item_parent;
		while ( $parent && isset( $by_id[ $parent ] ) && ! in_array( $parent, $ids, true ) ) {
			$ids[]  = $parent;
			$parent = (int) $by_id[ $parent ]->menu_item_parent;
		}
		return $ids;
	}

	/**
	 * Marca de sección en el menú:
	 * 1. En fichas y archivos (actividad, programa, entrada) marca la página de su sección y a sus ancestros.
	 * 2. Si la página actual está en el menú más de una vez (p. ej. /alojados-uca-emprende/ en los dos
	 *    desplegables), solo se marca la primera aparición y su desplegable padre.
	 *
	 * @param \WP_Post[] $items Ítems ya clasificados por _wp_menu_item_classes_by_context().
	 * @param \stdClass  $args  Argumentos de wp_nav_menu().
	 * @return \WP_Post[]
	 */
	public function menu_objects( array $items, $args ): array {
		$by_id = $this->index_items( $items );

		// 1. Sección de la vista actual.
		foreach ( $this->section_slugs() as $slug ) {
			$page = get_page_by_path( $slug );
			if ( ! $page ) {
				continue;
			}
			$found = null;
			foreach ( $items as $item ) {
				if ( 'page' === $item->object && (int) $item->object_id === (int) $page->ID ) {
					$found = $item;
					break;
				}
			}
			if ( $found ) {
				$found->classes[]    = 'current-menu-item';
				$found->mwm_section = true;
				foreach ( $this->ancestor_ids( $found, $by_id ) as $i => $anc_id ) {
					$by_id[ $anc_id ]->classes[]             = 'current-menu-ancestor';
					$by_id[ $anc_id ]->current_item_ancestor = true;
					if ( 0 === $i ) {
						$by_id[ $anc_id ]->classes[]           = 'current-menu-parent';
						$by_id[ $anc_id ]->current_item_parent = true;
					}
				}
				break;
			}
		}

		// 2. Duplicados de la página actual: se queda la primera aparición.
		$seen    = array();
		$dropped = array();
		$kept    = array();
		foreach ( $items as $item ) {
			if ( ! in_array( 'current-menu-item', (array) $item->classes, true ) ) {
				continue;
			}
			$key = $item->object . ':' . $item->object_id . ':' . $item->url;
			if ( isset( $seen[ $key ] ) ) {
				$item->classes = array_values( array_diff( (array) $item->classes, array( 'current-menu-item', 'current_page_item' ) ) );
				$item->current = false;
				$dropped[]     = $item;
			} else {
				$seen[ $key ] = true;
				$kept         = array_merge( $kept, $this->ancestor_ids( $item, $by_id ) );
			}
		}
		foreach ( $dropped as $item ) {
			foreach ( $this->ancestor_ids( $item, $by_id ) as $anc_id ) {
				if ( in_array( $anc_id, $kept, true ) ) {
					continue;
				}
				$anc                        = $by_id[ $anc_id ];
				$anc->classes               = array_values( array_diff( (array) $anc->classes, self::ANCESTOR_CLASSES ) );
				$anc->current_item_ancestor = false;
				$anc->current_item_parent   = false;
			}
		}

		return $items;
	}

	/**
	 * aria-current="true" en el ítem de la sección (no es la página actual, sino su sección).
	 */
	public function current_section_aria( array $atts, $item ): array {
		if ( ! empty( $item->mwm_section ) && empty( $atts['aria-current'] ) ) {
			$atts['aria-current'] = 'true';
		}
		return $atts;
	}

	/**
	 * IDs excluidos del buscador: páginas legales y páginas con el aviso «Contenido pendiente de
	 * migrar» (dejan de excluirse solas en cuanto se migre su contenido). Filtrable.
	 *
	 * @return int[]
	 */
	private function search_excluded_ids(): array {
		global $wpdb;
		$ids = array();
		foreach ( self::SEARCH_EXCLUDED_SLUGS as $slug ) {
			$page = get_page_by_path( $slug );
			if ( $page ) {
				$ids[] = (int) $page->ID;
			}
		}
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery -- consulta ligera, solo en la búsqueda.
		$pending = $wpdb->get_col( $wpdb->prepare( "SELECT ID FROM {$wpdb->posts} WHERE post_type = 'page' AND post_status = 'publish' AND post_content LIKE %s", '%' . $wpdb->esc_like( 'pendiente de migrar' ) . '%' ) );
		$ids     = array_merge( $ids, array_map( 'intval', $pending ) );
		$front   = (int) get_option( 'page_on_front' );
		if ( $front ) {
			$ids[] = $front;
		}
		return array_values( array_unique( (array) apply_filters( 'mwm_uca_search_excluded_ids', $ids ) ) );
	}

	/**
	 * Búsqueda del front: solo contenido útil y público (actividades, programas, noticias y páginas).
	 * Convocatorias y startups quedan fuera aunque su tipo sea "public".
	 */
	public function search_query( \WP_Query $query ): void {
		if ( is_admin() || ! $query->is_main_query() || ! $query->is_search() ) {
			return;
		}
		$query->set( 'post_type', (array) apply_filters( 'mwm_uca_search_post_types', array( 'actividad', 'programa', 'post', 'page' ) ) );
		$query->set( 'post_status', 'publish' );
		$excluded = $this->search_excluded_ids();
		if ( $excluded ) {
			$query->set( 'post__not_in', array_merge( (array) $query->get( 'post__not_in' ), $excluded ) );
		}
	}

	/**
	 * Amplía la búsqueda del front a los campos de texto de las fichas (SEARCH_META_KEYS).
	 * Reconstruye la cláusula de WordPress: cada término debe aparecer en título, extracto,
	 * contenido o alguno de esos metadatos. Con términos de exclusión (-palabra) se deja la nativa.
	 */
	public function search_meta( string $search, \WP_Query $query ): string {
		if ( '' === $search || is_admin() || ! $query->is_main_query() || ! $query->is_search() ) {
			return $search;
		}
		$terms = array_filter( (array) $query->get( 'search_terms' ), 'strlen' );
		if ( ! $terms ) {
			return $search;
		}
		foreach ( $terms as $term ) {
			if ( '-' === $term[0] ) {
				return $search;
			}
		}

		global $wpdb;
		$key   = self::SEARCH_INDEX_KEY;
		$parts = array();
		foreach ( $terms as $term ) {
			$like = '%' . $wpdb->esc_like( $term ) . '%';
			$parts[] = $wpdb->prepare( "(({$wpdb->posts}.post_title LIKE %s) OR ({$wpdb->posts}.post_excerpt LIKE %s) OR ({$wpdb->posts}.post_content LIKE %s) OR EXISTS (SELECT 1 FROM {$wpdb->postmeta} mwm_pm WHERE mwm_pm.post_id = {$wpdb->posts}.ID AND mwm_pm.meta_key = %s AND mwm_pm.meta_value LIKE %s))", $like, $like, $like, $key, $like );
		}
		$out = ' AND (' . implode( ' AND ', $parts ) . ')';
		if ( ! is_user_logged_in() ) {
			$out .= " AND ({$wpdb->posts}.post_password = '')";
		}
		return $out . ' ';
	}

	/**
	 * Meta description, Open Graph y canonical de archivos (WordPress solo pone canonical en singulares).
	 * Si hay un plugin SEO activo (Yoast, Rank Math, SEOPress, AIOSEO) no se imprime nada.
	 */
	public function meta_tags(): void {
		if ( defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'SEOPRESS_VERSION' ) || defined( 'AIOSEO_VERSION' ) ) {
			return;
		}

		$title = wp_get_document_title();
		$desc  = '';
		$image = '';
		$url   = '';

		if ( is_singular() ) {
			$id    = get_queried_object_id();
			$desc  = (string) get_post_meta( $id, 'lead', true );
			$desc  = '' !== $desc ? $desc : ( has_excerpt( $id ) ? get_the_excerpt( $id ) : '' );
			if ( '' === $desc ) {
				// Páginas compuestas con bloques: la entradilla del hero (cada página tiene la suya).
				$desc = self::hero_lead( (string) get_post_field( 'post_content', $id ) );
			}
			$image = (string) get_the_post_thumbnail_url( $id, 'large' );
			$url   = (string) get_permalink( $id );
		} elseif ( is_category() || is_tag() || is_tax() ) {
			$desc = wp_strip_all_tags( term_description() );
			$url  = (string) get_term_link( get_queried_object() );
		} elseif ( is_search() ) {
			$url = '';
		}

		if ( '' === $desc ) {
			$desc = (string) get_bloginfo( 'description' );
		}
		if ( '' === $image ) {
			$image = mwm_uca_theme_asset( 'img/defaults/olivillo.jpg' );
		}
		$desc = wp_trim_words( wp_strip_all_tags( $desc ), 32, '…' );

		if ( $desc ) {
			printf( '<meta name="description" content="%s">' . "\n", esc_attr( $desc ) );
		}
		// Canonical en archivos de taxonomía (en singulares ya lo pone WordPress con rel_canonical()).
		if ( ( is_category() || is_tag() || is_tax() ) && $url && ! is_wp_error( $url ) ) {
			$paged = (int) get_query_var( 'paged' );
			printf( '<link rel="canonical" href="%s">' . "\n", esc_url( $paged > 1 ? get_pagenum_link( $paged ) : $url ) );
		}
		if ( is_search() ) {
			echo '<meta name="robots" content="noindex, follow">' . "\n";
		}

		$og = array(
			'og:site_name'   => get_bloginfo( 'name' ),
			'og:locale'      => 'es_ES',
			'og:type'        => is_singular( 'post' ) ? 'article' : 'website',
			'og:title'       => $title,
			'og:description' => $desc,
			'og:url'         => $url && ! is_wp_error( $url ) ? $url : home_url( add_query_arg( array() ) ),
			'og:image'       => $image,
			'twitter:card'   => 'summary_large_image',
		);
		foreach ( $og as $property => $content ) {
			if ( '' === (string) $content ) {
				continue;
			}
			$attr = 0 === strpos( $property, 'twitter:' ) ? 'name' : 'property';
			printf( '<meta %s="%s" content="%s">' . "\n", esc_attr( $attr ), esc_attr( $property ), esc_attr( (string) $content ) );
		}
	}

	/**
	 * Sin script/estilos de emojis de WordPress (peso extra en todas las páginas).
	 */
	public function disable_emojis(): void {
		remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
		remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
		remove_action( 'wp_print_styles', 'print_emoji_styles' );
		remove_action( 'admin_print_styles', 'print_emoji_styles' );
		remove_action( 'wp_enqueue_scripts', 'wp_enqueue_emoji_styles' );
		remove_action( 'admin_enqueue_scripts', 'wp_enqueue_emoji_styles' );
		remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
		remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
		remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
		add_filter( 'emoji_svg_url', '__return_false' );
	}
	/**
	 * Texto aplanado de los metadatos buscables de un post (solo valores, nunca claves).
	 */
	public static function search_text( int $post_id ): string {
		$chunks = array();
		$walk   = static function ( $value ) use ( &$walk, &$chunks ) {
			if ( is_array( $value ) ) {
				foreach ( $value as $v ) {
					$walk( $v );
				}
			} elseif ( is_scalar( $value ) && '' !== trim( (string) $value ) ) {
				$chunks[] = wp_strip_all_tags( (string) $value );
			}
		};
		foreach ( self::SEARCH_META_KEYS as $key ) {
			$walk( get_post_meta( $post_id, $key, true ) );
		}
		return trim( implode( ' · ', $chunks ) );
	}

	/**
	 * Regenera el índice de un post.
	 */
	public static function index_post( int $post_id ): void {
		$text = self::search_text( $post_id );
		if ( '' === $text ) {
			delete_post_meta( $post_id, self::SEARCH_INDEX_KEY );
		} else {
			update_post_meta( $post_id, self::SEARCH_INDEX_KEY, wp_slash( $text ) );
		}
	}

	/** @var array<int,bool> Posts en proceso de borrado. */
	private static $deleting = array();

	/**
	 * Marca el post que se va a borrar para no reindexarlo mientras WordPress elimina sus metadatos.
	 *
	 * @param int $post_id Post.
	 */
	public function mark_deleting( $post_id ): void {
		self::$deleting[ (int) $post_id ] = true;
	}

	/**
	 * Al cambiar un metadato buscable, se regenera el índice de ese post.
	 *
	 * @param int|int[] $meta_id  ID(s) del metadato.
	 * @param int       $post_id  Post.
	 * @param string    $meta_key Clave.
	 */
	public function maybe_reindex( $meta_id, $post_id, $meta_key ): void {
		if ( isset( self::$deleting[ (int) $post_id ] ) ) {
			return; // Se está borrando el post: no recrear el índice (quedaría huérfano).
		}
		if ( in_array( $meta_key, self::SEARCH_META_KEYS, true ) ) {
			self::index_post( (int) $post_id );
		}
	}

	/**
	 * Construye el índice una sola vez para el contenido existente (y al cambiar de versión).
	 */
	public function maybe_build_index(): void {
		if ( self::SEARCH_INDEX_VERSION === get_option( 'mwm_uca_search_index' ) ) {
			return;
		}
		$ids = get_posts(
			array(
				'post_type'      => array( 'actividad', 'programa', 'post', 'page' ),
				'post_status'    => 'any',
				'posts_per_page' => -1,
				'fields'         => 'ids',
			)
		);
		foreach ( $ids as $id ) {
			self::index_post( (int) $id );
		}
		update_option( 'mwm_uca_search_index', self::SEARCH_INDEX_VERSION, false );
	}
	/**
	 * 301 de los slugs de la primera versión a los de producción (/coworking/ → /olivillo/…).
	 * Solo actúa en 404, así que nunca pisa una página real con el slug antiguo.
	 */
	public function redirect_old_slugs(): void {
		if ( ! is_404() ) {
			return;
		}
		$map  = (array) get_option( 'mwm_uca_slug_redirects', array() );
		$path = trim( (string) wp_parse_url( add_query_arg( array() ), PHP_URL_PATH ), '/' );
		$home = trim( (string) wp_parse_url( home_url( '/' ), PHP_URL_PATH ), '/' );
		if ( '' !== $home && 0 === strpos( $path, $home ) ) {
			$path = trim( substr( $path, strlen( $home ) ), '/' );
		}
		if ( isset( $map[ $path ] ) && get_page_by_path( $map[ $path ] ) ) {
			wp_safe_redirect( home_url( '/' . $map[ $path ] . '/' ), 301 );
			exit;
		}
	}
	/**
	 * IDs de las páginas marcador («Contenido pendiente de migrar»): no deben indexarse hasta migrar su contenido.
	 */
	public static function placeholder_ids(): array {
		static $ids = null;
		if ( null === $ids ) {
			global $wpdb;
			$ids = array_map( 'intval', (array) $wpdb->get_col( $wpdb->prepare( "SELECT ID FROM {$wpdb->posts} WHERE post_type = 'page' AND post_status = 'publish' AND post_content LIKE %s", '%' . $wpdb->esc_like( 'pendiente de migrar' ) . '%' ) ) );
		}
		return $ids;
	}

	/**
	 * noindex en las páginas marcador.
	 *
	 * @param array $robots Directivas.
	 */
	public function noindex_placeholders( array $robots ): array {
		if ( is_page() && in_array( (int) get_queried_object_id(), self::placeholder_ids(), true ) ) {
			$robots['noindex'] = true;
			$robots['follow']  = true;
		}
		return $robots;
	}

	/**
	 * Fuera del sitemap las páginas marcador.
	 *
	 * @param array  $args      Argumentos de la consulta del sitemap.
	 * @param string $post_type Tipo.
	 */
	public function sitemap_exclude_placeholders( array $args, string $post_type ): array {
		if ( 'page' === $post_type && self::placeholder_ids() ) {
			$args['post__not_in'] = array_merge( (array) ( $args['post__not_in'] ?? array() ), self::placeholder_ids() );
		}
		return $args;
	}

	/**
	 * Sin sitemap de usuarios (publicaba /author/…): la web no tiene archivos de autor públicos.
	 *
	 * @param \WP_Sitemaps_Provider $provider Proveedor.
	 * @param string                $name     Nombre.
	 * @return \WP_Sitemaps_Provider|false
	 */
	public function sitemap_without_users( $provider, string $name ) {
		return 'users' === $name ? false : $provider;
	}
	/**
	 * Entradilla (lead) del primer bloque hero de un contenido.
	 *
	 * @param string $content post_content.
	 */
	public static function hero_lead( string $content ): string {
		foreach ( parse_blocks( $content ) as $block ) {
			if ( in_array( $block['blockName'] ?? '', array( 'mwm/hero-home', 'mwm/hero-interior', 'mwm/hero-split' ), true ) ) {
				$lead = (string) ( $block['attrs']['lead'] ?? '' );
				if ( '' === $lead ) {
					$type = \WP_Block_Type_Registry::get_instance()->get_registered( $block['blockName'] );
					$lead = (string) ( $type->attributes['lead']['default'] ?? '' );
				}
				return wp_strip_all_tags( $lead );
			}
		}
		return '';
	}

	/**
	 * Sin archivos de autor públicos (/author/…): la web no los usa y exponen nombres de usuario.
	 */
	public function disable_author_archives(): void {
		if ( is_author() ) {
			wp_safe_redirect( home_url( '/' ), 301 );
			exit;
		}
	}
	/**
	 * Retira CSS/JS de Contact Form 7 en las vistas sin formulario (bloque contact-block o shortcode).
	 */
	public function dequeue_cf7(): void {
		$post = is_singular() ? get_post() : null;
		if ( $post && ( has_block( 'mwm/contact-block', $post ) || has_shortcode( (string) $post->post_content, 'contact-form-7' ) ) ) {
			return;
		}
		foreach ( array( 'contact-form-7', 'swv' ) as $handle ) {
			wp_dequeue_script( $handle );
		}
		wp_dequeue_style( 'contact-form-7' );
	}
}
