// お問い合わせフォーム関連
jQuery(function($) {
        // ------------------ 文字数カウント ------------------
        $("#message").keyup(function() {
            //テキストボックスの入力文字数を取得する
            var textLength = 300 - $(this).val().length;
        
            //#textmaxにtextLengthを代入
            $("#textmax").text(textLength);
        
            //もしtextLengthを超えたら、文字数を赤くする
            if(textLength < 0) {
            $("#textmax").css('color', '#ff0000');
            } else {
            //それ以外は、文字数を黒くする
            $("#textmax").css('color', '#272727');
            }
        });

        // ------------------ メールバリデーション ------------------
        const userEmail = document.getElementById('useremail');
        if (userEmail) {
            userEmail.addEventListener('invalid', function(event) {
            event.preventDefault();
            if (!event.target.validity.valid) {
                event.target.setCustomValidity('有効なメールアドレスを入力してください。');
            }
            });
            
            userEmail.addEventListener('input', function(event) {
                event.target.setCustomValidity(event.target.validity.valid ? '' : '有効なメールアドレスを入力してください。');
            });
        }

    // ------------------ お問い合わせフォームのボタン ------------------
    // 「確認する」ボタン（緑）
    $('.input-box .green-btn').hover(
        function() {
            $(this).css({
                background: "#cac8c5",
                color: "#272727",
                border: "2px solid #cac8c5"
            });
        },
        function() {
             $(this).css({
                background: "#078925",
                color: "#ffffff",
                border: "2px solid #078925"
            });
        }
    ).on("focus", function() {
        $(this).css("border", "2px solid #0000ff");
    }).on("blur", function() {
        $(this).css({
            background: "#078925",
            color: "#ffffff",
            border: "2px solid #078925"
        });
    });

    // 「戻る」ボタン（グレー）
   $('.gray-btn').hover(
        function() {
            $(this).css({
                background: "#b3abab",
                color: "#272727",
                border: "2px solid #b3abab"
            });
        },
        function() {
             $(this).css({
                background: "#8d8888",
                color: "#ffffff",
                border: "2px solid #8d8888"
            });
        }
    ).on("focus", function() {
        $(this).css("border", "2px solid #0000ff");
    }).on("blur", function() {
        $(this).css({
            background: "#8d8888",
            color: "#ffffff",
            border: "2px solid #8d8888"
        });
    });

    // 「送信」ボタン（赤）
    $('.confirm-box .red-btn').hover(
        function() {
            $(this).css({
                background: "#cac8c5",
                color: "#272727",
                border: "2px solid #cac8c5"
            });
        },
        function() {
             $(this).css({
                background: "#c81313",
                color: "#ffffff",
                border: "2px solid #c81313"
            });
        }
    ).on("focus", function() {
        $(this).css("border", "2px solid #0000ff");
    }).on("blur", function() {
        $(this).css({
            background: "#c81313",
            color: "#ffffff",
            border: "2px solid #c81313"
        });
    });
});