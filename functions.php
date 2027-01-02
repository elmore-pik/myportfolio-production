<?php
// 外部ファイルの読み込み

use Rowbot\URL\Component\TupleOrigin;

require_once get_template_directory() . '/functions/notion.php'; // 外部連携
require_once get_template_directory() . '/functions/mail.php'; // メール送信
require_once get_template_directory() . '/functions/validation.php'; // 入力チェック

// CSS・JSの読み込み設定
function enqueue_theme_assets() {
  // Google Fonts
  wp_enqueue_style('googlefonts','https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0');

  // --- CSS群（すべて自動バージョン管理に変更）---
  wp_enqueue_style('reset_style', get_template_directory_uri() . '/assets/css/reset.css', [], filemtime(get_template_directory() . '/assets/css/reset.css'));
  wp_enqueue_style('main_style', get_template_directory_uri() . '/assets/css/style.css', ['reset_style'], filemtime(get_template_directory() . '/assets/css/style.css'));
  wp_enqueue_style('menu_style', get_template_directory_uri() . '/assets/css/menu.css', ['main_style'], filemtime(get_template_directory() . '/assets/css/menu.css'));
  wp_enqueue_style('page_style', get_template_directory_uri() . '/assets/css/page.css', ['main_style'], filemtime(get_template_directory() . '/assets/css/page.css'));
  
  // blog.css を条件付き
    if (
        is_singular('blog') ||
        is_post_type_archive('blog') ||
        is_front_page() ||
        (isset($_GET['post_type']) && $_GET['post_type'] === 'blog') || // URLにblog指定がある時
        is_tag() ||
        is_date() ||
        is_search()
        ) {
            wp_enqueue_style(
                'blog_style',
                get_template_directory_uri() . '/assets/css/blog.css',
                ['main_style'],
                filemtime(get_template_directory() . '/assets/css/blog.css')

        );
    }

  if (!is_admin()) {
      wp_deregister_script('jquery');
        wp_enqueue_script('jquery', 'https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js', [], '3.7.1', true);

        // 共通JS（バージョンを自動更新）
        wp_enqueue_script('lunabel-common-js', get_template_directory_uri() . '/assets/js/common.js', ['jquery'], filemtime(get_template_directory() . '/assets/js/common.js'), true);

        // --- Blog関連ページの場合のみ blog.js　を読み込む ---
        if (is_singular('blog') || is_post_type_archive('blog') || is_front_page() || is_tag() || is_date() || is_search()) {
            wp_enqueue_script('lunabel-blog-js', get_template_directory_uri() . '/assets/js/blog.js', ['jquery'], filemtime(get_template_directory() . '/assets/js/blog.js'), true);
        }
        
        // --- Works関連ページの場合のみ works.js　を読み込む ---
        if (is_singular('works') || is_post_type_archive('works')) {
            // sticky-sidebarはWorksで使うのでここで読み込む
            wp_enqueue_script('sticky-sidebar', 'https://cdn.jsdelivr.net/npm/sticky-sidebar@3.3.1/dist/jquery.sticky-sidebar.min.js', ['jquery'], '3.3.1', true);
            wp_enqueue_script('lunabel-works-js', get_template_directory_uri() . '/assets/js/works.js', ['jquery', 'sticky-sidebar'], filemtime(get_template_directory() . '/assets/js/works.js'), true);
        }

        // --- Contact関連ページの場合のみ contact-form.js　を読み込む（バージョンを自動更新に変更） ---
        if (is_page('contact')) {
            wp_enqueue_script('lunabel-contact-form-js', get_template_directory_uri() . '/assets/js/contact-form.js', ['jquery'], filemtime(get_template_directory() . '/assets/js/contact-form.js'), true);
        }
  }
}

add_action('wp_enqueue_scripts', 'enqueue_theme_assets');

// テーマの基本設定（アイキャッチ・メニュー）
function mai_theme_setup() {
  // titleタグのサポート
  add_theme_support('title-tag');
  
  // アイキャッチ画像（サムネイル）のサポート
  add_theme_support('post-thumbnails', array('post', 'page', 'works', 'blog'));

  // カスタム投稿タイプ "works" に確実にサムネイルを適用
  add_post_type_support('works', 'thumbnail');
  add_post_type_support('blog', 'thumbnail');

  // カスタマイズサイズのサムネイルを追加
  add_image_size('works-thumbnail', 600, 300, true);
  
  // メニューの登録
  register_nav_menus(
    array(
      'global-nav' => 'グローバルナビゲーション',
      'hamburger-menu' => 'ハンバーガーメニュー',
      'footer-menu' => 'フッターメニュー',
      'header-menu' => 'ヘッダーメニュー'
      )
    );
}
add_action('after_setup_theme', 'mai_theme_setup');

// メニュークラスの追加の設定
function add_nav_classes_on_li($classes, $item, $args) {
  if ($args->theme_location == 'global-nav') {
    $classes[] = 'nav-list__item';
  } elseif ($args->theme_location == 'hamburger-menu') {
    $classes[] = 'gnav-list__item';
  }
  return $classes;
}
add_filter('nav_menu_css_class', 'add_nav_classes_on_li', 1, 3);

// カスタム投稿タイプ・タクソノミー登録
function register_custom_post_types_and_taxonomies() {
  //投稿タイプの登録
  $post_types = array(
    'works' => array(
      'name' => 'Works',
      'singular_name' => 'Work',
        'slug' => 'works'
    )
  );

  foreach ($post_types as $type => $data) {
    register_post_type($type, array(
      'labels' => array(
        'name' => __($data['name'], 'mai-takada-portfolio'),
        'singular_name' => __($data['singular_name'], 'mai-takada-portfolio')
      ),
      'public' => true,
      'has_archive' => true,
      'rewrite' => array('slug' => $data['slug'], 'with_front' => true),
         'supports' => array('title', 'editor', 'thumbnail', 'custom-fields', 'excerpt', 'taxonomy'),
         'taxonomies' => array('category', 'post_tag'),
         'show_in_rest' => true,
         'rest_base' => $type, //REST APIのエンドポイントを明示
         'rest_controller_class' => 'WP_REST_Posts_Controller', //RESTコントローラーを指定
         'menu_position' => 5,
         'menu_icon' => 'dashicons-portfolio',
         'show_ui' => true,
         'show_in_menu' => true,
         'publicly_queryable' => true,
         'exclude_from_search' => false,
         'capability_type' => 'post',
         'hierarchical' => false
        ));
      }
      
      
      // タクソノミー（カテゴリー・タグ）を全投稿タイプに紐付け
      register_taxonomy('category', array('post', 'works', 'fujiokan', 'it_totsuka', 'portfolio'), array(
        'hierarchical' => true,
        'label' => 'カテゴリー',
        'show_ui' => true,
        'show_in_rest' => true,
        'show_admin_column' => true,
        'rest_base' => 'categories',
        'rest_controller_class' => 'WP_REST_Terms_Controller'
      ));
      
      register_taxonomy('post_tag', array('post', 'works', 'fujiokan', 'it_totsuka', 'portfolio'), array(
        'hierarchical' => false,
        'label' => 'タグ',
        'show_ui' => true,
        'show_in_rest' => true,
        'show_admin_column' => true,
        'rest_base' => 'tags',
        'rest_controller_class' => 'WP_REST_Terms_Controller',
        'rewrite' => array('slug' => 'tag'),
  ));
}
add_action('init', 'register_custom_post_types_and_taxonomies', 10);

// タクソノミー登録
add_action('init', function() {
  register_taxonomy_for_object_type('category', 'works');
  register_taxonomy_for_object_type('post_tag', 'works');
});

// Gutenbergをカスタム投稿タイプに強制的に有効化
add_filter('use_block_editor_for_post_type', function($use_block_editor, $post_type) {
  $custom_types = array('works', 'fujiokan', 'it_totsuka', 'portfolio');
  if (in_array($post_type, $custom_types)) return true;
  return $use_block_editor;
}, 10, 2);

// 投稿タイプ "works" にカテゴリー・タグを関連付ける
add_action('after_setup_theme', function() {
  $post_types = array('works', 'fujiokan', 'it_totsuka', 'portfolio');
  foreach ($post_types as $type) {
    register_taxonomy_for_object_type('category', $type);
    register_taxonomy_for_object_type('post_tag', $type);
  }
});

// taxonomyのUIを明示的に追加する
add_action('add_meta_boxes', function() {
    $custom_types = array('works', 'fujiokan', 'it_totsuka', 'portfolio');
    foreach ($custom_types as $type) {
      add_meta_box('categorydiv', 'カテゴリー', 'post_categories_meta_box', $type, 'side', 'default');
      add_meta_box('tagsdiv-post_tag', 'タグ', 'post_tags_meta_box', $type, 'side', 'default');
    }
});
  
//初回設定時のみ実行
add_action('after_switch_theme', function() {
    flush_rewrite_rules();
});
  
// パンくずリストを表示する関数を定義
function custom_breadcrumb() {
  // 1. トップページでは表示しない
    if (is_front_page()) return;

      echo '<ul class="breadcrumb-box__list">';
      echo '<li><a href="' . home_url() . '">Home</a></li>';

      $post_type = get_post_type();

      // 2. 検索結果ページ（Blog内検索の結果として表示）
      if (is_search()) {
        echo '<li><a href="' . get_post_type_archive_link('blog') . '">Blog</a></li>';
        echo '<li>検索 : ' . get_search_query() . '</li>';
      }

      // 3. 404ページ
      elseif (is_404()) {
        echo '<li>ページが見つかりません</li>';
      }

      // 4. 固定ページ
      elseif (is_page()) {
          echo '<li>' . esc_html(get_the_title()) . '</li>';

      }
  
      // 5. タグ、月別アーカイブ（サイドバーから飛ぶBlog関連ページ）
      elseif (is_tag() || is_date() || isset($_GET['post_tag'])) {
        echo '<li><a href="' . get_post_type_archive_link('blog') . '">Blog</a></li>';

        if (isset($_GET['post_tag'])) {
            // URLの ?post_tag=xxx からタグ情報を取得
            $term = get_term_by('slug', $_GET['post_tag'], 'post_tag');
            $tag_name = $term ? $term->name : $_GET['post_tag'];
            echo '<li>' . esc_html($tag_name) . '</li>';
        } elseif (is_tag()) {
            echo '<li>' . single_tag_title('', false) . '</li>';
        } else {
            echo '<li>' . get_the_date('Y年n月') . '</li>';
        }
      }

      // 6. 記事詳細ページ
      elseif (is_singular()) {
        if ($post_type === 'blog') {
             echo '<li><a href="' . get_post_type_archive_link('blog') . '">Blog</a></li>';
        } elseif ($post_type === 'works') {
             echo '<li><a href="' . get_post_type_archive_link('works') . '">Works</a></li>';
        } elseif ($post_type === 'post') {
            $categories = get_the_category();
            if (!empty($categories)) {
                $cat = $categories[0];
                echo '<li><a href="' . get_category_link($cat->term_id) . '">' . esc_html($cat->name) . '</a></li>';
            }
        }
        echo '<li>' . esc_html(get_the_title()) . '</li>';
      }
      
    // 7. Blog一覧やWorks一覧そのもの
    elseif (is_post_type_archive()) {
       echo '<li>' . post_type_archive_title('', false) . '</li>';
    }

    echo '</ul>';
}

// 構造化データ（JSON-LD）でSEO強化
add_action('wp_head', 'add_breadcrumb_json_ld');
function add_breadcrumb_json_ld() {
  if (is_front_page()) return;

   $breadcrumbs = [];
   $position = 1;

  // 1. Homeを追加
    $breadcrumbs[] = [
        '@type' => 'ListItem',
        'position' => $position++,
        'name' => 'Home',
        'item' => home_url()
    ];

    // 2. 「Blog」または「Works」の中間層判定
    $post_type = get_post_type();

    // Blogに関連するページ（検索・タグ・月別・詳細）の場合、中間層に「Blog」を入れる
    if (is_search() || is_tag() || is_date() || is_singular('blog') || isset($_GET['post_tag'])) {
        $breadcrumbs[] = [
            '@type' => 'ListItem',
            'position' => $position++,
            'name' => 'Blog',
            'item' => get_post_type_archive_link('blog')
        ];
    }
    // Worksの詳細ページの場合、中間層に「Works」を入れる
    elseif (is_singular('works')) {
        $breadcrumbs[] = [
            '@type' => 'ListItem',
            'position' => $position++,
            'name' => 'Works',
            'item' => get_post_type_archive_link('works')
        ];
    }

    // 3. 現在のページ名を決定
    if (is_search()) {
        $name = '検索 : ' . get_search_query(false);
        $url = add_query_arg(['s' => rawurlencode(get_search_query(false)), 'post_type' => 'blog'], home_url('/'));
    } elseif (isset($_GET['post_tag'])) {
        $slug = sanitize_text_field(wp_unslash($_GET['post_tag']));
        $term = get_term_by('slug', $slug, 'post_tag');
        $name = $term ? $term->name : $slug;
        $url = add_query_arg(['post_tag' => rawurlencode($slug), 'post_type' => 'blog'], home_url('/'));
    } elseif (is_tag()) {
        $name = single_tag_title('', false);
        $url = get_tag_link(get_queried_object_id());
    } elseif (is_date()) {
        $name = get_the_date('Y年n月');
        $url = get_month_link(get_query_var('year'), get_query_var('monthnum'));
    } elseif (is_post_type_archive()) {
        $name = post_type_archive_title('', false);
        $url = get_post_type_archive_link($post_type);
    } elseif (is_404()) {
        $name = 'ページが見つかりません';
        $url = home_url('/404');
    } else {
        $name = get_the_title();
        $url = get_permalink();
    }



    // 4. 現在のページを最後に追加（アーカイブ一覧そのもの以外）
    if (!is_post_type_archive('blog') && !is_post_type_archive('works')) {
         $breadcrumbs[] = [
            '@type' => 'ListItem',
            'position' => $position++,
            'name' => $name,
            'item' => $url
        ];
    }

    echo '<script type="application/ld+json">' . json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => $breadcrumbs
    ], JSON_HEX_TAG | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>';
}

// 絵文字機能の無効化コード
function disable_wp_emojis() {
  remove_action('wp_head', 'print_emoji_detection_script', 7);
  remove_action('wp_print_styles', 'print_emoji_styles');
  remove_action('admin_print_scripts', 'print_emoji_detection_script');
  remove_action('admin_print_styles', 'print_emoji_styles');
  remove_filter('the_content_feed', 'wp_staticize_emoji');
  remove_filter('comment_text_rss', 'wp_staticize_emoji');
  remove_filter('wp_mail', 'wp_staticize_emoji_for_email');
}
add_action('init', 'disable_wp_emojis');

// カスタム投稿タイプblogを登録
function create_blog_post_type() {
  register_post_type('blog',
  array(
    'labels' => array(
      'name' => 'Blog',
      'singular_name' => 'ブログ記事'
        ),
        'public' => true,
        'publicly_queryable' => true,
        'has_archive' => true,
        'menu_position' => 6,
        'supports' => array('title', 'editor', 'thumbnail', 'excerpt', 'custom-fields'),
        'rewrite' => array('slug' => 'blog'),
        'show_in_rest' => true,
        'taxonomies' => array('post_tag')
        )
      );
    }
add_action('init', 'create_blog_post_type');

function attach_taxonomies_to_blog() {
  register_taxonomy_for_object_type('post_tag', 'blog');
}
add_action('init', 'attach_taxonomies_to_blog');

add_filter( 'big_image_size_threshold', '__return_false' );

// テンプレート強制指定（Works, Blog, 各種アーカイブ用）
add_action('template_include', function($template) {
    if (is_admin()) return $template;

    // 1. Works詳細
    if (is_singular('works')) {
        $new_template = locate_template(array('single-works.php'));
        if ($new_template) return $new_template;
    }

    // 2. Blog関連（詳細ページ）
    if (is_singular('blog')) {
        $new_template = locate_template(array('single-blog.php'));
        if ($new_template) return $new_template;
    }

    // 3. タグページは tag.php を使う
    if (is_tag()) { // 今がタグページなら
      $tag_template = locate_template(array('tag.php')); // テーマ内の tag.php を探して
      if ($tag_template) return $tag_template;
    }

    // 4. Blog関連（一覧・タグ・日付・検索）
    // URLに post_type=blog があるか、blogのアーカイブページである場合
    if ((isset($_GET['post_type']) && $_GET['post_type'] === 'blog') || is_post_type_archive('blog')) {
        $blog_archive = locate_template(array('archive-blog.php'));
        if ($blog_archive) return $blog_archive;
    }

    return $template;
});

// 安全ラッパー: Notion連携
if (!function_exists('safe_send_to_notion')) {
  function safe_send_to_notion(array $clean) {
    // error_log('[contact] notion: function entered, clean=' . print_r($clean, true));
    if (!defined('NOTION_API_TOKEN') || !defined('NOTION_DATABASE_ID') || !NOTION_API_TOKEN || !NOTION_DATABASE_ID) {
      error_log('[contact] notion: constants missing, skip');
      return false;
    }

    // 定数チェックログ
    error_log('[contact] notion: constants check -> token=' . (NOTION_API_TOKEN ? 'set' : 'empty') .
              ', db_id=' . (NOTION_DATABASE_ID ? 'set' : 'empty'));

    $url = "https://api.notion.com/v1/pages";
    $headers = [
        'Authorization'   => 'Bearer ' . NOTION_API_TOKEN,
        'Content-Type'    => 'application/json',
        'Notion-Version'  => '2022-06-28',
    ];

    $body = [
        'parent'  => ['database_id' => NOTION_DATABASE_ID],
        'properties'  =>  [
            '名前'  =>  ['title' => [['text' => ['content' => $clean['username'] ?? '']]]],
            'フリガナ'  => ['rich_text' => [['text' => ['content' => $clean['userfurigana'] ?? '']]]],
            'メール' => ['email' => $clean['useremail'] ?? ''],
            'メッセージ' => ['rich_text' => [['text' => ['content' => $clean['message'] ?? '']]]],
            '日時' => ['date' => ['start' => date('c')]], // ISO8601形式で現在日時をセット
            'ステータス' => ['multi_select' => [['name' => '未対応']]], // ステータスを「未対応」に
      ],
    ];

    $response = wp_remote_post($url, [
        'headers' => $headers,
        'body'    => wp_json_encode($body),
        'timeout' => 10,
    ]);

    if (is_wp_error($response)) {
      error_log('[contact] notion: transport error -> ' . $response->get_error_message());
      return false;
    }

    // レスポンス受信後の詳細ログ強化
    $code = wp_remote_retrieve_response_code($response);
    $body_raw = wp_remote_retrieve_body($response);
    if ($code >= 200 && $code < 300) {
      error_log('[contact] notion: success, code=' . $code);
      return true;
    } else {
      error_log('[contact] notion: failed, code=' . $code . ' body=' . $body_raw);
      $body_json = json_decode($body_raw, true);
      if (is_array($body_json)) {
        error_log('[contact] notion: parsed error -> ' . print_r($body_json, true));
      }
      return false;
    }
  }
}

// お問い合わせフォーム送信処理フック（一本化）
add_action('template_redirect', function() {
  if (is_admin() || !is_page('contact')) return;
  if ($_SERVER['REQUEST_METHOD'] !== 'POST') return;

  // どのボタンが押されたか明示判定
  $pressed_confirm = !empty($_POST['btn_confirm']);
  $pressed_back    = !empty($_POST['btn_back']);
  $pressed_submit  = !empty($_POST['btn_submit']);

  error_log('[contact] POST keys: ' . implode(',', array_keys($_POST)));

  // 想定外のPOSTは無視（送信処理を絶対に走らせない）
  if (!$pressed_confirm && !$pressed_back && !$pressed_submit) {
    error_log('[contact] no known button -> skip processing');
    return;
  }

  error_log('[contact] template_redirect: start');

  $errors = [];
  $clean = [];

  // 共通サニタイズ関数
  $sanitize_post = function($src) {
    $out = [];
    foreach ($src as $key => $value) {
      $out[$key] = ($key === 'message')
      ? sanitize_textarea_field($value)
      : sanitize_text_field($value);
    }
    return $out;
  };

  // 確認ボタン
  if (!empty($_POST['btn_confirm'])) {
    error_log('[contact] confirm : received POST');

    // nonceチェック
    if (!isset($_POST['contact_form_nonce']) || !wp_verify_nonce($_POST['contact_form_nonce'], 'contact_form_action')) {
      error_log('[contact] confirm: nonce failed');
      $errors['nonce'] = '不正なアクセスです。もう一度入力してください。';
      $_POST['page_flag'] = 0;
      $_POST['errors'] = $errors;
      return;
    }

    // サニタイズ
    $clean = $sanitize_post($_POST);

    // バリデーション
    $errors = validate_contact_form(
        $clean['username'] ?? '',
        $clean['userfurigana'] ?? '',
        $clean['useremail'] ?? '',
        $clean['message'] ?? ''
    );
    error_log('[contact] confirm: validated, errors=' . print_r($errors, true));

    // 入力値保持
    $_POST['page_flag'] = empty($errors) ? 1 : 0;
    $_POST['errors']    = $errors;
    $_POST['username'] = $clean['username'] ?? '';
    $_POST['userfurigana'] = $clean['userfurigana'] ?? '';
    $_POST['useremail'] = $clean['useremail'] ?? '';
    $_POST['message'] = $clean['message'] ?? '';
        
    return;
  }
      
  // 戻るボタン
  if (!empty($_POST['btn_back'])) {
    error_log('[contact] back: received POST');
   
    // サニタイズ
    $clean = $sanitize_post($_POST);

    $_POST['page_flag'] = 0;
    // 入力値戻し
    $_POST['username'] = $clean['username'] ?? '';
    $_POST['userfurigana'] = $clean['userfurigana'] ?? '';
    $_POST['useremail'] = $clean['useremail'] ?? '';
    $_POST['message'] = $clean['message'] ?? '';
    return;
  }

    // 送信ボタン
    if (!empty($_POST['btn_submit'])) {
      error_log('[contact] submit: received POST, POST keys=' . implode(',', array_keys($_POST)));

      // nonceチェック
      if (!isset($_POST['contact_form_nonce']) || !wp_verify_nonce($_POST['contact_form_nonce'], 'contact_form_action')) {
          error_log('[contact] submit: nonce failed');
          $errors['nonce'] = '不正なアクセスです。もう一度入力してください。';
          $_POST['page_flag'] = 0;
          return;
      }

      // 送信時にTurnstileを確認する（必須）
      if (!verify_turnstile()) {
        error_log('[contact] submit: turnstile failed');
        $_POST['page_flag'] = 0;
        $_POST['errors'] = ['turnstile' => '認証に失敗しました。もう一度お試しください。'];
        return;
      }

      // サニタイズ
     $clean = $sanitize_post($_POST);

      // バリデーション
      $errors = validate_contact_form(
        $clean['username'] ?? '',
        $clean['userfurigana'] ?? '',
        $clean['useremail'] ?? '',
        $clean['message'] ?? ''
      );
      error_log('[contact] submit: validated');

        if (empty($errors)) {
            $sent = send_contact_mails($clean);
            if ($sent) {
              error_log('[contact] TEST: Notion連携ブロックに入りました');

              error_log('[contact] submit: before calling safe_send_to_notion'); // Notion呼び出し直前ログ
              $notion_ok = safe_send_to_notion($clean); // Notion呼び出し
              error_log('[contact] submit: safe_send_to_notion returned ' . var_export($notion_ok, true));  // Notion呼び出し

              // 完了画面へリダイレクト
              $redirect = get_permalink(get_page_by_path('contact')) . '?page_flag=2';
              error_log('[contact] redirect: ' . $redirect);
              wp_safe_redirect($redirect);
              exit;
            } else {
              $_POST['page_flag'] = 0; // 入力画面に戻す

              // エラーを画面へ返す
              error_log('[contact] submit: mail sending failed');
              $errors['mail'] = "メール送信に失敗しました。時間を置いて再度お試しください。";
              return;
            }
        } else {
          // バリデーションエラー時
          $_POST['page_flag'] = 0;
          $_POST['errors'] = $errors;

          // 入力値保持
          $_POST['username'] = $clean['username'] ?? '';
          $_POST['userfurigana'] = $clean['userfurigana'] ?? '';
          $_POST['useremail'] = $clean['useremail'] ?? '';
          $_POST['message'] = $clean['message'] ?? '';
          return;
        }
    }
    // 想定外のPOST
    error_log('[contact] submit: no known button, returning');
    return;
});

// wp_mail() が失敗したときの詳細ログ
add_action('wp_mail_failed', function ($wp_error) {
    error_log("=== wp_mail_failed ===");
    error_log("message: " . $wp_error->get_error_message());
    error_log("data: " . print_r($wp_error->get_error_data(), true));
});

// カスタム投稿 blog のタグ・アーカイブ・検索の制御
function fix_blog_archive_query($query) {
    // 管理画面やメインクエリ以外は無視
    if (is_admin() || ! $query->is_main_query()) {
        return;
    }

    // ?post_tag=xxxの場合
    if (isset($_GET['post_tag'])) {
      $query->set('post_type', array('blog'));
      $query->set('tag', sanitize_text_field(wp_unslash($_GET['post_tag'])));
      return;
    }

    // タグページの場合
    if ($query->is_tag()) {
      $query->set('post_type', array('blog'));
      return;
    }

    // post_type=blog の月別・カテゴリー
    if(isset($_GET['post_type']) && $_GET['post_type'] === 'blog') {
        // タグ、日付（アーカイブ）、検索、カテゴリーの表示対象を blog に限定する
        if (is_tag() || is_date() || is_search() || is_category()) {
            $query->set('post_type', 'blog');
        }
    }

    // 検索（タグ名も対象にする）
    if ($query->is_search()) {
      if (isset($_GET['post_type']) && $_GET['post_type'] === 'blog') {
        $query->set('post_type', 'blog');
      }
      add_filter('posts_join', 'search_join_tags', 10, 2);
      add_filter('posts_where', 'search_where_tags', 10, 2);
      add_filter('posts_groupby', 'search_groupby_tags', 10, 2);
    }
}
add_action('pre_get_posts', 'fix_blog_archive_query');

// SQLの結合（タグテーブルをJOIN）
function search_join_tags($join, $query) {
  global $wpdb;
  if (!$query->is_main_query() || !$query->is_search()) return $join;
  $join .= " LEFT JOIN {$wpdb->term_relationships} tr ON {$wpdb->posts}.ID = tr.object_id ";
  $join .= " LEFT JOIN {$wpdb->term_taxonomy} tt ON tr.term_taxonomy_id = tt.term_taxonomy_id ";
  $join .= " LEFT JOIN {$wpdb->terms} t ON tt.term_id = t.term_id ";
  return $join;
}

// SQLの検索条件（タイトル OR 本文 OR タグ名）
function search_where_tags($where, $query) {
  global $wpdb;
  if (!$query->is_main_query() || !$query->is_search()) return $where;
    if (get_search_query(false)) {
      $where = preg_replace(
        "/\(\s*{$wpdb->posts}\.post_title\s+LIKE\s+(\'[^\']+\')\s*\)/",
        "({$wpdb->posts}.post_title LIKE $1) OR (t.name LIKE $1)",
        $where
      );
    }
    return $where;
}

// グループ化（重複記事を除外）
function search_groupby_tags($groupby, $query) {
  global $wpdb;
  if (!$query->is_main_query() || !$query->is_search()) return $groupby;

  return empty($groupby) ? "{$wpdb->posts}.ID" : $groupby;
}

// Turnstile のスクリプトをお問い合わせページだけで読み込む
function enqueue_turnstile_script() {
  if (is_page('contact')) {
    wp_enqueue_script('cf-turnstile', 'https://challenges.cloudflare.com/turnstile/v0/api.js', [], null, true);
  }
}
add_action('wp_enqueue_scripts', 'enqueue_turnstile_script');

// Turnstile のトークンをサーバー側で確認する
function verify_turnstile() {
  // ① 引換券を受け取る
  $token = sanitize_text_field(wp_unslash($_POST['cf-turnstile-response'] ?? '')); // フォームから送られたトークンを取り出し、余分な文字を取り除きます。なければ空になります。

  // ② 準備を確認する
  if ($token === '') {
    error_log('[contact] turnstile: token empty');
    return false;
  }
  if (!defined('TURNSTILE_SECRET_KEY')) {
    error_log('[contact] turnstile: secret key not defined');
    return false;
  }

  // ③ Cloudflareに問い合わせる
  $response = wp_remote_post('https://challenges.cloudflare.com/turnstile/v0/siteverify', [
    'body'    => ['secret' => TURNSTILE_SECRET_KEY, 'response' => $token],
    'timeout' => 10,
  ]);
  if (is_wp_error($response)) {
    error_log('[contact] turnstile: ' . $response->get_error_message());
    return false;
  }

  // ④ 返事を判定する
  $result = json_decode(wp_remote_retrieve_body($response), true);
  if (empty($result['success'])) {
    error_log('[contact] turnstile errors: ' . implode(',', $result['error-codes'] ?? []));
    return false;
  }
  return true;
}