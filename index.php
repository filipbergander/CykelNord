<?php
/*
Huvudsidan som ligger sist i hierarkin, används när ingen annan fil kan matcha
 */
?>

<?php get_header(); ?>
<main>
    <?php
    if (have_posts()) :
        while (have_posts()) :
            the_post(); ?>  
        <?php if (has_post_thumbnail()) : ?>
            <div class="hero-picture">
                <?php the_post_thumbnail('full'); ?>
            </div>
            <?php endif; ?>

            <h1><?php the_title(); ?></h1>
            <section class="section">
                <?php the_content(); ?>
            </section>
        <?php endwhile; ?>
    <?php endif; ?>
</main>
<?php get_footer(); ?>