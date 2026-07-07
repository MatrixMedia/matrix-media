<?php
/**
 * Information KPI Cards
 * Fields: title, description, cards (repeater: heading, description)
 */
$title = get_sub_field( 'title' );
$cards = get_sub_field( 'kpi_cards' );

if ( empty( $cards ) ) {
    return;
}
?>

<section class="industry-section workplace-section" data-aos="fade-up" data-aos-duration="2000">
    <div class="container">
        <?php if ( $title ) : ?>
            <h2 class="center-title"><?php echo esc_html( $title ); ?></h2>
        <?php endif; ?>
        
        <div class="solution-wrapper workplace-wrapper">
            <?php if ( $cards ) : ?>
                <?php foreach ( $cards as $card ) : ?>
                    <?php 
                    $heading = isset( $card['heading'] ) ? $card['heading'] : '';
                    $description = isset( $card['description'] ) ? $card['description'] : '';
                    ?>
                    
                    <?php if ( $heading || $description ) : ?>
                        <div class="solution-card vertical">
                            <div class="solution-content">
                                <?php if ( $heading ) : ?>
                                    <h2><?php echo esc_html( $heading ); ?></h2>
                                <?php endif; ?>
                                
                                <?php if ( $description ) : ?>
                                    <p><?php echo esc_html( $description ); ?></p>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <div class="text-center mar-top-30">
            <a href="#jobopenings" class="btn-fill">
                <span>View Open Positions</span>
            </a>
        </div>
    </div>
</section>
