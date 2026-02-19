<?php
/**
 * Search Results Template
 *
 * @package SPA_Custom
 */

get_header();
?>

<div class="container page-content">

    <header class="page-header">
        <h1 class="page-title">
            <?php printf(esc_html__('Search Results for: %s', 'spa-custom'), '<span>' . get_search_query() . '</span>'); ?>
        </h1>
    </header>

    <?php if (have_posts()) : ?>
        <div class="posts-grid">
            <?php while (have_posts()) : the_post(); ?>
                <article id="post-<?php the_ID(); ?>" <?php post_class('post-card'); ?>>
                    <div class="post-card-image">
                        <a href="<?php the_permalink(); ?>">
                            <?php spa_custom_post_thumbnail('spa-card'); ?>
                        </a>
                    </div>
                    <div class="post-card-body">
                        <div class="post-meta">
                            <?php spa_custom_posted_on(); ?>
                        </div>
                        <h2 class="post-card-title">
                            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                        </h2>
                        <p class="post-card-excerpt"><?php echo esc_html(get_the_excerpt()); ?></p>
                    </div>
                </article>
            <?php endwhile; ?>
        </div>

        <?php spa_custom_pagination(); ?>

    <?php else : ?>
        <div class="no-results">
            <h2><?php esc_html_e('Nothing Found', 'spa-custom'); ?></h2>
            <p><?php esc_html_e('Sorry, nothing matched your search terms. Please try different keywords.', 'spa-custom'); ?></p>
            <?php get_search_form(); ?>
        </div>
    <?php endif; ?>

</div>

<?php get_footer(); ?>
