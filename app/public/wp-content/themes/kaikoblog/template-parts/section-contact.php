<?php
/**
 * CONTACTセクション
 *
 * @package kaikoblog
 */

// 固定ページを複数の方法で取得
$contact_page = get_page_by_path( 'contact' );

// スラッグで見つからない場合、タイトルで検索
if ( ! $contact_page ) {
	$contact_page = get_page_by_title( 'CONTACT' );
}

// それでも見つからない場合、page-contact.phpテンプレートを使用しているページを検索
if ( ! $contact_page ) {
	$pages = get_pages( array(
		'meta_key'   => '_wp_page_template',
		'meta_value' => 'page-contact.php',
	) );
	if ( ! empty( $pages ) ) {
		$contact_page = $pages[0];
	}
}

// 固定ページのURLを取得
$contact_url = '';
if ( $contact_page ) {
	$contact_url = get_permalink( $contact_page->ID );
} else {
	// デバッグ用: 固定ページが見つからない場合でも、page-contact.phpテンプレートのURLを生成
	// 実際の環境では、固定ページを作成してください
	$contact_url = home_url( '/contact/' );
}
?>

<!-- CONTACTセクション -->
<section class="blog__contact-section" id="contact">
	<div class="blog__contact-background">
		<?php
		// 背景画像を取得（カスタムフィールドから）
		$contact_bg = get_template_directory_uri() . '/assets/img/contact-background.png';
		if ( $contact_page ) {
			$background_image_id = get_post_meta( $contact_page->ID, '_page_title_background_image', true );
			if ( $background_image_id ) {
				$contact_bg = wp_get_attachment_image_url( $background_image_id, 'full' );
			}
		}
		?>
		<img src="<?php echo esc_url( $contact_bg ); ?>" alt="<?php echo esc_attr( 'CONTACT - ' . get_bloginfo( 'name' ) ); ?>" class="blog__contact-background-image">
	</div>
	<div class="blog__contact-container">
		<?php if ( $contact_url ) : ?>
			<a href="<?php echo esc_url( $contact_url ); ?>" class="blog__contact-card">
				<h2 class="blog__contact-title">CONTACT</h2>
				<div class="blog__contact-line"></div>
				<p class="blog__contact-text">お問い合わせ</p>
			</a>
		<?php else : ?>
			<div class="blog__contact-card">
				<h2 class="blog__contact-title">CONTACT</h2>
				<div class="blog__contact-line"></div>
				<p class="blog__contact-text">お問い合わせ</p>
			</div>
		<?php endif; ?>
	</div>
</section>

