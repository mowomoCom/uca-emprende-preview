<?php
/**
 * Núcleo del plugin: registro de bloques, categorías del inserter y assets del editor.
 *
 * Patrón mwm: cada bloque es una carpeta blocks/{slug} con block.json +
 * render.php + style.css (+ view.js si tiene interactividad). El editor es un único
 * assets/editor.js genérico que pinta los controles a partir de los attributes.
 *
 * @package MwmUcaEmprende
 */

namespace MwmUcaEmprende;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Plugin {

	/** @var Plugin|null */
	private static $instance = null;

	public static function instance(): Plugin {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	public function init(): void {
		add_filter( 'block_categories_all', array( $this, 'register_block_categories' ) );
		add_action( 'init', array( $this, 'register_blocks' ) );
		add_action( 'init', array( $this, 'register_block_styles' ) );
		add_action( 'enqueue_block_editor_assets', array( $this, 'enqueue_editor_assets' ) );
		add_action( 'enqueue_block_assets', array( $this, 'enqueue_canvas_assets' ) );

		( new Post_Types() )->init();
		( new Settings() )->init();
		( new Front() )->init();
		( new Newsletter_Band() )->init();
		( new Cookies() )->init();
	}

	/**
	 * Categorías propias del inserter, delante de las nativas.
	 */
	public function register_block_categories( array $categories ): array {
		$own = array(
			array( 'slug' => 'uca-secciones', 'title' => __( 'UCA · Secciones', 'ucaemprende' ) ),
			array( 'slug' => 'uca-dinamicos', 'title' => __( 'UCA · Listados', 'ucaemprende' ) ),
			array( 'slug' => 'uca-single', 'title' => __( 'UCA · Fichas', 'ucaemprende' ) ),
			array( 'slug' => 'uca-layout', 'title' => __( 'UCA · Cabecera y pie', 'ucaemprende' ) ),
		);
		$slugs = wp_list_pluck( $categories, 'slug' );
		foreach ( array_reverse( $own ) as $cat ) {
			if ( ! in_array( $cat['slug'], $slugs, true ) ) {
				array_unshift( $categories, $cat + array( 'icon' => null ) );
			}
		}
		return $categories;
	}

	/**
	 * Registra cada bloque de /blocks (una subcarpeta con block.json).
	 */
	public function register_blocks(): void {
		foreach ( glob( MWM_UCA_BLOCKS_DIR . '*', GLOB_ONLYDIR ) as $dir ) {
			if ( file_exists( trailingslashit( $dir ) . 'block.json' ) ) {
				register_block_type( $dir );
			}
		}
	}

	/**
	 * Estilos de bloque nativos: lista con viñeta circular ("Qué te llevas").
	 */
	public function register_block_styles(): void {
		register_block_style(
			'core/list',
			array(
				'name'  => 'check',
				'label' => __( 'Viñeta UCA', 'ucaemprende' ),
			)
		);
		register_block_style(
			'core/quote',
			array(
				'name'  => 'uca',
				'label' => __( 'Cita UCA', 'ucaemprende' ),
			)
		);
	}

	/**
	 * Estilos del lienzo del editor (iframe): enqueue_block_editor_assets solo llega al documento padre.
	 */
	public function enqueue_canvas_assets(): void {
		if ( ! is_admin() ) {
			return;
		}
		wp_enqueue_style(
			'mwm-uca-editor-canvas',
			MWM_UCA_PLUGIN_URL . 'assets/editor-canvas.css',
			array(),
			filemtime( MWM_UCA_PLUGIN_DIR . 'assets/editor-canvas.css' )
		);
	}

	/**
	 * Registro client-side de los bloques mwm/* (render.php sin script de edición)
	 * + esquema de metacampos del CPT que se está editando.
	 */
	public function enqueue_editor_assets(): void {
		$blocks   = array();
		$registry = \WP_Block_Type_Registry::get_instance();

		foreach ( $registry->get_all_registered() as $name => $type ) {
			if ( 0 !== strpos( $name, 'mwm/' ) ) {
				continue;
			}
			$blocks[] = array(
				'name'        => $name,
				'title'       => $type->title,
				'category'    => $type->category,
				'icon'        => $type->icon,
				'description' => $type->description,
				'keywords'    => $type->keywords,
				'supports'    => $type->supports ? $type->supports : (object) array(),
				'attributes'  => $type->attributes ? $type->attributes : (object) array(),
				'usesContext' => $type->uses_context,
				'parent'      => $type->parent,
				'innerBlocks' => ! empty( $type->supports['mwmInnerBlocks'] ),
				'dirUrl'      => MWM_UCA_PLUGIN_URL . 'blocks/' . substr( $name, 4 ) . '/',
			);
		}

		wp_enqueue_media();

		wp_enqueue_script(
			'mwm-uca-editor',
			MWM_UCA_PLUGIN_URL . 'assets/editor.js',
			array( 'wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-i18n', 'wp-server-side-render', 'wp-data', 'wp-core-data', 'wp-plugins', 'wp-editor' ),
			filemtime( MWM_UCA_PLUGIN_DIR . 'assets/editor.js' ),
			true
		);

		wp_enqueue_style(
			'mwm-uca-editor',
			MWM_UCA_PLUGIN_URL . 'assets/editor.css',
			array(),
			filemtime( MWM_UCA_PLUGIN_DIR . 'assets/editor.css' )
		);

		$meta = array();
		foreach ( Meta_Schema::all() as $post_type => $group ) {
			$meta[ $post_type ] = $group;
		}

		wp_add_inline_script(
			'mwm-uca-editor',
			'window.mwmUcaBlocks = ' . wp_json_encode( $blocks ) . ';' .
			'window.mwmUcaMeta = ' . wp_json_encode( $meta ) . ';',
			'before'
		);
	}
}
