<?php
get_header();
?>

<main id="primary">
    <div class="container">
        <h2>Welcome</h2>
        <p>This is the default template. Replace with your page templates.</p>

        <?php if (have_posts()) : ?>
            <?php while (have_posts()) : the_post(); ?>
                <article <?php post_class(); ?>>
                    <?php if (has_post_thumbnail()) : ?>
                        <div class="post-thumbnail">
                            <?php the_post_thumbnail('medium'); ?>
                        </div>
                    <?php endif; ?>

                    <h3><?php the_title(); ?></h3>
                    <div class="post-content">
                        <?php the_content(); ?>
                    </div>
                </article>
            <?php endwhile; ?>
        <?php else : ?>
            <p>No content found</p>
        <?php endif; ?>
    </div>
</main>

<?php get_footer(); ?>