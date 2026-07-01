<?php
/**
 * Page template router.
 *
 * @package Sajjad_Portfolio
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$page = get_post();
$slug = $page instanceof WP_Post && $page->post_name ? $page->post_name : 'home';

if ( locate_template( "page-{$slug}.php" ) ) {
	get_template_part( 'page', $slug );
	return;
}

get_template_part( 'page', 'home' );
