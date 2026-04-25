<?php
/**
 * Blog index template.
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
        <h1 class="display-5" data-reveal><?php esc_html_e('Blog & Articles', 'consultancy'); ?></h1>
        <p class="lead mb-0"><?php esc_html_e('Reflections and guidance across Islamic finance, estate planning, fatwa, and events.', 'consultancy'); ?></p>
    </div>
</header>

<section class="pb-5">
    <div class="container-xl">
        <div class="row g-4">
            <div class="col-lg-8">
                <?php if (have_posts()) : ?>
                    <?php while (have_posts()) : the_post(); ?>
                        <article class="ltc-soft-card ltc-article-card mb-4" data-reveal>
                            <?php if (has_post_thumbnail()) : ?>
                                <?php the_post_thumbnail('large', array('class' => 'w-100', 'style' => 'height: 280px; object-fit: cover;')); ?>
                            <?php endif; ?>
                            <div class="p-4">
                                <p class="small text-uppercase text-secondary mb-1">
                                    <?php
                                    $categories = get_the_category();
                                    echo esc_html(!empty($categories) ? $categories[0]->name : __('Uncategorized', 'consultancy'));
                                    ?>
                                </p>
                                <h2 class="h4" data-reveal><a class="text-decoration-none link-dark" href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                                <p class="mb-2"><?php echo esc_html(get_the_author()); ?></p>
                                <p><?php echo esc_html(wp_trim_words(get_the_excerpt() ? get_the_excerpt() : wp_strip_all_tags(get_the_content()), 32)); ?></p>
                                <div class="d-flex gap-2 flex-wrap">
                                    <a href="<?php the_permalink(); ?>" class="btn ltc-btn-outline-brand btn-sm"><?php esc_html_e('Read Article', 'consultancy'); ?></a>
                                    <a href="<?php the_permalink(); ?>" class="btn ltc-btn-outline-brand btn-sm"><i class="bi bi-share"></i> <?php esc_html_e('Share', 'consultancy'); ?></a>
                                </div>
                            </div>
                        </article>
                    <?php endwhile; ?>
                    <?php the_posts_pagination(); ?>
                <?php else : ?>
                    <div class="ltc-soft-card p-4" data-reveal>
                        <h2 class="h4" data-reveal><?php esc_html_e('No posts found', 'consultancy'); ?></h2>
                        <p class="mb-0"><?php esc_html_e('Create your first blog post in WordPress to populate this page.', 'consultancy'); ?></p>
                    </div>
                <?php endif; ?>
            </div>
            <aside class="col-lg-4" data-reveal>
                <div class="ltc-soft-card p-4 mb-4">
                    <h3 class="h5"><?php esc_html_e('Categories', 'consultancy'); ?></h3>
                    <ul class="mb-0">
                        <?php
                        $all_categories = get_categories();
                        if (!empty($all_categories)) {
                            foreach ($all_categories as $category) {
                                echo '<li><a class="link-dark text-decoration-none" href="' . esc_url(get_category_link($category->term_id)) . '">' . esc_html($category->name) . '</a></li>';
                            }
                        } else {
                            echo '<li>' . esc_html__('No categories yet.', 'consultancy') . '</li>';
                        }
                        ?>
                    </ul>
                </div>
                <div class="ltc-soft-card p-4">
                    <h3 class="h5"><?php esc_html_e('Author Profile', 'consultancy'); ?></h3>
                    <p class="mb-1"><strong><?php bloginfo('name'); ?></strong></p>
                    <p class="mb-0"><?php esc_html_e('Consultancy insights on Islamic finance, inheritance, and governance.', 'consultancy'); ?></p>
                </div>
            </aside>
        </div>
    </div>
</section>

<?php
get_footer();
