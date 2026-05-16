<!-- ヘッダーここから -->
<?php get_header(); ?>
<!-- ヘッダーここまで -->

  <!-- 主要コンテンツここから -->
   <main>
      <!-- Webサイトの詳細ページここから -->
      <?php if (have_posts()) : ?>
        <?php while (have_posts()) : the_post(); ?>
          <section class="section-bottom">
              <article class="post-<?php echo get_post_type(); ?>">
              <a href="<?php the_permalink(); ?>" class="post-link">
                <div class="work-name container">
                  <h1 class="work-name__title"><?php the_title(); ?></h1>
                </div>
                <?php the_content(); ?>
              </a>
            </article>
          </section>
        <?php endwhile; ?>
      <?php endif; ?>
      <!-- Webサイトの詳細ページここまで -->
   </main>
  <!-- 主要コンテンツここまで -->

<!-- フーターここから -->
<?php get_footer(); ?>
<!-- フッターここまで -->
