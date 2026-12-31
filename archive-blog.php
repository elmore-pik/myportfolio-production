<!-- ヘッダーここから -->
<?php
/*
Template Name: archive-blog page
*/
get_header();
?>
<!-- ヘッダーここまで -->

<!-- 主要コンテンツここから -->
<main>
<!-- ブログのトップページここから -->
       <section class="section-bottom container">
        <div class="blog-box">
          <div class="blog-box__left">
            <?php if (is_search()) : // 検索結果の場合 ?>
              <h1 class="heading">
                「<?php echo get_search_query(); ?>」の検索結果
              </h1>

              <?php if ($wp_query->found_posts > 0) : // 1件以上ある場合  ?>
                <p class="search-count">
                  合計 <?php echo $wp_query->found_posts; ?> 件の記事が見つかりました。
                </p>
              <?php else : // 0件の場合 ?>
                <p class="search-count">
                  キーワードに一致する記事は見つかりませんでした。別の言葉で試してみてください。
                </p>
              <?php endif; ?>

              <?php elseif (isset($_GET['post_tag'])) : // タグ絞り込みの場合 ?>
                <?php $term = get_term_by('slug', $_GET['post_tag'], 'post_tag'); ?>
                <h1 class="heading">
                  Tag: <?php echo $term ? esc_html($term->name) : esc_html($_GET['post_tag']); ?>
                  <!-- <span class="heading-sub">タグ「<?php echo $term ? esc_html($term->name) : ''; ?>」の記事一覧</span> -->
                </h1>
                <p class="search-count">
                該当する記事が <?php echo $wp_query->found_posts; ?> 件あります。
              </p>
              
              <?php elseif (is_month()) : // 月別アーカイブの場合 ?>
                <h1 class="heading">
                    <?php echo get_the_date('Y.m'); ?>
                    <span class="heading-sub"><?php echo get_the_date('Y年n月'); ?>の記事一覧</span>
                </h1>
                <p class="search-count">
                  <?php echo get_the_date('Y年n月'); ?>の投稿は <?php echo $wp_query->found_posts; ?> 件あります。
                </p>

              <?php else : // 通常のブログ一覧の場合 ?>
                <h1 class="heading">
                  Blog List
                  <span class="heading-sub">ブログ一覧</span>
                </h1>
              <?php endif; ?>

            <!-- ページネーションで表示を切り替える項目ここから -->
            <ul class="blog-list blog-list--archive">
              <?php if (have_posts()) : ?>
                <?php while (have_posts()) : the_post(); ?>
              <li class="blog-list__item">
                <a href="<?php the_permalink(); ?>">
                  <!-- 1. カード全体のリンクを「タイトル（またはアイキャッチ）」までにする、あるいはCSSで処理する -->
                  <!-- <span class="blog-list__link-box"> -->
                  <!-- アイキャッチ画像ここから -->
                  <?php if (has_post_thumbnail()) : ?>
                    <img class="blog-list__images" src="<?php echo get_the_post_thumbnail_url(get_the_ID(), 'large'); ?>" alt="<?php the_title_attribute(); ?>">
                    <?php else : ?>
                      <div class="blog-list__noimage">
                        <span class="noimage-text">No Image</span>
                      </div>
                  <?php endif; ?>
                  <!-- アイキャッチ画像ここまで -->

                  <!-- タイトルここから -->
                  <p class="blog-list__title"><?php the_title(); ?></p>
                  <!-- タイトルここまで -->
                </a>
                  <!-- タグここから（※<a>の外に出すことで構造の崩れを防ぐ） -->
                  <ul class="tag-name">
                    <?php
                      $tags = get_the_tags();
                      if ($tags) :
                        foreach ($tags as $tag) :
                    ?>
                    <li><?php echo esc_html($tag->name); ?></li>
                    <?php endforeach; endif; ?>
                  </ul>
                  <!-- タグここまで -->

                 <div class="post-meta">
                  <!-- 投稿日の表示（アイコン付き） -->
                    <time class="post-data">
                          <span class="material-symbols-outlined">calendar_month</span>
                          <?php echo get_the_date('Y年n月j日'); ?>
                    </time>
                    
                    <!-- 最終更新（アイコン付き） -->
                    <time class="post-data">
                          <span class="material-symbols-outlined">update</span>
                          <?php echo get_the_modified_date('Y年n月j日'); ?>
                    </time>
                    <!-- 著者名の表示 -->
                    <p class="post-author">著者：<?php the_author(); ?></p>
                  </div>
              </li>
              <?php endwhile; ?>
              <?php else : ?>
                  <?php if (!is_search()) : // 検索時以外のときだけ「記事が見つかりませんでした」と出す ?>
                  <p>記事が見つかりませんでした。</p>
                <?php endif; ?>
              <?php endif; ?>
            </ul>
            <!-- ページネーションで表示を切り替える項目ここまで -->

            <!-- ページネーションここから -->
             <ul class="pagination">
             </ul>
            <!-- ページネーションここまで -->
          </div>

          <!-- サイドバーここから -->
          <div class="blog-box__right">
            <?php get_template_part('sidebar', 'blog'); ?>
          </div>
          <!-- サイドバーここまで -->
        </div>
       </section>
      <!-- ブログのトップページここまで -->
</main>
<!-- 主要コンテンツここまで -->

<!-- フーターここから -->
<?php get_footer(); ?>
<!-- フッターここまで -->
