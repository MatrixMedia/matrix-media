<?php
/**
 * About Info layout
 * Fields: highlights (repeater: number, enable_plus, enable_percent, heading, description), rating_gallery (gallery), description, cta_text, cta_link
 */

$highlights     = get_sub_field('highlights');
$rating_gallery = get_sub_field('rating_gallery');
$description    = get_sub_field('description');
$cta_text       = get_sub_field('cta_text');
$cta_link       = get_sub_field('cta_link');

if ( empty( $highlights ) || empty( $description ) ) {
    return;
}
?>
<section class="about-Matrix pad-bottom-70 pad-top-70">
    <div class="container">
        <div class="about-top mar-bottom-70" data-aos="fade-up" data-aos-duration="2000">
            <div class="about-growth-wrapper">
                <div class="about-growth-left">
                    <div class="stats-wrapper">
                        <?php foreach ( $highlights as $highlight ): ?>
                            <div class="stat-card">
                                <h2 class="counter-number" data-count="<?php echo esc_attr( $highlight['number'] ); ?>" data-sign="<?php echo ! empty( $highlight['enable_plus'] ) ? '+' : ( ! empty( $highlight['enable_percent'] ) ? '%' : ' ' ); ?>" data-duration="4000">
                                    <?php echo esc_html( $highlight['number'] ); ?>
                                    <?php 
                                        if ( ! empty( $highlight['enable_plus'] ) ) {
                                            echo '+';
                                        } elseif ( ! empty( $highlight['enable_percent'] ) ) {
                                            echo '%';
                                        }
                                    ?>
                                </h2>

                                <?php if ( ! empty( $highlight['heading'] ) ): ?>
                                    <h4><?php echo esc_html( $highlight['heading'] ); ?></h4>
                                <?php endif; ?>
                                
                                <?php if ( ! empty( $highlight['description'] ) ): ?>
                                    <p><?php echo esc_html( $highlight['description'] ); ?></p>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <?php if ( $rating_gallery ): ?>
                        <div class="review-wrapper">
                            <?php foreach ( $rating_gallery as $image ): ?>
                                <div class="review-card">
                                    <?php echo wp_get_attachment_image( $image, 'full' ); ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="about-growth-right">
                    <?php if ( $description ): ?>
                        <?php echo wp_kses_post( $description ); ?>
                    <?php endif; ?>

                    <?php if ( $cta_text && $cta_link ): ?>
                        <a href="<?php echo esc_url( $cta_link ); ?>" class="btn-fill">
                            <span><?php echo esc_html( $cta_text ); ?></span>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>
