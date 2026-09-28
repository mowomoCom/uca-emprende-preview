<?php
/**
 * WP-CLI: contenido de ejemplo de la maqueta (uca-emprende-preview).
 *
 *   wp mwm-uca seed content   → taxonomías, imágenes, actividades, programas, convocatorias, startups, posts
 *   wp mwm-uca seed pages     → páginas compuestas con bloques + menús + ajustes de lectura
 *   wp mwm-uca seed forms     → formularios Contact Form 7 (contacto y boletín)
 *   wp mwm-uca seed all
 *
 * Seguro por defecto: crea lo que falta y NO toca lo que ya existe (páginas, entradas, menús,
 * ajustes de lectura). Con --update sobrescribe con el contenido de la maqueta (pide confirmación).
 * En un entorno de producción (wp_get_environment_type) se niega salvo con --force.
 *
 * @package MwmUcaEmprende
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Mwm_Uca_Seed_Command {

	/** @var array<string,int> Cache de adjuntos importados (nombre de archivo → ID). */
	private $images = array();

	/** @var bool Sobrescribir contenido existente (--update). */
	public $update = false;

	/**
	 * Carga contenido de ejemplo.
	 *
	 * ## OPTIONS
	 *
	 * <what>
	 * : content | pages | forms | all
	 *
	 * [--update]
	 * : Sobrescribe páginas, entradas y menús existentes con el contenido de la maqueta.
	 *
	 * [--force]
	 * : Permite ejecutarlo en un entorno de producción.
	 *
	 * [--yes]
	 * : No pedir confirmación con --update.
	 *
	 * @param array $args       Args.
	 * @param array $assoc_args Flags.
	 */
	public function __invoke( $args, $assoc_args = array() ) {
		$what = $args[0] ?? 'all';

		if ( 'production' === wp_get_environment_type() && empty( $assoc_args['force'] ) ) {
			WP_CLI::error( 'Entorno de producción: el seed de ejemplo está bloqueado. Usa --force si de verdad quieres ejecutarlo.' );
		}
		$this->update = ! empty( $assoc_args['update'] );
		if ( $this->update ) {
			WP_CLI::confirm( 'Se sobrescribirán páginas, entradas y menús existentes con el contenido de la maqueta. ¿Continuar?', $assoc_args );
		}
		if ( in_array( $what, array( 'content', 'all' ), true ) ) {
			$this->content();
		}
		if ( in_array( $what, array( 'forms', 'all' ), true ) ) {
			$this->forms();
		}
		if ( in_array( $what, array( 'pages', 'all' ), true ) ) {
			$file = __DIR__ . '/seed-pages.php';
			if ( file_exists( $file ) ) {
				require_once $file;
				mwm_uca_seed_pages( $this );
			} else {
				WP_CLI::warning( 'seed-pages.php no existe todavía.' );
			}
		}
		WP_CLI::success( 'Seed completado: ' . $what );
	}

	/* ------------------------------------------------------------------ */
	/* Utilidades                                                          */
	/* ------------------------------------------------------------------ */

	/**
	 * Importa una imagen de la maqueta a la biblioteca (una sola vez).
	 *
	 * @param string $rel Ruta relativa dentro de uca-emprende-preview/ (p. ej. uploads/act/act-pitch.jpg).
	 */
	public function image( string $rel ): int {
		if ( '' === $rel ) {
			return 0;
		}
		if ( isset( $this->images[ $rel ] ) ) {
			return $this->images[ $rel ];
		}
		$src = WP_CONTENT_DIR . '/uca-emprende-preview/' . $rel;
		if ( ! file_exists( $src ) ) {
			WP_CLI::warning( "Imagen no encontrada: $rel" );
			return 0;
		}
		$name     = basename( $src );
		$existing = get_posts(
			array(
				'post_type'      => 'attachment',
				'posts_per_page' => 1,
				'meta_key'       => '_mwm_uca_seed_src',
				'meta_value'     => $rel,
				'fields'         => 'ids',
			)
		);
		if ( $existing ) {
			return $this->images[ $rel ] = (int) $existing[0];
		}

		require_once ABSPATH . 'wp-admin/includes/file.php';
		require_once ABSPATH . 'wp-admin/includes/media.php';
		require_once ABSPATH . 'wp-admin/includes/image.php';

		$tmp = wp_tempnam( $name );
		copy( $src, $tmp );
		$id = media_handle_sideload(
			array(
				'name'     => $name,
				'tmp_name' => $tmp,
			),
			0
		);
		if ( is_wp_error( $id ) ) {
			WP_CLI::warning( $id->get_error_message() );
			return 0;
		}
		update_post_meta( $id, '_mwm_uca_seed_src', $rel );
		return $this->images[ $rel ] = (int) $id;
	}

	/**
	 * Media {id,url,alt} para atributos de bloque.
	 */
	public function media( string $rel, string $alt = '' ): array {
		$id = $this->image( $rel );
		return $id ? array( 'id' => $id, 'url' => (string) wp_get_attachment_image_url( $id, 'large' ), 'alt' => $alt ) : array();
	}

	/**
	 * Crea un post por slug; si ya existe solo lo actualiza con --update (si no, lo deja intacto).
	 */
	public function upsert( string $type, string $slug, array $data, array $meta = array(), array $terms = array(), string $image = '' ): int {
		$found = get_posts(
			array(
				'post_type'      => $type,
				'name'           => $slug,
				'post_status'    => array( 'publish', 'draft', 'pending', 'private', 'future', 'trash' ),
				'posts_per_page' => 1,
				'fields'         => 'ids',
			)
		);
		if ( $found && ! $this->update ) {
			WP_CLI::debug( "Existe ($type/$slug): no se toca (usa --update para sobrescribir)." );
			return (int) $found[0];
		}
		$post  = array_merge(
			array(
				'post_type'   => $type,
				'post_name'   => $slug,
				'post_status' => 'publish',
				// Autor: el primer administrador (WP-CLI no tiene usuario actual y dejaría «Sin autor»).
				'post_author' => (int) ( get_users( array( 'role' => 'administrator', 'number' => 1, 'fields' => 'ID', 'orderby' => 'ID' ) )[0] ?? 0 ),
			),
			$data
		);
		if ( $found ) {
			$post['ID'] = $found[0];
			$id         = wp_update_post( wp_slash( $post ), true );
		} else {
			$id = wp_insert_post( wp_slash( $post ), true );
		}
		if ( is_wp_error( $id ) ) {
			WP_CLI::warning( $id->get_error_message() );
			return 0;
		}
		foreach ( $meta as $k => $v ) {
			update_post_meta( $id, $k, $v );
		}
		foreach ( $terms as $tax => $names ) {
			wp_set_object_terms( $id, (array) $names, $tax );
		}
		if ( $image ) {
			$img = $this->image( $image );
			if ( $img ) {
				set_post_thumbnail( $id, $img );
			}
		}
		return (int) $id;
	}

	/**
	 * Párrafos → marcado de bloques core/paragraph.
	 */
	public function paragraphs( array $ps ): string {
		$out = '';
		foreach ( $ps as $p ) {
			$out .= "<!-- wp:paragraph -->\n<p>" . $p . "</p>\n<!-- /wp:paragraph -->\n\n";
		}
		return $out;
	}

	/* ------------------------------------------------------------------ */
	/* Contenido                                                           */
	/* ------------------------------------------------------------------ */

	private function content(): void {
		// Taxonomías.
		foreach ( array( 'Taller', 'Webinar', 'Evento', 'Networking', 'Mentoring', 'Bootcamp', 'Programa' ) as $t ) {
			if ( ! term_exists( $t, 'tipo-actividad' ) ) {
				wp_insert_term( $t, 'tipo-actividad' );
			}
		}
		foreach ( array( 'Guías', 'Casos de éxito', 'Convocatorias', 'El Olivillo', 'Comunidad' ) as $t ) {
			if ( ! term_exists( $t, 'category' ) ) {
				wp_insert_term( $t, 'category' );
			}
		}

		$this->activities();
		$this->programs();
		$this->calls();
		$this->startups();
		$this->posts();
	}

	private function activities(): void {
		$validacion_body = $this->paragraphs(
			array(
				'El error más caro al emprender es construir algo que nadie quiere. En este taller aprenderás a validar tu idea con método: a salir a la calle, hablar con clientes potenciales y leer las señales que confirman (o descartan) que hay un mercado dispuesto a pagar.',
				'No hace falta tener nada montado. Vengas con una idea en la cabeza o con un prototipo a medias, saldrás con un plan de validación concreto para las dos semanas siguientes.',
			)
		);

		// Fechas de la maqueta desplazadas a octubre-noviembre de 2026 (mismo día de la semana).
		$list = array(
			array( 'validacion-temprana', 'Validación temprana: cómo saber si tu idea tiene mercado', '2026-10-06', '17:00', '20:00', '3 h', 'El Olivillo · Cádiz', 'Taller', 'Una tarde práctica con Elena Casado, fundadora de Mareo Lab, para aprender a hablar con clientes antes de construir nada.', 20, 12, '', true, 'uploads/act/act-validacion.jpg', 'Presencial' ),
			array( 'demo-day-otono-2026', 'Demo Day Otoño 2026', '2026-10-13', '19:00', '21:00', '2 h', 'Paraninfo UCA', 'Evento', 'Diez equipos del programa presentan ante inversores y comunidad UCA.', 0, 0, 'Entrada libre', false, 'uploads/act/act-demoday.jpg', 'Presencial' ),
			array( 'pitch-clinico-inversores', 'Pitch clínico con inversores andaluces', '2026-10-16', '10:00', '12:30', '2 h 30 min', 'El Olivillo', 'Networking', 'Sesión cerrada con 4 business angels de la red Keiretsu.', 10, 8, '', false, 'uploads/act/act-pitch.jpg', 'Presencial' ),
			array( 'financiacion-publica-startups', 'Financiación pública para startups early-stage', '2026-10-20', '10:00', '11:30', '1 h 30 min', 'Online', 'Webinar', 'ENISA, CDTI y líneas propias UCA en una sola sesión práctica.', 0, 0, 'Streaming gratuito', false, 'uploads/act/act-financiacion.jpg', 'Online' ),
			array( 'legal-fundadores-pactos-socios', 'Legal para fundadores: pactos de socios', '2026-10-23', '16:00', '18:00', '2 h', 'El Olivillo', 'Taller', 'Con Gómez-Acebo & Pombo — plantillas incluidas.', 24, 5, '', false, 'uploads/act/act-legal.jpg', 'Presencial' ),
			array( 'mujeres-que-emprenden', 'Mujeres que emprenden: mesa redonda', '2026-10-27', '18:00', '19:30', '1 h 30 min', 'Aula Magna', 'Evento', 'Cuatro fundadoras UCA cuentan su camino real.', 0, 0, 'Entrada libre', false, 'uploads/act/act-mujeres.jpg', 'Presencial' ),
			array( 'ciberseguridad-producto-digital', 'Ciberseguridad básica para tu producto digital', '2026-10-30', '11:00', '13:00', '2 h', 'Online', 'Webinar', 'Checklist OWASP, gestión de secretos, auditoría rápida.', 0, 0, 'Streaming gratuito', false, '', 'Online' ),
			array( 'open-office-mentores', 'Open Office: cafés con mentores del ecosistema', '2026-11-03', '17:30', '19:30', '2 h', 'El Olivillo', 'Mentoring', 'Reserva 45 min con un mentor especializado en tu sector. Siete mentores disponibles.', 0, 0, '7 slots · por invitación', false, 'uploads/act/act-mentores.jpg', 'Presencial' ),
			array( 'bootcamp-pricing-saas', 'Bootcamp de pricing para SaaS', '2026-11-10', '10:00', '18:00', '1 día', 'Cádiz · El Olivillo', 'Bootcamp', 'Modelos de precio, packaging y experimentos reales.', 20, 16, '', false, 'uploads/act/act-bootcamp.jpg', 'Presencial' ),
		);

		foreach ( $list as $i => $a ) {
			$is_main = 0 === $i;
			$meta    = array(
				'lead'            => $is_main ? 'Una tarde práctica para poner a prueba tu idea con clientes reales antes de invertir un solo euro en desarrollo.' : $a[8],
				'fecha'           => $a[2],
				'hora'            => $a[3],
				'hora_fin'        => $a[4],
				'duracion'        => $a[5],
				'lugar'           => $a[6],
				'modalidad'       => $a[14],
				'precio'          => 'Gratuita',
				'plazas_total'    => $a[9],
				'plazas_ocupadas' => $a[10],
				'plazas_texto'    => $a[11],
				'destacada'       => $a[12],
				// Estados de inscripción de ejemplo: entrada libre, cerrada (no sale en la home) y una fijada en la home.
				'inscripcion_estado' => in_array( $a[0], array( 'demo-day-otono-2026', 'mujeres-que-emprenden', 'financiacion-publica-startups', 'ciberseguridad-producto-digital' ), true ) ? 'sin-inscripcion' : ( 'open-office-mentores' === $a[0] ? 'cerrada' : 'abierta' ),
				'destacar_home'      => 'bootcamp-pricing-saas' === $a[0],
			);
			if ( $is_main ) {
				$meta['aprendizajes']   = array(
					'Formular las hipótesis de negocio que de verdad hay que comprobar primero.',
					'Diseñar y ejecutar entrevistas de descubrimiento sin sesgar las respuestas.',
					'Montar experimentos baratos (landing, preventa, concierge) para medir interés real.',
					'Interpretar las métricas de validación y decidir si seguir, pivotar o parar.',
				);
				$meta['agenda']         = array(
					array( 'etiqueta' => '17:00', 'titulo' => 'Bienvenida y por qué validamos', 'desc' => 'El coste de construir sin validar y el marco de la sesión.' ),
					array( 'etiqueta' => '17:30', 'titulo' => 'Hipótesis y entrevistas de cliente', 'desc' => 'Práctica en grupos con casos reales de la comunidad UCA.' ),
					array( 'etiqueta' => '18:45', 'titulo' => 'Experimentos de bajo coste', 'desc' => 'Landing pages, preventas y pruebas de humo paso a paso.' ),
					array( 'etiqueta' => '19:45', 'titulo' => 'Plan de validación y cierre', 'desc' => 'Cada asistente define sus próximos 14 días de validación.' ),
				);
				$meta['ponente_nombre'] = 'Elena Casado';
				$meta['ponente_cargo']  = 'Fundadora de Mareo Lab · mentora UCA Emprende';
				$meta['ponente_bio']    = 'Ha acompañado a más de 40 equipos en fase temprana. Antes fue responsable de producto en dos startups del entorno andaluz.';
			}

			$this->upsert(
				'actividad',
				$a[0],
				array(
					'post_title'   => $a[1],
					'post_excerpt' => $a[8],
					'post_content' => $is_main ? $validacion_body : $this->paragraphs( array( $a[8] ) ),
				),
				$meta,
				array(
					'tipo-actividad' => $a[7],
					'post_tag'       => $is_main ? array( 'Validación', 'Lean startup', 'Descubrimiento de cliente', 'Fase temprana' ) : array(),
				),
				$a[13]
			);
		}
		WP_CLI::log( 'Actividades: ' . count( $list ) );
	}

	private function programs(): void {
		$programs = array(
			array(
				'slug'  => 'master-creacion-empresas',
				'title' => 'Máster en Creación de Empresas',
				'type'  => 'Formación reglada',
				'img'   => 'uploads/act/act-validacion.jpg',
				'meta'  => array(
					'tag'   => 'Formación reglada',
					'icono' => 'graduationCap',
					'tono'  => 'primary',
					'lead'  => 'Un curso académico para pasar de la idea al plan de empresa, con proyecto real tutorizado de principio a fin.',
					'datos' => array(
						array( 'clave' => 'Duración', 'valor' => '1 curso académico' ),
						array( 'clave' => 'Formato', 'valor' => 'Presencial · El Olivillo' ),
						array( 'clave' => 'Para', 'valor' => 'Titulados UCA' ),
					),
					'duracion' => '1 curso académico',
					'formato'  => 'Presencial · El Olivillo',
					'plazas'   => '30 plazas',
					'estado'   => 'abierta',
					'inicio'   => 'Octubre 2026',
					'cierre'   => '2026-10-15',
				),
				'order' => 1,
			),
			array(
				'slug'  => 'lanzadera-uca',
				'title' => 'Lanzadera UCA',
				'type'  => 'Programa intensivo',
				'img'   => 'uploads/act/act-bootcamp.jpg',
				'meta'  => array(
					'tag'        => 'Programa intensivo',
					'icono'      => 'target',
					'tono'       => 'accent',
					'destacado'  => true,
					'lead'       => '12 semanas para llevar tu prototipo del laboratorio al mercado, con mentoring semanal y un demo day final ante inversores.',
					'datos'      => array(
						array( 'clave' => 'Duración', 'valor' => '12 semanas' ),
						array( 'clave' => 'Formato', 'valor' => 'Híbrido' ),
						array( 'clave' => 'Para', 'valor' => 'Equipos con MVP' ),
					),
					'duracion'   => '12 semanas',
					'formato'    => 'Híbrido · El Olivillo',
					'dedicacion' => '10 h / semana',
					'plazas'     => '20 plazas',
					'estado'     => 'abierta',
					'inicio'     => 'Enero 2027',
					'cierre'     => '2026-12-15',
					'dirigido'   => array(
						'Equipos de la comunidad UCA (estudiantes, egresados, personal o alumni).',
						'Proyectos con un prototipo o MVP ya funcionando, no solo una idea.',
						'Disponibilidad para dedicar al menos 10 horas semanales durante el programa.',
					),
					'incluye'    => array(
						array( 'icono' => 'award', 'titulo' => 'Mentor asignado', 'desc' => 'Una sesión semanal individual con un mentor de tu sector.' ),
						array( 'icono' => 'home', 'titulo' => 'Espacio en El Olivillo', 'desc' => 'Puesto de coworking durante todo el programa.' ),
						array( 'icono' => 'graduationCap', 'titulo' => 'Formación aplicada', 'desc' => 'Talleres de producto, pricing, legal y fundraising.' ),
						array( 'icono' => 'euro', 'titulo' => 'Acceso a inversores', 'desc' => 'Demo day final ante business angels y fondos del entorno.' ),
					),
					'fases'      => array(
						array( 'etiqueta' => 'Semanas 1-3', 'titulo' => 'Descubrimiento y validación', 'desc' => 'Hipótesis, entrevistas de cliente y primeros experimentos de mercado.' ),
						array( 'etiqueta' => 'Semanas 4-6', 'titulo' => 'Producto y métricas', 'desc' => 'Iteración del MVP y definición de las métricas que de verdad importan.' ),
						array( 'etiqueta' => 'Semanas 7-9', 'titulo' => 'Modelo y tracción', 'desc' => 'Pricing, canales de captación y consecución de los primeros clientes.' ),
						array( 'etiqueta' => 'Semanas 10-12', 'titulo' => 'Inversión y Demo Day', 'desc' => 'Preparación del pitch y presentación ante inversores.' ),
					),
					'mentores'   => array( 'Elena Casado · Producto', 'Daniel Pardo · CleanTech', 'Nuria Cano · SaaS e IA', 'Gonzalo Ferrer · Fundraising' ),
				),
				'body'  => array(
					'Lanzadera UCA es el programa de aceleración temprana de UCAEmprende. Está pensado para equipos que ya tienen un prototipo funcional y quieren validarlo en el mercado, conseguir sus primeros clientes y prepararse para levantar financiación.',
					'Durante 12 semanas trabajarás con una metodología lean, acompañado de un mentor asignado y con acceso a la red de inversores y alumni de la Universidad de Cádiz.',
				),
				'order' => 2,
			),
			array(
				'slug'  => 'premio-atrevete',
				'title' => 'Premio Atrévete',
				'type'  => 'Convocatoria',
				'img'   => 'uploads/act/act-demoday.jpg',
				'meta'  => array(
					'tag'   => 'Convocatoria',
					'icono' => 'award',
					'tono'  => 'muted',
					'lead'  => 'El concurso de ideas de UCAEmprende para la comunidad de la Universidad de Cádiz, con premios y acompañamiento para los proyectos ganadores.',
					'datos' => array(
						array( 'clave' => 'Dotación', 'valor' => '18.000 €' ),
						array( 'clave' => 'Cierre', 'valor' => '15 dic 2026' ),
						array( 'clave' => 'Para', 'valor' => 'Comunidad UCA' ),
					),
					'estado' => 'abierta',
					'cierre' => '2026-12-15',
				),
				'order' => 3,
			),
			array(
				'slug'  => 'santander-x-explorer',
				'title' => 'Santander X · Explorer',
				'type'  => 'Aceleración',
				'img'   => 'uploads/act/act-mentores.jpg',
				'meta'  => array(
					'tag'   => 'Aceleración',
					'icono' => 'sparkles',
					'tono'  => 'muted',
					'lead'  => 'Programa de descubrimiento y aceleración temprana para 30 jóvenes con inquietud emprendedora. En colaboración con Banco Santander.',
					'datos' => array(
						array( 'clave' => 'Plazas', 'valor' => '30 equipos' ),
						array( 'clave' => 'Formato', 'valor' => 'Presencial + viaje' ),
						array( 'clave' => 'Para', 'valor' => 'Menores de 31' ),
					),
					'estado' => 'proximamente',
				),
				'order' => 4,
			),
		);

		foreach ( $programs as $p ) {
			$this->upsert(
				'programa',
				$p['slug'],
				array(
					'post_title'   => $p['title'],
					'post_excerpt' => $p['meta']['lead'],
					'post_content' => $this->paragraphs( $p['body'] ?? array( $p['meta']['lead'] ) ),
					'menu_order'   => $p['order'],
				),
				$p['meta'],
				array( 'tipo-programa' => $p['type'] ),
				$p['img']
			);
		}
		WP_CLI::log( 'Programas: ' . count( $programs ) );
	}

	private function calls(): void {
		$lanzadera = get_page_by_path( 'lanzadera-uca', OBJECT, 'programa' );
		$atrevete  = get_page_by_path( 'premio-atrevete', OBJECT, 'programa' );
		$calls     = array(
			array( 'premio-atrevete-xxiii', 'Premio Atrévete · XXIII edición', '18.000 € + 6 meses de coworking en El Olivillo + mentoring alumni.', '2026-12-15', 'primary', 'XXIII edición · 2026', '18.000 €', $atrevete ? get_permalink( $atrevete ) : '', 1 ),
			array( 'becas-santander-x-explorer', 'Becas Santander X · Explorer', 'Programa de aceleración temprana para 30 equipos universitarios.', '2026-10-15', 'accent', '', '', '', 2 ),
			array( 'programa-lanzadera-uca', 'Programa Lanzadera UCA', '12 semanas intensivas para equipos con prototipo funcional.', '2026-09-15', 'muted', '', '', $lanzadera ? get_permalink( $lanzadera ) : '', 3 ),
		);
		foreach ( $calls as $c ) {
			$this->upsert(
				'convocatoria',
				$c[0],
				array(
					'post_title' => $c[1],
					'menu_order' => $c[8],
				),
				array(
					'tag'       => 'Convocatoria abierta',
					'desc'      => $c[2],
					'cierre'    => $c[3],
					'tono'      => $c[4],
					'cta_texto' => 'Presentar proyecto',
					'cta_url'   => '/contacto/',
					'bases_url' => $c[7],
				)
			);
		}
		WP_CLI::log( 'Convocatorias: ' . count( $calls ) );
	}

	private function startups(): void {
		// Proyectos apoyados reales facilitados por el cliente (Notas Diseño Web UCAEmprende).
		$projects = array(
			array( 'glucotypp', 'Glucotypp', 'HealthTech', 'Tecnología para una nutrición más personalizada', 'Herramienta digital que combina información sobre alimentación y monitorización de glucosa para facilitar el análisis de la respuesta metabólica y apoyar el trabajo de los profesionales de la nutrición.', 'primary', 1 ),
			array( 'digitalshape-engineering', 'DigitalShape Engineering', 'Industria', 'Ingeniería y fabricación digital', 'Proyecto especializado en digitalización 3D, diseño avanzado, simulación, fabricación aditiva y otras tecnologías orientadas a mejorar productos y procesos industriales.', 'accent', 2 ),
			array( 'surcontrol', 'Surcontrol', 'Industria', 'Automatización y digitalización industrial', 'Empresa de ingeniería que desarrolla soluciones de automatización, robótica, inteligencia artificial y transformación digital para optimizar procesos y activos industriales.', 'primary', 3 ),
		);
		foreach ( $projects as $p ) {
			$this->upsert(
				'startup',
				$p[0],
				array(
					'post_title' => $p[1],
					'menu_order' => $p[6],
				),
				array(
					'subtitulo'      => $p[3],
					'descripcion'    => $p[4],
					'tono'           => $p[5],
					'destacado_home' => true,
				),
				array( 'sector' => $p[2] )
			);
		}

		// Las startups ficticias de la maqueta se retiran (solo existían en local).
		$fake = array( 'algas-del-sur', 'mareo-lab', 'sotavento-energy', 'bahia-robotics', 'salinera-viva', 'lumen-analytics', 'costa-verde-bio', 'nautica-atlas', 'medula-sport' );
		foreach ( 'local' === wp_get_environment_type() ? $fake : array() as $slug ) {
			$post = get_page_by_path( $slug, OBJECT, 'startup' );
			if ( $post ) {
				wp_delete_post( $post->ID, true );
			}
		}
		WP_CLI::log( 'Proyectos apoyados: ' . count( $projects ) );
	}

	private function posts(): void {
		$article = $this->paragraphs(
			array(
				'El error más caro al emprender no es elegir mal la tecnología ni tardar en salir al mercado. Es construir, durante meses, algo que al final no quiere nadie. La buena noticia es que se puede evitar, y no hace falta ni una línea de código para hacerlo.',
				'Validar consiste en comprobar, con el menor esfuerzo posible, si las creencias sobre las que montas tu negocio son ciertas. Estas son las cuatro formas más rápidas y baratas de hacerlo.',
			)
		);
		$h2       = static function ( string $t ): string {
			return "<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">" . $t . "</h2>\n<!-- /wp:heading -->\n\n";
		};
		$article .= $h2( '1. Entrevistas de descubrimiento' );
		$article .= $this->paragraphs( array( 'Antes de vender nada, entiende el problema. Habla con 15 o 20 personas de tu público objetivo y pregúntales por su día a día, no por tu idea. El objetivo es descubrir dolores reales, no confirmar los tuyos.' ) );
		$article .= "<!-- wp:quote -->\n<blockquote class=\"wp-block-quote\"><!-- wp:paragraph -->\n<p>«Si preguntas a la gente si compraría tu producto, todos dicen que sí. Si les preguntas qué hicieron la última vez que tuvieron el problema, te dicen la verdad.»</p>\n<!-- /wp:paragraph --></blockquote>\n<!-- /wp:quote -->\n\n";
		$article .= $h2( '2. La prueba de humo' );
		$article .= $this->paragraphs( array( 'Monta una landing page que explique tu propuesta como si el producto ya existiera, con un botón de «quiero saber más» o «reservar». Lleva algo de tráfico y mide cuánta gente deja su correo. Es la señal de interés más honesta que vas a conseguir con 50 euros.' ) );
		$article .= $h2( '3. La preventa' );
		$article .= $this->paragraphs( array( 'El interés se demuestra con la cartera. Ofrece tu producto en preventa con un descuento por reservar antes de tiempo. Si nadie paga, tienes una respuesta valiosa mucho antes de haber invertido en desarrollo.' ) );
		$article .= $h2( '4. El concierge' );
		$article .= $this->paragraphs(
			array(
				'Entrega el servicio a mano, sin automatizar nada, para los primeros clientes. Aprenderás en una semana lo que un producto terminado tardaría meses en enseñarte, y de paso facturas desde el primer día.',
				'Ninguno de estos experimentos requiere programar. Todos te dan datos reales para decidir si seguir, pivotar o parar. Y esa decisión, tomada a tiempo, es la diferencia entre un proyecto que despega y uno que se queda en el cajón.',
			)
		);

		// Autora de ejemplo con cargo y bio.
		$author = get_user_by( 'login', 'elena-casado' );
		if ( ! $author ) {
			$uid    = wp_insert_user(
				array(
					'user_login'   => 'elena-casado',
					'user_pass'    => wp_generate_password( 24 ),
					'user_email'   => 'elena.casado@example.com',
					'display_name' => 'Elena Casado',
					'first_name'   => 'Elena',
					'last_name'    => 'Casado',
					'role'         => 'author',
					'description'  => 'Acompaña a equipos en fase temprana dentro del programa UCA Emprende. Escribe sobre validación y descubrimiento de cliente.',
				)
			);
			$author = get_user_by( 'id', $uid );
		}
		update_user_meta( $author->ID, 'mwm_uca_cargo', 'Fundadora de Mareo Lab · mentora UCA Emprende' );

		$posts = array(
			array( 'validar-idea-antes-de-programar', 'Guías', '2026-09-02', 'Cómo validar tu idea antes de escribir una línea de código', 'Cuatro experimentos baratos para saber si hay mercado sin gastarte el presupuesto en desarrollo.', 'uploads/act/act-validacion.jpg', true, array( 'Validación', 'Lean startup', 'Guía' ) ),
			array( 'algas-del-sur-del-tfg-a-japon', 'Casos de éxito', '2026-08-24', 'Algas del Sur: del TFG a exportar a Japón', 'La historia de tres investigadoras que convirtieron su tesis en una biotech con clientes internacionales.', 'uploads/act/act-mujeres.jpg', false, array() ),
			array( 'guia-premio-atrevete', 'Convocatorias', '2026-08-18', 'Todo lo que necesitas para presentarte al Premio Atrévete', 'Fechas, requisitos y consejos para preparar una candidatura ganadora a la XXIII edición.', 'uploads/act/act-demoday.jpg', false, array() ),
			array( 'un-dia-en-el-olivillo', 'El Olivillo', '2026-08-09', 'Un día en El Olivillo, el coworking de la UCA en Cádiz', 'Recorremos el coworking del Centro de Transferencia Empresarial El Olivillo: puestos de uso flexible, salas y zonas de encuentro.', 'uploads/OLIVILLO_01-1-1024x683.jpg', false, array() ),
			array( 'financiacion-publica-enisa-cdti', 'Guías', '2026-08-01', 'Financiación pública para startups: ENISA, CDTI y más', 'Un mapa práctico de las líneas de financiación no dilutiva a las que puede optar tu proyecto.', 'uploads/act/act-financiacion.jpg', false, array() ),
			array( 'aprendizajes-pitch-clinico', 'Comunidad', '2026-07-20', 'Qué aprendimos del último Pitch clínico con inversores', 'Los errores más comunes al presentar ante business angels, contados por quienes los cometieron.', 'uploads/act/act-pitch.jpg', false, array() ),
			array( 'pactos-de-socios', 'Guías', '2026-07-12', 'Pactos de socios: lo que nadie te cuenta al empezar', 'Cláusulas esenciales para que la relación entre fundadores no acabe en los tribunales.', 'uploads/act/act-legal.jpg', false, array() ),
		);
		foreach ( $posts as $i => $p ) {
			$id = $this->upsert(
				'post',
				$p[0],
				array(
					'post_title'   => $p[3],
					'post_excerpt' => $p[4],
					'post_content' => 0 === $i ? $article : $this->paragraphs( array( $p[4] ) ),
					'post_date'    => $p[2] . ' 09:00:00',
					'post_author'  => $author->ID,
				),
				array(
					'destacado' => $p[6],
					'lead'      => $p[4],
				),
				array(
					'category' => $p[1],
					'post_tag' => $p[7],
				),
				$p[5]
			);
			unset( $id );
		}
		// Post de ejemplo de WordPress a la papelera (recuperable) y categoría por defecto con nombre neutro.
		$hello = get_page_by_path( 'hello-world', OBJECT, 'post' );
		if ( $hello && 'trash' !== $hello->post_status ) {
			wp_trash_post( $hello->ID );
		}
		$default_cat = get_term( (int) get_option( 'default_category' ), 'category' );
		if ( $default_cat && ! is_wp_error( $default_cat ) && 'uncategorized' === $default_cat->slug ) {
			wp_update_term( $default_cat->term_id, 'category', array( 'name' => 'General', 'slug' => 'general' ) );
		}
		WP_CLI::log( 'Posts: ' . count( $posts ) );
	}

	/* ------------------------------------------------------------------ */
	/* Formularios CF7                                                     */
	/* ------------------------------------------------------------------ */

	private function forms(): void {
		if ( ! class_exists( 'WPCF7_ContactForm' ) ) {
			WP_CLI::warning( 'Contact Form 7 no está activo.' );
			return;
		}
		$privacy = '<p class="mwm-form__legal">[acceptance privacidad] He leído la <a href="' . esc_url( 'https://www.uca.es/politica-de-privacidad/' ) . '">política de privacidad</a> y acepto el tratamiento de mis datos. [/acceptance]</p>';
		$forms   = array(
			'contacto' => array(
				'title' => 'Contacto UCA Emprende',
				'form'  => '<h2 class="mwm-form__title">Escríbenos</h2>' . "\n" .
					'<div class="mwm-form__row">' . "\n" .
					'<p><label>Nombre [text* nombre placeholder "Tu nombre"]</label></p>' . "\n" .
					'<p><label>Email [email* email placeholder "tu.nombre@uca.es"]</label></p>' . "\n" .
					'</div>' . "\n" .
					'<p><label>Motivo de la consulta [select motivo "Quiero una primera cita" "Información sobre programas" "Coworking El Olivillo" "Convocatorias y premios" "Prensa o colaboración" "Otro"]</label></p>' . "\n" .
					'<p><label>Mensaje [textarea* mensaje x5 placeholder "Cuéntanos en qué punto estás y cómo podemos ayudarte."]</label></p>' . "\n" .
					$privacy . "\n" .
					'<p>[submit "Enviar mensaje"]</p>',
				'mail'  => "De: [nombre] <[email]>\nMotivo: [motivo]\n\n[mensaje]",
				'subject' => 'Contacto web: [motivo]',
			),
			'pide-cita' => array(
				'title'   => 'Pide cita · Asesoramiento UCAEmprende',
				'form'    => '<div class="mwm-form__row">' . "\n" .
					'<p><label>Nombre y apellidos [text* nombre autocomplete:name placeholder "Tu nombre"]</label></p>' . "\n" .
					'<p><label>Email [email* email autocomplete:email placeholder "tu.nombre@uca.es"]</label></p>' . "\n" .
					'</div>' . "\n" .
					'<div class="mwm-form__row">' . "\n" .
					'<p><label>Vinculación con la UCA [select* perfil first_as_label "Selecciona una opción" "Estudiante" "Egresado/a" "Personal de la UCA (PDI / PTGAS)" "Otra"]</label></p>' . "\n" .
					'<p><label>¿En qué punto está tu proyecto? [select momento "Tengo una idea" "Estoy desarrollando el proyecto" "Ya he puesto en marcha la iniciativa" "Necesito orientación general"]</label></p>' . "\n" .
					'</div>' . "\n" .
					'<p><label>Cuéntanos brevemente tu consulta [textarea* mensaje x5 placeholder "Qué necesitas y en qué podemos ayudarte."]</label></p>' . "\n" .
					$privacy . "\n" .
					'<p>[submit "Pedir cita"]</p>',
				'mail'    => "De: [nombre] <[email]>\nVinculación: [perfil]\nMomento del proyecto: [momento]\n\n[mensaje]",
				'subject' => 'Petición de cita de asesoramiento: [nombre]',
			),
		);
		$ids = array();
		foreach ( $forms as $key => $f ) {
			$existing = get_posts(
				array(
					'post_type'      => 'wpcf7_contact_form',
					'title'          => $f['title'],
					'posts_per_page' => 1,
					'fields'         => 'ids',
				)
			);
			if ( $existing && ! $this->update ) {
				$ids[ $key ] = (int) $existing[0];
				continue;
			}
			$form = $existing ? WPCF7_ContactForm::get_instance( $existing[0] ) : WPCF7_ContactForm::get_template();
			$form->set_title( $f['title'] );
			$props         = $form->get_properties();
			$props['form'] = $f['form'];
			// Fuera de producción los envíos van al admin del sitio, nunca al buzón real del cliente.
			$recipient     = 'production' === wp_get_environment_type() ? (string) mwm_uca_setting( 'email' ) : (string) get_option( 'admin_email' );
			$props['mail'] = array_merge(
				(array) $props['mail'],
				array(
					'subject'            => $f['subject'],
					'body'               => $f['mail'],
					'recipient'          => $recipient,
					'additional_headers' => 'Reply-To: [email]',
				)
			);
			// Mensajes de validación en español (CF7 los guarda en el formulario al crearlo).
			$messages = array();
			if ( function_exists( 'wpcf7_messages' ) ) {
				$switched = switch_to_locale( 'es_ES' );
				foreach ( wpcf7_messages() as $msg_key => $msg ) {
					$messages[ $msg_key ] = $msg['default'];
				}
				if ( $switched ) {
					restore_previous_locale();
				}
			}
			$messages['mail_sent_ok'] = 'pide-cita' === $key ? 'Solicitud recibida. El equipo de UCAEmprende te escribirá para concretar la cita.' : 'Mensaje enviado. Te respondemos en menos de 48 horas.';
			$props['messages']        = array_merge( (array) $props['messages'], $messages );
			$form->set_properties( $props );
			$ids[ $key ] = $form->save();
		}
		// El boletín ya no es un CF7 (plugin Newsletter): se retira el ajuste antiguo.
		$settings = (array) get_option( \MwmUcaEmprende\Settings::OPTION, array() );
		unset( $settings['newsletter_form'] );
		update_option( \MwmUcaEmprende\Settings::OPTION, $settings );
		update_option( 'mwm_uca_pide_cita_form', (string) $ids['pide-cita'] );
		update_option( 'mwm_uca_contact_form', (string) $ids['contacto'] );
		WP_CLI::log( 'Formularios CF7: contacto #' . $ids['contacto'] . ', pide cita #' . $ids['pide-cita'] );
	}
}

WP_CLI::add_command( 'mwm-uca seed', 'Mwm_Uca_Seed_Command' );
