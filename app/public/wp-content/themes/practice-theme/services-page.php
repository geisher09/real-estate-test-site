<?php
/*
Template Name: Services Page
*/
get_header(); 
?>

<main class="services-page">
  <h1><?php the_title(); ?></h1>


  <?php
  $services = new WP_Query(array(
        'post_type' => 'services',
        'posts_per_page' => -1,
        'orderby' => 'title',   // sort by post title
        'order' => 'ASC'        // ascending`
  ));

  if($services->have_posts()) :
      echo '<div class="services-grid">';
      while($services->have_posts()) : $services->the_post(); ?>
          <div class="service-item">
              <?php if(has_post_thumbnail()) : ?>
                  <?php the_post_thumbnail('medium', ['alt' => get_the_title()]); ?>
              <?php endif; ?>
              <h3><?php the_title(); ?></h3>
              <p><?php the_content(); ?></p>
          </div>
      <?php endwhile;
      echo '</div>';
      wp_reset_postdata();
  else:
      echo '<p>No services found.</p>';
  endif;
  ?>

</main>

<?php get_footer(); ?>
