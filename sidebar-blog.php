<!-- 検索窓ここから -->
            <div class="sub-bottom">
              <h3 class="subheading">SEARCH</h3>
              <form class="search-box" method="get" action="<?php echo esc_url(home_url('/')); ?>">
                <input class="search-box__bar" type="search" name="s" placeholder="キーワードを入力" value="<?php echo esc_attr(get_search_query()); ?>" required oninvalid="this.setCustomValidity('キーワードを入力してください')" oninput="setCustomValidity('')">
                <input type="hidden" name="post_type" value="blog">
                <button type="submit" class="search-box__submit-btn" aria-label="検索"></button>
              </form>
            </div>
<!-- 検索窓ここまで -->

<!-- 最近の投稿ここから -->
            <div class="sub-bottom">
              <h3 class="subheading">Recent Posts</h3>
              <ul class="unordered-list small-bottom">
                <?php
                    $recent_posts = wp_get_recent_posts([
                        'post_type' => 'blog',
                        'numberposts' => 3,
                        'post_status' => 'publish' // 公開済みだけを取得
                    ]);

                    // 記事がある場合のみループを回す（エラー防止）
                    if ($recent_posts) :
                    foreach ($recent_posts as $post) :
                ?>
                <li>
                    <a href="<?php echo get_permalink($post['ID']); ?>"><?php echo esc_html($post['post_title']); ?></a>
                </li>
                <?php
                  endforeach;
                else :
                  echo '<li>記事がありません。</li>';
                endif;
                ?>
              </ul>
            </div>
<!-- 最近の投稿ここまで -->

<!-- タグここから -->
            <div class="sub-bottom">
              <h3 class="subheading">TAG</h3>
              <ul class="unordered-list small-bottom">
                <?php
                    $tags = get_terms([
                      'taxonomy' => 'post_tag', // 通常のタグを使用している場合
                      'hide_empty' => true, // 投稿がないタグは隠す
                    ]);
                    
                    foreach ($tags as $tag) :
                    // そのタグがついた 'blog' 投稿タイプの数を取得
                    $args = [
                      'post_type' => 'blog',
                      'tag_id' => $tag->term_id,
                      'posts_per_page' => -1,
                      'fields' => 'ids'
                    ];
                    $count = count(get_posts($args));

                    if ($count > 0) :
                ?>
                <li>
                    <a href="<?php echo esc_url(add_query_arg(['post_tag' => $tag->slug, 'post_type' => 'blog'], home_url('/'))); ?>">
                        <?php echo esc_html($tag->name); ?>（<?php echo $count; ?>）
                    </a>
                </li>
                    <?php endif; endforeach; ?>
              </ul>
            </div>
<!-- タグここまで -->

<!-- アーカイブここから -->
            <div class="sub-bottom">
              <h3 class="subheading">ARCHIVE</h3>
              <ul class="archive-list small-bottom">
                <?php
                    global $wpdb;
                    // 年別のリストを取得
                    $years = $wpdb->get_col("
                    SELECT DISTINCT YEAR(post_date)
                    FROM $wpdb->posts
                    WHERE post_type = 'blog' AND post_status = 'publish'
                    ORDER BY post_date DESC
                    ");

                  foreach ($years as $year) :
                  $year = intval($year); // 数値変換して安全に
                ?>

                <li>
                  <span class="archive-list__seireki"><?php echo $year; ?>年</span>
                   <ul class="archive-list__item">
                    <?php
                        // その年の月別投稿数を一括で取得（ループ内SQLを減らす工夫）
                        $months = $wpdb->get_results($wpdb->prepare("
                          SELECT MONTH(post_date) as month, COUNT(ID) as post_count
                          FROM $wpdb->posts
                          WHERE post_type = 'blog' AND post_status = 'publish' AND YEAR(post_date) = %d
                          GROUP BY month
                          ORDER BY month DESC
                          ", $year));

                        foreach ($months as $m) :
                          // 投稿数を取得
                          $month = $m->month;
                          $count = $m->post_count;
                          $archive_url = esc_url(add_query_arg([
                                'm' => sprintf('%04d%02d', $year, $month),
                                'post_type' => 'blog'
                          ], home_url('/')));
                    ?>

                    <li>
                        <a href="<?php echo $archive_url; ?>">
                          <?php echo $month; ?>月（<?php echo $count; ?>）
                        </a>
                    </li>
                    <?php endforeach; ?>
                   </ul>
                </li>
                <?php endforeach; ?>
              </ul>
            </div>
<!-- アーカイブここまで -->