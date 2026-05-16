<?php
// Notion APIに送信する関数
if (!function_exists('send_to_notion')) {
  function send_to_notion($username, $userfurigana, $useremail, $message) {
    $token = trim(NOTION_API_TOKEN); // wp-config.phpで定義した定義
    $database_id = trim(NOTION_DATABASE_ID); // データベースID

    // デバッグ処理
    error_log("Using Notion DB ID: " . $database_id);

    // 設定チェック
    if (!$token || !$database_id) {
      error_log("Notion API設定が未定義です");
      return false;
    }

    // 送信データ（payload）の作成
    $payload = [
        'parent' => ['database_id' => $database_id],
        'properties' => [
            '名前' => ['title' => [['text' => ['content' => $username]]]],
            'フリガナ' => ['rich_text' => [['text' => ['content' => $userfurigana]]]],
            'メール' => ['email' => $useremail],
            'メッセージ' => ['rich_text' => [['text' => ['content' => $message]]]],
            '日時' => ['date' => ['start' => date('c')]],
            // ステータス列に「未対応」が存在する場合のみ有効化
            'ステータス' => [
              'multi_select' => [
                ['name' => '未対応']
            ]
          ]
        ]
    ];

    // APIリクエスト
    $response = wp_remote_post('https://api.notion.com/v1/pages', [
      'headers' => [
        'Authorization' => 'Bearer ' . $token,
        'Content-Type' => 'application/json',
        'Notion-Version' => '2022-06-28'
      ],
      'body' => json_encode($payload, JSON_UNESCAPED_UNICODE),
      'timeout' => 20 // タイムアウトを20秒に延長
    ]);

    // エラーチェック
    if (is_wp_error($response)) {
      error_log("Notion API送信失敗: " . $response->get_error_message());
      return false;
    }

    // レスポンス処理
    $status = wp_remote_retrieve_response_code($response);
    $body = wp_remote_retrieve_body($response);
    error_log("Notion HTTP Status: " . $status);
    error_log("Notion Raw Body: " . $body);
    $result = json_decode($body, true);
    error_log("Notion API Result: " . print_r($result, true));

    // 成功・失敗判定
    if (!empty($result['id'])) {
      error_log("Notionページ作成成功: " . $result['id']);
    }

    if (isset($result['object']) && $result['object'] === 'error') {
      error_log("Notion APIエラー: " . $result['message']);
      return false;
    }

    // 正常終了
    return true;
  }
}