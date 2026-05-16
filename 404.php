<!-- ヘッダーここから -->
<?php get_header(); ?>
<!-- ヘッダーここまで -->

<!-- 主要コンテンツここから -->
<main class="container">
    <!-- 404エラーここから -->
      <section class="section-bottom">
         <h1 class="heading">
            NOT FOUND
            <span class="heading-sub">お探しのページは見つかりません</span>
          </h1>
          <p class="contact-text">
            申し訳ありません。お探しのページは見つかりませんでした。URLが間違っているか、ページが移動された可能性があります。<br>
            トップページまたは作品一覧から、改めてご覧ください。
          </p>
           <div class="more-btn">
              <a href="<?php echo home_url(); ?>">トップページへ戻る</a>
          </div>
      </section>
      <!-- 404エラーここまで -->
</main>
<!-- 主要コンテンツここまで -->

<!-- フーターここから -->
<?php get_footer(); ?>
<!-- フッターここまで -->