  <!-- フッターここから -->
  <footer>
    <div class="container">
      <figure class="footer-logo">
        <a href="<?php echo esc_url(home_url('/')); ?>"><img src="<?php echo esc_url(get_theme_file_uri('/assets/images/logo.svg')); ?>" alt="<?php bloginfo('name'); ?>"></a>
      </figure>
      <?php
            wp_nav_menu(
                array(
                    'theme_location' => 'footer-menu',
                    'container' => 'false', // 'nav'を自動生成しない
                    'menu_class' => 'footer-menu'
                )
            );
      ?>
      <small class="copywriter">
        &copy; 2024-<?php echo date("Y"); ?> Mai Takada Portforio</small>
    </div>
   </footer>
  <!--フッターここまで-->

  <!-- ページトップに戻るボタンここから -->
   <button id="pagetop" aria-label="ページトップへ戻る">
      <img src="<?php echo esc_url(get_theme_file_uri('/assets/images/arrow.png')); ?>" alt="ページトップに戻るボタン">
   </button>
  <!-- ページトップに戻るボタンここまで -->

<?php wp_footer(); ?>
</body>
</html>