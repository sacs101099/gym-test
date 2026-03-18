<?php get_header(); ?>
<section class="hero">
  <div class="wrap">
    <h1>Build Strength. Improve Fitness. Stay Consistent.</h1>
    <p>GymFit helps beginners and experienced members train safely with expert coaching, structured plans, and a motivating community environment.</p>
    <div class="cta-row">
      <a class="btn btn-primary" href="<?php echo esc_url(home_url('/membership-plans/')); ?>">View Memberships</a>
      <a class="btn btn-secondary" href="<?php echo esc_url(home_url('/personal-training/')); ?>">Personal Training</a>
    </div>
  </div>
</section>
<div class="content-area">
<?php if (have_posts()) : while (have_posts()) : the_post(); ?>
  <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>><div class="entry-content"><?php the_content(); ?></div></article>
<?php endwhile; endif; ?>

<section class="page-section">
  <h2>Latest Fitness Articles</h2>
  <div class="post-list">
    <?php $latest = new WP_Query(array('post_type' => 'post', 'posts_per_page' => 3));
    if ($latest->have_posts()) :
      while ($latest->have_posts()) : $latest->the_post(); ?>
        <article class="post-card">
          <p class="meta"><?php echo get_the_date(); ?></p>
          <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
          <p><?php echo wp_trim_words(get_the_excerpt(), 22); ?></p>
        </article>
      <?php endwhile; wp_reset_postdata(); else : ?><p>No posts found.</p><?php endif; ?>
  </div>
</section>
</div>
<?php get_footer(); ?>
