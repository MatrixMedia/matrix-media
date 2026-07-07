<?php
/**
 * Perks & Benefits
 * Fields: title, benefits (repeater: icon, heading), cta_text
 */
$title    = get_sub_field( 'title' );
$benefits = get_sub_field( 'benefits' );

if ( empty( $benefits ) ) {
    return;
}
?>

<section class="industry-section perks-section" data-aos="fade-up" data-aos-duration="2000">
    <div class="container">
        <?php if ( $title ) : ?>
            <h2 class="center-title"><?php echo esc_html( $title ); ?></h2>
        <?php endif; ?>

        <div class="industry-grid">
            <?php if ( $benefits ) : ?>
                <?php foreach ( $benefits as $benefit ) : ?>
                    <a href="javascript:void(0);" class="industry-card">
                        <?php if ( $benefit['icon'] ) : ?>
                            <img src="<?php echo esc_url( $benefit['icon'] ); ?>" alt="icon" />
                        <?php endif; ?>
                        
                        <?php if ( $benefit['heading'] ) : ?>
                            <span><?php echo esc_html( $benefit['heading'] ); ?></span>
                        <?php endif; ?>
                    </a>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <div class="btn-group mar-top-30 align-center">
            <a href="#jobopenings" class="btn-fill">
                <span>View Open Positions</span>
            </a>
        </div>
    </div>
</section>
