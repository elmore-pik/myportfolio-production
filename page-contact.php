<!-- ヘッダーここから -->
<?php
/* Template Name: お問い合わせページ */
require_once get_template_directory() . '/functions/mail.php';
require_once get_template_directory() . '/functions/notion.php';
require_once get_template_directory() . '/functions/validation.php';
get_header();

// 変数の初期化
$clean = array();
$errors = array(); // エラーを格納する配列
$page_flag = 0; // デフォルトは入力画面

// ① まず先に「入力内容を $clean に保存」をやる！（POSTを空にする前に！）
if (!empty($_POST)) {
    foreach ($_POST as $key => $value) {
        if (is_array($value)) {
            // 配列の場合は implode で文字列化するか、個別に処理
            $clean[$key] = implode(',', array_map('sanitize_text_field', $value));
        } else {
            $clean[$key] = sanitize_text_field($value);
        }
    }
}

// ② 次に「画面遷移の判定」をやる！
if (!empty($_POST['btn_confirm'])) {
    // 1. 確認ボタンが押されたら、まずはバリデーションを実行！
    $errors = validate_contact_form(
        $_POST['username'] ?? '',
        $_POST['userfurigana'] ?? '',
        $_POST['useremail'] ?? '',
        $_POST['message'] ?? ''
    );

     // 2. エラーがなければ確認画面(1)へ、あれば入力画面(0)のままにする
     if (empty($errors)) {
        $page_flag = 1; // 確認画面へ
     } else {
        $page_flag = 0; // 入力画面でエラー表示
     }
} elseif (!empty($_POST['btn_submit'])) {
    // 送信は functions.php が行う。ここに来るのは失敗した時だけ
    $errors = $_POST['errors'] ?? array('mail' => '送信できませんでした。もう一度お試しください。');
    $page_flag = 1; // 確認画面に戻す
} elseif (!empty($_POST['btn_back'])) {
    $page_flag = 0; // 戻るボタンが押されたら入力画面へ
} else {
    // 最初の表示（GETなど）
    $page_flag = 0;
}

// ④ 送信に成功すると ?page_flag=2 のURLに移動してくる
if (isset($_GET['page_flag']) && $_GET['page_flag'] === '2') {
    $page_flag = 2;
}

// ⑤ 最後に「送信完了した時だけ」POSTを空にする
if ($page_flag === 2) {
    $_POST = array();
}
?>

<!-- 主要コンテンツここから -->
   <main>
    <!-- お問い合わせフォームここから -->
      <section class="section-bottom container">
        <?php if ($page_flag === 0): ?>
         <!-- 入力画面ここから  -->
          <h2 class="heading">
              Form
          <span class="heading-sub">入力フォーム</span>
          </h2>

          <p class="contact-text">
              フリーランスとして、Webサイト制作・WordPress構築・UI/UXデザインなどの活動を行っています。<br>
               ポートフォリオサイトに関するご感想やご質問のほか、お仕事のご相談もお気軽にお問い合わせくださいませ。<br>
               下記フォームより、わかる範囲でご記入いただければ幸いです。必須項目はご記入をお願いいたします。
          </p>

          <!-- formタグにnovalidate属性を追加して、ブラウザの組み込みバリデーションを無効 -->
          <form action="" method="post" novalidate>
              <!-- WordPress nonce hidden -->
              <?php wp_nonce_field('contact_form_action', 'contact_form_nonce'); ?>

              <div class="contact-box__list small-bottom">
                  <dl class="contact-box__item">
                      <dt class="contact-box__header">
                      <label for="username">
                          お名前
                          <span class="required">必須</span>
                      </label>
                      </dt>
                      <dd>
                      <p>
                          <input id="username" class="username" type="text" name="username" autocomplete="name" value="<?php echo esc_attr($clean['username'] ?? ''); ?>" placeholder="例）山田太郎">
                      </p>
                      <!-- エラーがあったら処理を実行ここから -->
                      <?php if (!empty($errors['username'])): ?>
                          <p class="error"><?php echo esc_html($errors['username']); ?></p>
                      <?php endif; ?>
                      <!-- エラーがあったら処理を実行ここまで -->
                      </dd>
                  </dl>
                  <dl class="contact-box__item">
                  <dt class="contact-box__header">
                      <label for="userfurigana">
                      フリガナ
                      <span class="required">必須</span>
                      </label>
                  </dt>
                  <dd>
                      <p>
                      <input id="userfurigana" class="userfurigana" type="text" name="userfurigana" autocomplete="given-name" value="<?php echo esc_attr($clean['userfurigana'] ?? ''); ?>" placeholder="例）ヤマダタロウ">
                      </p>
                      <!-- エラーがあったら処理を実行ここから -->
                      <?php if (!empty($errors['userfurigana'])): ?>
                          <p class="error"><?php echo esc_html($errors['userfurigana']); ?></p>
                      <?php endif; ?>
                      <!-- エラーがあったら処理を実行ここまで -->
                  </dd>
                  </dl>
                  <dl class="contact-box__item">
                  <dt class="contact-box__header">
                      <label for="useremail">
                      メールアドレス
                      <span class="required">必須</span>
                      </label>
                  </dt>
                  <dd>
                      <p>
                      <input id="useremail" class="useremail" type="email" name="useremail" autocomplete="email" value="<?php echo esc_attr($clean['useremail'] ?? ''); ?>" placeholder="例）yamada163@sample.com">
                      </p>
                      <!-- エラーがあったら処理を実行ここまで -->
                      <?php if (!empty($errors['useremail'])): ?>
                          <p class="error"><?php echo esc_html($errors['useremail']); ?></p>
                      <?php endif; ?>
                      <!-- エラーがあったら処理を実行ここまで -->
                  </dd>
                  </dl>
                  <dl class="contact-box__item">
                      <dt class="contact-box__header">
                          <label for="message">
                          メッセージ
                          <span class="required">必須</span>
                          </label>
                      </dt>
                      <dd>
                          <p>具体的な内容を300字以内にご入力ください。</p>
                          <textarea id="message" name="message" rows="10"><?php echo esc_textarea($clean['message'] ?? ''); ?></textarea>
                          あと<span id="textmax">300</span>字

                          <!-- エラーがあったら処理を実行ここから -->
                          <?php if (!empty($errors['message'])): ?>
                              <p class="error"><?php echo esc_html($errors['message']); ?></p>
                          <?php endif; ?>
                          <!-- エラーがあったら処理を実行ここまで -->
                      </dd>
                  </dl>
              </div>

               <div class="input-box">
                    <input class="green-btn" type="submit" name="btn_confirm" value="確認する">
                </div>
            </form>
            <!-- 入力画面ここまで -->
        <?php elseif ($page_flag === 1): ?>
            <!-- 確認画面ここから -->
            <h2 class="heading">
                Confirm
                <span class="heading-sub">入力内容の確認</span>
            </h2>
            <p class="contact-text">
                以下はお問い合わせフォームに入力された内容となっています。<br>
                ご確認の上、「送信する」ボタンを押してください。
            </p>

            <form id="contact-form" action="" method="post">
             <!-- WordPress nonce hidden -->
                <?php wp_nonce_field('contact_form_action', 'contact_form_nonce'); ?>

                        <div class="contact-box__list small-bottom">
                            <dl class="contact-box__item">
                                <dt class="contact-box__header">お名前</dt>
                                <dd><p><?php echo esc_html($clean['username'] ?? ''); ?></p></dd>
                            </dl>
                            <dl class="contact-box__item">
                                <dt class="contact-box__header">フリガナ</dt>
                                <dd><p><?php echo esc_html($clean['userfurigana'] ?? ''); ?></p></dd>
                            </dl>
                            <dl class="contact-box__item">
                                <dt class="contact-box__header">メールアドレス</dt>
                                <dd><p><?php echo esc_html($clean['useremail'] ?? ''); ?></p></dd>
                            </dl>
                            <dl class="contact-box__item">
                                <dt class="contact-box__header">メッセージ</dt>
                                <dd><p><?php echo nl2br(esc_html($clean['message'] ?? '')); ?></p></dd>
                            </dl>
                        </div>

                        <!-- 送信エラーの表示 -->
                        <?php foreach ($errors as $error): ?>
                            <p class="error"><?php echo esc_html($error); ?></p>
                        <?php endforeach; ?>

                        <!-- Turnstileの認証欄 -->
                        <div class="cf-turnstile" data-sitekey="0x4AAAAAAFntwuDKEbnAtBqA"></div>

                        <!-- ボタン部分 -->
                        <div class="confirm-box">
                            <input class="gray-btn" type="submit" name="btn_back" value="戻る">
                            <input class="red-btn" type="submit" name="btn_submit" value="送信する">
                        </div>

                        <!-- 入力値 hidden -->
                        <input type="hidden" name="username" value="<?php echo esc_attr($clean['username'] ?? ''); ?>">
                        <input type="hidden" name="userfurigana" value="<?php echo esc_attr($clean['userfurigana'] ?? ''); ?>">
                        <input type="hidden" name="useremail" value="<?php echo esc_attr($clean['useremail'] ?? ''); ?>">
                        <input type="hidden" name="message" value="<?php echo esc_attr($clean['message'] ?? ''); ?>">
                </form>
                <!-- 確認画面ここまで  -->
        <?php elseif ($page_flag === 2): ?>
            <!-- 送信完了ここから -->
                <h2 class="heading">
                     Send
                    <span class="heading-sub">送信完了</span>
                </h2>
                        <p class="contact-text">
                            お問い合わせいただきありがとうございます。<br>
                            お問い合わせ内容は、ご入力いただいたメールアドレス宛に確認メールをお送りしています。<br>
                            メールが届かない場合は、入力されたメールアドレスが誤っている可能性があります。<br>
                            お問い合わせいただいた内容につきましては、近日中にお返事させていただきます。<br>
                            なお、この確認メールに返信された場合は「high-fField@outlook.jp」宛に届きますので、あらかじめご了承ください。
                        </p>
                        
                <div class="more-btn">
                    <a href="<?php echo esc_url(home_url('/')); ?>">トップページへ戻る</a>
                </div>
            <!-- 送信完了ここまで -->
        <?php endif; ?>
      </section>
    <!-- お問い合わせフォームここまで -->
   </main>
  <!-- 主要コンテンツここまで -->

  <!-- フーターここから -->
<?php get_footer(); ?>
<!-- フッターここまで -->
  