<?php
/**
 * Front page template (Version 3).
 *
 * @package Consultancy
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();

$services_url     = consultancy_get_page_url('services', '/services/');
$booking_url      = consultancy_get_page_url('booking', '/booking/');
$testimonials_url = consultancy_get_page_url('testimonials', '/testimonials/');
$books_url        = consultancy_get_page_url('books', '/books/');
$blog_url         = consultancy_get_blog_url();
?>
<link rel="stylesheet" href="<?php echo esc_url(get_template_directory_uri() . '/assets/css/home3-corporate.css'); ?>">

<div class="corp3-page-wrapper">

<header class="corp3-hero">
    <div class="corp3-hero-content">
        <h1 data-corp3-reveal><?php esc_html_e('Principled Shariah Guidance for Global Institutions', 'consultancy'); ?></h1>
        <p class="lead" data-corp3-reveal>
            <?php esc_html_e('Delivering authoritative, research-driven advisory services to Islamic banks, fintech innovators, and private family offices worldwide.', 'consultancy'); ?>
        </p>
        <div class="d-flex gap-4 justify-content-center flex-wrap" data-corp3-reveal>
            <a href="<?php echo esc_url($booking_url); ?>" class="btn corp3-btn-brand"><?php esc_html_e('Engage the Firm', 'consultancy'); ?></a>
            <a href="<?php echo esc_url($services_url); ?>" class="btn corp3-btn-outline" style="border-color: #FCFBF9; color: #FCFBF9 !important;"><?php esc_html_e('Our Expertise', 'consultancy'); ?></a>
        </div>
    </div>
</header>

<section class="corp3-section-space">
    <div class="container-xl">
        <h2 class="corp3-section-title" data-corp3-reveal>
            <span><?php esc_html_e('Firm Overview', 'consultancy'); ?></span>
            <?php esc_html_e('Bridging Classical Scholarship with Modern Commerce', 'consultancy'); ?>
        </h2>
        
        <div class="row corp3-split-row g-5 mb-5 mt-4">
            <div class="col-lg-6" data-corp3-reveal>
                <img src="https://images.unsplash.com/photo-1577412647305-991150c7d163?auto=format&fit=crop&w=1000&q=80" alt="Consultancy Overview" class="img-fluid corp3-split-img">
            </div>
            <div class="col-lg-6 ps-lg-5" data-corp3-reveal>
                <h3 class="mb-4"><?php esc_html_e('Uncompromising Standard of Research', 'consultancy'); ?></h3>
                <p><?php esc_html_e('Lote Tree Consultancy provides highly specialized Shariah advisory services designed specifically for the complexities of modern financial markets. We assist institutions in navigating regulatory alignment while ensuring absolute adherence to classical Islamic jurisprudence.', 'consultancy'); ?></p>
                <p class="mb-5"><?php esc_html_e('Our approach is deeply analytical, commercially aware, and completely confidential, making us the trusted advisor for sensitive product structuring and private wealth distribution.', 'consultancy'); ?></p>
                <a href="<?php echo esc_url($services_url); ?>" class="btn corp3-btn-outline"><?php esc_html_e('Learn More About Us', 'consultancy'); ?></a>
            </div>
        </div>
    </div>
</section>

<section class="corp3-section-space corp3-bg-warm">
    <div class="container-xl">
        <h2 class="corp3-section-title" data-corp3-reveal>
            <span><?php esc_html_e('Practice Areas', 'consultancy'); ?></span>
            <?php esc_html_e('Specialized Institutional Capabilities', 'consultancy'); ?>
        </h2>

        <div class="row g-x-5 g-y-4 mt-2">
            <div class="col-md-6 col-lg-4" data-corp3-reveal>
                <div class="corp3-min-card">
                    <div class="icon-wrap"><i class="bi bi-bank"></i></div>
                    <h3 class="h4"><?php esc_html_e('Islamic Banking Advisory', 'consultancy'); ?></h3>
                    <p><?php esc_html_e('Rigorous product review and structural guidance for retail and investment banks seeking market-leading Shariah compliance.', 'consultancy'); ?></p>
                    <a href="<?php echo esc_url($services_url . '#finance'); ?>" class="text-decoration-none" style="color: var(--corp3-primary); text-transform: uppercase; font-size: 0.85rem; letter-spacing: 1px; font-weight: 600;"><?php esc_html_e('Explore Practice', 'consultancy'); ?> &rarr;</a>
                </div>
            </div>
            <div class="col-md-6 col-lg-4" data-corp3-reveal>
                <div class="corp3-min-card">
                    <div class="icon-wrap"><i class="bi bi-cpu"></i></div>
                    <h3 class="h4"><?php esc_html_e('Fintech Structuring', 'consultancy'); ?></h3>
                    <p><?php esc_html_e('Translating classical principles into scalable digital applications, ensuring your technological innovations meet rigorous standards.', 'consultancy'); ?></p>
                    <a href="<?php echo esc_url($services_url . '#finance'); ?>" class="text-decoration-none" style="color: var(--corp3-primary); text-transform: uppercase; font-size: 0.85rem; letter-spacing: 1px; font-weight: 600;"><?php esc_html_e('Explore Practice', 'consultancy'); ?> &rarr;</a>
                </div>
            </div>
            <div class="col-md-6 col-lg-4" data-corp3-reveal>
                <div class="corp3-min-card">
                    <div class="icon-wrap"><i class="bi bi-shield-check"></i></div>
                    <h3 class="h4"><?php esc_html_e('Private Wealth Structuring', 'consultancy'); ?></h3>
                    <p><?php esc_html_e('Bespoke Islamic estate planning and legacy structuring tailored for high-net-worth families and private offices.', 'consultancy'); ?></p>
                    <a href="<?php echo esc_url($services_url . '#estate-planning'); ?>" class="text-decoration-none" style="color: var(--corp3-primary); text-transform: uppercase; font-size: 0.85rem; letter-spacing: 1px; font-weight: 600;"><?php esc_html_e('Explore Practice', 'consultancy'); ?> &rarr;</a>
                </div>
            </div>
            <div class="col-md-6 col-lg-4" data-corp3-reveal>
                <div class="corp3-min-card">
                    <div class="icon-wrap"><i class="bi bi-building"></i></div>
                    <h3 class="h4"><?php esc_html_e('Corporate Governance', 'consultancy'); ?></h3>
                    <p><?php esc_html_e('Establishing internal Shariah audit frameworks and compliance procedures to satisfy regulatory and stakeholder requirements.', 'consultancy'); ?></p>
                    <a href="<?php echo esc_url($services_url); ?>" class="text-decoration-none" style="color: var(--corp3-primary); text-transform: uppercase; font-size: 0.85rem; letter-spacing: 1px; font-weight: 600;"><?php esc_html_e('Explore Practice', 'consultancy'); ?> &rarr;</a>
                </div>
            </div>
            <div class="col-md-6 col-lg-4" data-corp3-reveal>
                <div class="corp3-min-card">
                    <div class="icon-wrap"><i class="bi bi-people"></i></div>
                    <h3 class="h4"><?php esc_html_e('Executive Seminars', 'consultancy'); ?></h3>
                    <p><?php esc_html_e('Masterclasses for corporate boards and executive teams to build internal capacity in Islamic financial jurisprudence.', 'consultancy'); ?></p>
                    <a href="<?php echo esc_url($services_url . '#speaking'); ?>" class="text-decoration-none" style="color: var(--corp3-primary); text-transform: uppercase; font-size: 0.85rem; letter-spacing: 1px; font-weight: 600;"><?php esc_html_e('Explore Practice', 'consultancy'); ?> &rarr;</a>
                </div>
            </div>
            <div class="col-md-6 col-lg-4" data-corp3-reveal>
                <div class="corp3-min-card">
                    <div class="icon-wrap"><i class="bi bi-journal-text"></i></div>
                    <h3 class="h4"><?php esc_html_e('Independent Research', 'consultancy'); ?></h3>
                    <p><?php esc_html_e('Commissioned research reports on emerging market trends, new financial instruments, and their Shariah implications.', 'consultancy'); ?></p>
                    <a href="<?php echo esc_url($services_url); ?>" class="text-decoration-none" style="color: var(--corp3-primary); text-transform: uppercase; font-size: 0.85rem; letter-spacing: 1px; font-weight: 600;"><?php esc_html_e('Explore Practice', 'consultancy'); ?> &rarr;</a>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="corp3-section-space">
    <div class="container-xl">
        <h2 class="corp3-section-title" data-corp3-reveal>
            <span><?php esc_html_e('Testimonials', 'consultancy'); ?></span>
            <?php esc_html_e('Trusted by Industry Leaders', 'consultancy'); ?>
        </h2>
        
        <div class="corp3-testimonial-slider owl-carousel owl-theme mt-5" data-corp3-reveal>
            <div class="corp3-testimonial h-100">
                <i class="bi bi-quote" style="font-size: 3rem; color: var(--corp3-border);"></i>
                <blockquote class="mb-4"><?php esc_html_e('The commercial awareness displayed was highly impressive. The guidance provided was exceptionally well-researched and seamlessly integrated into our existing corporate structures.', 'consultancy'); ?></blockquote>
                <p class="mb-0 text-uppercase" style="letter-spacing: 1px; font-size: 0.85rem;"><strong><?php esc_html_e('Senior Partner', 'consultancy'); ?></strong><br><span style="color: var(--corp3-text-light);"><?php esc_html_e('UK Legal Practice', 'consultancy'); ?></span></p>
            </div>
            <div class="corp3-testimonial h-100">
                <i class="bi bi-quote" style="font-size: 3rem; color: var(--corp3-border);"></i>
                <blockquote class="mb-4"><?php esc_html_e('Lote Tree brought absolute clarity and gravitas to our family office. Their handling of our private wealth structuring was unmatched in both sensitivity and scholarly depth.', 'consultancy'); ?></blockquote>
                <p class="mb-0 text-uppercase" style="letter-spacing: 1px; font-size: 0.85rem;"><strong><?php esc_html_e('Director', 'consultancy'); ?></strong><br><span style="color: var(--corp3-text-light);"><?php esc_html_e('Private Wealth Office, Australia', 'consultancy'); ?></span></p>
            </div>
            <div class="corp3-testimonial h-100">
                <i class="bi bi-quote" style="font-size: 3rem; color: var(--corp3-border);"></i>
                <blockquote class="mb-4"><?php esc_html_e('Our fintech organization needed practical Shariah guidance without compromising on rigorous compliance. The advice was precise, authoritative, and immediately actionable.', 'consultancy'); ?></blockquote>
                <p class="mb-0 text-uppercase" style="letter-spacing: 1px; font-size: 0.85rem;"><strong><?php esc_html_e('Head of Product', 'consultancy'); ?></strong><br><span style="color: var(--corp3-text-light);"><?php esc_html_e('Global Fintech Platform', 'consultancy'); ?></span></p>
            </div>
        </div>
    </div>
</section>

<section class="corp3-section-space corp3-bg-warm">
    <div class="container-xl">
        <div class="row align-items-center g-5">
            <div class="col-lg-6" data-corp3-reveal>
                <h2 class="corp3-section-title text-start mb-4">
                    <span><?php esc_html_e('Publications', 'consultancy'); ?></span>
                    <?php esc_html_e('Advancing the Discourse', 'consultancy'); ?>
                </h2>
                <p class="lead mb-5"><?php esc_html_e('Our ongoing research contributes significantly to the contemporary understanding of Islamic commercial law and private wealth structuring.', 'consultancy'); ?></p>
                <a href="<?php echo esc_url($books_url); ?>" class="btn corp3-btn-brand mb-4 mb-lg-0"><?php esc_html_e('View the Library', 'consultancy'); ?></a>
            </div>
            <div class="col-lg-6 text-center" data-corp3-reveal>
                <div class="d-inline-flex gap-4 justify-content-center" style="padding: 20px 0;">
                    <img src="https://images.unsplash.com/photo-1512820790803-83ca734da794?auto=format&amp;fit=crop&amp;w=400&amp;q=80" style="width: 220px; height: 320px; object-fit: cover; box-shadow: -15px 15px 40px rgba(0,0,0,0.1);" alt="Book">
                    <img src="https://images.unsplash.com/photo-1481627834876-b7833e8f5570?auto=format&amp;fit=crop&amp;w=400&amp;q=80" style="width: 220px; height: 320px; object-fit: cover; box-shadow: -15px 15px 40px rgba(0,0,0,0.1); margin-top: 50px;" alt="Book">
                </div>
            </div>
        </div>
    </div>
</section>

<section class="corp3-section-space" style="background-color: var(--corp3-primary-dark); color: var(--corp3-bg-light); text-align: center;">
    <div class="container-xl" data-corp3-reveal>
        <h2 class="corp3-section-title mb-4" style="color: var(--corp3-bg-white);">
            <span><?php esc_html_e('Consultation', 'consultancy'); ?></span>
            <?php esc_html_e('Initiate a Dialogue', 'consultancy'); ?>
        </h2>
        <p class="lead mx-auto mb-5" style="max-width: 600px; color: var(--corp3-bg-light); opacity: 0.9;">
            <?php esc_html_e('Contact the firm to schedule a strictly confidential discussion regarding your institutional structuring or advisory requirements.', 'consultancy'); ?>
        </p>
        <a href="<?php echo esc_url($booking_url); ?>" class="btn corp3-btn-brand" style="background-color: var(--corp3-bg-white); color: var(--corp3-primary-dark) !important;"><?php esc_html_e('Schedule an Appointment', 'consultancy'); ?></a>
    </div>
</section>

</div><!-- /.corp3-page-wrapper -->

<script src="<?php echo esc_url(get_template_directory_uri() . '/assets/js/home3-corporate.js'); ?>"></script>
<?php
get_footer();
