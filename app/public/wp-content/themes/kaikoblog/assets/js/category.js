// CATEGORYページのJavaScript

// DOM要素の取得
let articlesGrid = null;
let pagination = null;
let articlesTitle = null;
let filterButtons = null;

// 現在の状態
let currentCategory = '';
let currentPage = 1;
let totalPages = 1;

// 初期化
document.addEventListener('DOMContentLoaded', () => {
	// DOM要素を取得
	articlesGrid = document.getElementById('articlesGrid');
	pagination = document.getElementById('pagination');
	articlesTitle = document.getElementById('articlesTitle');
	filterButtons = document.querySelectorAll('.category-page__filter-button');
	
	if ( !articlesGrid ) {
		return;
	}
	
	// アーカイブページかカテゴリーページかを判定
	const archiveType = articlesGrid ? articlesGrid.getAttribute('data-archive-type') : '';
	const archiveSlug = articlesGrid ? articlesGrid.getAttribute('data-archive-slug') : '';
	
	// 初期カテゴリーを取得
	const initialCategory = articlesGrid ? articlesGrid.getAttribute('data-initial-category') : '';
	if ( initialCategory ) {
		currentCategory = initialCategory;
		// 初期カテゴリーのボタンをアクティブにする
		filterButtons.forEach(button => {
			if ( button.getAttribute('data-category') === initialCategory ) {
				button.classList.add('active');
			}
		});
	} else if ( archiveType && archiveType !== 'category' ) {
		// アーカイブページの場合、初期ページ数を設定
		// ページネーションから現在のページを取得
		const activePageButton = document.querySelector('.category-page__pagination-button--number.active');
		if ( activePageButton ) {
			currentPage = parseInt(activePageButton.textContent.trim()) || 1;
		}
		// 総ページ数を取得（data-total-pages属性から取得、なければページ番号から推定）
		if ( pagination ) {
			const totalPagesAttr = pagination.getAttribute('data-total-pages');
			if ( totalPagesAttr ) {
				totalPages = parseInt(totalPagesAttr) || 1;
			} else {
				const paginationButtons = document.querySelectorAll('.category-page__pagination-button--number');
				if ( paginationButtons.length > 0 ) {
					let maxPage = 1;
					paginationButtons.forEach(btn => {
						const pageNum = parseInt(btn.textContent.trim());
						if ( pageNum > maxPage ) maxPage = pageNum;
					});
					totalPages = maxPage;
				}
			}
		}
	}
	
	// フィルタボタンのイベントリスナー
	filterButtons.forEach(button => {
		button.addEventListener('click', (e) => {
			e.preventDefault();
			
			const categorySlug = button.getAttribute('data-category');
			if ( !categorySlug ) return;
			
			// すべてのボタンからactiveクラスを削除
			filterButtons.forEach(btn => btn.classList.remove('active'));
			// クリックされたボタンにactiveクラスを追加
			button.classList.add('active');
			
			// カテゴリーを変更
			currentCategory = categorySlug;
			currentPage = 1;
			
			// 記事を取得（スクロールなし）
			fetchCategoryPosts(categorySlug, 1, false);
		});
	});
	
	// ページネーションボタンのイベントリスナー（動的に追加されるため、イベント委譲を使用）
	document.addEventListener('click', (e) => {
		// クリックされた要素またはその親要素がページネーションボタンかチェック
		const button = e.target.closest('.category-page__pagination-button');
		if ( !button || button.disabled ) return;
		
		e.preventDefault();
		e.stopPropagation();
		
		const page = parseInt(button.getAttribute('data-page'));
		if ( !page || isNaN(page) ) {
			return;
		}
		
		// articlesGridを再取得（動的に変更される可能性があるため）
		if ( !articlesGrid ) {
			articlesGrid = document.getElementById('articlesGrid');
		}
		
		// アーカイブページかカテゴリーページかを判定
		const archiveType = articlesGrid ? articlesGrid.getAttribute('data-archive-type') : '';
		const archiveSlug = articlesGrid ? articlesGrid.getAttribute('data-archive-slug') : '';
		
		if ( archiveType && archiveType !== 'category' && archiveType !== '' ) {
			// アーカイブページ（タグ、検索結果、すべての記事など）
			fetchArchivePosts(archiveType, archiveSlug, page);
		} else if ( currentCategory ) {
			// カテゴリーページ
			if ( page >= 1 ) {
				currentPage = page;
				fetchCategoryPosts(currentCategory, page, true); // ページネーション時はスクロール
			}
		} else {
			// 通常のアーカイブページ（カテゴリーが指定されていない場合）
			fetchArchivePosts(archiveType || 'all', archiveSlug || '', page);
		}
		
		// カテゴリーのタイトルにスクロール（少し遅延させてDOM更新を待つ）
		setTimeout(() => {
			if ( articlesTitle ) {
				const rect = articlesTitle.getBoundingClientRect();
				const scrollPosition = window.pageYOffset + rect.top;
				window.scrollTo({
					top: scrollPosition - 100, // タイトルの少し上にスクロール
					behavior: 'smooth'
				});
			}
		}, 300);
	});
});

// カテゴリー別記事を取得
function fetchCategoryPosts(categorySlug, page = 1, shouldScroll = false) {
	if ( !articlesGrid ) return;
	
	// ローディング表示
	articlesGrid.innerHTML = '<p>読み込み中...</p>';
	
	// AJAXリクエスト
	jQuery.ajax({
		url: kaikoblogTheme.ajaxUrl,
		type: 'POST',
		data: {
			action: 'kaikoblog_get_category_posts',
			category_slug: categorySlug,
			page: page,
			nonce: kaikoblogTheme.nonce
		},
		success: function(response) {
			if ( response.success && response.data ) {
				const posts = response.data.posts;
				totalPages = parseInt(response.data.total_pages) || 1;
				currentPage = parseInt(response.data.current_page) || 1;
				
				// タイトルを更新
				if ( articlesTitle && response.data.category_name ) {
					articlesTitle.textContent = response.data.category_name;
				}
				
				// 記事一覧を更新
				if ( posts.length > 0 ) {
					articlesGrid.innerHTML = posts.map(createArticleCard).join('');
				} else {
					articlesGrid.innerHTML = '<p>記事が見つかりませんでした。</p>';
				}
				
				// ページネーションを更新（DOM更新を確実にするため、requestAnimationFrameを使用）
				requestAnimationFrame(() => {
					renderPagination();
					
					// スクロールが必要な場合のみ実行
					if ( shouldScroll ) {
						setTimeout(() => {
							if ( articlesTitle ) {
								const rect = articlesTitle.getBoundingClientRect();
								const scrollPosition = window.pageYOffset + rect.top;
								window.scrollTo({
									top: scrollPosition - 100, // タイトルの少し上にスクロール
									behavior: 'smooth'
								});
							}
						}, 100);
					}
				});
			} else {
				articlesGrid.innerHTML = '<p>エラーが発生しました。</p>';
			}
		},
		error: function() {
			articlesGrid.innerHTML = '<p>エラーが発生しました。</p>';
		}
	});
}

// アーカイブページの記事を取得（カテゴリー、タグ、すべての記事に対応）
function fetchArchivePosts(archiveType, archiveSlug, page = 1) {
	if ( !articlesGrid || !kaikoblogTheme || !kaikoblogTheme.ajaxUrl ) {
		return;
	}
	
	// ローディング表示
	articlesGrid.innerHTML = '<p>読み込み中...</p>';
	
	// AJAXリクエスト
	jQuery.ajax({
		url: kaikoblogTheme.ajaxUrl,
		type: 'POST',
		data: {
			action: 'kaikoblog_get_archive_posts',
			archive_type: archiveType,
			archive_slug: archiveSlug,
			page: page,
			nonce: kaikoblogTheme.nonce
		},
		success: function(response) {
			if ( response.success && response.data ) {
				const posts = response.data.posts;
				totalPages = parseInt(response.data.total_pages) || 1;
				currentPage = parseInt(response.data.current_page) || 1;
				
				// タイトルを更新
				if ( articlesTitle && response.data.archive_name ) {
					articlesTitle.textContent = response.data.archive_name;
				}
				
				// 記事一覧を更新
				if ( posts.length > 0 ) {
					articlesGrid.innerHTML = posts.map(createArticleCard).join('');
				} else {
					articlesGrid.innerHTML = '<p>記事が見つかりませんでした。</p>';
				}
				
				// ページネーションを更新（DOM更新を確実にするため、requestAnimationFrameを使用）
				requestAnimationFrame(() => {
					renderPagination();
					
					// カテゴリーのタイトルにスクロール
					setTimeout(() => {
						if ( articlesTitle ) {
							const rect = articlesTitle.getBoundingClientRect();
							const scrollPosition = window.pageYOffset + rect.top;
							window.scrollTo({
								top: scrollPosition - 100, // タイトルの少し上にスクロール
								behavior: 'smooth'
							});
						}
					}, 100);
				});
			} else {
				articlesGrid.innerHTML = '<p>エラーが発生しました。</p>';
			}
		},
		error: function() {
			articlesGrid.innerHTML = '<p>エラーが発生しました。</p>';
		}
	});
}

// 記事カードの生成
function createArticleCard(post) {
    return `
        <article class="category-page__article-card">
			<div class="category-page__article-image-wrapper">
				<a href="${post.permalink}">
					<img src="${post.thumbnail_url}" alt="${post.title}" class="category-page__article-image">
				</a>
			</div>
            <div class="category-page__article-content">
                <div class="category-page__article-meta">
					<span>${post.date}</span>
                </div>
				<h3 class="category-page__article-title">
					<a href="${post.permalink}">${post.title}</a>
				</h3>
            </div>
        </article>
    `;
}

// ページネーションの生成
function renderPagination() {
	// totalPagesが0または未定義の場合は、ページネーションを表示しない
	if ( !totalPages || totalPages <= 1 ) {
		// 既存のpagination要素があれば削除
		if ( pagination && pagination.parentElement ) {
			pagination.remove();
		}
		pagination = null;
        return;
    }
	
	// pagination要素が存在しない、または親要素がない場合は再作成
	if ( !pagination || !pagination.parentElement ) {
		// 既存の要素を削除
		if ( pagination && !pagination.parentElement ) {
			pagination = null;
		}
		
		// 既存の要素を取得
		const existingPagination = document.getElementById('pagination');
		if ( existingPagination && existingPagination.parentElement ) {
			pagination = existingPagination;
		} else {
			// 新規作成
			if ( articlesGrid ) {
				// 既存のpagination要素を削除
				const oldPagination = document.getElementById('pagination');
				if ( oldPagination ) {
					oldPagination.remove();
				}
				
				pagination = document.createElement('div');
				pagination.id = 'pagination';
				pagination.className = 'category-page__pagination';
				// articlesGridの後に挿入（category-page__articles-gridの外、同じ親要素の下）
				articlesGrid.insertAdjacentElement('afterend', pagination);
			}
		}
	}
	
	if ( !pagination ) {
		return;
	}

    let paginationHTML = '';

    // 前へボタン
    if ( currentPage === 1 ) {
		paginationHTML += `<button class="category-page__pagination-button category-page__pagination-button--prev" disabled>←</button>`;
    } else {
		paginationHTML += `<button class="category-page__pagination-button category-page__pagination-button--prev" data-page="${currentPage - 1}">←</button>`;
    }

    // ページ番号の表示ロジック（常に5つのページ番号のみ表示）
    let startPage, endPage;
    
	if ( totalPages <= 5 ) {
        // 総ページ数が5以下の場合は全て表示
        startPage = 1;
        endPage = totalPages;
    } else {
        // 現在のページを中心に5つのページ番号を表示
		if ( currentPage <= 3 ) {
            // 最初の方の場合は1から5まで
            startPage = 1;
            endPage = 5;
		} else if ( currentPage >= totalPages - 2 ) {
            // 最後の方の場合は最後の5つ
            startPage = totalPages - 4;
            endPage = totalPages;
        } else {
            // 中間の場合は現在のページを中心に前後2つずつ
            startPage = currentPage - 2;
            endPage = currentPage + 2;
        }
    }
    
    // 数字部分をコンテナで囲む
    paginationHTML += '<div class="category-page__pagination-numbers">';
    
    // 5つのページ番号を表示
	for ( let i = startPage; i <= endPage; i++ ) {
		if ( i === currentPage ) {
            paginationHTML += `
                <button class="category-page__pagination-button category-page__pagination-button--number active" disabled>
                    ${i}
                </button>
            `;
        } else {
            paginationHTML += `
				<button class="category-page__pagination-button category-page__pagination-button--number" data-page="${i}">
                    ${i}
                </button>
            `;
        }
    }
    
    paginationHTML += '</div>';

    // 次へボタン
    if ( currentPage === totalPages ) {
		paginationHTML += `<button class="category-page__pagination-button category-page__pagination-button--next" disabled>→</button>`;
    } else {
		paginationHTML += `<button class="category-page__pagination-button category-page__pagination-button--next" data-page="${currentPage + 1}">→</button>`;
    }

	// pagination要素が親要素に接続されているか確認
	if ( !pagination.parentElement ) {
		if ( articlesGrid ) {
			// articlesGridの後に挿入（category-page__articles-gridの外、同じ親要素の下）
			articlesGrid.insertAdjacentElement('afterend', pagination);
		}
	}
	
	pagination.innerHTML = paginationHTML;
}
