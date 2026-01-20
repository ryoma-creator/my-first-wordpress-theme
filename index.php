<?php get_header(); ?>

<main>
    <h2>投稿一覧</h2>
    <?php
    if (have_posts()) :
        while (have_posts()) : the_post();
    ?>
        <article>
            <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
            <p>投稿日: <?php the_date(); ?></p>
            <div><?php the_excerpt(); ?></div>
        </article>
        <hr>
    <?php
        endwhile;
    endif;
    ?>
</main>

<?php get_footer(); ?>
