<?php
/**
 * Una pagina, en page.php: sin fecha de autor.
 */
?>
<article <?php post_class(); ?>>
    <h1><?php the_title(); ?></h1>
    <?php the_content(); ?>
</article>