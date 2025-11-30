<?php
/**
 * Single page template.
 *
 * Created: 2025-11-26 20:55
 *
 * Displays the title and content for static pages.
 */
?>

<?php get_header(); ?>

<article>
    <h1 class="mb-3"><?php the_title(); ?></h1>
    <?php the_content(); ?>
</article>

<?php get_footer(); ?>
