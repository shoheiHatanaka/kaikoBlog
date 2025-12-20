<?php
/**
 * ナビゲーションテンプレート
 *
 * @package kaikoblog
 */
?>
<!-- ナビゲーションメニュー（固定位置） -->
<nav class="blog__nav">
	<div class="blog__nav-wrapper">
		<div class="blog__nav-logo">
			<div class="blog__nav-logo-wrapper">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<?php
					$custom_logo_id = get_theme_mod( 'custom_logo' );
					$logo_svg = get_template_directory_uri() . '/assets/img/logo.svg';
					if ( $custom_logo_id ) {
						$logo = wp_get_attachment_image_src( $custom_logo_id, 'full' );
						if ( $logo ) {
							echo '<img src="' . esc_url( $logo[0] ) . '" alt="' . esc_attr( get_bloginfo( 'name' ) ) . '" class="blog__nav-logo-image blog__nav-logo-image-white">';
							echo '<img src="' . esc_url( $logo[0] ) . '" alt="' . esc_attr( get_bloginfo( 'name' ) ) . '" class="blog__nav-logo-image blog__nav-logo-image-black">';
						}
					} else {
						echo '<img src="' . esc_url( $logo_svg ) . '" alt="' . esc_attr( get_bloginfo( 'name' ) ) . '" class="blog__nav-logo-image blog__nav-logo-image-white">';
						echo '<img src="' . esc_url( $logo_svg ) . '" alt="' . esc_attr( get_bloginfo( 'name' ) ) . '" class="blog__nav-logo-image blog__nav-logo-image-black">';
					}
					?>
				</a>
			</div>
		</div>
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
		<ul class="blog__nav-menu">
			<li>
				<?php if ( $introduction_page ) : ?>
					<a href="<?php echo esc_url( get_permalink( $introduction_page->ID ) ); ?>" class="blog__nav-link">INTRODUCTION</a>
				<?php else : ?>
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>#about" class="blog__nav-link">INTRODUCTION</a>
				<?php endif; ?>
			</li>
			<li><a href="<?php echo esc_url( $new_posts_url ); ?>" class="blog__nav-link">NEW</a></li>
			<li><a href="<?php echo esc_url( $popular_posts_url ); ?>" class="blog__nav-link">POPULAR</a></li>
			<li><a href="<?php echo esc_url( $category_url ); ?>" class="blog__nav-link">CATEGORY</a></li>
			<?php
			if ( $contact_page ) {
				echo '<li><a href="' . esc_url( get_permalink( $contact_page->ID ) ) . '" class="blog__nav-link">CONTACT</a></li>';
			}
			?>
		</ul>
		<div class="blog__nav-right">
			<div class="blog__nav-search">
				<div class="blog__nav-search-wrapper">
					<button type="button" class="blog__nav-search-button" id="searchModalOpenIcon" aria-label="検索">
						<?php
						$search_icon = get_template_directory_uri() . '/assets/img/search-icon.svg';
						?>
						<img src="<?php echo esc_url( $search_icon ); ?>" alt="Search" class="blog__nav-search-icon blog__nav-search-icon-white">
						<img src="<?php echo esc_url( $search_icon ); ?>" alt="Search" class="blog__nav-search-icon blog__nav-search-icon-black">
					</button>
				</div>
			</div>
			<button class="blog__nav-hamburger" aria-label="メニューを開く">
				<span class="blog__nav-hamburger-line"></span>
				<span class="blog__nav-hamburger-line"></span>
				<span class="blog__nav-hamburger-line"></span>
			</button>
		</div>
	</div>
	
	<!-- ハンバーガーメニューオーバーレイ -->
	<div class="blog__nav-overlay" id="navOverlay">
		<div class="blog__nav-overlay-content">
			<ul class="blog__nav-overlay-menu">
				<li>
					<?php if ( $introduction_page ) : ?>
						<a href="<?php echo esc_url( get_permalink( $introduction_page->ID ) ); ?>" class="blog__nav-overlay-link">INTRODUCTION</a>
					<?php else : ?>
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>#about" class="blog__nav-overlay-link">INTRODUCTION</a>
					<?php endif; ?>
				</li>
				<li><a href="<?php echo esc_url( $new_posts_url ); ?>" class="blog__nav-overlay-link">NEW</a></li>
				<li><a href="<?php echo esc_url( $popular_posts_url ); ?>" class="blog__nav-overlay-link">POPULAR</a></li>
				<li><a href="<?php echo esc_url( $category_url ); ?>" class="blog__nav-overlay-link">CATEGORY</a></li>
				<?php
				if ( $contact_page ) {
					echo '<li><a href="' . esc_url( get_permalink( $contact_page->ID ) ) . '" class="blog__nav-overlay-link">CONTACT</a></li>';
				}
				?>
			</ul>
		</div>
	</div>
	
	<!-- 検索モーダル -->
	<div class="blog__search-modal" id="searchModal">
		<div class="blog__search-modal-overlay"></div>
		<div class="blog__search-modal-content">
			<button type="button" class="blog__search-modal-close" id="searchModalClose" aria-label="閉じる">×</button>
			<?php
			// SEARCHセクションと同じ内容を表示
			$tags = get_tags( array(
				'orderby' => 'count',
				'order'   => 'DESC',
				'number'  => 15,
			) );
			?>
			<div class="blog__search-modal-container">
				<h2 class="blog__search-modal-title">SEARCH</h2>
				<div class="blog__search-modal-search-content">
					<div class="blog__search-box-wrapper">
						<form role="search" method="get" class="blog__search-box" action="<?php echo esc_url( home_url( '/' ) ); ?>">
							<input type="search" class="blog__search-input" placeholder="" value="<?php echo get_search_query(); ?>" name="s">
							<button type="submit">
								<?php
								$search_icon = get_template_directory_uri() . '/assets/img/search-icon.svg';
								?>
								<img src="<?php echo esc_url( $search_icon ); ?>" alt="Search" class="blog__search-box-icon">
							</button>
						</form>
					</div>
					<?php if ( ! empty( $tags ) ) : ?>
						<div class="blog__search-tags">
							<?php
							$tag_chunks = array_chunk( $tags, 7 );
							foreach ( $tag_chunks as $tag_chunk ) :
								?>
								<div class="blog__search-tags-row">
									<?php foreach ( $tag_chunk as $tag ) : ?>
										<a href="<?php echo esc_url( get_tag_link( $tag->term_id ) ); ?>" class="blog__search-tag"><?php echo esc_html( $tag->name ); ?></a>
									<?php endforeach; ?>
								</div>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</div>
</nav>

