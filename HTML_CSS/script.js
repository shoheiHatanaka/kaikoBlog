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
});
