<?php
/**
 * Stats Counters layout
 * Fields: counters (repeater: number, enable_plus, enable_percent, heading, description)
 */
$counters = get_sub_field( 'counters' );

if ( empty( $counters ) ) {
    return;
}
?> 

<section class="counter-section mar-top-50" data-aos="fade-up" data-aos-duration="2000">
    <div class="container">
        <div class="counter-wrapper">
            <?php foreach ( $counters as $counter ) : ?>
                <div class="counter-box">
                    <?php if ( $counter['number'] ) : ?>
                        <div class="counter-number" data-count="<?php echo esc_attr( $counter['number'] ); ?>" data-sign="<?php echo ! empty( $counter['enable_plus'] ) ? '+' : ( ! empty( $counter['enable_percent'] ) ? '%' : ' ' ); ?>" data-duration="4000">
                            <?php echo esc_html( $counter['number'] ); ?>
                            <?php 
                                if ( ! empty( $counter['enable_plus'] ) ) {
                                    echo '+';
                                } elseif ( ! empty( $counter['enable_percent'] ) ) {
                                    echo '%';
                                }
                            ?>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ( $counter['heading'] ) : ?>
                        <h3><?php echo esc_html( $counter['heading'] ); ?></h3>
                    <?php endif; ?>

                    <?php if ( $counter['description'] ) : ?>
                        <p><?php echo esc_html( $counter['description'] ); ?></p>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

