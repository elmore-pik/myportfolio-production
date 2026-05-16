<!-- ヘッダーここから -->
<?php
/*
Template Name: Common page
*/
get_header();
$slug = get_post_field('post_name', get_post());
?>
<!-- ヘッダーここまで -->

<!-- 主要コンテンツここから -->
<main>
  <section class="section-bottom container page-<?php echo esc_attr($slug); ?>">
    <!-- 固定ページの本文を表示ここから -->
      <?php while (have_posts()) : the_post(); ?>
      <?php the_content(); ?>
      <?php endwhile; ?>
    <!-- 固定ページの本文を表示ここまで -->
  </section>
</main>
<!-- 主要コンテンツここまで -->

<?php get_footer(); ?>