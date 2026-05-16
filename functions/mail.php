<?php
// send_contact_mails() の定義
if (!function_exists('send_contact_mails')) {
    function send_contact_mails($clean) {
        error_log("=== send_contact_mails() 開始 ===");

        // --- ① reCAPTCHAの検証をここで行う ---
        $recaptcha_secret = "6LdAMi4sAAAAALlD0w3wuL8JhrEh1VAlNmEqSi29";
        $response = $_POST['g-recaptcha-response'] ?? '';
        $verify = file_get_contents("https://www.google.com/recaptcha/api/siteverify?secret={$recaptcha_secret}&response={$response}");
        $captcha_success = json_decode($verify);

        if (!$captcha_success || !$captcha_success->success) {
            error_log("reCAPTCHA検証失敗。送信を中止します。");
            return false;
        }
        error_log("reCAPTCHA検証成功 スコア: " . ($captcha_success->score ?? '不明'));

        // $cleanの初期化とバリデーション
        if (!is_array($clean)) {
            error_log("send_contact_mails: \$clean が配列ではありません");
            return false;
        }

        // 必須項目チェック
        $required_keys = ['username', 'userfurigana', 'useremail', 'message'];
        foreach ($required_keys as $key) {
            if (empty($clean[$key])) {
                error_log("send_contact_mails: 必須項目 '$key' が未定義または空です");
                return false;
            }
        }
        error_log("必須項目チェック完了");

        // メールアドレス検証
        if (!filter_var($clean['useremail'], FILTER_VALIDATE_EMAIL)) {
            error_log("send_contact_mails: メールアドレスが不正です");
            return false;
        }

        // タイムゾーンと文字コード設定（mbstringがある場合のみ）
        if (function_exists('mb_language')) {
            mb_language("Japanese");
        }
        if (function_exists('mb_internal_encoding')) {
            mb_internal_encoding("UTF-8");
        }
        date_default_timezone_set('Asia/Tokyo');

        // ユーザー向けメール本文
        $auto_reply_text = "この度は、お問い合わせ頂き誠にありがとうございます。\n";
        $auto_reply_text .= "下記の内容でお問い合わせを受け付けました。\n\n";
        $auto_reply_text .= "お問い合わせ日時：" . date("Y-m-d H:i") . "\n";
        $auto_reply_text .= "お名前：" . $clean['username'] . "\n";
        $auto_reply_text .= "フリガナ：" . $clean['userfurigana'] . "\n";
        $auto_reply_text .= "メールアドレス：" . $clean['useremail'] . "\n\n";
        $auto_reply_text .= "メッセージ：" . $clean['message'] . "\n\n";
        $auto_reply_text .= "※このメールは自動返信です。返信された場合は「high-fField@outlook.jp」に届きます。\n";
        $auto_reply_text .= "---------------------------------------------\n";
        $auto_reply_text .= "高田麻衣（UI/UXデザイナー・Webエンジニア）\n";
        $auto_reply_text .= "ポートフォリオサイト：https://www.mai-takada.com/studio/\n";
        $auto_reply_text .= "Email：high-fField@outlook.jp\n";
        $auto_reply_text .= "---------------------------------------------";

        // 管理者向けメール本文
        $admin_reply_text = "下記の内容でお問い合わせがありました。\n\n";
        $admin_reply_text .= "お問い合わせ日時：" . date("Y-m-d H:i") . "\n";
        $admin_reply_text .= "お名前：" . $clean['username'] . "\n";
        $admin_reply_text .= "フリガナ：" . $clean['userfurigana'] . "\n";
        $admin_reply_text .= "メールアドレス：" . $clean['useremail'] . "\n\n";
        $admin_reply_text .= "メッセージ：" . $clean['message'] . "\n";

        // 差出人名
        $from_name = function_exists('mb_encode_mimeheader')
            ? mb_encode_mimeheader("高田麻衣", "UTF-8", "B")
            : "高田麻衣";

        // ヘッダー設定
        $user_headers  = "From: 高田麻衣 <webform@mai-takada.com>\r\n";
        $user_headers .= "Reply-To: webform@mai-takada.com\r\n";
        $user_headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
        $user_headers .= "Content-Transfer-Encoding: 8bit\r\n";
        $user_headers .= "X-Mailer: PHP/" . phpversion();

        $admin_headers  = "From: {$from_name} <no-reply@mai-takada.com>\r\n";
        $admin_headers .= "Reply-To: " . $clean['useremail'] . "\r\n";
        $admin_headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
        $admin_headers .= "Content-Transfer-Encoding: 8bit\r\n";
        $admin_headers .= "X-Mailer: PHP/" . phpversion();

        // ユーザー宛メール
        error_log("ユーザー宛メール送信先: " . $clean['useremail']);
        $auto_sent  = wp_mail(
            $clean['useremail'],
            "【自動送信】Mai Takada Portfolio お問い合わせありがとうございます。",
            $auto_reply_text,
            $user_headers
        );

        error_log("wp_mail auto_sent: " .var_export($auto_sent, true));

        // 管理者宛メール
        error_log("管理者宛メール送信先: webform@mai-takada.com");
        $admin_sent = wp_mail(
            'webform@mai-takada.com',
            "【お問い合わせ通知】お問い合わせを受け付けました",
            $admin_reply_text,
            $admin_headers
        );

        error_log("wp_mail admin_sent: " . var_export($admin_sent, true));

        // mb_send_mail() の戻り値が false のときの詳細ログ
        if (!$auto_sent) {
            error_log("ユーザー宛メール送信失敗: wp_mail() が false を返しました");
        }
        if (!$admin_sent) {
            error_log("管理者宛メール送信失敗: wp_mail() が false を返しました");
        }

        // ログファイル書き込み（uploadsに保存）
        try {
            $log_path = WP_CONTENT_DIR . '/uploads/mail_log.txt';

            $log_message = "[" . date("Y-m-d H:i:s") . "] 管理者メール送信: " . ($admin_sent ? '成功' : '失敗') . "\n";
            file_put_contents($log_path, $log_message, FILE_APPEND);

            // ユーザー宛メールのログもファイルに記録（管理者だけでなく）
            $log_message_user = "[" . date("Y-m-d H:i:s") . "] ユーザーメール送信: " . ($auto_sent ? '成功' : '失敗') . "\n";
            file_put_contents($log_path, $log_message_user, FILE_APPEND);

            error_log("mail_log.txt に書き込み完了: " . $log_path);
        } catch (Exception $e) {
            error_log("ログ書き込みエラー: " . $e->getMessage());
        }

        // Notionへの送信命令
        if (function_exists('send_to_notion')) {
            error_log("Notionへの送信を開始します");
            send_to_notion(
                $clean['username'],
                $clean['userfurigana'],
                $clean['useremail'],
                $clean['message']
            );
        } else {
            error_log("Notion送信関数 send_to_notion が見つかりません。notion.phpが読み込まれているか確認してください。");
        }

        error_log("=== send_contact_mails() 終了 戻り値: " . (($auto_sent && $admin_sent) ? 'true' : 'false'));
        return ($auto_sent && $admin_sent);
    }
}
