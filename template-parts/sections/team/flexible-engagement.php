
<?php
/**
 * Flexible Engagement Models
 * Fields: title, cards (repeater: heading, description), cta_text, cta_link
 */
$title    = get_sub_field( 'title' );
$cards    = get_sub_field( 'cards' );
$cta_text = get_sub_field( 'cta_text' );
$cta_link = get_sub_field( 'cta_link' );

if ( empty( $cards ) ) {
    return;
}
?>

<section class="industry-section flexible-sec" data-aos="fade-up" data-aos-duration="2000">
    <div class="container">
        <?php if ( $title ): ?>
            <h2 class="center-title"><?php echo esc_html( $title ); ?></h2>
        <?php endif; ?>
        <div class="solution-wrapper workplace-wrapper">
            <?php foreach ( $cards as $card ): ?>
                <div class="solution-card vertical">
                    <div class="solution-icon"></div>
                    <div class="solution-content">
                        <?php if ( $card['heading'] ): ?>
                            <h2><?php echo esc_html( $card['heading'] ); ?></h2>
                        <?php endif; ?>

                        <?php if ( $card['description'] ): ?>
                            <p><?php echo esc_html( $card['description'] ); ?></p>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <?php if ( $cta_text && $cta_link ): ?>
            <div class="text-center mar-top-30">
                <a href="<?php echo esc_url( $cta_link ); ?>" class="btn-fill">
                    <span><?php echo esc_html( $cta_text ); ?></span>
                </a>
            </div>
        <?php endif; ?>
    </div>
</section>
