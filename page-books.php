<?php
/**
 * Books page template.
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
        <h1 class="display-5" data-reveal><?php esc_html_e('Books & Publications', 'consultancy'); ?></h1>
        <p class="lead mb-0"><?php esc_html_e('Showcase of authored works with direct purchase links.', 'consultancy'); ?></p>
    </div>
</header>

<section class="pb-5">
    <div class="container-xl">
        <div class="ltc-soft-card p-4 mb-4" data-reveal>
            <div class="row g-4 align-items-center">
                <div class="col-md-4">
                    <img src="https://images.unsplash.com/photo-1512820790803-83ca734da794?auto=format&fit=crop&w=1000&q=80" class="ltc-book-cover w-100" style="height: 310px" alt="Latest publication" />
                </div>
                <div class="col-md-8">
                    <p class="small text-uppercase text-secondary mb-2"><?php esc_html_e('Featured Latest Publication', 'consultancy'); ?></p>
                    <h2 class="h3" data-reveal><?php esc_html_e('Islamic Wealth, Legacy, and Responsibility', 'consultancy'); ?></h2>
                    <p><?php esc_html_e('Comprehensive guidance on preserving wealth ethically, structuring inheritance, and advancing social benefit through principled planning.', 'consultancy'); ?></p>
                    <a href="#" class="btn ltc-btn-brand"><?php esc_html_e('Purchase on Amazon', 'consultancy'); ?></a>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-4" data-reveal>
                <article class="ltc-soft-card p-3 h-100">
                    <img src="https://images.unsplash.com/photo-1481627834876-b7833e8f5570?auto=format&fit=crop&w=1000&q=80" class="ltc-book-cover w-100 mb-3" style="height: 250px" alt="Book cover" />
                    <h3 class="h5"><?php esc_html_e('Foundations of Contemporary Islamic Finance', 'consultancy'); ?></h3>
                    <p><?php esc_html_e('Applied frameworks for practitioners and advisors.', 'consultancy'); ?></p>
                    <a href="#" class="btn ltc-btn-outline-brand"><?php esc_html_e('Purchase', 'consultancy'); ?></a>
                </article>
            </div>
            <div class="col-lg-4" data-reveal>
                <article class="ltc-soft-card p-3 h-100">
                    <img src="https://images.unsplash.com/photo-1491841550275-ad7854e35ca6?auto=format&fit=crop&w=1000&q=80" class="ltc-book-cover w-100 mb-3" style="height: 250px" alt="Book cover" />
                    <h3 class="h5"><?php esc_html_e('Practical Inheritance in Muslim Families', 'consultancy'); ?></h3>
                    <p><?php esc_html_e('Readable and practical treatment of sensitive inheritance matters.', 'consultancy'); ?></p>
                    <a href="#" class="btn ltc-btn-outline-brand"><?php esc_html_e('Purchase', 'consultancy'); ?></a>
                </article>
            </div>
            <div class="col-lg-4" data-reveal>
                <article class="ltc-soft-card p-3 h-100">
                    <img src="https://images.unsplash.com/photo-1519682337058-a94d519337bc?auto=format&fit=crop&w=1000&q=80" class="ltc-book-cover w-100 mb-3" style="height: 250px" alt="Book cover" />
                    <h3 class="h5"><?php esc_html_e('Fatwa and Modern Financial Instruments', 'consultancy'); ?></h3>
                    <p><?php esc_html_e('Research-led reflections on emerging products and market practice.', 'consultancy'); ?></p>
                    <a href="#" class="btn ltc-btn-outline-brand"><?php esc_html_e('Purchase', 'consultancy'); ?></a>
                </article>
            </div>
        </div>
    </div>
</section>

<?php
get_footer();
