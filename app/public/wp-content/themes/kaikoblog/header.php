<?php
/**
 * ヘッダーテンプレート
 *
 * @package kaikoblog
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div class="blog <?php echo ( is_singular() || is_archive() || is_search() || is_page( 'contact' ) || is_page_template( 'page-contact.php' ) ) ? 'blog--article' : ''; ?>">
	<?php if ( is_front_page() ) : ?>
		<!-- ヒーローセクション（トップページのみ） -->
		<section class="blog__hero" id="top">
			<!-- 背景画像 -->
			<div class="blog__hero-background">
				<?php
				// カスタマイザーで設定した画像を取得（未設定の場合はデフォルト画像）
				$hero_image = get_theme_mod( 'hero_background_image', get_template_directory_uri() . '/assets/img/hero-background.png' );
				?>
				<img src="<?php echo esc_url( $hero_image ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) . ' - ' . get_bloginfo( 'description' ) ); ?>" class="blog__hero-image">
			</div>
			
			<?php get_template_part( 'template-parts/navigation' ); ?>
			
			<!-- ヘッダーコンテンツ -->
			<div class="blog__hero-content">
				<div class="blog__hero-container">
					<div class="blog__hero-text">
						<h1 class="blog__title">蚕己Blog</h1>
						<p class="blog__subtitle">～30歳過ぎてニュージーランドに行ったら永住することになった話～</p>
					</div>
				</div>
			</div>
			
			<!-- スクロールダウンインジケーター -->
			<div class="blog__scroll-indicator">
				<p class="blog__scroll-text">SCROLL DOWN</p>
				<div class="blog__scroll-union">
					<div class="blog__scroll-line"></div>
					<div class="blog__scroll-circle"></div>
				</div>
			</div>
		</section>
	<?php else : ?>
		<!-- 記事ページ用ヘッダー -->
		<header class="blog__sub-hero">
			<?php get_template_part( 'template-parts/navigation' ); ?>
			
			<?php
			$hero_image = '';
			$hero_title = '';
			$hero_subtitle = '';
			
			if ( is_page( 'introduction' ) || is_page_template( 'page-introduction.php' ) ) {
				// INTRODUCTION 固定ページ用ヘッダー
				// トップページの自己紹介ボタン画像と同じ画像を使用
				$hero_image    = get_theme_mod( 'about_button_image', get_template_directory_uri() . '/assets/img/about-image.png' );
				$hero_title    = 'INTRODUCTION';
				$hero_subtitle = '自己紹介';
			} elseif ( is_page_template( 'page-category.php' ) ) {
				// カテゴリー固定ページ用ヘッダー
				// 背景画像を取得（カスタムフィールドから）
				$background_image_id = get_post_meta( get_the_ID(), '_page_title_background_image', true );
				if ( $background_image_id ) {
					$hero_image = wp_get_attachment_image_url( $background_image_id, 'full' );
				} else {
					$hero_image = get_template_directory_uri() . '/assets/img/article-life-main_pc.png';
				}
				$hero_title = 'CATEGORY';
				$hero_subtitle = '';
			} elseif ( is_category() ) {
				$category = get_queried_object();
				// カテゴリーに紐付けた画像を取得
				if ( function_exists( 'z_taxonomy_image_url' ) ) {
					$category_image_url = z_taxonomy_image_url( $category->term_id, 'full', false );
					if ( ! empty( $category_image_url ) ) {
						$hero_image = $category_image_url;
					} else {
						// 画像が設定されていない場合のフォールバック
						$hero_image = get_template_directory_uri() . '/assets/img/article-life-main_pc.png';
					}
				} else {
					// プラグインが有効でない場合のフォールバック
					$hero_image = get_template_directory_uri() . '/assets/img/article-life-main_pc.png';
				}
				$hero_title = $category->name;
				$hero_subtitle = '';
			} elseif ( is_page( 'contact' ) || is_page_template( 'page-contact.php' ) ) {
				// 背景画像を取得（カスタムフィールドから）
				$background_image_id = get_post_meta( get_the_ID(), '_page_title_background_image', true );
				if ( $background_image_id ) {
					$hero_image = wp_get_attachment_image_url( $background_image_id, 'full' );
				} else {
					$hero_image = get_template_directory_uri() . '/assets/img/contact-background.png';
				}
				$hero_title = 'CONTACT';
				$hero_subtitle = '問い合わせ';
			} elseif ( is_page( 'new-posts' ) || is_page_template( 'page-new-posts.php' ) ) {
				// 背景画像を取得（カスタムフィールドから）
				$background_image_id = get_post_meta( get_the_ID(), '_page_title_background_image', true );
				if ( $background_image_id ) {
					$hero_image = wp_get_attachment_image_url( $background_image_id, 'full' );
				} else {
					$hero_image = get_template_directory_uri() . '/assets/img/article-life-main_pc.png';
				}
				$hero_title = 'NEW';
				$hero_subtitle = '';
			} elseif ( is_page( 'popular-posts' ) || is_page_template( 'page-popular-posts.php' ) ) {
				// 背景画像を取得（カスタムフィールドから）
				$background_image_id = get_post_meta( get_the_ID(), '_page_title_background_image', true );
				if ( $background_image_id ) {
					$hero_image = wp_get_attachment_image_url( $background_image_id, 'full' );
				} else {
					$hero_image = get_template_directory_uri() . '/assets/img/article-life-main_pc.png';
				}
				$hero_title = 'POPULAR';
				$hero_subtitle = '';
			} elseif ( is_singular() ) {
				// 記事のメインカテゴリー名をタイトルに使用
				$main_category_name = kaikoblog_get_main_category();
				$hero_title         = $main_category_name ? $main_category_name : 'ARTICLE';
				$hero_subtitle      = '';

				// 記事のメインカテゴリーに紐付いた画像を取得
				$hero_image = '';
				$categories = get_the_category();
				if ( ! empty( $categories ) && ! is_wp_error( $categories ) && function_exists( 'z_taxonomy_image_url' ) ) {
					$category_id       = $categories[0]->term_id;
					$category_image_url = z_taxonomy_image_url( $category_id, 'full', false );
					if ( ! empty( $category_image_url ) ) {
						$hero_image = $category_image_url;
					}
				}

				// 画像が取得できなかった場合のフォールバック
				if ( empty( $hero_image ) ) {
					$hero_image = get_template_directory_uri() . '/assets/img/article-life-main_pc.png';
				}
			}
			?>
			
			<?php if ( $hero_image ) : ?>
				<div class="blog__hero-background blog__hero-background--article">
					<?php
					$hero_alt = '';
					if ( is_singular() ) {
						$hero_alt = get_the_title() . ' - ' . get_bloginfo( 'name' );
					} elseif ( is_category() ) {
						$category = get_queried_object();
						$hero_alt = $category->name . ' - ' . get_bloginfo( 'name' );
					} elseif ( is_page() ) {
						$hero_alt = get_the_title() . ' - ' . get_bloginfo( 'name' );
					} else {
						$hero_alt = get_bloginfo( 'name' );
					}
					?>
					<img src="<?php echo esc_url( $hero_image ); ?>" alt="<?php echo esc_attr( $hero_alt ); ?>" class="blog__hero-image blog__hero-image--article">
					<?php if ( $hero_title ) : ?>
						<div class="article-page__hero-overlay-text">
							<div class="article-page__hero-overlay-text-inner">
								<div class="article-page__hero-overlay-line1"><?php echo esc_html( $hero_title ); ?></div>
								<?php if ( $hero_subtitle ) : ?>
									<div class="article-page__hero-overlay-line2"><?php echo esc_html( $hero_subtitle ); ?></div>
								<?php endif; ?>
							</div>
						</div>
					<?php endif; ?>
				</div>
			<?php endif; ?>
		</header>
	<?php endif; ?>

