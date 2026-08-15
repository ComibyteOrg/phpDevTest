<?php
/**
 * Template part — Property card (BEM).
 * Used by front-page.php, index.php and archive-property.php.
 * Accepts $args['demo'] for placeholder content when no posts exist.
 *
 * @package Aura_Estates
 */
$args = isset( $args ) ? $args : array();
$demo = ! empty( $args['demo'] ) ? $args['demo'] : null;

if ( $demo ) {
    $title  = $demo['title'];
    $price  = $demo['price'];
    $beds   = $demo['beds'];
    $baths  = $demo['baths'];
    $status = $demo['status'];
    $img    = $demo['image'];
    $link   = $demo['link'];
    $id     = 'demo';
} else {
    $id     = get_the_ID();
    $title  = get_the_title();
    $price  = get_post_meta( $id, '_aura_price', true );
    $beds   = get_post_meta( $id, '_aura_bedrooms', true );
    $baths  = get_post_meta( $id, '_aura_bathrooms', true );
    $status = get_post_meta( $id, '_aura_status', true );
    $img    = has_post_thumbnail() ? get_the_post_thumbnail_url( $id, 'large' )
                                   : aura_estates_placeholder_img();
    $link   = get_permalink();
}
?>

<article class="property-card reveal" id="property-<?php echo esc_attr( $id ); ?>">
    <a class="property-card__media" href="<?php echo esc_url( $link ); ?>" aria-label="<?php echo esc_attr( $title ); ?>">
        <img class="property-card__image" src="<?php echo aura_estates_esc_src( $img ); ?>" alt="<?php echo esc_attr( $title ); ?>">

        <?php if ( $status ) : ?>
            <span class="property-card__badge<?php echo ( 'sold' === strtolower( $status ) || 'exclusive' === strtolower( $status ) ) ? ' property-card__badge--alt' : ''; ?>">
                <?php echo esc_html( $status ); ?>
            </span>
        <?php endif; ?>
    </a>

    <div class="property-card__body">
        <h3 class="t-headline property-card__title">
            <a href="<?php echo esc_url( $link ); ?>"><?php echo esc_html( $title ); ?></a>
        </h3>

        <?php if ( $price ) : ?>
            <p class="property-card__price"><?php echo esc_html( $price ); ?></p>
        <?php endif; ?>

        <div class="property-card__meta">
            <?php if ( $beds ) : ?>
                <span class="property-card__meta-item">
                    <svg class="property-card__meta-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                        <path d="M3 12V7a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v5"></path>
                        <path d="M3 12h18v6H3z"></path>
                        <path d="M7 12V9.5"></path>
                    </svg>
                    <?php echo esc_html( $beds ); ?> <?php esc_html_e( 'Bedrooms', 'aura-estates' ); ?>
                </span>
            <?php endif; ?>

            <?php if ( $beds && $baths ) : ?>
                <span class="property-card__meta-divider" aria-hidden="true">•</span>
            <?php endif; ?>

            <?php if ( $baths ) : ?>
                <span class="property-card__meta-item">
                    <svg class="property-card__meta-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                        <path d="M4 12h16v3a4 4 0 0 1-4 4H8a4 4 0 0 1-4-4z"></path>
                        <path d="M6 12V6a2 2 0 0 1 2-2 2 2 0 0 1 2 2"></path>
                    </svg>
                    <?php echo esc_html( $baths ); ?> <?php esc_html_e( 'Bathrooms', 'aura-estates' ); ?>
                </span>
            <?php endif; ?>
        </div>
    </div>
</article>
