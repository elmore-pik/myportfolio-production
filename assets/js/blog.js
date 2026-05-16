// ===================================================
// blog.js (アーカイブ・ページネーション・スクロール補正)
// ===================================================
jQuery(function($) {
    // 1. ページネーションに必要な変数
    let current_page = 1; // 現在のページ
    let max_item = 6; // 最大表示項目数
    let item_num = $(".blog-list--archive > li").length; // 全アイテム数
    let all_page = Math.ceil(item_num / max_item); // 実際の全ページ数

    // 2. アーカイブのアコーディオン
    $('.archive-list__seireki').click(function() {
      $(this).toggleClass('js-active'); //js-activクラスを付与
      $(this).next('.archive-list__item').slideToggle(); //slideToggleで過去のアーカイブが開閉
    });

    $('.archive-list__item li a').click(function() {
        $('.archive-list__seireki').removeClass('js-active'); //js-activクラスを除去
    });

    // 3. ページ内リンクの着地位置補正
    $(window).on('hashchange', function() {
        setTimeout(function() {
            var offset = 150; // ヘッダー(89px)＋余白
            var currentPos = $(window).scrollTop();
            $(window).scrollTop(currentPos - offset);
        }, 10);
    });

    // 4. ページネーション生成関数
    function initialPagination() {
        if(all_page > 1){
            // ナビゲーションを挿入する
            let pagination_html = '';
            // 「前へ」ボタン
            pagination_html += '<li class="prev"><a><span class="material-symbols-outlined">arrow_back_ios</span></a></li>';

            pagination_html += '<li class="number">';
            for (let i = 1; i <= all_page; i++) {
                // ここで1ページ目に active を付与
                let activeClass = (i === current_page) ? 'active' : '';
                pagination_html += '<a class="js_page_switch ' + activeClass + '" data-index="' + i + '">' + i + '</a>';
            }

            pagination_html += '</li>';

            // 「次へ」ボタン
            pagination_html += '<li class="next"><a><span class="material-symbols-outlined">arrow_forward_ios</span></a></li>';

            $(".pagination").html(pagination_html); //ページネーションをDOMに挿入
            switch_page(current_page); //ページを切り替える関数
        } else {
            //  1ページ以下の場合は全ての記事に .on を付けて表示
            $(".blog-list > li").addClass("on");
        }
    }

    //各ボタンのクリックイベントを定義する
    //クリックしたページネーションのページ番号を取得し、
    //ページを切り替える関数を呼び出す
    $(document).on('click', '.js_page_switch', function() {
        current_page = $(this).data("index");
        switch_page(current_page);
    });

    //前へボタンの処理 1ページより大きい場合ページを切り替える
    //現在のページ数から1を引いて、ページを切り替える関数を呼び出す
    $(document).on('click', '.prev', function() {
        if (current_page > 1) {
            current_page--;
            switch_page(current_page);
        }
    });

    //次へボタンの処理　最大ページ数より小さい場合ページを切り替える
    //現在のページ数から1を足して、ページを切り替える関数を呼び出す
    $(document).on('click', '.next', function() {
        if (current_page < all_page) {
        current_page++;
        switch_page(current_page);
        }
    });

    // 見た目と表示の切り替え関数
    function switch_page(page_num) {
        // 記事一覧の開始位置へスクロール
        $('html, body').animate({ scrollTop: 0 }, 300); // 0はページ最上部、300は速度(ms)
        
        // ボタンの active クラス付け替え
        $(".js_page_switch").removeClass("active");
        $('.js_page_switch[data-index="' + page_num + '"]').addClass("active");

        // 1ページ目なら「前へ」を隠す
        if (page_num === 1) {
            $(".prev").css('visibility', 'hidden');
        } else {
            $(".prev").css('visibility', 'visible');
        }

        // 最後のページなら「次へ」を隠す
        if (page_num === all_page) {
            $(".next").css('visibility', 'hidden');
        } else {
            $(".next").css('visibility', 'visible');
        }

        // 記事の表示切り替え（.on クラス）
        $(".blog-list > li").removeClass("on");
        const start = max_item * (page_num - 1);
        for (let i = start; i < start + max_item; i++) {
            $(".blog-list > li").eq(i).addClass("on");
        }
    }

    // JSが動く瞬間に、一旦全記事（999件）を非表示にして、
    // その後 initialPagination() が1ページ目の6件だけをパッと表示させます。
    $(".blog-list--archive > li").hide();
    initialPagination();
});