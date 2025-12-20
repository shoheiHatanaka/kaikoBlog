<?php
/**
 * SEARCHセクション
 *
 * @package kaikoblog
 */

$tags = get_tags( array(
	'orderby' => 'count',
	'order'   => 'DESC',
	'number'  => 15,
) );
?>

<!-- SEARCHセクション -->
<section class="blog__search-section" id="search">
	<div class="blog__search-container">
		<h2 class="blog__search-title">SEARCH</h2>
		<div class="blog__search-content">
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
</section>

