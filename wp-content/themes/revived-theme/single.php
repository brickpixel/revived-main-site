<?php
/**
 * Single Blog Post Template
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

<main class="wp-block-group revived-single-post">

    <article class="revived-single-article">

        <!-- Hero -->
        <header class="revived-single-hero">
            <div class="revived-single-hero-inner">
                <p class="revived-blog-label">BLOG</p>
                <h1 class="revived-single-title"><?php the_title(); ?></h1>
                <div class="revived-single-meta">
                    <time datetime="<?php echo get_the_date('c'); ?>"><?php echo get_the_date('F j, Y'); ?></time>
                </div>
            </div>
        </header>

        <!-- Featured Image -->
        <?php if (has_post_thumbnail()) : ?>
        <div class="revived-single-featured">
            <div class="revived-single-featured-inner">
                <?php the_post_thumbnail('large', array('alt' => get_the_title())); ?>
            </div>
        </div>
        <?php endif; ?>

        <!-- Content -->
        <div class="revived-single-content">
            <div class="revived-single-content-inner">
                <?php the_content(); ?>
            </div>
        </div>

        <!-- Back to Blog -->
        <div class="revived-single-back">
            <a href="/blog/" class="revived-blog-btn-outline-dark">&larr; Back to Blog</a>
        </div>

    </article>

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
