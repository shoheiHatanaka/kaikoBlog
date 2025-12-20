<?php
/**
 * メインテンプレート
 *
 * @package kaikoblog
 */

get_header();
?>

<?php if ( is_front_page() ) : ?>
	<!-- 自己紹介セクション --> 
	<section class="blog__about-section" id="about">
		<div class="blog__about">
			<div class="blog__about-image">
				<?php
				$about_image = get_template_directory_uri() . '/assets/img/about-image.png';
				?>
				<img src="<?php echo esc_url( $about_image ); ?>" alt="<?php echo esc_attr( '自己紹介 - ' . get_bloginfo( 'name' ) ); ?>" class="blog__about-image-img">
			</div>
			<p class="blog__about-text">自己紹介</p>
		</div>
	</section>

	<?php get_template_part( 'template-parts/section', 'new' ); ?>
	<?php get_template_part( 'template-parts/section', 'popular' ); ?>
	<?php get_template_part( 'template-parts/section', 'category' ); ?>
	<?php get_template_part( 'template-parts/section', 'search' ); ?>
	<?php get_template_part( 'template-parts/section', 'contact' ); ?>
<?php else : ?>
	<main id="main" class="site-main">
		<?php
		if ( have_posts() ) {
			while ( have_posts() ) {
				the_post();
				get_template_part( 'template-parts/content', get_post_type() );
			}
			the_posts_navigation();
		} else {
			get_template_part( 'template-parts/content', 'none' );
		}
		?>
	</main>
<?php endif; ?>

<?php
get_footer();

