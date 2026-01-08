<?php
/*
Template Name: Contact Page
*/
get_header(); ?>

<main class="contact-page">
  <h1><?php the_title(); ?></h1>

  <p>Email: <?php the_field('contact_email'); ?></p>
  <p>Phone: <?php the_field('contact_phone'); ?></p>
  <p>Address: <?php the_field('contact_address'); ?></p>

  <?php if ( get_field('map_embed') ) : ?>
    <iframe 
      src="<?php the_field('map_embed'); ?>" 
      width="600" 
      height="450" 
      style="border:0;" 
      allowfullscreen="" 
      loading="lazy"
      referrerpolicy="no-referrer-when-downgrade">
    </iframe>
  <?php endif; ?>
</main>

<?php get_footer(); ?>
