// 共通処理（ボタン）
jQuery(function($) {
  // ------------------ ボタンホバー＆フォーカス ------------------
  function buttonHoverFocus(selector, hoverBg, hoverColor, borderColor) {
    $(selector).hover(function() {
        $(this).css({
            background: hoverBg,
            color: hoverColor,
            border: `2px solid ${borderColor}`
        });
    }, function() {
        $(this).css({
            background: borderColor,
            color: '#ffffff',
            border: `2px solid ${borderColor}`
        });
    });

    $(selector).focus(function() {
      $(this).css('border', "2px solid #0000ff");
    }).blur(function() {
        $(this).css({
          background: borderColor,
          color: "#ffffff",
          border: `2px solid ${borderColor}`
        });
    });
  }

  buttonHoverFocus(".input-box .red-btn", "#cac8c5", "#272727", "#c81313");
  buttonHoverFocus(".gray-btn", "#b3abab", "#ffffff", "#8d8888");
  buttonHoverFocus(".confirm-box .red-btn", "#cac8c5", "#272727", "#c81313");


  // ------------------ ハンバーガーメニュー ------------------
  $(".openbtn").click(function() {
    $(this).toggleClass('active');
    $("#gnav").toggleClass('panelactive');
  });

  $("#gnav a").click(function() {
    $(".openbtn").removeClass('active');
    $("#gnav").toggleClass('panelactive');
  });

  // 幅が変わったときの処理
  $(window).on('load resize', function() {
      var m = window.matchMedia('(max-width: 1030px)');

      // PC幅になったら状態だけリセット（アニメーション）
      if(!m.matches) {
        $(".openbtn").removeClass('active');
        $("#gnav").removeClass('panelactive');
      }
  });

  // ------------------ ページトップに戻る ------------------
  var pagetop = $("#pagetop");
  if (pagetop.length) {
    $(window).scroll(function() {
        if ($(this).scrollTop() > 100) {
          pagetop.stop(true, true).fadeIn();
        } else {
          pagetop.stop(true, true).fadeOut();
        }
    });

    pagetop.click(function() {
      $("body, html").animate({scrollTop: 0}, 1000);
      return false;
    });
  }
});
