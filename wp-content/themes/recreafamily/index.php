<?php
/**
 * Theme front page/post listing.
 *
 * Created: 2025-11-26 20:57
 *
 * Loads the standard loop to render posts or a fallback message.
 */
?>

<?php get_header(); ?>

<?php if (have_posts()) : ?>
    <?php while (have_posts()) : the_post(); ?>

        <article class="mb-5">
            <h1 class="mb-3"><?php the_title(); ?></h1>
            <div class="content">
                <?php the_content(); ?>
            </div>
        </article>

    <?php endwhile; ?>
<?php else : ?>

    <p>Aucun contenu trouvé.</p>

<?php endif; ?>

<?php get_footer(); ?>
