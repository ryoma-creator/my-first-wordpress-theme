<?php get_header(); ?>

<main>
    <?php
    if (have_posts()) :
        while (have_posts()) : the_post();
    ?>
        <article>
            <h1><?php the_title(); ?></h1>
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
