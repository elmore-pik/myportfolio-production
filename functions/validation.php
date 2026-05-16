<?php
if (!function_exists('validate_contact_form')) {
    function validate_contact_form($username, $userfurigana, $useremail, $message) {
          $errors = [];

    // お名前のバリデーション
    if (empty($username)) {
        $errors['username'] = "お名前には有効な文字を入力してください。"; // 余白でないこと
    } elseif (mb_strlen($username, 'UTF-8') < 2) {
        $errors['username'] = "お名前は2文字以上で入力してください。"; // 2文字以上であること
    } elseif (!preg_match("/^[a-zA-Zぁ-んァ-ヶー一-龠\s　]+$/u", $username)) { // 名前のバリエーション（半角・全角スペースを許容）
        $errors['username'] = "お名前に無効な文字が含まれています。"; // 有効な文字（アルファベット、日本語のひらがな、カタカナ、カタカナ、漢字）のみを含む
    }

    // フリガナのバリデーション
    if (empty($userfurigana)) {
        $errors['userfurigana'] = "フリガナを入力してください。";
    } elseif (!preg_match("/^[ァ-ヶー\s　]+$/u", $userfurigana)) { // フリガナのバリエーション（全角カタカナ＋スペース）
        $errors['userfurigana'] = "フリガナは全角カタカナで入力してください。";
    }

    // メールアドレスのバリデーション
    if (empty($useremail)) {
        $errors['useremail'] = "メールアドレスを入力してください。";
    } elseif (!filter_var($useremail, FILTER_VALIDATE_EMAIL)) {
        $errors['useremail'] = "有効なメールアドレスを入力してください。";
    }

    // メッセージのバリデーション
    if (empty($message)) {
        $errors['message'] = "メッセージを入力してください。";
    } elseif (mb_strlen($message) > 300) {
        $errors['message'] = "メッセージは300文字以内で入力してください。";
    }

    return $errors;
    }
}