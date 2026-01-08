<?php
  $footer_page_id = 96;
?>

<footer class="site-footer">
  <div class="footer__top">
    <div class="logo-container">
      <a href="<?php echo home_url(); ?>">
        <img 
          src="<?php echo get_template_directory_uri(); ?>/assets/images/logos/desktop-logo.svg" 
          alt="Site Logo"
          class="site-logo logo-desktop"
        />
        <img 
          src="<?php echo get_template_directory_uri(); ?>/assets/images/logos/tablet-logo.svg" 
          alt="Site Logo"
          class="site-logo logo-tablet"
        />
        <img 
          src="<?php echo get_template_directory_uri(); ?>/assets/images/logos/mobile-logo.svg" 
          alt="Site Logo"
          class="site-logo logo-mobile"
        />
      </a>
    </div>

    <?php wp_nav_menu(array('practice-theme' => 'primary-menu')); ?>
  </div>


  <!-- Footer Bottom -->
  <div class="footer__bottom">
    <div class="copyright">
      <p>@<?php echo date('Y'); ?>Estatein. All Rights Reserved.</p>
      <a href="about" class="nav-btn">Terms & Conditions</a>
    </div>
    <!-- Social Links -->
    <div class="footer__socials">
      <?php
      $socials = [
        'facebook' => [
          'url' => get_field('facebook_url', $footer_page_id),
          'svg' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640"><!--!Font Awesome Free v7.1.0 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2026 Fonticons, Inc.--><path d="M240 363.3L240 576L356 576L356 363.3L442.5 363.3L460.5 265.5L356 265.5L356 230.9C356 179.2 376.3 159.4 428.7 159.4C445 159.4 458.1 159.8 465.7 160.6L465.7 71.9C451.4 68 416.4 64 396.2 64C289.3 64 240 114.5 240 223.4L240 265.5L174 265.5L174 363.3L240 363.3z"/></svg>'
        ],
        'linkedin' => [
          'url' => get_field('linkedin_url', $footer_page_id),
          'svg' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640"><!--!Font Awesome Free v7.1.0 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2026 Fonticons, Inc.--><path d="M196.3 512L103.4 512L103.4 212.9L196.3 212.9L196.3 512zM149.8 172.1C120.1 172.1 96 147.5 96 117.8C96 103.5 101.7 89.9 111.8 79.8C121.9 69.7 135.6 64 149.8 64C164 64 177.7 69.7 187.8 79.8C197.9 89.9 203.6 103.6 203.6 117.8C203.6 147.5 179.5 172.1 149.8 172.1zM543.9 512L451.2 512L451.2 366.4C451.2 331.7 450.5 287.2 402.9 287.2C354.6 287.2 347.2 324.9 347.2 363.9L347.2 512L254.4 512L254.4 212.9L343.5 212.9L343.5 253.7L344.8 253.7C357.2 230.2 387.5 205.4 432.7 205.4C526.7 205.4 544 267.3 544 347.7L544 512L543.9 512z"/></svg>'
        ],
        'twitter' => [
          'url' => get_field('twitter_url', $footer_page_id),
          'svg' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640"><!--!Font Awesome Free v7.1.0 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2026 Fonticons, Inc.--><path d="M453.2 112L523.8 112L369.6 288.2L551 528L409 528L297.7 382.6L170.5 528L99.8 528L264.7 339.5L90.8 112L236.4 112L336.9 244.9L453.2 112zM428.4 485.8L467.5 485.8L215.1 152L173.1 152L428.4 485.8z"/></svg>'
        ],
        'youtube' => [
          'url' => get_field('youtube_url', $footer_page_id),
          'svg' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640"><!--!Font Awesome Free v7.1.0 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2026 Fonticons, Inc.--><path d="M581.7 188.1C575.5 164.4 556.9 145.8 533.4 139.5C490.9 128 320.1 128 320.1 128C320.1 128 149.3 128 106.7 139.5C83.2 145.8 64.7 164.4 58.4 188.1C47 231 47 320.4 47 320.4C47 320.4 47 409.8 58.4 452.7C64.7 476.3 83.2 494.2 106.7 500.5C149.3 512 320.1 512 320.1 512C320.1 512 490.9 512 533.5 500.5C557 494.2 575.5 476.3 581.8 452.7C593.2 409.8 593.2 320.4 593.2 320.4C593.2 320.4 593.2 231 581.8 188.1zM264.2 401.6L264.2 239.2L406.9 320.4L264.2 401.6z"/></svg>'
        ]
      ];

      foreach ($socials as $name => $data):
        if ($data['url']): ?>
          <a href="<?php echo esc_url($data['url']); ?>" target="_blank" class="social-<?php echo esc_attr($name); ?>">
            <?php echo $data['svg']; ?>
          </a>
      <?php endif; endforeach; ?>
    </div>
  </div>

<?php wp_footer(); ?>
</footer>
