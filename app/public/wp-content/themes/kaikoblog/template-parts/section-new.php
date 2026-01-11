<?php
/**
 * NEWセクション
 *
 * @package kaikoblog
 */

$new_posts = new WP_Query( array(
	'posts_per_page' => 3,
	'orderby'        => 'date',
	'order'          => 'DESC',
	'post_status'    => 'publish',
) );
?>

<?php if ( $new_posts->have_posts() ) : ?>
	<!-- NEWセクション -->
	<section class="blog__new-section" id="new">
		<h2 class="blog__new-title">NEW</h2>
		<div class="blog__new-container">
			<div class="blog__new-articles">
				<?php while ( $new_posts->have_posts() ) : $new_posts->the_post(); ?>
					<article class="blog__new-article">
						<div class="blog__new-article-image">
							<a href="<?php the_permalink(); ?>">
								<?php
								$thumbnail_url = kaikoblog_get_post_thumbnail_url( get_the_ID(), 'large', 'article-new-1.png' );
								?>
								<img src="<?php echo esc_url( $thumbnail_url ); ?>" alt="<?php the_title_attribute(); ?>" class="blog__new-article-image-img">
							</a>
						</div>
						<div class="blog__new-article-content">
							<div class="blog__new-article-meta">
								<span class="blog__new-article-date"><?php echo kaikoblog_get_date_format(); ?></span>
								<span class="blog__new-article-separator">|</span>
								<span class="blog__new-article-category"><?php echo esc_html( kaikoblog_get_main_category() ); ?></span>
							</div>
							<div class="blog__new-article-title-row">
								<?php
								$tag_badge = kaikoblog_get_tag_badge();
								if ( $tag_badge ) :
									?>
									<span class="blog__article-tag-badge"><?php echo esc_html( $tag_badge ); ?></span>
								<?php endif; ?>
								<h3 class="blog__new-article-title">
									<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
								</h3>
							</div>
						</div>
					</article>
				<?php endwhile; ?>
			</div>
			<div class="blog__new-footer">
				<?php
				$new_posts_page = get_page_by_path( 'new-posts' );
				$new_posts_url = $new_posts_page ? get_permalink( $new_posts_page->ID ) : home_url( '/new-posts/' );
				?>
				<a href="<?php echo esc_url( $new_posts_url ); ?>" class="blog__more-link">
					<div class="blog__more-line"></div>
					<span class="blog__more-text">もっとみる</span>
					<div class="blog__more-line"></div>
				</a>
			</div>
		</div>
	</section>
<?php endif; ?>
<?php wp_reset_postdata(); ?>

