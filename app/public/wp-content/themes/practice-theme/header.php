<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<header>
  <!-- Header Banner (Dismissible) -->
  <div id="header-banner" class="header-banner"
    style="background-image: url('<?php echo get_template_directory_uri(); ?>/assets/images/backgrounds/design-3.svg');">
    <div>
      <span>✨Discover Your Dream Property with Estatein</span>
      <a href="blog">Learn More</a>
    </div>
    <button id="close-banner" class="close-banner">
      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" strokeWidth={1.5} stroke="currentColor" className="size-6">
        <path strokeLinecap="round" strokeLinejoin="round" d="M6 18 18 6M6 6l12 12" />
      </svg>
    </button>
  </div>

  <!-- Site Header / Navbar -->
  <header class="site-header">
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

    <div class="contact-us-button">
      <a href="contact" class="nav-btn">Contact Us</a>
    </div>

    <!-- Hamburger Heroicon -->
    <div class="hamburger">
      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5M12 17.25h8.25" />
      </svg>
    </div>

  </header>

</header>
