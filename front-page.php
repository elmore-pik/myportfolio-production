<!-- ヘッダーここから -->
<?php
/*
Template Name: front page
*/
get_header(); 
?>
<!-- ヘッダーここまで -->

  <!-- メインビジュアルここから -->
   <h1 class="mv-box section-bottom">
      <img class="mv-box__photo" src="<?php echo esc_url(get_theme_file_uri('/assets/images/main-photo.jpg')); ?>" alt="高田麻衣のメイン写真">
      <img class="mv-box__title" src="<?php echo esc_url(get_theme_file_uri('/assets/images/site-title.svg')); ?>" alt="これは高田麻衣のポートフォリオサイトです。">
      <span style="position: absolute; width: 1px; height: 1px; overflow: hidden; clip: rect(1px, 1px, 1px, 1px);">高田麻衣ポートフォリオサイト</span>
   </h1>
  <!-- メインビジュアルここまで -->

  <!-- 主要コンテンツここから -->
   <main class="container">
      <!-- 私についてここから -->
       <section class="section-bottom">
          <h2 class="heading">
            About
            <span class="heading-sub">私について</span>
          </h2>
          <div class="about-box">
            <div class="about-box__photo">
              <img src="<?php echo esc_url(get_theme_file_uri('/assets/images/toppage-about-photo.jpg')); ?>" alt="高田麻衣の写真">
            </div>
            <div class="about-box__outline">
              <h3 class="about-box__subheading">高田麻衣 - Mai Takada</h3>
              <p class="about-box__text">
                企業での経験を経て、現在は個人として、Webというキャンバスに向き合っています。<br>
                お客さまの声に耳を傾け、課題の本質を探りながら、意味のある構成と物語性のあるUIを描いていくことを大切にしています。<br>
                2000年代初頭には、内閣府食育推進室や林野庁のポスター・リーフレット制作で、コンペ採用された経験があります。また、全国アビリンピック2022（ホームページ部門）では銅賞を受賞しました。<br>
                DTPや営業、新聞奨学生としての歩みも、すべてが今の私のデザインに織り込まれています。<br>
                Web制作を通して、誰かの「困った」を「よかった」に変えること。<br>
                それが、私の仕事です。
              </p>
              <div class="more-btn">
              <a href="<?php echo esc_url(home_url('/about/')); ?>">View more</a>
              </div>
            </div>
          </div>
       </section>
      <!-- 私についてここまで -->

      <!-- 制作物ここから -->
<section class="section-bottom">
          <h2 class="heading">
            Works
            <span class="heading-sub">制作物</span>
          </h2>

          <?php
          //Works の投稿を取得
          $args = array(
            'post_type' => 'works',
            'posts_per_page' => 3, //表示する投稿数
            'post_status' => 'publish',
          );
          $query = new WP_Query($args);
          ?>

          <?php if ($query->have_posts()) : ?>
            <ul class="works-list works-list--home">
                  <?php while ($query->have_posts()) : $query->the_post(); ?>
                    <li id="works-list__item">
                      <a href="<?php echo the_permalink(); ?>">
                       <?php
                        $thumbnail_url = wp_get_attachment_image_src(get_post_thumbnail_id(), 'full');
                        if ($thumbnail_url) {
                          echo '<img class="works-list__images" src="' . esc_url($thumbnail_url[0]) . '" alt="' . get_the_title() . '">';
                        } else {
                          echo '<p>サムネイルがありません。</p>';
                        }
                       ?>

                        <h3 class="works-list__title"><?php the_title(); ?></h3>
                      </a>
                        <ul class="works-category">
                          <?php if (has_category()) : ?>
                            <?php foreach (get_the_category() as $category) : ?>
                              <li class="works-category__list"><?php echo esc_html($category->name); ?></li>
                            <?php endforeach; ?>
                          <?php else : ?>
                              <li class="works-category__list">カテゴリーなし</li>
                          <?php endif; ?>
                          <?php if (has_tag()) : ?>
                            <?php foreach (get_the_tags() as $tag) : ?>
                              <li class="works-category__list"><?php echo esc_html($tag->name); ?></li>
                            <?php endforeach; ?>
                          <?php else : ?>
                            <li class="works-category__list">タグがありません</li>
                          <?php endif; ?>
                        </ul>
                    </li>
                <?php endwhile; ?>
              </ul>
              <?php wp_reset_postdata(); ?>
          <?php else : ?>
            <p>制作物がまだありません。</p>
          <?php endif; ?>

          <div class="more-btn">
            <a href="<?php echo esc_url(home_url('/works/')); ?>">View more</a>
          </div>
       </section>
      <!-- 制作物ここまで -->

      <!-- ブログここから -->
      <section class="section-bottom">
          <h2 class="heading">
            Blog
            <span class="heading-sub">ブログ</span>
          </h2>

          <?php
          //Blog の投稿を取得
          $args = array(
            'post_type' => 'blog',
            'posts_per_page' => 3, //表示する投稿数
            'post_status' => 'publish',
          );
          $query = new WP_Query($args);
          ?>

          <?php if ($query->have_posts()) : ?>
            <ul class="blog-list blog-list--home">
                  <?php while ($query->have_posts()) : $query->the_post(); ?>
                    <li class="blog-list__item">
                      <a href="<?php the_permalink(); ?>">
                       <?php
                        $thumbnail_url = wp_get_attachment_image_src(get_post_thumbnail_id(), 'large');
                        if ($thumbnail_url) {
                          echo '<img class="blog-list__images" src="' . esc_url($thumbnail_url[0]) . '" alt="' . get_the_title() . '">';
                        } else {
                          echo '<div class="blog-list__noimage"><span class="noimage-text">No Image</span></div>';
                        }
                       ?>

                        <h3 class="blog-list__title"><?php the_title(); ?></h3>
                      </a>
                        <ul class="tag-name">
                          <?php
                           $tags = get_the_tags();

                           if ($tags) :
                            foreach ($tags as $tag) :
                          ?>
                          <li class="blog-tag__item"><?php echo esc_html($tag->name); ?></li>
                          <?php endforeach; else : ?>

                          <li class="blog-name">タグなし</li>
                          <?php endif; ?>
                        </ul>
                    </li>
                  <?php endwhile; ?>
              </ul>
              <?php wp_reset_postdata(); ?>
              <?php else : ?>
                <p>ブログ記事がまだありません。</p>
              <?php endif; ?>

          <div class="more-btn">
            <a href="<?php echo esc_url(home_url('/blog/')); ?>">View more</a>
          </div>
       </section>
      <!-- ブログここまで -->
   </main>
  <!-- 主要コンテンツここまで -->

<!-- フーターここから -->
<?php get_footer(); ?>
<!-- フッターここまで -->
