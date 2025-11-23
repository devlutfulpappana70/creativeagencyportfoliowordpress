<?php
/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package artisticx
 */
if (get_post_meta(get_the_ID(), 'artisticx_page_meta', true)) {
	$header_meta = get_post_meta(get_the_ID(), 'artisticx_page_meta', true);
} else {
	$header_meta = array();
}

if (array_key_exists('page_header_disable', $header_meta)) {
	$page_header_disable = $header_meta['page_header_disable'];
} else {
	$page_header_disable = false;
}
?>
<!doctype html>
<html <?php language_attributes(); ?>>

<head>
	<meta charset="<?php bloginfo('charset'); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="description" content="Artisticx - Creative Portfolio & Agency WordPress Theme"/>
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php wp_head(); ?>
</head>

<body <?php body_class('fd-home-5'); ?>>
<?php wp_body_open(); ?>


<div id="page" class="site site_wrapper">
	<?php
	if(function_exists('artisticx_preloader')){
		artisticx_preloader();
	};
	if(function_exists('artisticx_scroll_up_btn')){
		//artisticx_scroll_up_btn();
	};
	if ($page_header_disable != true) {
		Artisticx_Helper::artisticx_header_template();
	}
	do_action('artisticx_before_main_content');
	?>
	<div class="body-bg-1 bg-default">
	<main class="background-pattern">