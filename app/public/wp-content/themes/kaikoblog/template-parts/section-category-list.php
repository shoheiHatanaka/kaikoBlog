<?php
/**
 * CATEGORY LISTセクション
 *
 * @package kaikoblog
 */

// 登録されているすべてのカテゴリーを取得
$categories = get_categories( array(
	'hide_empty' => false,
) );

// slugでソート（昇順）
usort( $categories, function( $a, $b ) {
	return strcmp( $a->slug, $b->slug );
} );
?>

<!-- CATEGORY LISTセクション -->
<section class="article-page__related-section">
	<div class="article-page__related-container">
		<h2 class="article-page__related-title">CATEGORY LIST</h2>
		<div class="article-page__related-grid">
			<?php foreach ( $categories as $category ) : ?>
				<?php
				// カテゴリー配下の記事に紐づいているタグを取得（新しい順）
				$category_posts = get_posts( array(
					'category'      => $category->term_id,
					'posts_per_page' => -1,
					'post_status'   => 'publish',
					'orderby'       => 'date',
					'order'         => 'DESC',
				) );
				
				$category_tags = array();
				$tag_data = array(); // タグ名と最初に使われた記事の日付を保存
				
				foreach ( $category_posts as $post ) {
					$post_tags = get_the_tags( $post->ID );
					if ( $post_tags && ! is_wp_error( $post_tags ) ) {
						$post_date = get_the_date( 'U', $post->ID ); // 記事の日付をUnixタイムスタンプで取得
						foreach ( $post_tags as $tag ) {
							// タグが既に存在する場合、より新しい記事の日付で更新
							if ( ! isset( $tag_data[ $tag->name ] ) || $post_date > $tag_data[ $tag->name ]['date'] ) {
								$tag_data[ $tag->name ] = array(
									'name' => $tag->name,
									'date' => $post_date,
								);
							}
						}
					}
				}
				
				// 日付で降順に並べ替え（新しい順）
				usort( $tag_data, function( $a, $b ) {
					return $b['date'] - $a['date'];
				} );
				
				// 10個までに制限
				$tag_data = array_slice( $tag_data, 0, 10 );
				
				// タグ名の配列に変換
				$category_tags = array_column( $tag_data, 'name' );
				?>
				<article class="article-page__category-card">
					<a href="<?php echo esc_url( get_category_link( $category->term_id ) ); ?>">
						<div class="article-page__category-image">
							<?php if ( function_exists( 'z_taxonomy_image' ) ) : ?>
								<?php
								// カテゴリーIDを指定して画像を取得
								$category_image = z_taxonomy_image( $category->term_id, 'full', array( 'alt' => esc_attr( $category->name ) ), false );
								
								if ( ! empty( $category_image ) ) {
									echo $category_image;
								} else {
									// 画像が設定されていない場合のフォールバック（ランダム画像）
									// カテゴリーIDをシードとして使用して、同じカテゴリーには常に同じ画像が表示されるようにする
									$default_image = kaikoblog_get_random_default_image_by_seed( $category->term_id );
									?>
									<img src="<?php echo esc_url( $default_image ); ?>" alt="<?php echo esc_attr( $category->name ); ?>" />
									<?php
								}
								?>
							<?php else : ?>
								<?php
								// プラグインが有効でない場合のフォールバック（ランダム画像）
								// カテゴリーIDをシードとして使用して、同じカテゴリーには常に同じ画像が表示されるようにする
								$default_image = kaikoblog_get_random_default_image_by_seed( $category->term_id );
								?>
								<img src="<?php echo esc_url( $default_image ); ?>" alt="<?php echo esc_attr( $category->name ); ?>" />
							<?php endif; ?>
							<span class="article-page__category-label"><?php echo esc_html( $category->name ); ?></span>
						</div>
					</a>
					<div class="article-page__category-meta">
						<div class="article-page__category-label-chips">
							<?php foreach ( $category_tags as $tag_name ) : ?>
								<span class="article-page__category-chip"><?php echo esc_html( $tag_name ); ?></span>
							<?php endforeach; ?>
						</div>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>

