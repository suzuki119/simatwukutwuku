<?php
// ドメイン期限切れ（www.simatwuku.shop / 2026年12月17日）に伴う移転のお知らせ
?>
<dialog class="domain-notice" id="domain-notice" aria-labelledby="domain-notice-title">
    <p class="domain-notice__title" id="domain-notice-title">URLが変わります</p>
    <p>島トゥクのサイトは、下記の新しいURLに変わります。</p>
    <p><a class="domain-notice__url" href="https://simatwuku.pages.dev/">https://simatwuku.pages.dev/</a></p>
    <p>現在のURL（www.simatwuku.shop）は<strong>2026年12月17日</strong>で期限が切れます。ブックマークの変更をお願いします。</p>
    <a class="domain-notice__button" href="https://simatwuku.pages.dev/" autofocus>新しいサイトへ移動する</a>
    <form method="dialog">
        <button class="domain-notice__close">閉じる</button>
    </form>
</dialog>
<style>
    /* リセットCSSが all: unset するため、位置や余白はすべて指定する */
    .domain-notice {
        position: fixed;
        inset: 0;
        z-index: 1000;
        box-sizing: border-box;
        width: min(90vw, 440px);
        height: fit-content;
        max-height: 90vh;
        overflow: auto;
        margin: auto;
        padding: 28px 20px;
        border-radius: 16px;
        background: #fff;
        color: #333;
        font-family: "Zen Kaku Gothic Antique", sans-serif;
        line-height: 1.7;
        text-align: center;
    }

    .domain-notice::backdrop {
        background: rgba(0, 0, 0, .6);
    }

    .domain-notice p {
        margin-bottom: 12px;
    }

    .domain-notice strong {
        color: #c62828;
        font-weight: 700;
    }

    .domain-notice .domain-notice__title {
        font-size: 22px;
        font-weight: 700;
    }

    .domain-notice__url {
        color: #0b62c4;
        text-decoration: underline;
        word-break: break-all;
        cursor: pointer;
    }

    .domain-notice__button {
        display: block;
        margin: 20px 0 14px;
        padding: 12px;
        border-radius: 999px;
        background: #0b62c4;
        color: #fff;
        font-weight: 700;
        cursor: pointer;
    }

    .domain-notice__close {
        text-decoration: underline;
        cursor: pointer;
    }
</style>
<script>
    // 閉じたあとは、同じタブ内では再表示しない
    (function () {
        var notice = document.getElementById('domain-notice');
        if (!notice.showModal) return;
        try {
            if (sessionStorage.getItem('domainNoticeClosed')) return;
        } catch (e) {}
        notice.addEventListener('close', function () {
            try {
                sessionStorage.setItem('domainNoticeClosed', '1');
            } catch (e) {}
        });
        notice.showModal();
    })();
</script>
