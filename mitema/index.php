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
          <?php get_template_part('template-parts/content'); ?>
        <?php endwhile; ?>
    <?php else : ?>
        <?php get_template_part('template-parts/content','none'); ?>
    <?php endif; ?>

    <?php get_footer(); ?>