// ハンバーガーメニューの開閉機能
document.addEventListener('DOMContentLoaded', function() {
    const hamburger = document.querySelector('.blog__nav-hamburger');
    const overlay = document.querySelector('.blog__nav-overlay');
    const overlayLinks = document.querySelectorAll('.blog__nav-overlay-link');
    const body = document.body;
    
    if (hamburger && overlay) {
        // ハンバーガーボタンのクリックイベント
        hamburger.addEventListener('click', function() {
            overlay.classList.toggle('is-open');
            hamburger.classList.toggle('is-active');
            // bodyにクラスを追加してCSSで制御
            if (overlay.classList.contains('is-open')) {
                body.classList.add('nav-menu-open');
            } else {
                body.classList.remove('nav-menu-open');
            }
        });
        
        // オーバーレイ内のリンクをクリックしたらメニューを閉じる
        overlayLinks.forEach(link => {
            link.addEventListener('click', function() {
                overlay.classList.remove('is-open');
                hamburger.classList.remove('is-active');
                body.classList.remove('nav-menu-open');
            });
        });
        
        // オーバーレイの背景をクリックしたらメニューを閉じる
        overlay.addEventListener('click', function(e) {
            if (e.target === overlay) {
                overlay.classList.remove('is-open');
                hamburger.classList.remove('is-active');
                body.classList.remove('nav-menu-open');
            }
        });
    }
    
    // 検索モーダルの開閉機能
    const searchModal = document.getElementById('searchModal');
    const searchModalOpen = document.getElementById('searchModalOpen');
    const searchModalOpenIcon = document.getElementById('searchModalOpenIcon');
    const searchModalOpenOverlay = document.getElementById('searchModalOpenOverlay');
    const searchModalClose = document.getElementById('searchModalClose');
    const searchModalOverlay = searchModal ? searchModal.querySelector('.blog__search-modal-overlay') : null;
    
    function openSearchModal() {
        if (searchModal) {
            searchModal.classList.add('is-open');
            body.classList.add('search-modal-open');
        }
    }
    
    function closeSearchModal() {
        if (searchModal) {
            searchModal.classList.remove('is-open');
            body.classList.remove('search-modal-open');
        }
    }
    
    if (searchModal) {
        // モーダルを開くボタン
        if (searchModalOpen) {
            searchModalOpen.addEventListener('click', openSearchModal);
        }
        if (searchModalOpenIcon) {
            searchModalOpenIcon.addEventListener('click', openSearchModal);
        }
        if (searchModalOpenOverlay) {
            searchModalOpenOverlay.addEventListener('click', openSearchModal);
        }
        
        // モーダルを閉じるボタン
        if (searchModalClose) {
            searchModalClose.addEventListener('click', closeSearchModal);
        }
        
        // オーバーレイの背景をクリックしたらモーダルを閉じる
        if (searchModalOverlay) {
            searchModalOverlay.addEventListener('click', closeSearchModal);
        }
        
        // ESCキーでモーダルを閉じる
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && searchModal.classList.contains('is-open')) {
                closeSearchModal();
            }
        });
    }
});
