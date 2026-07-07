<?php
/**
 * Step Process Section
 * Fields: title, description, process_title, process_steps (repeater: heading, description)
 */
$title       = get_sub_field( 'title' );
$description = get_sub_field( 'description' );
$process_title = get_sub_field( 'process_title' );
$process_steps = get_sub_field( 'process_steps' );

if ( empty( $process_steps ) ) {
    return;
}
?>

<section class="growth-framework-section case-how-solve-sctn mar-top-70 mar-bottom-70" id="growth-framework">
    <div class="container" data-aos="fade-up" data-aos-duration="2000">
        <?php if ( $title ): ?>
            <h2 class="center-title case-how-solve-sctn-title"><?php echo esc_html( $title ); ?></h2>
        <?php endif; ?>

        <?php if ( $description ): ?>
            <p class="case-how-solve-sctn-para">
                <?php echo esc_html( $description ); ?>
            </p>
        <?php endif; ?>

        <div class="case-how-solve-bullet-list-row">
            <?php if ( $process_title ): ?>
                <h4 class="case-how-solve-row-title">
                    <?php echo esc_html( $process_title ); ?>
                </h4>
            <?php endif; ?>

            <?php if ( $process_steps ): ?>
                <div class="growth-timeline growth-timeline-vertical vertical">
                    <?php foreach ( $process_steps as $step ): ?>
                        <div class="growth-timeline-item growth-timeline-vertical-item">
                            <div class="timeline-dot"></div>
                            <?php if ( $step['heading'] ): ?>
                                <h3 class="timeline-item-title">
                                    <?php echo esc_html( $step['heading'] ); ?>
                                </h3>
                            <?php endif; ?>

                            <?php if ( $step['description'] ): ?>
                                <p class="timeline-item-desc">
                                    <?php echo esc_html( $step['description'] ); ?>
                                </p>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>
