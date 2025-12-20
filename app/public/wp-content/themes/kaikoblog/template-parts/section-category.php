<?php
/**
 * CATEGORYセクション
 *
 * @package kaikoblog
 */

$categories = get_categories( array(
	'orderby' => 'name',
	'order'   => 'ASC',
	'hide_empty' => false,
) );

$category_names = array( 'LIFE', 'EXPLORE', 'VISA', 'COFFEE', 'PLANTS and ANIMALS', 'ESSAY' );
?>

<!-- CATEGORYセクション -->
<section class="blog__category-section" id="category">
	<h2 class="blog__category-title">CATEGORY</h2>
</section>

<!-- 記事カードセクション -->
<section class="blog__articles-section">
	<div class="blog__articles-container">
		<?php foreach ( $category_names as $cat_name ) : ?>
			<?php
			$category = get_category_by_slug( strtolower( $cat_name ) );
			if ( ! $category ) {
				continue;
			}
			
			$category_posts = new WP_Query( array(
				'category_name'  => $category->slug,
				'posts_per_page' => 4,
				'orderby'        => 'date',
				'order'          => 'DESC',
			) );
			
			if ( ! $category_posts->have_posts() ) {
				continue;
			}
			?>
			
			<div class="blog__category-card">
				<div class="blog__category-card-header">
					<h3 class="blog__category-card-title"><?php echo esc_html( $cat_name ); ?></h3>
				</div>
				<div class="blog__category-card-articles">
					<?php while ( $category_posts->have_posts() ) : $category_posts->the_post(); ?>
						<article class="blog__article-card">
							<div class="blog__article-image-wrapper">
								<a href="<?php the_permalink(); ?>">
									<?php
									$image_index = ( $category_posts->current_post % 4 ) + 1;
									$default_image_name = basename( kaikoblog_get_category_default_image( $cat_name, $image_index ) );
									$thumbnail_url = kaikoblog_get_post_thumbnail_url( get_the_ID(), 'kaikoblog-card', $default_image_name );
									?>
									<img src="<?php echo esc_url( $thumbnail_url ); ?>" alt="<?php the_title_attribute(); ?>" class="blog__article-image">
								</a>
							</div>
							<span class="blog__article-date"><?php echo kaikoblog_get_date_format(); ?></span>
							<div class="blog__article-title-row">
								<?php
								$tag_badge = kaikoblog_get_tag_badge();
								if ( $tag_badge ) :
									?>
									<span class="blog__article-tag-badge"><?php echo esc_html( $tag_badge ); ?></span>
								<?php endif; ?>
								<h4 class="blog__article-title">
									<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
								</h4>
							</div>
						</article>
					<?php endwhile; ?>
				</div>
				<div class="blog__category-card-footer">
					<a href="<?php echo esc_url( get_category_link( $category->term_id ) ); ?>" class="blog__more-link">
						<div class="blog__more-line"></div>
						<span class="blog__more-text">もっとみる</span>
						<div class="blog__more-line"></div>
					</a>
				</div>
			</div>
			
			<?php wp_reset_postdata(); ?>
		<?php endforeach; ?>
	</div>
</section>

