<?php
/**
 * Template Name: すべての記事一覧（カテゴリーリストなし）
 * すべての記事一覧ページテンプレート（カテゴリーリストなし）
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
			<span class="article-page__breadcrumb-current">すべての記事</span>
		</div>
	</div>

	<?php
	// 検索セクションを表示
	get_template_part( 'template-parts/section', 'search' );
	?>

	<!-- 記事一覧セクション -->
	<section class="category-page__articles-section">
		<div class="category-page__articles-container">
			<h1 class="category-page__articles-title">すべての記事</h1>
			<div class="category-page__articles-grid">
				<?php
				// ページネーション用のページ番号を取得
				$paged = get_query_var( 'paged' ) ? get_query_var( 'paged' ) : ( get_query_var( 'page' ) ? get_query_var( 'page' ) : 1 );
				
				// すべての記事を取得
				$all_posts_query = new WP_Query( array(
					'posts_per_page' => get_option( 'posts_per_page' ),
					'paged'          => $paged,
					'orderby'        => 'date',
					'order'          => 'DESC',
					'post_status'    => 'publish',
				) );

				if ( $all_posts_query->have_posts() ) :
					while ( $all_posts_query->have_posts() ) : $all_posts_query->the_post();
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
			
			<!-- ページネーション -->
			<?php if ( $all_posts_query->max_num_pages > 1 ) : ?>
				<div class="category-page__pagination">
					<?php
					$pagination = paginate_links( array(
						'base'      => str_replace( 999999999, '%#%', esc_url( get_pagenum_link( 999999999 ) ) ),
						'total'     => $all_posts_query->max_num_pages,
						'current'   => $paged,
						'format'    => '?paged=%#%',
						'prev_text' => '←',
						'next_text' => '→',
						'type'      => 'plain',
					) );
					echo $pagination;
					?>
				</div>
			<?php endif; ?>
		</div>
	</section>

	<?php get_template_part( 'template-parts/section', 'new' ); ?>
	<?php get_template_part( 'template-parts/section', 'popular' ); ?>
	<?php get_template_part( 'template-parts/section', 'search' ); ?>
	<?php get_template_part( 'template-parts/section', 'contact' ); ?>
</main>

<?php
get_footer();

