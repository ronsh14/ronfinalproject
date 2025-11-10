<?php
/**
 * The main template file
 *
 * @package BMW Parts Theme
 */

get_header();
?>

<section class="hero-section">
    <div class="hero-overlay">
        <h1 class="hero-title">BMW AutoParts</h1>
    </div>
</section>

<div class="main-wrapper">
    <aside class="left-sidebar">
        <?php if (is_active_sidebar('left-sidebar')) : dynamic_sidebar('left-sidebar'); endif; ?>
    </aside>

    <main class="content-area">
        <h1><?php _e('Best of our Cars', 'bmw-parts'); ?></h1>

        <?php
        // Custom query for posts in the 'home' category
        $home_query = new WP_Query([
            'category_name' => 'home', // 'home' is the category slug
            'posts_per_page' => 10,
            'paged' => get_query_var('paged') ? get_query_var('paged') : 1,
        ]);

        if ($home_query->have_posts()) : ?>
            <div class="post-grid">
                <?php while ($home_query->have_posts()) : $home_query->the_post(); ?>
                    <div class="post-item">
                        <div class="post-thumbnail" style="width: 100%; height: 200px; overflow: hidden;">
    <?php if (has_post_thumbnail()) : ?>
        <?php the_post_thumbnail('medium_large', ['style' => 'width:100%; height:100%; object-fit:cover;']); ?>
    <?php else : ?>
        <img src="https://images.unsplash.com/photo-1622919899999-78a2e5946840?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80" 
             alt="<?php echo esc_attr(get_the_title() ?: 'BMW Part'); ?>"
             style="width:100%; height:100%; object-fit:cover;">
    <?php endif; ?>
</div> 

                        <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>

                        <?php the_excerpt(); ?>

                        <!-- Read More Button -->
                        <a href="<?php the_permalink(); ?>" class="read-more">Read More</a>
                    </div>
                <?php endwhile; ?>
            </div>

            <div class="pagination">
                <?php
                echo paginate_links([
                    'total' => $home_query->max_num_pages,
                    'current' => max(1, get_query_var('paged')),
                    'mid_size' => 2,
                    'prev_text' => __('« Prev', 'bmw-parts'),
                    'next_text' => __('Next »', 'bmw-parts'),
                ]);
                ?>
            </div>

        <?php else : ?>
            <p><?php _e('No content found in the "home" category.', 'bmw-parts'); ?></p>
            <img src="https://images.unsplash.com/photo-1586717799252-3f3b881beb59?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80" alt="No Content">
        <?php endif; ?>

        <?php wp_reset_postdata(); ?>
    </main>
</div>

<?php get_footer(); ?>

