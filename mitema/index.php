<?php get_header() ?>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <title><?php bloginfo('name'); ?></title>
</head>

<body>
    <h1><?php bloginfo('name'); ?></h1>
    <p><?php bloginfo('description'); ?></p>

    <?php if (have_posts()): ?>
        <?php while (have_posts()):  the_post(); ?>
            <h2><a href="<?php the_permalink(); ?>">
                    <?php the_title(); ?>
                </a></h2>
            <p><?php the_author_link(); ?></p>
            <?php the_content(); ?>
        <?php endwhile; ?>
    <?php else : ?>
        <p>No hay entradas.</p>
    <?php endif; ?>

<?php get_footer(); ?>