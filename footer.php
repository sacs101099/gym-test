<?php ?>
<footer class="site-footer">
  <div class="wrap">
    <div class="footer-grid">
      <div>
        <h3>GymFit Fitness Studio</h3>
        <p>Train smarter with expert coaching, flexible memberships, and a supportive fitness community.</p>
        <p><strong>Email:</strong> info@gymfitstudio.com<br><strong>Phone:</strong> +61 2 9000 1234<br><strong>Address:</strong> 25 Harbour Lane, Sydney NSW</p>
      </div>
      <div>
        <h4>Quick Links</h4>
        <ul>
          <li><a href="<?php echo esc_url(home_url('/')); ?>">Home</a></li>
          <li><a href="<?php echo esc_url(home_url('/about-us/')); ?>">About Us</a></li>
          <li><a href="<?php echo esc_url(home_url('/services/')); ?>">Services</a></li>
          <li><a href="<?php echo esc_url(home_url('/contact/')); ?>">Contact</a></li>
        </ul>
      </div>
      <div>
        <h4>Follow Us</h4>
        <ul>
          <li><a href="https://instagram.com/">Instagram</a></li>
          <li><a href="https://facebook.com/">Facebook</a></li>
          <li><a href="https://youtube.com/">YouTube</a></li>
          <li><a href="https://x.com/">X / Twitter</a></li>
        </ul>
      </div>
    </div>
    <div class="footer-bottom">© <?php echo date('Y'); ?> GymFit Fitness Studio. All rights reserved.</div>
  </div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
