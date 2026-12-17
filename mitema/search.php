<?php get_header() ?>

<?php if (have_posts()): ?>
    <header class="page-header">
        <h1>Resultados para: <?php the_search_query(); ?></h1>
    </header>
    <?php while (have_posts()):  the_post(); ?>
        <?php get_template_part('template-parts/content'); ?>
    <?php endwhile; ?>
    <?php the_posts_pagination(array(
        'prev_text' => '« Anteriores',
        'next_text' => 'siguientes »'
    )); ?>
<?php else : ?>
    <?php get_template_part('template-parts/content', 'none'); ?>
<?php endif; ?>

<?php get_footer(); ?>