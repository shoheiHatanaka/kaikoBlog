// CATEGORYページのJavaScript

// サンプル記事データ（実際のデータはAPIやデータベースから取得）
const articlesData = [];

// 利用可能な画像リスト
const imageList = [
    'img/article-life-1.png',
    'img/article-life-2.png',
    'img/article-life-3.png',
    'img/article-life-4.png',
    'img/article-new-1.png',
    'img/article-new-2.png',
    'img/article-new-3.png',
    'img/article-popular-1.png',
    'img/article-popular-2.png',
    'img/article-popular-3.png',
    'img/article-coffee-1.png',
    'img/article-coffee-2.png',
    'img/article-coffee-3.png',
    'img/article-coffee-4.png',
    'img/article-plants-1.png',
    'img/article-plants-2.png',
    'img/article-plants-3.png',
    'img/article-plants-4.png',
    'img/article-explore-1.png',
    'img/article-explore-2.png',
    'img/article-explore-3.png',
    'img/article-explore-4.png',
    'img/article-visa-1.png',
    'img/article-visa-2.png',
    'img/article-visa-3.png',
    'img/article-visa-4.png',
];

// カテゴリーリスト
const categoryList = ['家のこと', '申請', '銀行口座', '医療保険', '仕事探し', 'スーパー', '薬局と薬', '病院', 'その他'];

// 「家のこと」カテゴリーの記事を135件生成（15ページ分、1ページ9記事）
for (let i = 1; i <= 135; i++) {
    articlesData.push({
        id: i,
        title: `記事タイトル${i}`,
        category: '家のこと',
        image: imageList[(i - 1) % imageList.length],
        date: '2025.01.01'
    });
}

// 他のカテゴリーの記事も追加（既存のデータとの互換性のため）
const otherCategories = ['申請', '銀行口座', '医療保険', '仕事探し', 'スーパー', '薬局と薬', '病院', 'その他'];
otherCategories.forEach((category, categoryIndex) => {
    for (let i = 1; i <= 10; i++) {
        articlesData.push({
            id: 135 + categoryIndex * 10 + i,
            title: `${category}の記事${i}`,
            category: category,
            image: imageList[(categoryIndex * 10 + i - 1) % imageList.length],
            date: '2025.01.01'
        });
    }
});

// ページネーション設定
const ITEMS_PER_PAGE = 9;
let currentPage = 1;
let currentCategory = 'all';
let filteredArticles = [...articlesData];

// DOM要素の取得
const articlesGrid = document.getElementById('articlesGrid');
const pagination = document.getElementById('pagination');
const articlesTitle = document.getElementById('articlesTitle');
const filterButtons = document.querySelectorAll('.category-page__filter-button');

// 記事カードの生成
function createArticleCard(article) {
    return `
        <article class="category-page__article-card">
            <img src="${article.image}" alt="${article.title}" class="category-page__article-image">
            <div class="category-page__article-content">
                <div class="category-page__article-meta">
                    <span>${article.date}</span>
                </div>
                <h3 class="category-page__article-title">${article.title}</h3>
            </div>
        </article>
    `;
}

// 記事一覧の表示
function renderArticles() {
    const startIndex = (currentPage - 1) * ITEMS_PER_PAGE;
    const endIndex = startIndex + ITEMS_PER_PAGE;
    const articlesToShow = filteredArticles.slice(startIndex, endIndex);

    articlesGrid.innerHTML = articlesToShow.map(createArticleCard).join('');

    // ページネーションの更新
    renderPagination();
}

// ページネーションの生成
function renderPagination() {
    const totalPages = Math.ceil(filteredArticles.length / ITEMS_PER_PAGE);
    
    if (totalPages <= 1) {
        pagination.innerHTML = '';
        return;
    }

    let paginationHTML = '';

    // 前へボタン
    paginationHTML += `
        <button class="category-page__pagination-button category-page__pagination-button--prev" 
                ${currentPage === 1 ? 'disabled' : ''} 
                onclick="changePage(${currentPage - 1}); return false;">
            ←
        </button>
    `;

    // ページ番号の表示ロジック（常に5つのページ番号のみ表示）
    let startPage, endPage;
    
    if (totalPages <= 5) {
        // 総ページ数が5以下の場合は全て表示
        startPage = 1;
        endPage = totalPages;
    } else {
        // 現在のページを中心に5つのページ番号を表示
        if (currentPage <= 3) {
            // 最初の方の場合は1から5まで
            startPage = 1;
            endPage = 5;
        } else if (currentPage >= totalPages - 2) {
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
    for (let i = startPage; i <= endPage; i++) {
        if (i === currentPage) {
            paginationHTML += `
                <button class="category-page__pagination-button category-page__pagination-button--number active" disabled>
                    ${i}
                </button>
            `;
        } else {
            paginationHTML += `
                <button class="category-page__pagination-button category-page__pagination-button--number" onclick="changePage(${i}); return false;">
                    ${i}
                </button>
            `;
        }
    }
    
    paginationHTML += '</div>';

    // 次へボタン
    paginationHTML += `
        <button class="category-page__pagination-button category-page__pagination-button--next" 
                ${currentPage === totalPages ? 'disabled' : ''} 
                onclick="changePage(${currentPage + 1}); return false;">
            →
        </button>
    `;

    pagination.innerHTML = paginationHTML;
}

// ページ変更
function changePage(page) {
    const totalPages = Math.ceil(filteredArticles.length / ITEMS_PER_PAGE);
    if (page < 1 || page > totalPages) return;
    
    currentPage = page;
    renderArticles(); // renderArticles内でrenderPagination()も呼ばれる
}

// カテゴリフィルタリング
function filterByCategory(category) {
    currentCategory = category;
    currentPage = 1; // フィルタ変更時は1ページ目に戻る

    if (category === 'all') {
        filteredArticles = [...articlesData];
        articlesTitle.textContent = 'すべて';
    } else {
        filteredArticles = articlesData.filter(article => article.category === category);
        articlesTitle.textContent = category;
    }

    renderArticles();
}

// フィルタボタンのイベントリスナー
filterButtons.forEach(button => {
    button.addEventListener('click', () => {
        // すべてのボタンからactiveクラスを削除
        filterButtons.forEach(btn => btn.classList.remove('active'));
        // クリックされたボタンにactiveクラスを追加
        button.classList.add('active');
        // カテゴリでフィルタリング
        const category = button.getAttribute('data-category');
        filterByCategory(category);
    });
});

// 初期表示
document.addEventListener('DOMContentLoaded', () => {
    renderArticles();
});

