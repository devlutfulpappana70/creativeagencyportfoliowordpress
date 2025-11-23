<?php
/**
 * The template for displaying search results pages
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#search-result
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
<section id="art-blog-list" class="art-blog-list-section pt-120 pb-120">
		<div class="container">
			<div class="row">

			<div class="<?php echo esc_attr($artisticxPostClass); ?>">
				<div class="art-blog-list-item-wrap">
					<?php artisticx_search_loop(); ?>
				</div>
			</div>
			
			<?php get_sidebar(); ?>

		</div>
	</div>
</section>

<?php
get_footer();
