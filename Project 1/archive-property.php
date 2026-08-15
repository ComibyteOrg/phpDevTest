<?php
/**
 * Archive template — Property Catalog (archive-property.php)
 * Filter dropdown headers and a responsive 3-column CSS Grid.
 *
 * @package Aura_Estates
 */
get_header();
?>

<main id="main-content" class="section u-container">

    <!-- PAGE INTRO + FILTERS -->
    <section class="page-intro" aria-label="<?php esc_attr_e( 'Catalog filters', 'aura-estates' ); ?>">
        <h1 class="t-display page-intro__title"><?php esc_html_e( 'Browse Our Collection', 'aura-estates' ); ?></h1>

        <form class="filters" method="get" action="<?php echo esc_url( home_url( '/properties/' ) ); ?>">

            <div class="filters__group">
                <label class="t-label-sm filters__label" for="f-location"><?php esc_html_e( 'Location', 'aura-estates' ); ?></label>
                <div class="filters__control">
                    <select class="filters__select" id="f-location" name="location">
                        <option value=""><?php esc_html_e( 'All Locations', 'aura-estates' ); ?></option>
                        <option value="london"><?php esc_html_e( 'London', 'aura-estates' ); ?></option>
                        <option value="cotswolds"><?php esc_html_e( 'Cotswolds', 'aura-estates' ); ?></option>
                        <option value="surrey"><?php esc_html_e( 'Surrey', 'aura-estates' ); ?></option>
                    </select>
                    <svg class="filters__chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                        <path d="m6 9 6 6 6-6"></path>
                    </svg>
                </div>
            </div>

            <div class="filters__group">
                <label class="t-label-sm filters__label" for="f-price"><?php esc_html_e( 'Price Range', 'aura-estates' ); ?></label>
                <div class="filters__control">
                    <select class="filters__select" id="f-price" name="price_range">
                        <option value=""><?php esc_html_e( 'Any Price', 'aura-estates' ); ?></option>
                        <option value="1-5">£1M – £5M</option>
                        <option value="5-15">£5M – £15M</option>
                        <option value="15-plus">£15M+</option>
                    </select>
                    <svg class="filters__chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                        <path d="m6 9 6 6 6-6"></path>
                    </svg>
                </div>
            </div>

            <div class="filters__group">
                <label class="t-label-sm filters__label" for="f-type"><?php esc_html_e( 'Property Type', 'aura-estates' ); ?></label>
                <div class="filters__control">
                    <select class="filters__select" id="f-type" name="property_type">
                        <option value=""><?php esc_html_e( 'All Types', 'aura-estates' ); ?></option>
                        <option value="townhouse"><?php esc_html_e( 'Townhouse', 'aura-estates' ); ?></option>
                        <option value="penthouse"><?php esc_html_e( 'Penthouse', 'aura-estates' ); ?></option>
                        <option value="manor"><?php esc_html_e( 'Manor', 'aura-estates' ); ?></option>
                    </select>
                    <svg class="filters__chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                        <path d="m6 9 6 6 6-6"></path>
                    </svg>
                </div>
            </div>

            <button class="btn btn--primary" type="submit">
                <?php esc_html_e( 'Filter', 'aura-estates' ); ?>
            </button>
        </form>
    </section>

    <!-- PROPERTY GRID -->
    <section aria-label="<?php esc_attr_e( 'Property listings', 'aura-estates' ); ?>">
        <?php $archive_has_posts = have_posts(); ?>
        <div class="property-grid property-grid--3col">
            <?php
            if ( $archive_has_posts ) :
                while ( have_posts() ) :
                    the_post();
                    get_template_part( 'template-parts/property', 'card' );
                endwhile;
            else :
                foreach ( aura_estates_demo_properties() as $demo ) :
                    get_template_part( 'template-parts/property', 'card', array( 'demo' => $demo ) );
                endforeach;
            endif;
            ?>
        </div>

        <?php if ( $archive_has_posts ) : ?>
            <div style="display:flex; justify-content:center; margin-top: var(--space-lg);">
                <?php
                the_posts_pagination(
                    array(
                        'mid_size'  => 2,
                        'prev_text' => esc_html__( 'Previous', 'aura-estates' ),
                        'next_text' => esc_html__( 'Next', 'aura-estates' ),
                    )
                );
                ?>
            </div>
        <?php else : ?>
            <p class="t-body" style="margin-top: var(--space-md);"><?php esc_html_e( 'No properties match your criteria at this time.', 'aura-estates' ); ?></p>
        <?php endif; ?>
    </section>

</main>

<?php
get_footer();
