<!-- ヘッダーここから -->
<?php
get_header();
?>
<!-- ヘッダーここまで -->


<!-- 主要コンテンツここから -->
<main>
      <section class="section-bottom container">
        <div class="blog-box">
          <!-- 左：記事ここから -->
          <div class="blog-box__left">
           <?php if (have_posts()) : ?>
            <?php while (have_posts()) : the_post(); ?>

            <!-- タイトル・タグ・日付 -->
            <div class="sub-bottom">
              <h1 class="blog-box__title"><?php the_title(); ?></h1>

              <!-- タグここから -->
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
                      <?php echo get_the_date('Y年n月j日'); ?>
                </time>
                <!-- 著者名の表示 -->
                <p class="post-author">著者：<?php the_author(); ?></p>
              </div>

            </div>
                <!-- アイキャッチと冒頭文 -->
                <!-- <div class="sub-bottom">
                  <?php if (has_post_thumbnail()) : ?>
                    <img class="small-bottom" src="<?php echo get_the_post_thumbnail_url(get_the_ID(), 'large'); ?>" alt="<?php the_title_attribute(); ?>">
                  <?php endif; ?>
                </div> -->

                <!-- 本文 -->
                <div class="sub-bottom">
                  <?php the_content(); ?>
                </div>
              <?php endwhile; ?>
            <?php else : ?>
              <p>記事が見つかりませんでした。</p>
           <?php endif; ?>
          </div>
          <!-- 左：記事ここまで -->
          
          <!-- 右：サイドバーここから -->
          <div class="blog-box__right">
          	<?php get_sidebar('blog'); ?>
          </div>
          <!-- 右：サイドバーここまで -->
        </div>
       </section>
</main>
<!-- 主要コンテンツここまで -->

<!-- フーターここから -->
<?php get_footer(); ?>
<!-- フッターここまで -->
