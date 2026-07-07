<?php
/**
 * CTA Section
 * Fields: title, description, image
 */
$title       = get_sub_field('title');
$description = get_sub_field('description');
$image       = get_sub_field('image');

if ( empty( $title ) && empty( $image ) ) {
    return;
}
?>

<section class="question-area pad-bottom-50" data-aos="fade-up" data-aos-duration="1500" data-aos-delay="500">
    <div class="container">
        <div class="question-wrapper">
            <div class="question-card">
                <?php if ( $title ) : ?>
                    <h2><?php echo esc_html( $title ); ?></h2>
                <?php endif; ?>

                <?php if ( $description ) : ?>
                    <p><?php echo esc_html( $description ); ?></p>
                <?php endif; ?>
            </div>
            <div class="question-img">
                <?php if ( $image ) : ?>
                    <?php echo wp_get_attachment_image( $image, 'full' ); ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
