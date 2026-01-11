<?php
/**
 * Template Name: 人気記事一覧
 * 人気記事一覧ページテンプレート（9件のみ表示、ページネーションなし）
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
			<span class="article-page__breadcrumb-current">人気記事</span>
		</div>
	</div>

	<?php
	// 検索セクションを表示
	get_template_part( 'template-parts/section', 'search' );
	?>

	<!-- 記事一覧セクション -->
	<section class="category-page__articles-section">
		<div class="category-page__articles-container">
			<h1 class="category-page__articles-title">POPULAR</h1>
			<div class="category-page__articles-grid">
				<?php
				// すべての公開済み投稿を取得
				$all_posts = new WP_Query( array(
					'posts_per_page' => -1,
					'post_status'    => 'publish',
				) );

				// 閲覧数で並べ替え（閲覧数が設定されていない記事は0として扱う）
				$posts_with_views = array();
				if ( $all_posts->have_posts() ) {
					while ( $all_posts->have_posts() ) {
						$all_posts->the_post();
						$views = get_post_meta( get_the_ID(), 'post_views_count', true );
						if ( $views === '' ) {
							$views = 0;
						}
						$posts_with_views[] = array(
							'post'  => get_post(),
							'views' => intval( $views ),
							'date'  => get_the_date( 'U' ),
						);
					}
					wp_reset_postdata();
					
					// 閲覧数で並べ替え（降順）、同じ場合は投稿日順（降順）
					usort( $posts_with_views, function( $a, $b ) {
						if ( $a['views'] === $b['views'] ) {
							return $b['date'] - $a['date'];
						}
						return $b['views'] - $a['views'];
					} );
					
					// 上位9件を取得
					$top_posts = array_slice( $posts_with_views, 0, 9 );
					
					// WP_Query形式に変換
					$post_ids = array();
					foreach ( $top_posts as $post_data ) {
						$post_ids[] = $post_data['post']->ID;
					}
					
					$popular_posts_query = new WP_Query( array(
						'post__in'       => $post_ids,
						'posts_per_page' => 9,
						'orderby'        => 'post__in',
						'post_status'    => 'publish',
					) );
				} else {
					// 記事がない場合
					$popular_posts_query = new WP_Query( array( 'posts_per_page' => 0 ) );
				}

				if ( $popular_posts_query->have_posts() ) :
					while ( $popular_posts_query->have_posts() ) : $popular_posts_query->the_post();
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

