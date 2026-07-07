<?php
/**
 * Workflow Cards
 * Fields: image, title, description, lists, cta1_text, cta1_link, cta2_text, cta2_link
 */
$title       = get_sub_field( 'title' );
$description = get_sub_field( 'description' );
$image       = get_sub_field( 'image' );
$lists       = get_sub_field( 'lists' );
$cta1_text   = get_sub_field( 'cta_text_1' );
$cta1_link   = get_sub_field( 'cta_link_1' );
$cta2_text   = get_sub_field( 'cta_text_2' );
$cta2_link   = get_sub_field( 'cta_link_2' );

if ( empty( $description) && empty( $lists ) ) {
    return;
}
?>

<section class="workflow-section mar-top-70"  data-aos="fade-up" data-aos-duration="2000" data-aos-delay="500">
    <div class="container">
        <div class="workflow">
            <div class="left">
                <?php if ( $title ): ?>
                    <h2><?php echo esc_html( $title ); ?></h2>
                <?php endif; ?>

                <?php if ( $description ): ?>
                    <p><?php echo esc_html( $description ); ?></p>
                <?php endif; ?>

                <div class="list-content">
                    <?php if ( $lists ): ?>
                        <ul style="column-count: 2; column-gap: 30px;">
                            <?php foreach ( $lists as $list ): ?>
                                <li><?php echo esc_html( $list['text'] ); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                </div>

                <div class="btn-row">
                    <?php if ( $cta1_text ): ?>
                        <a href="<?php echo esc_url( $cta1_link ?: '#' ); ?>" class="btn-fill">
                            <span><?php echo esc_html( $cta1_text ); ?></span>
                        </a>
                    <?php endif; ?>
                    <?php if ( $cta2_text ): ?>
                        <a href="<?php echo esc_url( $cta2_link ?: '#' ); ?>" class="btn">
                            <span><?php echo esc_html( $cta2_text ); ?></span>
                        </a>
                    <?php endif; ?>
                </div>
            </div>

            <?php if ( $image ): ?>
                <div class="right">
                    <?php echo wp_get_attachment_image( $image, 'full' ); ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
  </section>