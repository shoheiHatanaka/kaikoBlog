<?php
/**
 * INTRODUCTION 固定ページテンプレート
 *
 * Template Name: Introduction
 *
 * @package kaikoblog
 */

get_header();
?>

<!-- メインコンテンツ -->
<main class="article-page">
	<!-- パンくずリスト -->
	<div class="article-page__breadcrumb">
		<div class="article-page__breadcrumb-inner">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="article-page__breadcrumb-link">HOME</a>
			<span class="article-page__breadcrumb-separator">&gt;</span>
			<span class="article-page__breadcrumb-current"><?php the_title(); ?></span>
		</div>
	</div>

	<?php while ( have_posts() ) : the_post(); ?>
		<section class="article-page__content-section">
			<div class="article-page__content-container">
				<h1 class="article-page__title"><?php the_title(); ?></h1>
				<div class="article-page__section-content">
					<?php the_content(); ?>
				</div>
			</div>
		</section>
	<?php endwhile; ?>

	<?php get_template_part( 'template-parts/section', 'category-list' ); ?>
	<?php get_template_part( 'template-parts/section', 'contact' ); ?>
</main>

<?php
get_footer();