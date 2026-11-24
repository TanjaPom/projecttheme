
  </div><!-- #content -->

  <footer id="colophon" class="site-footer">
    <?php
    $footer_pages = [
      'imprint'          => 'Imprint',
      'cookies'          => 'Cookies',
      'terms-of-service' => 'Terms of Service',
      'privacy-policy'   => 'Privacy Policy',
    ];
    ?>
    <div class="footer-content container-lg">
      <div class="footer-column footer-brand">
        <a href="<?php echo esc_url(home_url('/')); ?>" rel="home" aria-label="<?php bloginfo('name'); ?>">
          <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/Logo Crema.svg'); ?>" alt="Crema Coffee">
        </a>
      </div>

      <div class="footer-column footer-connect">
        <h2>CONNECT</h2>
        <div class="footer-socials">
          <a href="#" aria-label="Instagram">
            <?php
            $instagram_icon = get_template_directory() . '/assets/images/Instagram.svg';
            if ( file_exists( $instagram_icon ) ) :
              ?>
              <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/Instagram.svg' ); ?>" alt="" loading="lazy">
            <?php else : ?>
              Instagram
            <?php endif; ?>
          </a>
          <a href="#" aria-label="Facebook">
            <?php
            $facebook_icon = get_template_directory() . '/assets/images/Facebook.svg';
            if ( file_exists( $facebook_icon ) ) :
              ?>
              <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/Facebook.svg' ); ?>" alt="" loading="lazy">
            <?php else : ?>
              Facebook
            <?php endif; ?>
          </a>
        </div>
      </div>

      <div class="footer-column footer-opening">
        <h2>OPENING HOURS</h2>
        <p>Mon – Fri &nbsp; 06:00 – 17:00<br>Sat – Sun &nbsp; 09:00 – 18:00</p>
      </div>

      <div class="footer-column footer-visit">
        <h2>VISIT US</h2>
        <address>Crema Roastery &amp; Bar<br>Kronprinsessegade 12<br>1114 Copenhagen, Denmark</address>
      </div>

      <div class="footer-column footer-journal">
        <h2>SLOW COFFEE JOURNAL</h2>
        <p>Receive quarterly bean releases, workshop dates, and sensory tasting guides. No spam.</p>
        <form class="footer-newsletter">
          <label class="visually-hidden" for="footer-email">Email address</label>
          <input id="footer-email" type="email" name="email" placeholder="Enter your email">
          <button type="submit">Join Now</button>
        </form>
      </div>

      <nav class="footer-pages" aria-label="<?php esc_attr_e('Legal', 'projecttheme'); ?>">
        <?php foreach ($footer_pages as $slug => $label): ?>
          <?php
          $page = get_page_by_path($slug);
          $url  = $page ? get_permalink($page) : home_url('/' . $slug . '/');
          ?>
          <a href="<?php echo esc_url($url); ?>"><?php echo esc_html($label); ?></a>
        <?php endforeach; ?>
      </nav>
    </div>
  </footer><!-- #colophon -->
</div><!-- #page -->

<?php wp_footer(); ?>

</body>
</html>
