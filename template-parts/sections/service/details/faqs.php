<?php
/**
 * FAQs Section
 * Fields: title, faqs (repeater: question, answer)
 */
$title = get_sub_field( 'title' );
$faqs  = get_sub_field( 'faqs' );

if ( empty( $faqs ) ) {
    return;
}
?>

<section class="faq-section pad-top-70 _pad-bottom-50" data-aos="fade-up" data-aos-duration="1000">
    <div class="container">
        <?php if ( $title ) : ?>
            <h2 class="section-title text-center mar-bottom-50" data-aos="zoom-in" data-aos-duration="1000">
                <?php echo esc_html( $title ); ?>
            </h2>
        <?php endif; ?>

        <div class="faq-wrap">
            <div class="faq-accordion">
                <?php foreach ( $faqs as $faq ) : ?>
                    <div class="faq-item">
                        <button type="button" class="faq-question">
                            <?php echo esc_html( $faq['question'] ); ?>
                            <span class="faq-toggle"></span>
                        </button>
                        <div class="faq-answer">
                            <p><?php echo wp_kses_post( $faq['answer'] ); ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>
