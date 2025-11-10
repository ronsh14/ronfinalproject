<footer class="site-footer">
    <div class="footer-container">

        <div class="footer-about footer-widget">
            <h3>About Us</h3>
            <p>At BMW AutoParts, we specialize in delivering top-quality genuine and aftermarket parts tailored for BMW enthusiasts and professionals alike. With years of expertise and a dedication to precision, we ensure every component meets the highest standards of performance and durability. </p>
        </div>

        <div class="footer-links footer-widget">
            <h3>Quick Links</h3>
            <ul>
                <li><a href="<?php echo esc_url(home_url('/')); ?>">Home</a></li>
                <li><a href="<?php echo esc_url(home_url('/about')); ?>">About</a></li>
                <li><a href="<?php echo esc_url(home_url('/autoparts')); ?>">AutoParts</a></li>
                <li><a href="<?php echo esc_url(home_url('/contact')); ?>">Contact</a></li>
            </ul>
        </div>

        <div class="footer-social footer-widget">
            <h3>Follow Us</h3>
            <ul class="social-icons">
                <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                <li><a href="#"><i class="fab fa-instagram"></i></a></li>
                <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                <li><a href="#"><i class="fab fa-linkedin-in"></i></a></li>
                <li><a href="#"><i class="fab fa-github"></i></a></li>
            </ul>
        </div>

        

        <div class="footer-newsletter footer-widget">
            <h3>Subscribe</h3>
            <form action="#" method="post">
                <input type="email" name="email" placeholder="Your email address" required>
                <button type="submit">Subscribe</button>
            </form>
        </div>

        </div> <!-- .footer-container -->

<!-- Footer Bottom Outside Container -->
<div class="footer-bottom">
    <p>&copy; <?php echo date('Y'); ?> <?php bloginfo('name'); ?>. All rights reserved.</p>
</div>
</footer>

<!-- Back to Top Button -->
<a href="#" class="back-to-top" aria-label="Back to Top">↑</a>

<!-- Back to Top Script -->
<script>
  const backToTopButton = document.querySelector('.back-to-top');

  window.addEventListener('scroll', () => {
    if (window.scrollY > 300) {
      backToTopButton.style.display = 'block';
    } else {
      backToTopButton.style.display = 'none';
    }
  });

  backToTopButton.addEventListener('click', (e) => {
    e.preventDefault();
    window.scrollTo({
      top: 0,
      behavior: 'smooth'
    });
  });
</script>

<?php wp_footer(); ?>
</body>
</html>
