<?php get_header(); ?>

<?php
  $hero_title = get_field('hero_title');
  $hero_image = get_field('hero_image');
  $hero_description = get_field('hero_description');
  $primary_button_text = get_field('primary_button_text');
  $primary_button_url = get_field('primary_button_url');
  $secondary_button_text = get_field('secondary_button_text');
  $secondary_button_url = get_field('secondary_button_url');
  $stats = [
    ['number' => 'stat_1_number', 'label' => 'stat_1_label'],
    ['number' => 'stat_2_number', 'label' => 'stat_2_label'],
    ['number' => 'stat_3_number', 'label' => 'stat_3_label'],
  ];
  $featured_button_text = get_field('featured_button_text');
  $featured_button_url = get_field('featured_button_url');
?>
<section class="hero-section">
  <div class="hero-content">
    <div class="hero__title_desc">
      <?php if ($hero_title): ?>
        <h1 class="home-title"><?php echo esc_html($hero_title); ?></h1>
      <?php endif; ?>
      <?php if ($hero_description): ?>
        <p class="hero-description"><?php echo esc_html($hero_description); ?></p>
      <?php endif; ?>
    </div>

    <div class="hero__buttons">
      <?php if ($secondary_button_url): ?>
        <a href="<?php echo esc_url($secondary_button_url); ?>" class="btn-secondary">
          <?php echo esc_html($secondary_button_text); ?>
        </a>
      <?php endif; ?>
      <?php if ($primary_button_url): ?>
        <a href="<?php echo esc_url($primary_button_url); ?>" class="btn-primary">
          <?php echo esc_html($primary_button_text); ?>
        </a>
      <?php endif; ?>
    </div>

    <section class="hero__stats">
      <?php foreach($stats as $stat): ?>
        <div class="stat">
          <h2><?php the_field($stat['number']); ?></h2>
          <p><?php the_field($stat['label']); ?></p>
        </div>
      <?php endforeach; ?>
    </section>
  </div>

  <div class="hero-image-container"
        style="background-image: url('<?php echo get_template_directory_uri(); ?>/assets/images/backgrounds/hero-background.svg');">
    <?php if ($hero_image): ?>
      <img src="<?php echo esc_url($hero_image); ?>" alt="<?php echo esc_attr(get_field('hero_title')); ?>" class="hero__image">
    <?php endif; ?>
  </div>

  <?php if ($featured_button_url): ?>
    <a href="<?php echo esc_url($featured_button_url); ?>" class="featured-button-container">
      <?php
        $text = get_field('featured_button_text'); // Get circular text from ACF
        if ( $text ) : ?>
          <div id="circular-container" class="circular-container" data-text="<?php echo esc_attr($text); ?>"></div>
      <?php endif; ?>
    </a>
    <a href="<?php echo esc_url($featured_button_url); ?>" class="featured-button">
      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" strokeWidth={1.5} stroke="currentColor" className="size-6">
        <path strokeLinecap="round" strokeLinejoin="round" d="m4.5 19.5 15-15m0 0H8.25m11.25 0v11.25" />
      </svg>
    </a>
  <?php endif; ?>
</section>


<section class="cta-section"
  style="background-image: url('<?php echo get_template_directory_uri(); ?>/assets/images/backgrounds/cta-background.svg');">
  <div class="container">
    <div class="cta_title_desc">
      <h2><?php the_field('cta_title'); ?></h2>
      <p><?php the_field('cta_description'); ?></p>
    </div>
    <a href="<?php the_field('cta_button_url'); ?>" class="btn-primary">
      <?php the_field('cta_button_text'); ?>
    </a>
  </div>
</section>


<?php get_footer(); ?>
