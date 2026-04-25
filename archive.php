<?php
/**
 * Archive template.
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
        <h1 class="display-5" data-reveal><?php the_archive_title(); ?></h1>
        <p class="lead mb-0"><?php the_archive_description(); ?></p>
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
                                <h2 class="h5" data-reveal><a class="text-decoration-none link-dark" href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                                <p class="mb-0"><?php echo esc_html(wp_trim_words(get_the_excerpt() ? get_the_excerpt() : wp_strip_all_tags(get_the_content()), 18)); ?></p>
                            </div>
                        </article>
                    </div>
                <?php endwhile; ?>
            <?php else : ?>
                <div class="col-12" data-reveal>
                    <div class="ltc-soft-card p-4">
                        <p class="mb-0"><?php esc_html_e('No content found in this archive.', 'consultancy'); ?></p>
                    </div>
                </div>
            <?php endif; ?>
        </div>
        <div class="pt-4"><?php the_posts_pagination(); ?></div>
    </div>
</section>

<?php
get_footer();
