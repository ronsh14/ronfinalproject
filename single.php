<?php get_header(); ?>

<main class="single-post">
    <div class="single-container">

        <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
            <article class="post-content">
                <h1 class="post-title"><?php the_title(); ?></h1>
                <p class="post-meta">
                    Published on <?php the_time('F j, Y'); ?> by <?php the_author(); ?>
                </p>

                <?php if (has_post_thumbnail()) : ?>
                    <div class="post-thumbnail">
                        <?php the_post_thumbnail('large'); ?>
                    </div>
                <?php endif; ?>

            
                <a href="<?php echo esc_url(home_url('/')); ?>" class="back-to-articles">
                    ← Back
                </a>
            </article>
        <?php endwhile; endif; ?>

    </div>
</main>

<?php get_footer(); ?>
