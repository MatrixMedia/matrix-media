
<?php
/**
 * Our Mission layout
 * Fields: cards (repeater: pre_heading, heading, description)
 */

$cards = get_sub_field( 'cards' );

if ( empty( $cards ) ) {
    return;
}
?>

<section class="matrix-mission pad-bottom-50 pad-top-50" data-aos="fade-up" data-aos-duration="2000">
    <div class="container">
        <div class="about-bottom">
            <div class="mission-wrapper">
                <?php foreach ( $cards as $card ) : ?>
                    <div class="mission-card">
                        <?php if ( ! empty( $card['pre_heading'] ) ) : ?>
                            <span class="card-label"><?php echo esc_html( $card['pre_heading'] ); ?></span>
                        <?php endif; ?>
                        
                        <?php if ( ! empty( $card['heading'] ) ) : ?>
                            <h3><?php echo esc_html( $card['heading'] ); ?></h3>
                        <?php endif; ?>
                        
                        <?php if ( ! empty( $card['description'] ) ) : ?>
                            <p><?php echo esc_html( $card['description'] ); ?></p>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>
