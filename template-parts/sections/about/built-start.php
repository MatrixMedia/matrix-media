<?php
/**
 * Built Start layout
 * Fields: title, solutions (repeater: heading, description), cta_text, cta_link
 */
$title     = get_sub_field( 'title' );
$solutions = get_sub_field( 'solutions' );
$cta_text  = get_sub_field( 'cta_text' );
$cta_link  = get_sub_field( 'cta_link' );

if ( empty( $solutions ) ) {
    return;
}
?>

<section class="industry-section industry-section-about">
    <div class="container" data-aos="fade-up" data-aos-duration="2000">
        <?php if ( $title ) : ?>
            <h2 class="center-title"><?php echo esc_html( $title ); ?></h2>
        <?php endif; ?>
        <div class="solution-wrapper">
            <?php foreach ( $solutions as $solution ) : ?>
                <div class="solution-card vertical">
                    <div class="solution-content text-2line">
                        <?php if ( $solution['heading'] ) : ?>
                            <h2><?php echo esc_html( $solution['heading'] ); ?></h2>
                        <?php endif; ?>

                        <?php if ( $solution['description'] ) : ?>
                            <p><?php echo esc_html( $solution['description'] ); ?></p>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <?php if ( $cta_text && $cta_link ) : ?>
            <div class="text-center mar-top-30">
                <a class="btn-fill" href="<?php echo esc_url( $cta_link ); ?>">
                    <span><?php echo esc_html( $cta_text ); ?></span>
                </a>
            </div>
        <?php endif; ?>
    </div>
</section>
