<?php
/**
 * The Problem KPI Cards
 * Fields: title, description, cards (repeater: heading, description)
 */
$title       = get_sub_field( 'title' );
$description = get_sub_field( 'description' );
$cards       = get_sub_field( 'problem_cards' );

if ( empty( $cards ) ) {
    return;
}
?>

<section class="case-problem-solve-sctn pad-top-70 pad-bottom-70" data-aos="fade-up" data-aos-duration="2000">
    <div class="container">
        <?php if ( $title ) : ?>
            <h2 class="center-title case-problem-sctn-title"><?php echo esc_html( $title ); ?></h2>
        <?php endif; ?>
        
        <?php if ( $description ) : ?>
            <p class="case-problem-sctn-para">
                <?php echo esc_html( $description ); ?>
            </p>
        <?php endif; ?>
        
        <div class="solution-wrapper">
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
    </div>
</section>
