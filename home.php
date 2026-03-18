<?php get_header(); ?>
<div class="content-area">
  <h1>Fitness Blog</h1>
  <p class="meta">Newest posts appear first to demonstrate serial content aggregation.</p>
  <div class="post-list">
    <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
      <article class="post-card">
        <p class="meta"><?php echo get_the_date(); ?> · <?php the_category(', '); ?></p>
        <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
        <p><?php echo wp_trim_words(get_the_excerpt(), 28); ?></p>
        <a href="<?php the_permalink(); ?>">Read more</a>
      </article>
    <?php endwhile; else: ?><p>No posts available.</p><?php endif; ?>
  </div>
</div>
<?php get_footer(); ?>
