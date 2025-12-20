<?php
/**
 * お問い合わせページテンプレート
 *
 * @package kaikoblog
 */

// デバッグ用: このテンプレートが読み込まれていることを確認
// 本番環境では削除してください
if ( defined( 'WP_DEBUG' ) && WP_DEBUG ) {
	error_log( 'page-contact.php is being loaded' );
}

get_header();
?>

<!-- メインコンテンツ -->
<main class="article-page">
	<!-- パンくずリスト -->
	<div class="article-page__breadcrumb">
		<div class="article-page__breadcrumb-inner">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="article-page__breadcrumb-link">HOME</a>
			<span class="article-page__breadcrumb-separator">&gt;</span>
			<span class="article-page__breadcrumb-current">CONTACT</span>
		</div>
	</div>

	<section class="article-page__content-section">
		<div class="article-page__content-container contact-page__content-container">
			<!-- CONTACTフォーム -->
			<!-- page-contact.php template is loaded -->
			<section class="contact-page__form-section">
				<?php
				// Contact Form 7 プラグインが有効な場合はそれを使用
				if ( function_exists( 'wpcf7_contact_form' ) ) {
					echo do_shortcode( '[contact-form-7 id="f1a5431" title="Contact form 1"]' );
				} else {
					// カスタムフォーム（HTML_CSSのcontact.htmlに合わせた構造）
					$confirm_page = get_page_by_path( 'contact-confirm' );
					$form_action = $confirm_page ? get_permalink( $confirm_page->ID ) : get_permalink();
					?>
					<form class="contact-page__form" action="<?php echo esc_url( $form_action ); ?>" method="post">
						<?php wp_nonce_field( 'contact_form', 'contact_nonce' ); ?>
						
						<div class="contact-page__form-group">
							<div class="contact-page__label-wrapper">
								<label for="contact-name" class="contact-page__label">お名前</label>
								<span class="contact-page__required">必須</span>
							</div>
							<div class="contact-page__input-wrapper">
								<input type="text" id="contact-name" name="name" class="contact-page__input" placeholder="山田 花子" required>
							</div>
						</div>

						<div class="contact-page__form-group">
							<div class="contact-page__label-wrapper">
								<label for="contact-email" class="contact-page__label">メールアドレス</label>
								<span class="contact-page__required">必須</span>
							</div>
							<div class="contact-page__input-wrapper">
								<input type="email" id="contact-email" name="email" class="contact-page__input" placeholder="abcdefg.1234@gmail.com" required>
							</div>
						</div>

						<div class="contact-page__form-group">
							<div class="contact-page__label-wrapper">
								<label for="contact-email-confirm" class="contact-page__label">メールアドレス（確認用）</label>
								<span class="contact-page__required">必須</span>
							</div>
							<div class="contact-page__input-wrapper">
								<input type="email" id="contact-email-confirm" name="email-confirm" class="contact-page__input" placeholder="abcdefg.1234@gmail.com" required>
							</div>
						</div>

						<div class="contact-page__form-group">
							<div class="contact-page__label-wrapper">
								<label for="contact-message" class="contact-page__label">お問い合わせ内容</label>
								<span class="contact-page__required">必須</span>
							</div>
							<div class="contact-page__input-wrapper contact-page__input-wrapper--textarea">
								<textarea id="contact-message" name="message" class="contact-page__textarea" placeholder="お問い合わせ内容を入力してください。" required></textarea>
							</div>
						</div>

						<div class="contact-page__button-wrapper">
							<button type="submit" class="contact-page__submit-button">
								入力内容を確認
							</button>
						</div>
					</form>
				<?php } ?>
			</section>
		</div>
	</section>
</main>

<?php
get_footer();

