<?php
/**
 * Front page template — Aura Estates
 * Full-width hero, quick search filter bar, and a responsive
 * 3-column CSS Grid of property cards.
 *
 * @package Aura_Estates
 */
get_header();
?>

<main id="main-content">

    <!-- HERO -->
    <section class="hero" aria-label="<?php esc_attr_e( 'Introduction', 'aura-estates' ); ?>">
        <div class="hero__media">
            <?php
            $hero_img = get_theme_mod( 'aura_estates_hero_image' )
                ? get_theme_mod( 'aura_estates_hero_image' )
                : aura_estates_placeholder_img();
            ?>
            <img src="<?php echo aura_estates_esc_src( $hero_img ); ?>" alt="<?php esc_attr_e( 'A prestigious London townhouse at dawn', 'aura-estates' ); ?>">
        </div>
        <div class="hero__overlay" aria-hidden="true"></div>

        <div class="hero__content reveal">
            <h1 class="t-display hero__title"><?php esc_html_e( 'Exquisite Living, Redefined.', 'aura-estates' ); ?></h1>
            <p class="t-body-lg hero__subtitle">
                <?php esc_html_e( 'Discover a curated portfolio of the most prestigious properties across the United Kingdom.', 'aura-estates' ); ?>
            </p>
        </div>
    </section>

    <!-- QUICK SEARCH -->
    <section class="search-bar u-container" aria-label="<?php esc_attr_e( 'Quick property search', 'aura-estates' ); ?>">
        <form class="search-bar__inner" role="search" method="get" action="<?php echo esc_url( home_url( '/properties/' ) ); ?>">
            <div class="search-bar__field">
                <label class="t-label-sm search-bar__label" for="q-location"><?php esc_html_e( 'Location', 'aura-estates' ); ?></label>
                <div class="search-bar__control">
                    <svg class="search-bar__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                        <path d="M12 21s-7-6.5-7-11a7 7 0 0 1 14 0c0 4.5-7 11-7 11z"></path>
                        <circle cx="12" cy="10" r="2.5"></circle>
                    </svg>
                    <input class="search-bar__input" type="text" id="q-location" name="location" placeholder="<?php esc_attr_e( 'London, Surrey, Cotswolds…', 'aura-estates' ); ?>">
                </div>
            </div>

            <div class="search-bar__field">
                <label class="t-label-sm search-bar__label" for="q-type"><?php esc_html_e( 'Property Type', 'aura-estates' ); ?></label>
                <div class="search-bar__control">
                    <svg class="search-bar__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                        <path d="M3 11.5 12 4l9 7.5"></path>
                        <path d="M5 10v10h14V10"></path>
                    </svg>
                    <select class="search-bar__select" id="q-type" name="property_type">
                        <option value=""><?php esc_html_e( 'Any Type', 'aura-estates' ); ?></option>
                        <option value="townhouse"><?php esc_html_e( 'Townhouse', 'aura-estates' ); ?></option>
                        <option value="country-estate"><?php esc_html_e( 'Country Estate', 'aura-estates' ); ?></option>
                        <option value="penthouse"><?php esc_html_e( 'Penthouse', 'aura-estates' ); ?></option>
                        <option value="villa"><?php esc_html_e( 'Villa', 'aura-estates' ); ?></option>
                    </select>
                </div>
            </div>

            <div class="search-bar__field">
                <label class="t-label-sm search-bar__label" for="q-price"><?php esc_html_e( 'Price Range', 'aura-estates' ); ?></label>
                <div class="search-bar__control">
                    <svg class="search-bar__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                        <path d="M3 7h18M3 12h18M3 17h18"></path>
                        <path d="M7 4v16M17 4v16"></path>
                    </svg>
                    <select class="search-bar__select" id="q-price" name="price_range">
                        <option value=""><?php esc_html_e( 'Any Price', 'aura-estates' ); ?></option>
                        <option value="1-5">£1M – £5M</option>
                        <option value="5-10">£5M – £10M</option>
                        <option value="10-plus">£10M+</option>
                    </select>
                </div>
            </div>

            <button class="btn btn--primary" type="submit">
                <?php esc_html_e( 'Search', 'aura-estates' ); ?>
            </button>
        </form>
    </section>

    <!-- CURATED COLLECTION -->
    <section class="section u-container" aria-labelledby="curated-title">
        <div class="section__head reveal">
            <h2 class="t-headline-lg section__title" id="curated-title"><?php esc_html_e( 'Curated Collection', 'aura-estates' ); ?></h2>
            <span class="section__rule" aria-hidden="true"></span>
        </div>

        <?php
        $featured = new WP_Query(
            array(
                'post_type'      => 'property',
                'posts_per_page' => 3,
                'meta_key'       => '_aura_featured',
                'meta_value'     => '1',
                'orderby'        => 'date',
                'order'          => 'DESC',
            )
        );
        ?>

        <div class="property-grid property-grid--3col">
            <?php
            if ( $featured->have_posts() ) :
                while ( $featured->have_posts() ) :
                    $featured->the_post();
                    get_template_part( 'template-parts/property', 'card' );
                endwhile;
                wp_reset_postdata();
            else :
                foreach ( aura_estates_demo_properties() as $demo ) :
                    get_template_part( 'template-parts/property', 'card', array( 'demo' => $demo ) );
                endforeach;
            endif;
            ?>
        </div>

        <div class="reveal" style="text-align:center; margin-top: var(--space-lg);">
            <a class="btn btn--ghost" href="<?php echo esc_url( home_url( '/properties/' ) ); ?>">
                <?php esc_html_e( 'View All Properties', 'aura-estates' ); ?>
            </a>
        </div>
    </section>

</main>

<?php
get_footer();

