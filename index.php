<?php
/**
 * Fallback template router.
 *
 * @package Sajjad_Portfolio
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$template_slug = 'home';

if ( is_page() ) {
	$page = get_post();

	if ( $page instanceof WP_Post && $page->post_name ) {
		$template_slug = $page->post_name;
	}
}

if ( locate_template( "page-{$template_slug}.php" ) ) {
	get_template_part( 'page', $template_slug );
	return;
}

get_template_part( 'page', 'home' );


