<?php
/**
 * 検索結果テンプレート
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
			<span class="article-page__breadcrumb-current">検索結果</span>
		</div>
	</div>

	<section class="category-page__articles-section">
		<div class="category-page__articles-container">
			<?php
			global $wp_query;
			$search_query = get_search_query();
			$results_count = isset( $wp_query ) ? (int) $wp_query->found_posts : 0;
			$paged = get_query_var( 'paged' ) ? get_query_var( 'paged' ) : 1;
			$total_pages = $wp_query->max_num_pages;
			?>
			<h1 class="category-page__articles-title" id="articlesTitle">
				「<?php echo esc_html( $search_query ); ?>」の検索結果：<?php echo number_format_i18n( $results_count ); ?>件
			</h1>
			<div class="category-page__articles-grid" id="articlesGrid" data-archive-type="search" data-archive-slug="<?php echo esc_attr( $search_query ); ?>">
				<?php if ( have_posts() ) : ?>
					<?php while ( have_posts() ) : the_post(); ?>
							<article class="category-page__article-card">
							<div class="category-page__article-image-wrapper">
								<a href="<?php the_permalink(); ?>">
									<?php
									$thumbnail_url = kaikoblog_get_post_thumbnail_url( get_the_ID(), 'medium' );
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
					<?php endwhile; ?>
				<?php else : ?>
					<p>検索結果が見つかりませんでした。</p>
				<?php endif; ?>
			</div>
			
			<!-- ページネーション -->
			<?php if ( $total_pages > 1 ) : ?>
				<div class="category-page__pagination" id="pagination" data-total-pages="<?php echo esc_attr( $total_pages ); ?>">
					<?php
					// 前へボタン
					if ( $paged > 1 ) {
						echo '<button class="category-page__pagination-button category-page__pagination-button--prev" data-page="' . esc_attr( $paged - 1 ) . '">←</button>';
					} else {
						echo '<button class="category-page__pagination-button category-page__pagination-button--prev" disabled>←</button>';
					}
					
					// ページ番号の表示ロジック（常に5つのページ番号のみ表示）
					$start_page = 1;
					$end_page = $total_pages;
					
					if ( $total_pages <= 5 ) {
						// 総ページ数が5以下の場合は全て表示
						$start_page = 1;
						$end_page = $total_pages;
					} else {
						// 現在のページを中心に5つのページ番号を表示
						if ( $paged <= 3 ) {
							// 最初の方の場合は1から5まで
							$start_page = 1;
							$end_page = 5;
						} elseif ( $paged >= $total_pages - 2 ) {
							// 最後の方の場合は最後の5つ
							$start_page = $total_pages - 4;
							$end_page = $total_pages;
						} else {
							// 中間の場合は現在のページを中心に前後2つずつ
							$start_page = $paged - 2;
							$end_page = $paged + 2;
						}
					}
					
					// 数字部分をコンテナで囲む
					echo '<div class="category-page__pagination-numbers">';
					
					// 5つのページ番号を表示
					for ( $i = $start_page; $i <= $end_page; $i++ ) {
						if ( $i == $paged ) {
							echo '<button class="category-page__pagination-button category-page__pagination-button--number active" disabled>' . esc_html( $i ) . '</button>';
						} else {
							echo '<button class="category-page__pagination-button category-page__pagination-button--number" data-page="' . esc_attr( $i ) . '">' . esc_html( $i ) . '</button>';
						}
					}
					
					echo '</div>';
					
					// 次へボタン
					if ( $paged < $total_pages ) {
						echo '<button class="category-page__pagination-button category-page__pagination-button--next" data-page="' . esc_attr( $paged + 1 ) . '">→</button>';
					} else {
						echo '<button class="category-page__pagination-button category-page__pagination-button--next" disabled>→</button>';
					}
					?>
				</div>
			<?php endif; ?>
		</div>
	</section>
</main>

<?php
get_footer();

