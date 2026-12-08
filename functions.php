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
