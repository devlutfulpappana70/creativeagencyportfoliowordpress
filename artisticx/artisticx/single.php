<?php
/**
 * The template for displaying all single posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#single-post
 *
 * @package artisticx
 */

get_header();
$artisticxPostClass = '';
if (is_active_sidebar('sidebar-1')) {
	$artisticxPostClass = 'col-xxl-8 col-xl-8 col-lg-8';
} else {
	$artisticxPostClass = 'col-lg-10 offset-lg-1';
}
?>

<section id="art-blog-details" class="art-blog-details-section pt-120 pb-120">
	<div class="container">
		<?php artisticx_single_post_loop(); ?>
	</div>
</section>

<?php
get_footer();
