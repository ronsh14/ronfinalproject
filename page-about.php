<?php
/* Template Name: About Page */
get_header();
?>

<section class="about-hero">
    <div class="container">
        <h1 class="about-title"><?php the_title(); ?></h1>
        <p class="about-subtitle"><?php the_field('about_subtitle'); ?></p>
    </div>
</section>

<section class="about-story">
    <div class="container">
        <h2>Our Story</h2>
        <p><?php the_field('about_story'); ?></p>
    </div>
</section>

<section class="about-us-section">
  <div class="about-us-container">
    
    <div class="about-us-text">
      <h2><?php the_field('about_us_heading'); ?></h2>
      <p><?php the_field('about_us_paragraph'); ?></p>
      <ul class="contact-info">
        <li><i class="fas fa-phone"></i> <?php the_field('about_us_phone'); ?></li>
        <li><i class="fas fa-map-marker-alt"></i> <?php the_field('about_us_address'); ?></li>
        <li><i class="fas fa-paper-plane"></i> <?php the_field('about_us_email'); ?></li>
      </ul>
      <a href="#" class="read-more-btn">Read More</a>
    </div>

    <div class="about-us-images">
      <img src="<?php echo get_field('about_us_image_1')['url']; ?>" alt="Dish 1" class="square-img" />
      <img src="<?php echo get_field('about_us_image_2')['url']; ?>" alt="Dish 2" class="square-img" />
    </div>

  </div>
</section>

<section class="intro-section">
    <div class="intro-content">
        <div class="intro-text">
            <h2><?php the_field('intro_heading'); ?></h2>
            <p><?php the_field('intro_paragraph'); ?></p>
            <a href="#" class="intro-btn">Read more</a>
        </div>
        <div class="intro-image">
            <img src="<?php echo get_field('intro_image')['url']; ?>" alt="Traditional Dish">
        </div>
    </div>
</section>

<section class="features-section">
    <h3><?php the_field('features_heading'); ?></h3>
    <div class="features-grid">
        <?php for ($i = 1; $i <= 4; $i++) : 
            $icon = get_field("feature_{$i}_icon");
        ?>
        <div class="feature-box">
            <?php if ($icon): ?>
                <img src="<?php echo $icon['url']; ?>" alt="Feature Icon">
            <?php endif; ?>
            <h4><?php the_field("feature_{$i}_title"); ?></h4>
            <p><?php the_field("feature_{$i}_description"); ?></p>
        </div>
        <?php endfor; ?>
    </div>
</section>



<?php get_footer(); ?>