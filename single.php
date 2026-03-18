<?php get_header(); ?>
<div class="content-area">
<?php if (have_posts()) : while (have_posts()) : the_post(); ?>
  <article id="post-<?php the_ID(); ?>" <?php post_class('post-card'); ?>>
    <p class="meta"><?php echo get_the_date(); ?> · <?php the_category(', '); ?></p>
    <h1 class="entry-title"><?php the_title(); ?></h1>
    <div class="entry-content"><?php the_content(); ?></div>
    <p class="meta">Tags: <?php the_tags('', ', ', ''); ?></p>
  </article>
<?php endwhile; endif; ?>
</div>
<?php get_footer(); ?>
