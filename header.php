<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <!-- Google Fontsの読み込高速化 -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

  <?php
    $favicon_id = get_option('site_icon');
    if ($favicon_id) {
      $favicon_url = wp_get_attachment_url($favicon_id);
      echo '<link rel="icon" href="' . esc_url($favicon_url) . '" sizes="32x32">';
    }
  ?>

  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
  <?php wp_body_open(); ?>
  <!-- ヘッダーここから -->
   <header>
    <div class="header-box container">
      <!-- ロゴマークここから -->
      <h1 class="logo">
        <a href="<?php echo home_url(); ?>"><img src="<?php echo esc_url(get_theme_file_uri('/assets/images/logo.svg')); ?>" alt="高田麻衣ポートフォリオサイト（WEBデザイナー）のロゴマーク"></a>
      </h1>
      <!-- ロゴマークここまで -->
  
      <!-- ナビゲーションここから -->
      <nav class="nav-box">
        <?php
          wp_nav_menu(
              array(
                  'theme_location' => 'global-nav',
                  'container' => false, //自動生成される<div＞を削除
                  'menu_class' => 'nav-list',
                  'fallback_cb' => false //メニューが設定されていない場合のデフォルトを無効化
              )
          );
        ?>
      </nav>
      <!-- ナビゲーションここまで -->
  
      <!-- ハンバーガーボタンここから -->
       <button class="openbtn" aria-label="メニューを開く">
          <span class="openbtn-border"></span>
          <span class="openbtn-border"></span>
          <span class="openbtn-border"></span>
       </button>
      <!-- ハンバーガーボタンここまで -->
    </div>
   </header>
   <!-- ヘッダーここまで -->

  <!-- ハンバーガーメニューここから -->
  <nav id="gnav">
        <?php
          wp_nav_menu(
              array(
                  'theme_location' => 'hamburger-menu', //WordPressのメニューを適用
                  'container' => 'false', //自動生成される <div> を削除
                  'menu_class' => 'gnav-list', //元の HTML と同じクラス名にする
                  'fallback_cb' => false //メニューが設定されていない場合のデフォルト出力を無効化
              )
          );
        ?>
  </nav>
  <!-- ハンバーガーメニューここまで -->

  <?php
    // フロントページ（トップ）ではなく、かつスラッグが 'home' でもない場合、
    // あるいは 404エラーの場合にのみ、タイトルボックスを表示する
    if ((!is_front_page() && !is_page('home')) || is_tag() || isset($_GET['post_tag']) || is_archive() || is_404()) :
  ?>
    <div class="title-box">
        <div class="title-box__inner container">
            <?php
                  //ページ情報を配列で管理
                  $titles = [
                    'about'           => ['About', '私について'],
                    'works'           => ['Works', '制作物'],
                    'blog'            => ['Blog', 'ブログ'],
                    'contact'         => ['Contact', 'お問い合わせ'],
                    'privacy-policy'  => ['Privacy Policy', 'プライバシーポリシー'],
                    'sitemap'         => ['Sitemap', 'サイトマップ']
                  ];

                  //初期値
                  $main_title = get_the_title();
                  $sub_title = '';

                  //条件判定
                  if (is_page(array_keys($titles))) {
                    $slug = get_post_field('post_name', get_the_ID());
                      if (isset($titles[$slug])) {
                        $main_title = $titles[$slug][0];
                        $sub_title = $titles[$slug][1];
                      }
                  } elseif (is_post_type_archive('works') || is_singular('works')) {
                    $main_title = $titles['works'][0];
                    $sub_title = $titles['works'][1];
                  } elseif (is_post_type_archive('blog') || is_singular('blog')) {
                    $main_title = $titles['blog'][0]; // Blog
                    $sub_title = $titles['blog'][1]; // ブログ
                  } elseif (is_tag() || isset($_GET['post_tag'])) {
                    if (isset($_GET['post_tag'])) {
                      $term = get_term_by('slug', sanitize_text_field(wp_unslash($_GET['post_tag'])), 'post_tag');
                    } else {
                      $term = get_queried_object();
                    }
                    $main_title = 'Tag';
                    $sub_title = $term ? 'タグ: ' . $term->name : '';
                  } elseif (is_404()) {
                    $main_title = '404 ERROR';
                    $sub_title = '404エラー';
                  }

                  //タイトル出力（ループの外で１回だけ）
                  echo '<h1 class="heading white-heading">' . esc_html($main_title);
                  if (!empty($sub_title)) {
                    echo '<span class="heading-sub">' . esc_html($sub_title) . '</span>';
                  }
                  echo '</h1>';
            ?>
        </div>
    </div>

    <!-- パンくずリストここから -->
   <div class="breadcrumb-box container">
    <?php custom_breadcrumb(); ?>
  </div>
  <!-- パンくずリストここまで -->
  <?php endif; ?>