<?php
/**
 * CTA Section Template
 * Fields: title, description, cta_text, cta_link
 */
$title       = get_sub_field('title');
$description = get_sub_field('description');
$cta_text    = get_sub_field('cta_text');
$cta_link    = get_sub_field('cta_link');

if ( empty( $cta_text ) && empty( $cta_link ) ) {
    return;
}
?>

<section class="pad-top-70" data-aos="fade-up" data-aos-duration="2000">
    <div class="container">
        <div class="dedicated-area">
            <?php if ( $title ) : ?>
                <h2><?php echo esc_html( $title ); ?></h2>
            <?php endif; ?>
            <?php if ( $description ) : ?>
                <p><?php echo esc_html( $description ); ?></p>
            <?php endif; ?>
            
            <?php if ( $cta_link ) : ?>
                <a href="<?php echo esc_url( $cta_link ); ?>" class="btn-fill">
                    <span><?php echo esc_html( $cta_text ); ?></span>
                </a>
            <?php endif; ?>
        </div>
    </div>
</section>
