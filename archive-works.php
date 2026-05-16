<!-- ヘッダーここから -->
<?php
/*
Template Name: archive-works page
*/
get_header();
?>
<!-- ヘッダーここまで -->

<main>
     <?php
          // 任意の順番で表示したいカテゴリーのスラッグを指定
          // $desired_order = ['website', 'banner', 'web-app', 'dtp'];
          $desired_order = ['website', 'banner', 'dtp'];
          $all_categories = get_terms([
            'taxonomy' => 'category',
            'hide_empty' => false,
          ]);

          $categories = [];
          foreach ($desired_order as $slug) {
            foreach ($all_categories as $term) {
              if ($term->slug === $slug) {
                $categories[] = $term;
                break;
              }
            }
          }
        ?>

      <section class="section-bottom container">
        <h1 class="heading">
          Works List
          <span class="heading-sub">制作物一覧</span>
        </h1>
        <div class="works-box">
            <!-- サイドメニューここから -->
            <div class="works-box__sidemenu">
              <ul class="tab-list">
                <li class="tab" data-filter="all"><a href="#">All</a></li>
                <?php foreach ($categories as $cat): ?>
                <?php
                  // $cat_postsを定義
                  $cat_posts = new WP_Query([
                    'post_type' => 'works',
                    'posts_per_page' => -1,
                    'tax_query' => [
                          [
                            'taxonomy' => 'category',
                            'field'    => 'slug',
                            'terms'    => $cat->slug
                          ]
                      ]
                  ]);
                ?>
                <li class="tab" data-filter="<?php echo esc_attr($cat->slug); ?>">
                    <a href="javascript:void(0);"><?php echo esc_html($cat->name); ?></a>
                </li>
                <?php endforeach; ?>
              </ul>
            </div>
            <!-- サイドメニューここまで -->
            
            <!-- 主要コンテンツここから -->
            <div class="works-box__content">
              <!-- セレクトボックスここから -->
              <div class="select-box">
                <select name="select" id="select">
                  <option value="all">All</option>
                  <?php foreach ($categories as $cat): ?>
                    <option value="<?php echo esc_attr($cat->slug); ?>">
                      <?php echo esc_html($cat->name); ?>
                    </option>
                    <?php endforeach; ?>
                  </select>
                </div>
                <!-- セレクトボックスここまで -->
                
              <!-- 投稿一覧ここから -->
              <div class="works-box__main">
                <!-- All（全投稿）ここから -->
                <div id="content-all" class="content show">
                  <ul class="works-list">
                    <?php
                      $all_posts = new WP_Query([
                        'post_type' => 'works',
                        'posts_per_page' => -1
                      ]);
                      while ($all_posts->have_posts()) : $all_posts->the_post();
                    ?>
                    <li class="works-list__item">
                      <a href="<?php the_permalink(); ?>">
                        <!-- サムネイル -->
                        <?php if (has_post_thumbnail()) : ?>
                          <div class="thumb" style="background-image: url('<?php echo get_the_post_thumbnail_url(get_the_ID(), 'works-thumbnail'); ?>');"></div>
                        <?php endif; ?>

                        <!-- タイトル -->
                        <h3 class="works-list__title"><?php the_title(); ?></h3>

                        <!-- カテゴリーとタグ -->
                        <ul class="works-category">
                          <?php
                              // カテゴリー
                              $post_cats = get_the_terms(get_the_ID(), 'category');
                              if ($post_cats && !is_wp_error($post_cats)) {
                                foreach ($post_cats as $cat_item) {
                                  echo '<li>' . esc_html($cat_item->name) . '</li>';
                                }
                              }

                              // タグ
                              $tags = get_the_tags();
                              if ($tags) {
                                foreach ($tags as $tag) {
                                  echo '<li>' . esc_html($tag->name) . '</li>';
                                }
                              }
                          ?>
                        </ul>
                      </a>
                    </li>
                    <?php
                      endwhile;
                      wp_reset_postdata();
                    ?>
                  </ul>
                </div>
                <!-- All（全投稿）ここまで -->

                <!-- カテゴリー別ここから -->
                <?php foreach ($categories as $cat): ?>
                  <?php
                    $cat_posts = new WP_Query([
                          'post_type' => 'works',
                          'posts_per_page' => -1,
                          'tax_query' => [
                            [
                              'taxonomy' => 'category',
                              'field'    => 'slug',
                              'terms'    => $cat->slug
                            ]
                          ]
                        ]);
                  ?>

                  <!-- デバッグ -->
                  <!-- <pre style="background: #f9f9f9; padding:1em; border:1px solid #ccc;">
                        カテゴリー: <?php echo esc_html($cat->name); ?>（スラッグ: <?php echo esc_html($cat->slug); ?>）
                        投稿数: <?php echo $cat_posts->found_posts; ?>
                  </pre> -->

                <div id="content-<?php echo esc_attr($cat->slug); ?>" class="content">
                  <ul class="works-list">
                      <?php if ($cat_posts->have_posts()) : ?>
                        <?php while ($cat_posts->have_posts()) : $cat_posts->the_post(); ?>
                          <li class="works-list__item">
                            <a href="<?php the_permalink(); ?>">
                              <!-- サムネイル -->
                              <?php if (has_post_thumbnail()) : ?>
                                <div class="thumb" style="background-image: url('<?php echo get_the_post_thumbnail_url(get_the_ID(), 'works-thumbnail'); ?>');"></div>
                              <?php endif; ?>

                              <!-- タイトル -->
                              <h3 class="works-list__title"><?php the_title(); ?></h3>

                              <!-- カテゴリーとタグ -->
                              <ul class="works-category">
                                <?php
                                    $post_cats = get_the_terms(get_the_ID(), 'category');
                                    if ($post_cats && !is_wp_error($post_cats)) {
                                      foreach ($post_cats as $cat_item) {
                                        echo '<li>' . esc_html($cat_item->name) . '</li>';
                                      }
                                    }

                                    $tags = get_the_tags();
                                    if ($tags) {
                                      foreach ($tags as $tag) {
                                        echo '<li>' . esc_html($tag->name) . '</li>';
                                      }
                                    }
                                ?>
                              </ul>
                            </a>
                          </li>
                        <?php endwhile; ?>
                      <?php else : ?>
                        <li class="works-list__item">このカテゴリーには作品がまだありません。</li>
                      <?php endif; ?>
                    </ul>
                  <?php wp_reset_postdata(); ?>
                </div>
                <?php endforeach; ?>
                <!-- カテゴリー別ここまで -->
              </div>
              <!-- 投稿一覧ここまで -->
          </div>
          <!-- 主要コンテンツここまで -->
    </section>
</main>

<!-- フーターここから -->
<?php get_footer(); ?>
<!-- フッターここまで -->
