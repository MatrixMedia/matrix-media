<?php
/**
 * Why Founders Choose
 * Fields: title, description, cta_text, cta_link, challenges (repeater: challenge, solution, impact)
 */
$title       = get_sub_field( 'title' );
$description = get_sub_field( 'description' );
$cta_text    = get_sub_field( 'cta_text' );
$cta_link    = get_sub_field( 'cta_link' );
$challenges  = get_sub_field( 'challenges' );

if ( empty( $challenges ) ) {
    return;
}
?>

<section class="service-business-sctn pad-top-70 pad-bottom-70">
    <div class="container">
        <div class="service-sctn-row">
            <div class="left-col" data-aos="fade-up" data-aos-duration="2000">
                <div class="service-sctn-contnt-wrap">
                    <?php if ( $title ) : ?>
                        <h2><?php echo esc_html( $title ); ?></h2>
                    <?php endif; ?>

                    <?php if ( $description ) : ?>
                        <p class="service-para">
                            <?php echo esc_html( $description ); ?>
                        </p>
                    <?php endif; ?>

                    <?php if ( $cta_text && $cta_link ) : ?>
                        <a href="<?php echo esc_url( $cta_link ); ?>" class="srvc-sctn-btn btn-fill srvc-sctn-btn-desktop">
                            <span><?php echo esc_html( $cta_text ); ?></span>
                        </a>
                    <?php endif; ?>
                </div>
            </div>

            <div class="right-col" data-aos="fade-up" data-aos-duration="3000">
                <div class="srvc-sctn-table">
                    <div class="srvc-sctn-table-row hd-row">
                        <div class="srvc-sctn-table-cell hdr-cell">Challenge</div>
                        <div class="srvc-sctn-table-cell hdr-cell">Our Solution</div>
                        <div class="srvc-sctn-table-cell hdr-cell">Business Impact</div>
                    </div>

                    <?php foreach ( $challenges as $challenge ) : ?>
                        <div class="srvc-sctn-table-row">
                            <button class="srvc-table-btn"></button>
                            <?php if ( $challenge['challenge'] ) : ?>
                                <div class="srvc-sctn-table-cell" data-hdtitle="Challenge">
                                    <div class="srvc-table-bullet-content"><?php echo esc_html( $challenge['challenge'] ); ?></div>
                                </div>
                            <?php endif; ?>

                            <?php if ( $challenge['solution'] ) : ?>
                                <div class="srvc-sctn-table-cell" data-hdtitle="Our Solution">
                                    <p><?php echo esc_html( $challenge['solution'] ); ?></p>
                                </div>
                            <?php endif; ?>

                            <?php if ( $challenge['impact'] ) : ?>
                                <div class="srvc-sctn-table-cell" data-hdtitle="Business Impact">
                                    <div class="srvc-table-bullet-content bold">
                                        <?php echo esc_html( $challenge['impact'] ); ?>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>

                    <?php if ( $cta_text && $cta_link ) : ?>
                        <a href="<?php echo esc_url( $cta_link ); ?>" class="srvc-sctn-btn btn-fill srvc-sctn-btn-mobile">
                            <span><?php echo esc_html( $cta_text ); ?></span>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>
