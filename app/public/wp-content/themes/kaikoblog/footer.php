<?php
/**
 * フッターテンプレート
 *
 * @package kaikoblog
 */
?>
	<!-- フッター -->
	<footer class="blog__footer">
		<div class="blog__footer-container">
			<div class="blog__footer-logo">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<?php
					$custom_logo_id = get_theme_mod( 'custom_logo' );
					if ( $custom_logo_id ) {
						$logo = wp_get_attachment_image_src( $custom_logo_id, 'full' );
						if ( $logo ) {
							echo '<img src="' . esc_url( $logo[0] ) . '" alt="' . esc_attr( get_bloginfo( 'name' ) ) . '" class="blog__footer-logo-image">';
						}
					} else {
						$logo_svg = get_template_directory_uri() . '/assets/img/blog_logo.svg';
						echo '<img src="' . esc_url( $logo_svg ) . '" alt="' . esc_attr( get_bloginfo( 'name' ) ) . '" class="blog__footer-logo-image">';
					}
					?>
				</a>
			</div>
			<nav class="blog__footer-nav">
				<?php
				// INTRODUCTION 固定ページ（スラッグ: introduction）を取得
				$introduction_page = get_page_by_path( 'introduction' );
				
				// 新着記事ページを取得
				$new_posts_page = get_page_by_path( 'new-posts' );
				$new_posts_url = $new_posts_page ? get_permalink( $new_posts_page->ID ) : home_url( '/new-posts/' );
				
				// 人気記事ページを取得
				$popular_posts_page = get_page_by_path( 'popular-posts' );
				$popular_posts_url = $popular_posts_page ? get_permalink( $popular_posts_page->ID ) : home_url( '/popular-posts/' );
				
				// 最初のカテゴリーを取得（CATEGORYメニュー用）
				$categories = get_categories( array(
					'hide_empty' => false,
					'number'     => 1,
					'orderby'    => 'name',
					'order'      => 'ASC',
				) );
				$category_url = ! empty( $categories ) && ! is_wp_error( $categories ) ? get_category_link( $categories[0]->term_id ) : home_url( '/' );
				
				// CONTACT 固定ページを取得
				$contact_page = get_page_by_path( 'contact' );
				?>
				<?php if ( $introduction_page ) : ?>
					<a href="<?php echo esc_url( get_permalink( $introduction_page->ID ) ); ?>" class="blog__footer-nav-link">INTRODUCTION</a>
				<?php else : ?>
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>#about" class="blog__footer-nav-link">INTRODUCTION</a>
				<?php endif; ?>
				<a href="<?php echo esc_url( $new_posts_url ); ?>" class="blog__footer-nav-link">NEW</a>
				<a href="<?php echo esc_url( $popular_posts_url ); ?>" class="blog__footer-nav-link">POPULAR</a>
				<a href="<?php echo esc_url( $category_url ); ?>" class="blog__footer-nav-link">CATEGORY</a>
				<?php
				if ( $contact_page ) {
					echo '<a href="' . esc_url( get_permalink( $contact_page->ID ) ) . '" class="blog__footer-nav-link">CONTACT</a>';
				}
				?>
			</nav>
			<p class="blog__footer-copyright">© <?php echo date( 'Y' ); ?> <?php bloginfo( 'name' ); ?>. All rights reserved.</p>
		</div>
	</footer>
</div>

<?php wp_footer(); ?>
</body>
</html>

