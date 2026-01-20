<?php get_header(); ?>

<main>
    <?php
    if (have_posts()) :
        while (have_posts()) : the_post();
    ?>
        <article>
            <h1><?php the_title(); ?></h1>
            
            <?php
            // アイキャッチ画像を表示（管理画面で設定した画像があれば表示される）
            // Reactで例えると：{post.thumbnail && <img src={post.thumbnail} />} みたいな感じ
            if (has_post_thumbnail()) {
                the_post_thumbnail('large'); // 'large' = 画像サイズ（他に'thumbnail', 'medium', 'full'など）
            }
            ?>
            
            <div class="meta">
                <span>投稿日: <?php the_date(); ?></span>
                <span>著者: <?php the_author(); ?></span>
            </div>
            <div class="content">
                <?php the_content(); ?>
            </div>
        </article>
    <?php
        endwhile;
    endif;
    ?>
</main>

<?php get_footer(); ?>
