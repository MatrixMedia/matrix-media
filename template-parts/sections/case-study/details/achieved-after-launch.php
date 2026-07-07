<?php
/**
 * Achieved After Launch
 * Fields: title, description, cards (repeater: heading, description)
 */
$title        = get_sub_field( 'title' );
$description  = get_sub_field( 'description' );
$achievements = get_sub_field( 'achievements' );

if ( empty( $achievements ) ) {
    return;
}
?>

<section class="servinn-achieved-sctn pad-top-70 pad-bottom-70" data-aos="fade-up" data-aos-duration="2000">
    <div class="container">
        <?php if ( $title ): ?>
            <h2 class="center-title servinn-achieved-sctn-title"><?php echo esc_html( $title ); ?></h2>
        <?php endif; ?>
        
        <?php if ( $description ): ?>
            <p class="servinn-achieved-sctn-para">
                <?php echo esc_html( $description ); ?>
            </p>
        <?php endif; ?>
        
        <?php if ( $achievements ): ?>
            <div class="servinn-achieved-cards-list">
                <?php foreach ( $achievements as $index => $achievement ): ?>
                    <div class="servinn-achieved-card" data-aos="zoom-in" data-aos-duration="1000" data-aos-delay="<?php echo $index * 200; ?>">
                        <?php if ( $achievement['heading'] ): ?>
                            <h3 class="servinn-achieved-card-hdng"><?php echo esc_html( $achievement['heading'] ); ?></h3>
                        <?php endif; ?>

                        <?php if ( $achievement['description'] ): ?>
                            <p class="servinn-achieved-card-para"><?php echo esc_html( $achievement['description'] ); ?></p>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
