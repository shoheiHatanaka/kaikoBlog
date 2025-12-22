<?php
/**
 * 蚕己Blog テーマの関数定義
 *
 * @package kaikoblog
 * 
 * このファイルには以下の機能が含まれます：
 * - テーマのセットアップと初期化
 * - スタイルシートとスクリプトの読み込み
 * - ヘルパー関数（日付、カテゴリー、タグ、画像取得など）
 * - 投稿閲覧数のカウント機能
 * - AJAXハンドラー（カテゴリー別記事取得、アーカイブ記事取得）
 * - 自動ページ生成機能
 * - SEO対策（メタタグ、構造化データ、パフォーマンス最適化）
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// ============================================
// テーマのセットアップ
// ============================================

/**
 * テーマのセットアップ
 */
function kaikoblog_setup() {
	// テーマの翻訳サポート
	load_theme_textdomain( 'kaikoblog', get_template_directory() . '/languages' );

	// 自動フィードリンクのサポート
	add_theme_support( 'automatic-feed-links' );

	// タイトルタグのサポート
	add_theme_support( 'title-tag' );

	// アイキャッチ画像のサポート
	add_theme_support( 'post-thumbnails' );

	// カスタムロゴのサポート
	add_theme_support( 'custom-logo', array(
		'height'      => 36,
		'width'       => 70,
		'flex-height' => true,
		'flex-width'  => true,
	) );

	// HTML5マークアップのサポート
	add_theme_support( 'html5', array(
		'search-form',
		'comment-form',
		'comment-list',
		'gallery',
		'caption',
		'style',
		'script',
	) );

	// ナビゲーションメニューの登録
	register_nav_menus( array(
		'primary' => esc_html__( 'Primary Menu', 'kaikoblog' ),
	) );

	// 画像サイズの設定
	set_post_thumbnail_size( 1200, 800, true );
	add_image_size( 'kaikoblog-featured', 365, 243, true );
	add_image_size( 'kaikoblog-card', 249, 166, true );
}
add_action( 'after_setup_theme', 'kaikoblog_setup' );

/**
 * コンテンツ幅の設定
 */
function kaikoblog_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'kaikoblog_content_width', 1175 );
}
add_action( 'after_setup_theme', 'kaikoblog_content_width', 0 );

/**
 * スタイルシートとスクリプトの読み込み
 */
function kaikoblog_scripts() {
	// Google Fonts
	wp_enqueue_style( 'kaikoblog-fonts', 'https://fonts.googleapis.com/css2?family=Shippori+Mincho+B1:wght@400;500;700&display=swap', array(), null );

	// メインスタイルシート
	wp_enqueue_style( 'kaikoblog-style', get_template_directory_uri() . '/assets/css/style.css', array( 'kaikoblog-fonts' ), '1.0.0' );
	wp_enqueue_style( 'kaikoblog-theme-style', get_stylesheet_uri(), array( 'kaikoblog-style' ), '1.0.0' );

	// メインJavaScript
	wp_enqueue_script( 'kaikoblog-script', get_template_directory_uri() . '/assets/js/script.js', array(), '1.0.0', true );

	// カテゴリーページ用JavaScript
	if ( is_category() || is_archive() || is_search() ) {
		wp_enqueue_script( 'kaikoblog-category', get_template_directory_uri() . '/assets/js/category.js', array( 'kaikoblog-script', 'jquery' ), '1.0.0', true );
		wp_localize_script( 'kaikoblog-category', 'kaikoblogTheme', array(
			'themeUrl' => get_template_directory_uri() . '/assets/img/',
			'ajaxUrl'  => admin_url( 'admin-ajax.php' ),
			'nonce'    => wp_create_nonce( 'kaikoblog_category_nonce' ),
		) );
	}
}
add_action( 'wp_enqueue_scripts', 'kaikoblog_scripts' );

// ============================================
// ウィジェットとサイドバー
// ============================================
function kaikoblog_widgets_init() {
	register_sidebar( array(
		'name'          => esc_html__( 'Sidebar', 'kaikoblog' ),
		'id'            => 'sidebar-1',
		'description'   => esc_html__( 'Add widgets here.', 'kaikoblog' ),
		'before_widget' => '<section id="%1$s" class="widget %2$s">',
		'after_widget'  => '</section>',
		'before_title'  => '<h2 class="widget-title">',
		'after_title'   => '</h2>',
	) );
}
add_action( 'widgets_init', 'kaikoblog_widgets_init' );

// ============================================
// コンテンツのカスタマイズ
// ============================================
function kaikoblog_excerpt_length( $length ) {
	return 30;
}
add_filter( 'excerpt_length', 'kaikoblog_excerpt_length', 999 );

/**
 * 抜粋の末尾テキストを変更
 */
function kaikoblog_excerpt_more( $more ) {
	return '...';
}
add_filter( 'excerpt_more', 'kaikoblog_excerpt_more' );

// ============================================
// ヘルパー関数
// ============================================
function kaikoblog_get_date_format( $post_id = null ) {
	if ( ! $post_id ) {
		$post_id = get_the_ID();
	}
	return get_the_date( 'Y.m.d', $post_id );
}

/**
 * カテゴリー名の取得（親カテゴリー）
 */
function kaikoblog_get_main_category( $post_id = null ) {
	if ( ! $post_id ) {
		$post_id = get_the_ID();
	}
	$categories = get_the_category( $post_id );
	if ( ! empty( $categories ) ) {
		return $categories[0]->name;
	}
	return '';
}

/**
 * タグバッジの取得
 */
function kaikoblog_get_tag_badge( $post_id = null ) {
	if ( ! $post_id ) {
		$post_id = get_the_ID();
	}
	$tags = get_the_tags( $post_id );
	if ( ! empty( $tags ) ) {
		return $tags[0]->name;
	}
	return '';
}

/**
 * 投稿のサムネイル画像URLを取得
 *
 * @param int    $post_id 投稿ID（省略時は現在の投稿）
 * @param string $size 画像サイズ（'medium', 'large', 'kaikoblog-featured', 'kaikoblog-card'など）
 * @param string $default_image デフォルト画像のファイル名（省略時は'article-life-1.png'）
 * @return string 画像URL
 */
function kaikoblog_get_post_thumbnail_url( $post_id = null, $size = 'medium', $default_image = 'article-life-1.png' ) {
	if ( ! $post_id ) {
		$post_id = get_the_ID();
	}
	
	if ( has_post_thumbnail( $post_id ) ) {
		$thumbnail_id = get_post_thumbnail_id( $post_id );
		$thumbnail_url = wp_get_attachment_image_url( $thumbnail_id, $size );
		if ( $thumbnail_url ) {
			return $thumbnail_url;
		}
	}
	
	// デフォルト画像を返す
	return get_template_directory_uri() . '/assets/img/' . $default_image;
}

/**
 * カテゴリー用のデフォルト画像を取得
 *
 * @param string $category_slug カテゴリースラッグ
 * @param int    $index 画像のインデックス（1-4）
 * @return string 画像URL
 */
function kaikoblog_get_category_default_image( $category_slug, $index = 1 ) {
	$image_slug = strtolower( $category_slug );
	if ( $image_slug === 'plants and animals' ) {
		$image_slug = 'plants';
	}
	return get_template_directory_uri() . '/assets/img/article-' . $image_slug . '-' . $index . '.png';
}

// ============================================
// 投稿閲覧数のカウント機能
// ============================================
function kaikoblog_set_post_views( $post_id ) {
	// 管理画面やログインユーザーはカウントしない（オプション）
	if ( is_admin() || current_user_can( 'edit_posts' ) ) {
		return;
	}
	
	// 投稿IDが無い場合は現在の投稿IDを使用
	if ( ! $post_id ) {
		$post_id = get_the_ID();
	}
	
	if ( ! $post_id ) {
		return;
	}
	
	// 既存の閲覧数を取得
	$count = get_post_meta( $post_id, 'post_views_count', true );
	
	// 未設定の場合は0から開始
	if ( $count === '' ) {
		$count = 0;
	}
	
	// 閲覧数を1増やす
	$count++;
	
	// カスタムフィールドを更新
	update_post_meta( $post_id, 'post_views_count', $count );
}
add_action( 'wp_head', 'kaikoblog_track_post_views' );
function kaikoblog_track_post_views() {
	if ( is_single() ) {
		kaikoblog_set_post_views( get_the_ID() );
	}
}

/**
 * 新規投稿作成時に閲覧数を初期化
 */
function kaikoblog_init_post_views( $post_id ) {
	// リビジョンや自動保存は除外
	if ( wp_is_post_revision( $post_id ) || wp_is_post_autosave( $post_id ) ) {
		return;
	}
	
	// 既に値が設定されている場合はスキップ
	$existing_count = get_post_meta( $post_id, 'post_views_count', true );
	if ( $existing_count !== '' ) {
		return;
	}
	
	// 初期値を0に設定
	update_post_meta( $post_id, 'post_views_count', 0 );
}
add_action( 'save_post', 'kaikoblog_init_post_views' );

/**
 * 既存の投稿に閲覧数の初期値を設定（一度だけ実行）
 */
function kaikoblog_set_initial_views_for_existing_posts() {
	// オプションで実行済みフラグをチェック
	$executed = get_option( 'kaikoblog_initial_views_set' );
	if ( $executed ) {
		return;
	}
	
	// すべての公開済み投稿を取得
	$posts = get_posts( array(
		'post_type'      => 'post',
		'post_status'    => 'publish',
		'posts_per_page' => -1,
		'meta_query'     => array(
			array(
				'key'     => 'post_views_count',
				'compare' => 'NOT EXISTS',
			),
		),
	) );
	
	// 閲覧数が未設定の投稿に0を設定
	foreach ( $posts as $post ) {
		update_post_meta( $post->ID, 'post_views_count', 0 );
	}
	
	// 実行済みフラグを設定
	update_option( 'kaikoblog_initial_views_set', true );
}
add_action( 'admin_init', 'kaikoblog_set_initial_views_for_existing_posts' );

/**
 * 投稿データを配列形式で取得（AJAX用）
 *
 * @param WP_Query $query WP_Queryオブジェクト
 * @param string   $image_size 画像サイズ
 * @return array 投稿データの配列
 */
function kaikoblog_get_posts_data_array( $query, $image_size = 'medium' ) {
	$posts_data = array();
	if ( $query->have_posts() ) {
		while ( $query->have_posts() ) {
			$query->the_post();
			$posts_data[] = array(
				'id'            => get_the_ID(),
				'title'         => get_the_title(),
				'permalink'     => get_permalink(),
				'date'          => kaikoblog_get_date_format(),
				'thumbnail_url' => kaikoblog_get_post_thumbnail_url( get_the_ID(), $image_size ),
			);
		}
		wp_reset_postdata();
	}
	return $posts_data;
}

/**
 * AJAX: カテゴリー別記事を取得
 */
function kaikoblog_get_category_posts() {
	// Nonceチェック
	if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( $_POST['nonce'], 'kaikoblog_category_nonce' ) ) {
		wp_send_json_error( array( 'message' => 'セキュリティチェックに失敗しました。' ) );
		return;
	}
	
	$category_slug = isset( $_POST['category_slug'] ) ? sanitize_text_field( $_POST['category_slug'] ) : '';
	$page = isset( $_POST['page'] ) ? intval( $_POST['page'] ) : 1;
	
	if ( empty( $category_slug ) ) {
		wp_send_json_error( array( 'message' => 'カテゴリーが指定されていません。' ) );
		return;
	}
	
	$category = get_category_by_slug( $category_slug );
	if ( ! $category ) {
		wp_send_json_error( array( 'message' => 'カテゴリーが見つかりません。' ) );
		return;
	}
	
	$query = new WP_Query( array(
		'category_name'  => $category_slug,
		'posts_per_page' => 9,
		'paged'          => $page,
	) );
	
	$posts_data = kaikoblog_get_posts_data_array( $query );
	
	wp_send_json_success( array(
		'posts'        => $posts_data,
		'total_pages'  => $query->max_num_pages,
		'current_page' => $page,
		'category_name' => $category->name,
	) );
}
add_action( 'wp_ajax_kaikoblog_get_category_posts', 'kaikoblog_get_category_posts' );
add_action( 'wp_ajax_nopriv_kaikoblog_get_category_posts', 'kaikoblog_get_category_posts' );

/**
 * AJAX: アーカイブページの記事を取得（カテゴリー、タグ、すべての記事に対応）
 */
function kaikoblog_get_archive_posts() {
	check_ajax_referer( 'kaikoblog_category_nonce', 'nonce' );
	
	$page = isset( $_POST['page'] ) ? intval( $_POST['page'] ) : 1;
	$archive_type = isset( $_POST['archive_type'] ) ? sanitize_text_field( $_POST['archive_type'] ) : ''; // 'category', 'tag', 'all'
	$archive_slug = isset( $_POST['archive_slug'] ) ? sanitize_text_field( $_POST['archive_slug'] ) : '';
	
	$args = array(
		'posts_per_page' => 9,
		'paged'          => $page,
		'post_status'    => 'publish',
	);
	
	$archive_name = '';
	
	if ( $archive_type === 'category' && ! empty( $archive_slug ) ) {
		$args['category_name'] = $archive_slug;
		$category = get_category_by_slug( $archive_slug );
		if ( $category ) {
			$archive_name = $category->name;
		}
	} elseif ( $archive_type === 'tag' && ! empty( $archive_slug ) ) {
		$args['tag_slug__in'] = array( $archive_slug );
		$tag = get_term_by( 'slug', $archive_slug, 'post_tag' );
		if ( $tag ) {
			$archive_name = $tag->name;
		}
	} elseif ( $archive_type === 'search' && ! empty( $archive_slug ) ) {
		$args['s'] = $archive_slug;
	}
	// 'all' の場合は追加の条件なし
	
	$query = new WP_Query( $args );
	
	// 検索結果の場合は件数も含める
	if ( $archive_type === 'search' && ! empty( $archive_slug ) ) {
		$results_count = $query->found_posts;
		$archive_name = '「' . esc_html( $archive_slug ) . '」の検索結果：' . number_format_i18n( $results_count ) . '件';
	}
	
	$posts_data = kaikoblog_get_posts_data_array( $query );
	
	wp_send_json_success( array(
		'posts'        => $posts_data,
		'total_pages'  => $query->max_num_pages,
		'current_page' => $page,
		'archive_name' => $archive_name,
	) );
}
add_action( 'wp_ajax_kaikoblog_get_archive_posts', 'kaikoblog_get_archive_posts' );
add_action( 'wp_ajax_nopriv_kaikoblog_get_archive_posts', 'kaikoblog_get_archive_posts' );

// ============================================
// 自動ページ生成機能
// ============================================
function kaikoblog_create_all_posts_page() {
	// 既にページが存在するかチェック
	$page = get_page_by_path( 'all-posts' );
	
	if ( ! $page ) {
		// ページを作成
		$page_data = array(
			'post_title'   => 'すべての記事',
			'post_name'    => 'all-posts',
			'post_status'  => 'publish',
			'post_type'    => 'page',
			'post_content' => '',
		);
		
		$page_id = wp_insert_post( $page_data );
		
		if ( ! is_wp_error( $page_id ) ) {
			// ページテンプレートを設定（Template Nameで指定した名前を使用）
			update_post_meta( $page_id, '_wp_page_template', 'page-all-posts.php' );
		}
	} else {
		// 既存のページにテンプレートを設定（念のため）
		$current_template = get_post_meta( $page->ID, '_wp_page_template', true );
		if ( empty( $current_template ) || $current_template === 'default' ) {
			update_post_meta( $page->ID, '_wp_page_template', 'page-all-posts.php' );
		}
	}
}
add_action( 'after_setup_theme', 'kaikoblog_create_all_posts_page' );

/**
 * 新着記事一覧ページと人気記事一覧ページを自動生成
 */
function kaikoblog_create_new_and_popular_pages() {
	// 新着記事一覧ページ
	$new_posts_page = get_page_by_path( 'new-posts' );
	if ( ! $new_posts_page ) {
		$page_data = array(
			'post_title'   => '新着記事',
			'post_name'    => 'new-posts',
			'post_status'  => 'publish',
			'post_type'    => 'page',
			'post_content' => '',
		);
		$page_id = wp_insert_post( $page_data );
		
		if ( ! is_wp_error( $page_id ) ) {
			update_post_meta( $page_id, '_wp_page_template', 'page-new-posts.php' );
		}
	} else {
		$current_template = get_post_meta( $new_posts_page->ID, '_wp_page_template', true );
		if ( empty( $current_template ) || $current_template === 'default' ) {
			update_post_meta( $new_posts_page->ID, '_wp_page_template', 'page-new-posts.php' );
		}
	}
	
	// 人気記事一覧ページ
	$popular_posts_page = get_page_by_path( 'popular-posts' );
	if ( ! $popular_posts_page ) {
		$page_data = array(
			'post_title'   => '人気記事',
			'post_name'    => 'popular-posts',
			'post_status'  => 'publish',
			'post_type'    => 'page',
			'post_content' => '',
		);
		$page_id = wp_insert_post( $page_data );
		
		if ( ! is_wp_error( $page_id ) ) {
			update_post_meta( $page_id, '_wp_page_template', 'page-popular-posts.php' );
		}
	} else {
		$current_template = get_post_meta( $popular_posts_page->ID, '_wp_page_template', true );
		if ( empty( $current_template ) || $current_template === 'default' ) {
			update_post_meta( $popular_posts_page->ID, '_wp_page_template', 'page-popular-posts.php' );
		}
	}
}
add_action( 'after_setup_theme', 'kaikoblog_create_new_and_popular_pages' );

// ============================================
// クエリのカスタマイズ
// ============================================
function kaikoblog_archive_posts_per_page( $query ) {
	if ( ! is_admin() && $query->is_main_query() ) {
		if ( is_archive() || is_category() || is_tag() || is_search() ) {
			$query->set( 'posts_per_page', 9 );
		}
	}
}
add_action( 'pre_get_posts', 'kaikoblog_archive_posts_per_page' );

// ============================================
// SEO対策
// ============================================
function kaikoblog_meta_description() {
	$description = '';
	
	if ( is_singular() ) {
		// 個別投稿・固定ページ
		$description = get_the_excerpt();
		if ( empty( $description ) ) {
			$description = wp_trim_words( get_the_content(), 30, '...' );
		}
	} elseif ( is_category() ) {
		// カテゴリーページ
		$category = get_queried_object();
		$description = $category->description;
		if ( empty( $description ) ) {
			$description = $category->name . 'に関する記事一覧 - ' . get_bloginfo( 'name' );
		}
	} elseif ( is_tag() ) {
		// タグページ
		$tag = get_queried_object();
		$description = $tag->description;
		if ( empty( $description ) ) {
			$description = $tag->name . 'に関する記事一覧 - ' . get_bloginfo( 'name' );
		}
	} elseif ( is_search() ) {
		// 検索結果ページ
		$search_query = get_search_query();
		$description = '「' . esc_html( $search_query ) . '」の検索結果 - ' . get_bloginfo( 'name' );
	} elseif ( is_archive() ) {
		// その他のアーカイブページ
		$description = get_the_archive_description();
		if ( empty( $description ) ) {
			$description = get_the_archive_title() . ' - ' . get_bloginfo( 'name' );
		}
	} elseif ( is_front_page() || is_home() ) {
		// トップページ
		$description = get_bloginfo( 'description' );
		if ( empty( $description ) ) {
			$description = get_bloginfo( 'name' ) . ' - ' . '30歳過ぎてニュージーランドに行ったら永住することになった話';
		}
	}
	
	if ( ! empty( $description ) ) {
		$description = wp_strip_all_tags( $description );
		$description = esc_attr( wp_trim_words( $description, 30, '...' ) );
		echo '<meta name="description" content="' . $description . '">' . "\n";
	}
}
add_action( 'wp_head', 'kaikoblog_meta_description', 1 );

/**
 * SEO対策: Open Graphタグの追加
 */
function kaikoblog_og_tags() {
	$og_title = '';
	$og_description = '';
	$og_image = '';
	$og_url = '';
	$og_type = 'website';
	
	if ( is_singular() ) {
		$og_title = get_the_title();
		$og_description = get_the_excerpt();
		if ( empty( $og_description ) ) {
			$og_description = wp_trim_words( get_the_content(), 30, '...' );
		}
		$og_url = get_permalink();
		$og_type = 'article';
		
		// アイキャッチ画像または最初の画像を取得
		if ( has_post_thumbnail() ) {
			$og_image = get_the_post_thumbnail_url( get_the_ID(), 'large' );
		} else {
			// 記事内の最初の画像を取得
			$content = get_the_content();
			preg_match( '/<img[^>]+src=["\']([^"\']+)["\'][^>]*>/i', $content, $matches );
			if ( ! empty( $matches[1] ) ) {
				$og_image = $matches[1];
			}
		}
	} elseif ( is_category() ) {
		$category = get_queried_object();
		$og_title = $category->name . ' - ' . get_bloginfo( 'name' );
		$og_description = $category->description;
		if ( empty( $og_description ) ) {
			$og_description = $category->name . 'に関する記事一覧';
		}
		$og_url = get_category_link( $category->term_id );
		
		// カテゴリー画像を取得
		if ( function_exists( 'z_taxonomy_image_url' ) ) {
			$category_image = z_taxonomy_image_url( $category->term_id, 'large', false );
			if ( ! empty( $category_image ) ) {
				$og_image = $category_image;
			}
		}
	} elseif ( is_tag() ) {
		$tag = get_queried_object();
		$og_title = $tag->name . ' - ' . get_bloginfo( 'name' );
		$og_description = $tag->description;
		if ( empty( $og_description ) ) {
			$og_description = $tag->name . 'に関する記事一覧';
		}
		$og_url = get_tag_link( $tag->term_id );
	} elseif ( is_front_page() || is_home() ) {
		$og_title = get_bloginfo( 'name' );
		$og_description = get_bloginfo( 'description' );
		if ( empty( $og_description ) ) {
			$og_description = '30歳過ぎてニュージーランドに行ったら永住することになった話';
		}
		$og_url = home_url( '/' );
		$og_image = get_template_directory_uri() . '/assets/img/hero-background.png';
	}
	
	// デフォルト画像
	if ( empty( $og_image ) ) {
		$og_image = get_template_directory_uri() . '/assets/img/hero-background.png';
	}
	
	// 絶対URLに変換
	if ( ! empty( $og_image ) && strpos( $og_image, 'http' ) !== 0 ) {
		$og_image = home_url( $og_image );
	}
	
	// サイト名
	$site_name = get_bloginfo( 'name' );
	
	// Open Graphタグを出力
	if ( ! empty( $og_title ) ) {
		echo '<meta property="og:title" content="' . esc_attr( wp_strip_all_tags( $og_title ) ) . '">' . "\n";
	}
	if ( ! empty( $og_description ) ) {
		$og_description = wp_strip_all_tags( $og_description );
		$og_description = esc_attr( wp_trim_words( $og_description, 30, '...' ) );
		echo '<meta property="og:description" content="' . $og_description . '">' . "\n";
	}
	if ( ! empty( $og_image ) ) {
		echo '<meta property="og:image" content="' . esc_url( $og_image ) . '">' . "\n";
	}
	if ( ! empty( $og_url ) ) {
		echo '<meta property="og:url" content="' . esc_url( $og_url ) . '">' . "\n";
	}
	echo '<meta property="og:type" content="' . esc_attr( $og_type ) . '">' . "\n";
	if ( ! empty( $site_name ) ) {
		echo '<meta property="og:site_name" content="' . esc_attr( $site_name ) . '">' . "\n";
	}
	echo '<meta property="og:locale" content="ja_JP">' . "\n";
}
add_action( 'wp_head', 'kaikoblog_og_tags', 2 );

/**
 * SEO対策: Twitter Cardタグの追加
 */
function kaikoblog_twitter_card() {
	$twitter_card = 'summary_large_image';
	$twitter_title = '';
	$twitter_description = '';
	$twitter_image = '';
	
	if ( is_singular() ) {
		$twitter_title = get_the_title();
		$twitter_description = get_the_excerpt();
		if ( empty( $twitter_description ) ) {
			$twitter_description = wp_trim_words( get_the_content(), 30, '...' );
		}
		
		if ( has_post_thumbnail() ) {
			$twitter_image = get_the_post_thumbnail_url( get_the_ID(), 'large' );
		}
	} elseif ( is_front_page() || is_home() ) {
		$twitter_title = get_bloginfo( 'name' );
		$twitter_description = get_bloginfo( 'description' );
		$twitter_image = get_template_directory_uri() . '/assets/img/hero-background.png';
	}
	
	// デフォルト画像
	if ( empty( $twitter_image ) ) {
		$twitter_image = get_template_directory_uri() . '/assets/img/hero-background.png';
	}
	
	// 絶対URLに変換
	if ( ! empty( $twitter_image ) && strpos( $twitter_image, 'http' ) !== 0 ) {
		$twitter_image = home_url( $twitter_image );
	}
	
	echo '<meta name="twitter:card" content="' . esc_attr( $twitter_card ) . '">' . "\n";
	if ( ! empty( $twitter_title ) ) {
		echo '<meta name="twitter:title" content="' . esc_attr( wp_strip_all_tags( $twitter_title ) ) . '">' . "\n";
	}
	if ( ! empty( $twitter_description ) ) {
		$twitter_description = wp_strip_all_tags( $twitter_description );
		$twitter_description = esc_attr( wp_trim_words( $twitter_description, 30, '...' ) );
		echo '<meta name="twitter:description" content="' . $twitter_description . '">' . "\n";
	}
	if ( ! empty( $twitter_image ) ) {
		echo '<meta name="twitter:image" content="' . esc_url( $twitter_image ) . '">' . "\n";
	}
}
add_action( 'wp_head', 'kaikoblog_twitter_card', 3 );

/**
 * SEO対策: Canonical URLの追加
 */
function kaikoblog_canonical_url() {
	if ( is_singular() ) {
		$canonical = get_permalink();
	} elseif ( is_category() ) {
		$category = get_queried_object();
		$canonical = get_category_link( $category->term_id );
	} elseif ( is_tag() ) {
		$tag = get_queried_object();
		$canonical = get_tag_link( $tag->term_id );
	} elseif ( is_search() ) {
		$canonical = home_url( '/?s=' . urlencode( get_search_query() ) );
	} elseif ( is_front_page() || is_home() ) {
		$canonical = home_url( '/' );
	} else {
		$canonical = ( is_ssl() ? 'https://' : 'http://' ) . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
		$canonical = esc_url_raw( $canonical );
	}
	
	if ( ! empty( $canonical ) ) {
		echo '<link rel="canonical" href="' . esc_url( $canonical ) . '">' . "\n";
	}
}
add_action( 'wp_head', 'kaikoblog_canonical_url', 4 );

/**
 * SEO対策: 構造化データ（JSON-LD）の追加
 */
function kaikoblog_structured_data() {
	// サイト全体の構造化データ
	$site_schema = array(
		'@context' => 'https://schema.org',
		'@type' => 'WebSite',
		'name' => get_bloginfo( 'name' ),
		'description' => get_bloginfo( 'description' ),
		'url' => home_url( '/' ),
		'potentialAction' => array(
			'@type' => 'SearchAction',
			'target' => array(
				'@type' => 'EntryPoint',
				'urlTemplate' => home_url( '/?s={search_term_string}' ),
			),
			'query-input' => 'required name=search_term_string',
		),
	);
	
	// 個別投稿の構造化データ
	if ( is_singular( 'post' ) ) {
		$post_schema = array(
			'@context' => 'https://schema.org',
			'@type' => 'BlogPosting',
			'headline' => get_the_title(),
			'description' => get_the_excerpt() ?: wp_trim_words( get_the_content(), 30, '...' ),
			'datePublished' => get_the_date( 'c' ),
			'dateModified' => get_the_modified_date( 'c' ),
			'author' => array(
				'@type' => 'Person',
				'name' => get_bloginfo( 'name' ),
			),
			'publisher' => array(
				'@type' => 'Organization',
				'name' => get_bloginfo( 'name' ),
			),
			'mainEntityOfPage' => array(
				'@type' => 'WebPage',
				'@id' => get_permalink(),
			),
		);
		
		// アイキャッチ画像
		if ( has_post_thumbnail() ) {
			$post_schema['image'] = array(
				'@type' => 'ImageObject',
				'url' => get_the_post_thumbnail_url( get_the_ID(), 'large' ),
			);
		}
		
		// カテゴリー
		$categories = get_the_category();
		if ( ! empty( $categories ) ) {
			$post_schema['articleSection'] = $categories[0]->name;
		}
		
		// タグ
		$tags = get_the_tags();
		if ( ! empty( $tags ) ) {
			$tag_names = array();
			foreach ( $tags as $tag ) {
				$tag_names[] = $tag->name;
			}
			$post_schema['keywords'] = implode( ', ', $tag_names );
		}
		
		echo '<script type="application/ld+json">' . "\n";
		echo wp_json_encode( $post_schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT );
		echo "\n" . '</script>' . "\n";
	}
	
	// サイト全体の構造化データを出力
	echo '<script type="application/ld+json">' . "\n";
	echo wp_json_encode( $site_schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT );
	echo "\n" . '</script>' . "\n";
}
add_action( 'wp_head', 'kaikoblog_structured_data', 5 );

/**
 * SEO対策: パンくずリストの構造化データ
 */
function kaikoblog_breadcrumb_schema() {
	if ( ! is_singular() && ! is_category() && ! is_tag() && ! is_page() ) {
		return;
	}
	
	$breadcrumbs = array(
		'@context' => 'https://schema.org',
		'@type' => 'BreadcrumbList',
		'itemListElement' => array(),
	);
	
	$position = 1;
	
	// ホーム
	$breadcrumbs['itemListElement'][] = array(
		'@type' => 'ListItem',
		'position' => $position++,
		'name' => 'HOME',
		'item' => home_url( '/' ),
	);
	
	if ( is_singular( 'post' ) ) {
		// カテゴリー
		$main_category = kaikoblog_get_main_category();
		if ( $main_category ) {
			$category = get_category_by_slug( sanitize_title( $main_category ) );
			if ( $category ) {
				$breadcrumbs['itemListElement'][] = array(
					'@type' => 'ListItem',
					'position' => $position++,
					'name' => $main_category,
					'item' => get_category_link( $category->term_id ),
				);
			}
		}
		
		// 記事
		$breadcrumbs['itemListElement'][] = array(
			'@type' => 'ListItem',
			'position' => $position,
			'name' => get_the_title(),
			'item' => get_permalink(),
		);
	} elseif ( is_category() ) {
		$category = get_queried_object();
		$breadcrumbs['itemListElement'][] = array(
			'@type' => 'ListItem',
			'position' => $position,
			'name' => $category->name,
			'item' => get_category_link( $category->term_id ),
		);
	} elseif ( is_tag() ) {
		$tag = get_queried_object();
		$breadcrumbs['itemListElement'][] = array(
			'@type' => 'ListItem',
			'position' => $position,
			'name' => $tag->name,
			'item' => get_tag_link( $tag->term_id ),
		);
	} elseif ( is_page() ) {
		$breadcrumbs['itemListElement'][] = array(
			'@type' => 'ListItem',
			'position' => $position,
			'name' => get_the_title(),
			'item' => get_permalink(),
		);
	}
	
	echo '<script type="application/ld+json">' . "\n";
	echo wp_json_encode( $breadcrumbs, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT );
	echo "\n" . '</script>' . "\n";
}
add_action( 'wp_head', 'kaikoblog_breadcrumb_schema', 6 );

// ============================================
// パフォーマンス最適化
// ============================================
function kaikoblog_remove_unnecessary_scripts() {
	// WordPressの絵文字スクリプトを削除（不要な場合）
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
	remove_action( 'admin_print_styles', 'print_emoji_styles' );
	
	// Embedスクリプトを削除（不要な場合）
	wp_deregister_script( 'wp-embed' );
}
add_action( 'init', 'kaikoblog_remove_unnecessary_scripts' );

/**
 * SEO対策: パフォーマンス最適化 - DNSプリフェッチ
 */
function kaikoblog_dns_prefetch() {
	echo '<link rel="dns-prefetch" href="//fonts.googleapis.com">' . "\n";
	echo '<link rel="dns-prefetch" href="//fonts.gstatic.com">' . "\n";
}
add_action( 'wp_head', 'kaikoblog_dns_prefetch', 0 );

/**
 * SEO対策: パフォーマンス最適化 - リソースヒント
 */
function kaikoblog_resource_hints( $urls, $relation_type ) {
	if ( 'preconnect' === $relation_type ) {
		$urls[] = array(
			'href' => 'https://fonts.googleapis.com',
			'crossorigin',
		);
		$urls[] = array(
			'href' => 'https://fonts.gstatic.com',
			'crossorigin',
		);
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'kaikoblog_resource_hints', 10, 2 );

/**
 * SEO対策: 画像の遅延読み込み対応
 */
function kaikoblog_add_lazy_loading( $attr, $attachment, $size ) {
	if ( ! is_admin() ) {
		$attr['loading'] = 'lazy';
		$attr['decoding'] = 'async';
	}
	return $attr;
}
add_filter( 'wp_get_attachment_image_attributes', 'kaikoblog_add_lazy_loading', 10, 3 );

// ============================================
// カスタマイザー設定
// ============================================
/**
 * カスタマイザーの設定を追加
 */
function kaikoblog_customize_register( $wp_customize ) {
	// セクションを追加
	$wp_customize->add_section( 'kaikoblog_images', array(
		'title'    => '画像設定',
		'priority' => 30,
	) );
	
	// トップページのFV（ファーストビュー）画像
	$wp_customize->add_setting( 'hero_background_image', array(
		'default'           => get_template_directory_uri() . '/assets/img/hero-background.png',
		'sanitize_callback' => 'esc_url_raw',
		'transport'         => 'refresh',
	) );
	
	$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'hero_background_image', array(
		'label'    => 'トップページのFV画像',
		'section'  => 'kaikoblog_images',
		'settings' => 'hero_background_image',
	) ) );
	
	// トップページの自己紹介ボタン画像
	$wp_customize->add_setting( 'about_button_image', array(
		'default'           => get_template_directory_uri() . '/assets/img/about-image.png',
		'sanitize_callback' => 'esc_url_raw',
		'transport'         => 'refresh',
	) );
	
	$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'about_button_image', array(
		'label'    => 'トップページの自己紹介ボタン画像',
		'section'  => 'kaikoblog_images',
		'settings' => 'about_button_image',
	) ) );
}
add_action( 'customize_register', 'kaikoblog_customize_register' );


