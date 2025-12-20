<?php
/**
 * 個別投稿テンプレート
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
			<?php
			$main_category = kaikoblog_get_main_category();
			if ( $main_category ) :
				$category = get_category_by_slug( sanitize_title( $main_category ) );
				if ( $category ) :
					?>
					<a href="<?php echo esc_url( get_category_link( $category->term_id ) ); ?>" class="article-page__breadcrumb-link"><?php echo esc_html( $main_category ); ?></a>
					<span class="article-page__breadcrumb-separator">&gt;</span>
				<?php endif; ?>
			<?php endif; ?>
			<span class="article-page__breadcrumb-current"><?php the_title(); ?></span>
		</div>
	</div>

	<?php while ( have_posts() ) : the_post(); ?>
		<section class="article-page__content-section">
			<div class="article-page__content-container">
				<!-- 記事タイトル部分 -->
				<div class="article-page__title-header">
					<?php
					$tag_badge = kaikoblog_get_tag_badge();
					if ( $tag_badge ) :
						?>
						<span class="blog__article-tag-badge"><?php echo esc_html( $tag_badge ); ?></span>
					<?php endif; ?>
					<div class="article-page__title-row">
						<h1 class="article-page__title"><?php the_title(); ?></h1>
						<span class="article-page__date"><?php echo kaikoblog_get_date_format(); ?></span>
					</div>
				</div>
				
				<?php if ( has_post_thumbnail() ) : ?>
					<!-- 記事タイトル画像 -->
					<div class="article-page__title-image-wrapper">
						<?php the_post_thumbnail( 'full', array( 'class' => 'article-page__title-image' ) ); ?>
					</div>
				<?php endif; ?>
				
				<!-- リード文 -->
				<?php if ( has_excerpt() ) : ?>
					<div class="article-page__lead-section">
						<p class="article-page__lead"><?php the_excerpt(); ?></p>
					</div>
				<?php endif; ?>

				<!-- 目次セクション（カスタムフィールドから取得） -->
				<?php
				$table_of_contents = get_post_meta( get_the_ID(), 'table_of_contents', true );
				if ( ! empty( $table_of_contents ) ) :
					?>
					<div class="article-page__table-of-contents">
						<h2 class="article-page__toc-title">目次</h2>
						<div class="article-page__toc-list">
							<?php
							$toc_items = explode( "\n", $table_of_contents );
							$index = 1;
							foreach ( $toc_items as $item ) :
								$item = trim( $item );
								if ( empty( $item ) ) {
									continue;
								}
								?>
								<div class="article-page__toc-item">
									<span class="article-page__toc-number"><?php echo str_pad( $index, 2, '0', STR_PAD_LEFT ); ?></span>
									<span class="article-page__toc-separator">|</span>
									<span class="article-page__toc-text"><?php echo esc_html( $item ); ?></span>
								</div>
								<?php
								$index++;
							endforeach;
							?>
						</div>
					</div>
				<?php endif; ?>

				<!-- 記事本文 -->
				<div class="article-page__section">
					<div class="article-page__section-content">
						<?php the_content(); ?>
					</div>
				</div>

				<!-- タグセクション -->
				<?php
				$tags = get_the_tags();
				if ( $tags && ! is_wp_error( $tags ) ) :
					?>
					<div class="article-page__tags-section">
						<div class="article-page__tags-container">
							<?php foreach ( $tags as $tag ) : ?>
								<a href="<?php echo esc_url( get_tag_link( $tag->term_id ) ); ?>" class="article-page__tag-chip">
									<?php echo esc_html( $tag->name ); ?>
								</a>
							<?php endforeach; ?>
						</div>
					</div>
				<?php endif; ?>
			</div>
		</section>

		<?php get_template_part( 'template-parts/section', 'category-list' ); ?>
		<?php get_template_part( 'template-parts/section', 'search' ); ?>
		<?php get_template_part( 'template-parts/section', 'contact' ); ?>
	<?php endwhile; ?>
</main>

<?php
get_footer();

