/**
 * ToolNav - 前端交互（mmp.cc 精仿版）
 */
(function() {
    'use strict';

    var $ = function(s) { return document.querySelector(s); };
    var $$ = function(s) { return Array.from(document.querySelectorAll(s)); };

    var searchInput = $('#searchInput');
    var searchBtn = $('#searchBtn');
    var cardGrid = $('#cardGrid');
    var emptyState = $('#emptyState');

    // ==================== 搜索 ====================
    var timer;

    function filter() {
        var q = searchInput.value.trim().toLowerCase();
        var cards = $$('.card', cardGrid);
        var n = 0;
        for (var i = 0; i < cards.length; i++) {
            var t = (cards[i].dataset.title || '').toLowerCase();
            var d = (cards[i].dataset.desc || '').toLowerCase();
            var c = (cards[i].dataset.cat || '').toLowerCase();
            if (!q || t.indexOf(q) !== -1 || d.indexOf(q) !== -1 || c.indexOf(q) !== -1) {
                cards[i].classList.remove('search-hidden');
                n++;
            } else {
                cards[i].classList.add('search-hidden');
            }
        }
        emptyState.style.display = n === 0 ? 'block' : 'none';
    }

    searchInput.addEventListener('input', function() {
        clearTimeout(timer);
        timer = setTimeout(filter, 120);
    });

    searchInput.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') { searchInput.value = ''; filter(); searchInput.blur(); }
    });

    searchBtn.addEventListener('click', filter);

    // Ctrl+K
    document.addEventListener('keydown', function(e) {
        if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
            e.preventDefault();
            searchInput.focus();
            searchInput.select();
        }
    });

    // ==================== 二维码弹窗 ====================
    var qrModal = $('#qrModal');
    var qrImage = $('#qrImage');
    var qrTitle = $('#qrTitle');
    var qrDesc = $('#qrDesc');
    var qrClose = $('#qrClose');

    if (qrModal && qrImage) {
        document.addEventListener('click', function(e) {
            var btn = e.target.closest('.pay-btn');
            if (btn && window.QR_DATA) {
                var type = btn.dataset.qr;
                var info = window.QR_DATA[type];
                if (info && info.qr) {
                    qrTitle.textContent = info.name;
                    qrDesc.textContent = '扫描上方二维码进行赞助';
                    qrImage.src = info.qr;
                    qrModal.classList.add('active');
                }
            }
        });

        if (qrClose) {
            qrClose.addEventListener('click', function() {
                qrModal.classList.remove('active');
            });
        }

        qrModal.addEventListener('click', function(e) {
            if (e.target === qrModal) {
                qrModal.classList.remove('active');
            }
        });

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && qrModal.classList.contains('active')) {
                qrModal.classList.remove('active');
            }
        });
    }
})();
