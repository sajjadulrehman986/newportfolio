<?php
/**
 * Theme setup and assets.
 *
 * @package Sajjad_Portfolio
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function sajjad_portfolio_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'style', 'script', 'gallery', 'caption' ) );
}
add_action( 'after_setup_theme', 'sajjad_portfolio_setup' );

function sajjad_portfolio_assets() {
	$theme = wp_get_theme();

	wp_enqueue_style(
		'sajjad-portfolio-fonts',
		'https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=JetBrains+Mono:wght@400;500;600;700&display=swap',
		array(),
		null
	);
	wp_enqueue_style(
		'sajjad-portfolio',
		get_stylesheet_uri(),
		array( 'sajjad-portfolio-fonts' ),
		$theme->get( 'Version' )
	);
	wp_enqueue_script(
		'sajjad-portfolio',
		get_template_directory_uri() . '/script.js',
		array(),
		$theme->get( 'Version' ),
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);
}
add_action( 'wp_enqueue_scripts', 'sajjad_portfolio_assets' );

function sajjad_portfolio_preload_assets() {
	if ( is_front_page() ) {
		printf(
			'<link rel="preload" as="image" href="%s" fetchpriority="high">' . "\n",
			esc_url( sajjad_portfolio_image_url( 'hero-portrait.jpg' ) )
		);
	}
}
add_action( 'wp_head', 'sajjad_portfolio_preload_assets', 1 );

function sajjad_portfolio_image_url( $filename ) {
	return get_template_directory_uri() . '/assets/' . ltrim( $filename, '/' ) . '?v=1.1.1';
}

function sajjad_portfolio_create_pages() {
	$pages = array(
		'home'     => 'Home',
		'work'     => 'Work',
		'services' => 'Services',
		'process'  => 'Process',
		'about'    => 'About',
		'cv'       => 'CV',
		'contact'  => 'Contact',
		'client'   => 'Client',
	);

	$page_ids = array();

	foreach ( $pages as $slug => $title ) {
		$page = get_page_by_path( $slug );

		if ( ! $page ) {
			$page_id = wp_insert_post(
				array(
					'post_title'  => $title,
					'post_name'   => $slug,
					'post_status' => 'publish',
					'post_type'   => 'page',
				)
			);
		} else {
			$page_id = $page->ID;
		}

		if ( ! is_wp_error( $page_id ) ) {
			$page_ids[ $slug ] = (int) $page_id;
		}
	}

	if ( isset( $page_ids['home'] ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $page_ids['home'] );
	}

	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'sajjad_portfolio_create_pages' );

function sajjad_portfolio_page_url( $slug = '', $fragment = '' ) {
	$page = $slug ? get_page_by_path( trim( $slug, '/' ) ) : null;
	$url  = $page ? get_permalink( $page ) : home_url( $slug ? '/' . trim( $slug, '/' ) . '/' : '/' );

	if ( $fragment ) {
		$url .= '#' . ltrim( $fragment, '#' );
	}

	return $url;
}

