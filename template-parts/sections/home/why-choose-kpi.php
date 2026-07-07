<?php
/**
 * Why Choose Matrix KPI Cards
 * Fields: title, items (repeater: enable_icons(boolean), icons, heading, description)
 */
$title = get_sub_field( 'title' );
$items = get_sub_field( 'items' );

if ( empty( $items ) ) {
    return;
}
?>

<section
    class="servinn-achieved-sctn business-choose mar-bottom-50 pad-top-70 pad-bottom-70"
    data-aos="fade-up"
    data-aos-duration="2000"
>
    <div class="container">
        <h2 class="center-title servinn-achieved-sctn-title">
            <?php echo esc_html( $title ); ?>
        </h2>
        <div class="servinn-achieved-cards-list">
            <?php foreach ( $items as $item ) : ?>
                <div class="servinn-achieved-card" data-aos="zoom-in" data-aos-duration="1000" data-aos-delay="100">
                    <?php if ( $item['enable_icons'] && $item['icon'] ) : ?>
                        <img src="<?php echo esc_url( $item['icon'] ); ?>" alt="icon" />
                    <?php endif; ?>

                    <?php if ( $item['heading'] ) : ?>
                        <h5><?php echo esc_html( $item['heading'] ); ?></h5>
                    <?php endif; ?>

                    <?php if ( $item['description'] ) : ?>
                        <p><?php echo esc_html( $item['description'] ); ?></p>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
