<?php
/**
 * C&G Redes — funciones del tema.
 *
 * @package cg-redes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Soportes del tema.
 */
function cg_redes_setup() {
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/css/theme.css' );
	add_theme_support( 'custom-logo', array( 'height' => 96, 'width' => 96, 'flex-height' => true, 'flex-width' => true ) );
}
add_action( 'after_setup_theme', 'cg_redes_setup' );

/**
 * Hoja de estilos del sitio.
 */
function cg_redes_assets() {
	// La versión cambia con cada despliegue para evitar CSS/JS en caché.
	$css = get_theme_file_path( 'assets/css/theme.css' );
	$js  = get_theme_file_path( 'assets/js/theme.js' );
	wp_enqueue_style( 'cg-redes', get_theme_file_uri( 'assets/css/theme.css' ), array(), (string) filemtime( $css ) );
	wp_enqueue_script( 'cg-redes', get_theme_file_uri( 'assets/js/theme.js' ), array(), (string) filemtime( $js ), array( 'strategy' => 'defer', 'in_footer' => true ) );
}
add_action( 'wp_enqueue_scripts', 'cg_redes_assets' );

/**
 * Categoría de patrones propia, para encontrarlos rápido en el editor.
 */
function cg_redes_pattern_categories() {
	register_block_pattern_category( 'cg-redes', array( 'label' => 'C&G — Secciones' ) );
}
add_action( 'init', 'cg_redes_pattern_categories' );

/**
 * Estilos de bloque propios (seleccionables en el editor).
 */
function cg_redes_block_styles() {
	register_block_style( 'core/button', array( 'name' => 'outline-light', 'label' => 'Contorno claro' ) );
	register_block_style( 'core/heading', array( 'name' => 'eyebrow', 'label' => 'Antetítulo' ) );
	register_block_style( 'core/paragraph', array( 'name' => 'eyebrow', 'label' => 'Antetítulo' ) );
	register_block_style( 'core/group', array( 'name' => 'grid-bg', 'label' => 'Fondo con retícula' ) );
}
add_action( 'init', 'cg_redes_block_styles' );

/**
 * Crea (una sola vez) la página "Política de tratamiento de datos" en español,
 * como borrador, con el texto base del patrón. Si ya existe una página con ese
 * enlace, no hace nada. También la marca como página de privacidad del sitio.
 */
function cg_redes_create_policy_page() {
	if ( get_option( 'cg_redes_policy_page_done' ) ) {
		return;
	}

	$slug     = 'politica-de-tratamiento-de-datos';
	$existing = get_posts(
		array(
			'name'        => $slug,
			'post_type'   => 'page',
			'post_status' => array( 'publish', 'draft', 'pending', 'private', 'future' ),
			'numberposts' => 1,
			'fields'      => 'ids',
		)
	);

	if ( $existing ) {
		$page_id = (int) $existing[0];
	} else {
		ob_start();
		include get_theme_file_path( 'patterns/privacy-policy.php' );
		$content = trim( ob_get_clean() );

		$page_id = wp_insert_post(
			array(
				'post_type'    => 'page',
				'post_status'  => 'draft',
				'post_title'   => 'Política de tratamiento de datos personales',
				'post_name'    => $slug,
				'post_content' => $content,
			),
			true
		);
		if ( is_wp_error( $page_id ) ) {
			return;
		}
	}

	update_option( 'wp_page_for_privacy_policy', $page_id );
	update_option( 'cg_redes_policy_page_done', 1 );
}
add_action( 'init', 'cg_redes_create_policy_page', 20 );

/**
 * Favicon del logo C&G. Solo se usa si no se ha configurado un ícono del
 * sitio desde WordPress (si se configura uno, ese tiene prioridad).
 */
function cg_redes_favicon() {
	if ( has_site_icon() ) {
		return;
	}
	$base = get_theme_file_uri( 'assets/img/brand/' );
	printf( '<link rel="icon" href="%s" sizes="32x32" />' . "\n", esc_url( $base . 'icon-32.png' ) );
	printf( '<link rel="icon" href="%s" sizes="192x192" />' . "\n", esc_url( $base . 'icon-192.png' ) );
	printf( '<link rel="apple-touch-icon" href="%s" />' . "\n", esc_url( $base . 'icon-180.png' ) );
}
add_action( 'wp_head', 'cg_redes_favicon', 5 );
add_action( 'admin_head', 'cg_redes_favicon', 5 );
