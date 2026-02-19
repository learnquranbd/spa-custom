<?php
/**
 * Single Post Template
 *
 * @package SPA_Custom
 */

get_header();
?>

<div class="container page-content single-post-layout">

    <div class="content-area">
        <?php while (have_posts()) : the_post(); ?>

            <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                <header class="entry-header">
                    <div class="post-meta">
                        <?php spa_custom_entry_categories(); ?>
                    </div>
                    <h1 class="entry-title"><?php the_title(); ?></h1>
                    <div class="post-meta">
                        <?php spa_custom_posted_on(); ?>
                        <?php spa_custom_posted_by(); ?>
                    </div>
                </header>

                <?php if (has_post_thumbnail()) : ?>
                    <div class="entry-thumbnail">
                        <?php the_post_thumbnail('large', array('loading' => 'lazy')); ?>
                    </div>
                <?php endif; ?>

                <div class="entry-content">
                    <?php
                    the_content();

                    wp_link_pages(array(
                        'before' => '<div class="page-links">' . __('Pages:', 'spa-custom'),
                        'after'  => '</div>',
                    ));
                    ?>
                </div>

                <footer class="entry-footer">
                    <?php
                    $tags = get_the_tag_list('<span class="tag-links">', ', ', '</span>');
                    if ($tags) {
                        printf('<div class="post-tags">%s %s</div>', esc_html__('Tags:', 'spa-custom'), $tags);
                    }
                    ?>
                </footer>
            </article>

            <!-- Post Navigation -->
            <nav class="post-navigation" aria-label="<?php esc_attr_e('Post Navigation', 'spa-custom'); ?>">
                <div class="nav-links">
                    <?php
                    previous_post_link('<div class="nav-previous">%link</div>', '&larr; %title');
                    next_post_link('<div class="nav-next">%link</div>', '%title &rarr;');
                    ?>
                </div>
            </nav>

            <?php
            if (comments_open() || get_comments_number()) {
                comments_template();
            }
            ?>

        <?php endwhile; ?>
    </div>

    <?php get_sidebar(); ?>

</div>

<?php get_footer(); ?>
