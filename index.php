<?php
/**
 * Main index template.
 *
 * @package Consultancy
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();
?>
<header class="py-5">
    <div class="container-xl">
        <h1 class="display-5" data-reveal><?php single_post_title(__('News', 'consultancy')); ?></h1>
        <p class="lead mb-0"><?php esc_html_e('Latest updates from Lote Tree Consultancy Ltd.', 'consultancy'); ?></p>
    </div>
</header>

<section class="pb-5">
    <div class="container-xl">
        <div class="row g-4">
            <?php if (have_posts()) : ?>
                <?php while (have_posts()) : the_post(); ?>
                    <div class="col-lg-4" data-reveal>
                        <article class="ltc-soft-card ltc-article-card h-100">
                            <?php if (has_post_thumbnail()) : ?>
                                <?php the_post_thumbnail('large', array('class' => 'w-100', 'style' => 'height:220px;object-fit:cover;')); ?>
                            <?php endif; ?>
                            <div class="p-4">
                                <p class="small text-uppercase text-secondary mb-1"><?php echo esc_html(get_the_date()); ?></p>
                                <h2 class="h5" data-reveal><a class="link-dark text-decoration-none" href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                                <p class="text-dark-emphasis mb-3"><?php echo esc_html(wp_trim_words(get_the_excerpt() ? get_the_excerpt() : wp_strip_all_tags(get_the_content()), 22)); ?></p>
                                <a href="<?php the_permalink(); ?>" class="btn ltc-btn-outline-brand btn-sm"><?php esc_html_e('Continue reading', 'consultancy'); ?></a>
                            </div>
                        </article>
                    </div>
                <?php endwhile; ?>
            <?php else : ?>
                <div class="col-12" data-reveal>
                    <div class="ltc-soft-card p-4">
                        <h2 class="h4" data-reveal><?php esc_html_e('No posts yet', 'consultancy'); ?></h2>
                        <p class="mb-0"><?php esc_html_e('Publish your first post from the WordPress dashboard and it will appear here.', 'consultancy'); ?></p>
                    </div>
                </div>
            <?php endif; ?>
        </div>
        <div class="pt-4">
            <?php the_posts_pagination(); ?>
        </div>
    </div>
</section>

<?php
get_footer();
