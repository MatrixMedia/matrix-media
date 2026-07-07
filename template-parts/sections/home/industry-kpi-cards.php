<?php
/**
 * Industry KPI Cards layout
 * Fields: title, kpi_cards (repeater: enable_icon, icon, heading, description cta_text, cta_link)
 */
$title = get_sub_field( 'title' );
$kpi_cards = get_sub_field( 'kpi_cards' );

if ( empty( $kpi_cards ) ) {
    return;
}
?> 

<section class="industry-section" data-aos="fade-up" data-aos-duration="2000">
    <div class="container">
        <?php if ( $title ): ?>
            <h2 class="center-title"><?php echo esc_html( $title ); ?></h2>
        <?php endif; ?>

        <div class="solution-wrapper">
            <!-- Card 1 -->
            <?php foreach ( $kpi_cards as $card ): ?>
                <div class="solution-card">
                    <?php if ( $card['enable_icon'] ): ?>
                        <div class="solution-icon">
                            <img src="<?php echo esc_url( $card['icon'] ); ?>" alt="<?php echo esc_attr( $card['heading'] ); ?>" />
                        </div>
                    <?php endif; ?>
                    <div class="solution-content">
                        <?php if ( $card['heading'] ): ?>
                        <h2><?php echo esc_html( $card['heading'] ); ?></h2>
                        <?php endif; ?>
                        <?php if ( $card['description'] ): ?>
                        <p><?php echo esc_html( $card['description'] ); ?></p>
                        <?php endif; ?>
                        <?php if ( $card['cta_text'] ): ?>
                        <a href="<?php echo esc_url( $card['cta_link'] ?: '#' ); ?>" class="btn-noarrow">
                            <span><?php echo esc_html( $card['cta_text'] ); ?></span>
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
