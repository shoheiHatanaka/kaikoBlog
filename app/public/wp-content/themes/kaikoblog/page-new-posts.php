<?php
/**
 * Template Name: 新着記事一覧
 * 新着記事一覧ページテンプレート（9件のみ表示、ページネーションなし）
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
			<span class="article-page__breadcrumb-current">新着記事</span>
		</div>
	</div>

	<?php
	// 検索セクションを表示
	get_template_part( 'template-parts/section', 'search' );
	?>

	<!-- 記事一覧セクション -->
	<section class="category-page__articles-section">
		<div class="category-page__articles-container">
			<h1 class="category-page__articles-title">NEW</h1>
			<div class="category-page__articles-grid">
				<?php
				// 新着記事を9件取得
				$new_posts_query = new WP_Query( array(
					'posts_per_page' => 9,
					'orderby'        => 'date',
					'order'          => 'DESC',
					'post_status'    => 'publish',
				) );

				if ( $new_posts_query->have_posts() ) :
					while ( $new_posts_query->have_posts() ) : $new_posts_query->the_post();
						?>
						<article class="category-page__article-card">
							<div class="category-page__article-image-wrapper">
								<a href="<?php the_permalink(); ?>">
									<?php
									$thumbnail_url = kaikoblog_get_post_thumbnail_url( get_the_ID(), 'large' );
									?>
									<img src="<?php echo esc_url( $thumbnail_url ); ?>" alt="<?php the_title_attribute(); ?>" class="category-page__article-image">
								</a>
							</div>
							<div class="category-page__article-content">
								<div class="category-page__article-meta">
									<span><?php echo kaikoblog_get_date_format(); ?></span>
								</div>
								<h3 class="category-page__article-title">
									<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
								</h3>
							</div>
						</article>
						<?php
					endwhile;
					wp_reset_postdata();
				else :
					?>
					<p>記事が見つかりませんでした。</p>
					<?php
				endif;
				?>
			</div>
		</div>
	</section>

	<?php get_template_part( 'template-parts/section', 'new' ); ?>
	<?php get_template_part( 'template-parts/section', 'popular' ); ?>
	<?php get_template_part( 'template-parts/section', 'category-list' ); ?>
	<?php get_template_part( 'template-parts/section', 'search' ); ?>
	<?php get_template_part( 'template-parts/section', 'contact' ); ?>
</main>

<?php
get_footer();

