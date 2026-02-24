<?php
/**
 * Template Name: Blog Listing
 * Description: Displays blog posts in a 3x3 grid with pagination.
 */

// Pre-render block template parts so their layout CSS is registered before wp_head()
ob_start();
block_template_part('header');
$header_html = ob_get_clean();

ob_start();
block_template_part('footer');
$footer_html = ob_get_clean();
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<div class="wp-site-blocks">

<?php echo $header_html; ?>

<?php

$paged = get_query_var('paged') ? get_query_var('paged') : 1;

$args = array(
    'post_type'      => 'post',
    'post_status'    => 'publish',
    'posts_per_page' => 9,
    'paged'          => $paged,
    'orderby'        => 'date',
    'order'          => 'DESC',
);

$blog_query = new WP_Query($args);
?>

<main class="wp-block-group revived-blog-page">

    <!-- Hero Section -->
    <section class="revived-blog-hero">
        <div class="revived-blog-hero-inner">
            <p class="revived-blog-label">BLOG</p>
            <h1 class="revived-blog-title">Insights &amp; <em>Updates</em></h1>
            <p class="revived-blog-subtitle">Tips, trends, and stories from the world of mobile IV therapy and event wellness.</p>
        </div>
    </section>

    <!-- Blog Grid -->
    <section class="revived-blog-grid-section">
        <div class="revived-blog-grid-inner">

            <?php if ($blog_query->have_posts()) : ?>

                <div class="revived-blog-grid">
                    <?php while ($blog_query->have_posts()) : $blog_query->the_post(); ?>

                        <article class="revived-blog-card">
                            <a href="<?php the_permalink(); ?>" class="revived-blog-card-link">

                                <div class="revived-blog-card-image">
                                    <?php if (has_post_thumbnail()) : ?>
                                        <?php the_post_thumbnail('medium_large', array('alt' => get_the_title())); ?>
                                    <?php else : ?>
                                        <div class="revived-blog-card-placeholder">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 48 48" fill="none" stroke="#94A3B8" stroke-width="1.5">
                                                <rect x="6" y="10" width="36" height="28" rx="4"/>
                                                <circle cx="18" cy="22" r="4"/>
                                                <path d="M6 34l10-8 6 4 8-6 12 10"/>
                                            </svg>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <div class="revived-blog-card-content">
                                    <time class="revived-blog-card-date" datetime="<?php echo get_the_date('c'); ?>">
                                        <?php echo get_the_date('F j, Y'); ?>
                                    </time>
                                    <h2 class="revived-blog-card-title"><?php the_title(); ?></h2>
                                    <p class="revived-blog-card-excerpt">
                                        <?php
                                        $excerpt = get_the_excerpt();
                                        echo wp_trim_words($excerpt, 20, '...');
                                        ?>
                                    </p>
                                    <span class="revived-blog-card-readmore">Read More &rarr;</span>
                                </div>

                            </a>
                        </article>

                    <?php endwhile; ?>
                </div>

                <!-- Pagination -->
                <?php
                $total_pages = $blog_query->max_num_pages;
                if ($total_pages > 1) :
                ?>
                <nav class="revived-blog-pagination">
                    <?php
                    echo paginate_links(array(
                        'total'     => $total_pages,
                        'current'   => $paged,
                        'prev_text' => '&larr; Previous',
                        'next_text' => 'Next &rarr;',
                        'type'      => 'list',
                    ));
                    ?>
                </nav>
                <?php endif; ?>

            <?php else : ?>

                <div class="revived-blog-empty">
                    <h2>No Posts Yet</h2>
                    <p>Check back soon for insights, tips, and updates from RevIVed Events.</p>
                </div>

            <?php endif; ?>

            <?php wp_reset_postdata(); ?>

        </div>
    </section>

    <!-- CTA Section -->
    <section class="revived-blog-cta">
        <div class="revived-blog-cta-inner">
            <h2>Ready to Elevate Your Next Event?</h2>
            <p>Discover how RevIVed Events can bring premium IV therapy to your trade show, conference, or corporate event.</p>
            <div class="revived-blog-cta-buttons">
                <a href="/free-quote/" class="revived-blog-btn-primary">Get Your Free Quote</a>
                <a href="/services/" class="revived-blog-btn-outline">View Services</a>
            </div>
        </div>
    </section>

</main>

<?php echo $footer_html; ?>

</div><!-- .wp-site-blocks -->

<?php wp_footer(); ?>
</body>
</html>
