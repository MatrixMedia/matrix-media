<?php
/**
 * Growth Framework
 * Fields: title, items (repeater: heading, description)
 */
$title = get_sub_field( 'title' );
$items = get_sub_field( 'growth_items' );

if ( empty( $items ) ) {
    return;
}
?>

<section
    class="growth-framework-section pad-bottom-50"
    id="growth-framework"
    data-aos="fade-up"
    data-aos-duration="2000"
>
    <div class="container">
        <?php if ( $title ) : ?>
            <h2 class="section-title mar-bottom-50">
                <?php echo esc_html( $title ); ?>
            </h2>
        <?php endif; ?>
        <div class="growth-timeline six-columns">
            <?php foreach ( $items as $item ) : ?>
                <div class="growth-timeline-item">
                    <div class="timeline-dot"></div>
                    <?php if ( $item['heading'] ) : ?>
                        <h3 class="timeline-item-title">
                            <?php echo esc_html( $item['heading'] ); ?>
                        </h3>
                    <?php endif; ?>

                    <?php if ( $item['description'] ) : ?>
                        <p class="timeline-item-desc">
                            <?php echo esc_html( $item['description'] ); ?>
                        </p>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
