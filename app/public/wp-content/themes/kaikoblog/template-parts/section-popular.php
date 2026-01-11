<?php
/**
 * POPULARセクション
 *
 * @package kaikoblog
 */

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
	
	// 上位3件を取得
	$top_posts = array_slice( $posts_with_views, 0, 3 );
	
	// WP_Query形式に変換
	$post_ids = array();
	foreach ( $top_posts as $post_data ) {
		$post_ids[] = $post_data['post']->ID;
	}
	
	$popular_posts = new WP_Query( array(
		'post__in'       => $post_ids,
		'posts_per_page' => 3,
		'orderby'        => 'post__in',
		'post_status'    => 'publish',
	) );
} else {
	// 記事がない場合
	$popular_posts = new WP_Query( array( 'posts_per_page' => 0 ) );
}
?>

<?php if ( $popular_posts->have_posts() ) : ?>
	<!-- POPULARセクション -->
	<section class="blog__popular-section" id="popular">
		<h2 class="blog__popular-title">POPULAR</h2>
		<div class="blog__popular-container">
			<div class="blog__popular-articles">
				<?php
				$rank = 1;
				while ( $popular_posts->have_posts() ) : $popular_posts->the_post();
					$ranking_image = get_template_directory_uri() . '/assets/img/ranking' . $rank . '.svg';
					?>
					<article class="blog__popular-article">
						<div class="blog__popular-article-image">
							<a href="<?php the_permalink(); ?>">
								<?php
								$thumbnail_url = kaikoblog_get_post_thumbnail_url( get_the_ID(), 'large', 'article-popular-' . $rank . '.png' );
								?>
								<img src="<?php echo esc_url( $thumbnail_url ); ?>" alt="<?php the_title_attribute(); ?>" class="blog__popular-article-image-img">
								<img src="<?php echo esc_url( $ranking_image ); ?>" alt="<?php echo esc_attr( 'Ranking ' . $rank ); ?>" class="blog__popular-ranking-image">
							</a>
						</div>
						<div class="blog__popular-article-content">
							<div class="blog__popular-article-meta">
								<span class="blog__popular-article-date"><?php echo kaikoblog_get_date_format(); ?></span>
								<span class="blog__popular-article-separator">|</span>
								<span class="blog__popular-article-category"><?php echo esc_html( kaikoblog_get_main_category() ); ?></span>
							</div>
							<div class="blog__popular-article-title-row">
								<?php
								$tag_badge = kaikoblog_get_tag_badge();
								if ( $tag_badge ) :
									?>
									<span class="blog__article-tag-badge"><?php echo esc_html( $tag_badge ); ?></span>
								<?php endif; ?>
								<h3 class="blog__popular-article-title">
									<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
								</h3>
							</div>
						</div>
					</article>
					<?php
					$rank++;
				endwhile;
				?>
			</div>
			<div class="blog__popular-footer">
				<?php
				$popular_posts_page = get_page_by_path( 'popular-posts' );
				$popular_posts_url = $popular_posts_page ? get_permalink( $popular_posts_page->ID ) : home_url( '/popular-posts/' );
				?>
				<a href="<?php echo esc_url( $popular_posts_url ); ?>" class="blog__more-link">
					<div class="blog__more-line"></div>
					<span class="blog__more-text">もっとみる</span>
					<div class="blog__more-line"></div>
				</a>
			</div>
		</div>
	</section>
<?php endif; ?>
<?php wp_reset_postdata(); ?>

