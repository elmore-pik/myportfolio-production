// ==========================================
// works.js (サイドメニュー・タブ切り替え)
// ==========================================
jQuery(function($) {

    // 1. サイドメニュー追従 (stickySidebar)
    if ($('.works-box__sidemenu').length) {
        $('.works-box__sidemenu').stickySidebar({
            containerSelector: '.works-box',
            innerWrapperSelector: '.sidemenu-list',
            topSpacing: 100,
            bottomSpacing: 0
        });
    }

    // 2. 初期アクティブ設定
    $(".tab[data-filter='all']").addClass("active");
    $("#content-all").addClass("show");
    $("#select").val("all");

    // 3. タブクリックによる切り替え
     $(".tab").on("click", function(e) {
        e.preventDefault();
        const filter = $(this).data("filter");

        //  タブのアクティブ切り替え
        $(".tab").removeClass("active");
        $(this).addClass("active");

        //  コンテンツの表示切り替え
        $(".works-box__main .content").removeClass("show");
        const targetContent = $("#content-" + filter);
        if (targetContent.length) {
            targetContent.addClass("show");
        }

        //  セレクトボックスも同期
        $("#select").val(filter);
    });

    // 4. 投稿がないカテゴリーのタブを非表示
    $(".tab").each(function() {
      const count = parseInt($(this).data("count"), 10);
      if (count === 0) {
        $(this).hide();
      }
    });

    // 5. セレクトボックス操作による切り替え
    $("#select").on("change", function() {
      const selectedSlug = $(this).val();

      // タブの同期
      $(".tab").removeClass("active"); //activeクラスを除去
      $('.tab[data-filter="' + selectedSlug + '"]').addClass("active");

      // コンテンツの表示切り替え
      $(".works-box__main .content").removeClass("show");
      const targetContent = $("#content-" + selectedSlug);
      if (targetContent.length) {
        targetContent.addClass("show");
      }
    });
    
});
