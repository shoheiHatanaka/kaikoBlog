<?php
/**
 * フロントページテンプレート
 *
 * @package kaikoblog
 */

get_header();
?>

<!-- 自己紹介セクション --> 
<section class="blog__about-section" id="about">
	<div class="blog__about">
		<?php
		// カスタマイザーで設定した画像を取得（未設定の場合はデフォルト画像）
		$about_image = get_theme_mod( 'about_button_image', get_template_directory_uri() . '/assets/img/about-image.png' );
		$introduction_page = get_page_by_path( 'introduction' );
		$intro_url       = $introduction_page ? get_permalink( $introduction_page->ID ) : '#';
		?>
		<a href="<?php echo esc_url( $intro_url ); ?>" class="blog__about-image">
			<img src="<?php echo esc_url( $about_image ); ?>" alt="<?php echo esc_attr( '自己紹介 - ' . get_bloginfo( 'name' ) ); ?>" class="blog__about-image-img">
		</a>
		<p class="blog__about-text">自己紹介</p>
	</div>
</section>

<?php get_template_part( 'template-parts/section', 'new' ); ?>
<?php get_template_part( 'template-parts/section', 'popular' ); ?>
<?php get_template_part( 'template-parts/section', 'category' ); ?>
<?php get_template_part( 'template-parts/section', 'search' ); ?>
<?php get_template_part( 'template-parts/section', 'contact' ); ?>

<?php
get_footer();

