<?php
/**
 * Single post template.
 *
 * @package Consultancy
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();
?>
<?php if (have_posts()) : ?>
    <?php while (have_posts()) : the_post(); ?>
        <header class="py-5">
            <div class="container-xl">
                <p class="text-uppercase text-secondary mb-2"><?php echo esc_html(get_the_date()); ?></p>
                <h1 class="display-5 mb-0" data-reveal><?php the_title(); ?></h1>
            </div>
        </header>

        <section class="pb-5">
            <div class="container-xl">
                <article class="ltc-soft-card p-4 p-lg-5" data-reveal>
                    <?php if (has_post_thumbnail()) : ?>
                        <div class="mb-4">
                            <?php the_post_thumbnail('large', array('class' => 'w-100 rounded-4')); ?>
                        </div>
                    <?php endif; ?>
                    <div class="entry-content">
                        <?php the_content(); ?>
                    </div>
                </article>
            </div>
        </section>
    <?php endwhile; ?>
<?php endif; ?>

<?php
get_footer();
