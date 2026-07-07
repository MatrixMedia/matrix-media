<?php
/**
 * Why Clients Trust
 * Fields: title, cards (repeater: heading, description)
 */
$title = get_sub_field( 'title' );
$cards = get_sub_field( 'cards' );

if ( empty( $cards ) ) {
    return;
}
?>

<section class="industry-section why-sec" data-aos="fade-up" data-aos-duration="2000">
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
                            <h3><?php echo esc_html( $card['heading'] ); ?></h3>
                        <?php endif; ?>

                        <?php if ( $card['description'] ): ?>
                            <p><?php echo esc_html( $card['description'] ); ?></p>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
