<?php
/**
 * アーカイブテンプレート（カテゴリー、タグなど）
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
			<span class="article-page__breadcrumb-current">
				<?php
				if ( is_category() ) {
					single_cat_title();
				} elseif ( is_tag() ) {
					single_tag_title();
				} elseif ( is_author() ) {
					the_author();
				} elseif ( is_date() ) {
					if ( is_year() ) {
						echo get_the_date( 'Y年' );
					} elseif ( is_month() ) {
						echo get_the_date( 'Y年n月' );
					} elseif ( is_day() ) {
						echo get_the_date( 'Y年n月j日' );
					}
				}
				?>
			</span>
		</div>
	</div>

	<?php
	// タグアーカイブのときは検索セクションを表示しない
	if ( ! is_tag() ) {
		get_template_part( 'template-parts/section', 'search' );
	}
	?>

	<?php if ( is_tag() ) : ?>

		<?php
		global $wp_query;
		$tag_name      = single_tag_title( '', false );
		$results_count = isset( $wp_query ) ? (int) $wp_query->found_posts : 0;
		$current_tag = get_queried_object();
		$tag_slug = $current_tag ? $current_tag->slug : '';
		?>

		<!-- タグアーカイブ：検索結果風レイアウト -->
		<section class="category-page__articles-section">
			<div class="category-page__articles-container">
				<h1 class="category-page__articles-title" id="articlesTitle">
					「<?php echo esc_html( $tag_name ); ?>」の検索結果：<?php echo number_format_i18n( $results_count ); ?>件
				</h1>
				<div class="category-page__articles-grid" id="articlesGrid" data-archive-type="tag" data-archive-slug="<?php echo esc_attr( $tag_slug ); ?>">
					<?php if ( have_posts() ) : ?>
						<?php while ( have_posts() ) : the_post(); ?>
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
						<?php endwhile; ?>
					<?php else : ?>
						<p>記事が見つかりませんでした。</p>
					<?php endif; ?>
				</div>

				<!-- ページネーション -->
				<?php
				global $wp_query;
				$paged = get_query_var( 'paged' ) ? get_query_var( 'paged' ) : 1;
				$total_pages = $wp_query->max_num_pages;
				
				if ( $total_pages > 1 ) :
					?>
					<div class="category-page__pagination" id="pagination">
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

	<?php else : ?>

		<!-- カテゴリボタンセクション -->
		<?php
		// URLパラメータから初期カテゴリーを取得
		$initial_category_slug = isset( $_GET['category'] ) ? sanitize_text_field( $_GET['category'] ) : '';
		
		// リファラーからカテゴリーを取得（トップページなどから遷移した場合）
		if ( empty( $initial_category_slug ) && isset( $_SERVER['HTTP_REFERER'] ) ) {
			$referer_url = esc_url_raw( $_SERVER['HTTP_REFERER'] );
			$parsed_url  = parse_url( $referer_url );
			if ( isset( $parsed_url['query'] ) ) {
				parse_str( $parsed_url['query'], $query_params );
				if ( isset( $query_params['category'] ) ) {
					$initial_category_slug = sanitize_text_field( $query_params['category'] );
				}
			}
		}
		
		// カテゴリーページの場合、現在のカテゴリーを初期値として使用
		if ( is_category() && empty( $initial_category_slug ) ) {
			$current_category     = get_queried_object();
			$initial_category_slug = $current_category->slug;
		}
		
		// すべてのカテゴリーを取得（最大10個、5個×2行）
		$categories = get_categories( array(
			'hide_empty' => false,
			'number'     => 10,
		) );
		
		// slugでソート（昇順）
		usort( $categories, function( $a, $b ) {
			return strcmp( $a->slug, $b->slug );
		} );
		
		// カテゴリーが存在する場合のみ表示
		if ( ! empty( $categories ) && ! is_wp_error( $categories ) ) :
			// カテゴリーを2行に分割（1行5個、最大2行）
			$category_chunks = array_chunk( $categories, 5 );
			$category_chunks = array_slice( $category_chunks, 0, 2 ); // 最大2行まで
			?>
			<section class="category-page__filter-section">
				<div class="category-page__filter-container">
					<?php foreach ( $category_chunks as $category_chunk ) : ?>
						<div class="category-page__filter-row">
							<?php foreach ( $category_chunk as $category ) : ?>
								<button class="category-page__filter-button <?php echo ( $category->slug === $initial_category_slug ) ? 'active' : ''; ?>" data-category="<?php echo esc_attr( $category->slug ); ?>" data-category-id="<?php echo esc_attr( $category->term_id ); ?>">
									<?php echo esc_html( $category->name ); ?>
								</button>
							<?php endforeach; ?>
						</div>
					<?php endforeach; ?>
				</div>
			</section>
		<?php endif; ?>

		<!-- 記事一覧セクション（カテゴリーアーカイブ用） -->
		<section class="category-page__articles-section">
			<div class="category-page__articles-container">
				<h1 class="category-page__articles-title" id="articlesTitle">
					<?php
					if ( ! empty( $initial_category_slug ) ) {
						$initial_category = get_category_by_slug( $initial_category_slug );
						if ( $initial_category ) {
							echo esc_html( $initial_category->name );
						} elseif ( is_category() ) {
							single_cat_title();
						} else {
							echo 'すべて';
						}
					} elseif ( is_category() ) {
						single_cat_title();
					} elseif ( is_tag() ) {
						single_tag_title();
					} else {
						echo 'すべて';
					}
					?>
				</h1>
				<?php
				// アーカイブタイプとスラッグを取得
				$archive_type = 'all';
				$archive_slug = '';
				if ( is_category() ) {
					$archive_type = 'category';
					$current_category = get_queried_object();
					$archive_slug = $current_category->slug;
				} elseif ( is_tag() ) {
					$archive_type = 'tag';
					$current_tag = get_queried_object();
					$archive_slug = $current_tag->slug;
				}
				?>
				<div class="category-page__articles-grid" id="articlesGrid" data-initial-category="<?php echo esc_attr( $initial_category_slug ); ?>" data-archive-type="<?php echo esc_attr( $archive_type ); ?>" data-archive-slug="<?php echo esc_attr( $archive_slug ); ?>">
					<?php
					// 初期カテゴリーが指定されている場合、そのカテゴリーの記事を表示
					if ( ! empty( $initial_category_slug ) ) {
						$initial_category = get_category_by_slug( $initial_category_slug );
						if ( $initial_category ) {
							$paged = get_query_var( 'paged' ) ? get_query_var( 'paged' ) : 1;
							$category_query = new WP_Query( array(
								'category_name'  => $initial_category_slug,
								'posts_per_page' => 9,
								'paged'          => $paged,
								'post_status'    => 'publish',
							) );
							
							if ( $category_query->have_posts() ) :
								while ( $category_query->have_posts() ) : $category_query->the_post();
									?>
									<article class="category-page__article-card">
										<div class="category-page__article-image-wrapper">
											<a href="<?php the_permalink(); ?>">
												<?php
												// ランダムなデフォルト画像を取得（投稿IDをシードとして使用）
												$default_image_url = kaikoblog_get_random_default_image( get_the_ID() );
												$default_image_name = basename( $default_image_url );
												$thumbnail_url = kaikoblog_get_post_thumbnail_url( get_the_ID(), 'large', $default_image_name );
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
						}
					} else {
						// 初期カテゴリーが指定されていない場合、通常のループを使用
						if ( have_posts() ) :
						while ( have_posts() ) : the_post();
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
						else :
							?>
							<p>記事が見つかりませんでした。</p>
							<?php
						endif;
					}
					?>
				</div>
				
				<!-- ページネーション -->
				<?php
				// ページネーションの表示
				$paged = get_query_var( 'paged' ) ? get_query_var( 'paged' ) : 1;
				$total_pages = 1;
				
				// 初期カテゴリーが指定されている場合
				if ( ! empty( $initial_category_slug ) ) {
					$initial_category = get_category_by_slug( $initial_category_slug );
					if ( $initial_category ) {
						$category_query = new WP_Query( array(
							'category_name'  => $initial_category_slug,
							'posts_per_page' => 9,
							'paged'          => $paged,
							'post_status'    => 'publish',
						) );
						$total_pages = $category_query->max_num_pages;
						wp_reset_postdata();
					}
				} else {
					// 通常のループの場合
					global $wp_query;
					$total_pages = $wp_query->max_num_pages;
				}
				
				if ( $total_pages > 1 ) :
					?>
					<div class="category-page__pagination" id="pagination">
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
					<?php
				endif;
				?>
			</div>
		</section>

	<?php endif; ?>

	<?php get_template_part( 'template-parts/section', 'new' ); ?>
	<?php get_template_part( 'template-parts/section', 'popular' ); ?>
	<?php get_template_part( 'template-parts/section', 'category-list' ); ?>
	<?php get_template_part( 'template-parts/section', 'search' ); ?>
	<?php get_template_part( 'template-parts/section', 'contact' ); ?>
</main>

<?php
get_footer();

