<?php
/**
 * Case Studies Card layout
 * Fields: title, description, case_studies(Releationship), cta_text, cta_link
 */
$title        = get_sub_field( 'title' );
$description  = get_sub_field( 'description' );
$case_studies = get_sub_field( 'case_studies' );
$cta_text     = get_sub_field( 'cta_text' );
$cta_link     = get_sub_field( 'cta_link' );

if ( empty( $case_studies ) ) {
    return;
}
?>

<section class="case-study-section" data-aos="fade-up" data-aos-duration="2000">
    <div class="container">
        <div class="section-top">
            <div class="heading-part">
                <?php if ( $title ) : ?>
                    <h2><?php echo esc_html( $title ); ?></h2>
                <?php endif; ?>

                <?php if ( $description ) : ?>
                    <p><?php echo esc_html( $description ); ?></p>
                <?php endif; ?>
            </div>
        </div>

        <div class="owl-carousel case-study-slider">
            <?php foreach ( $case_studies as $case_study ) :
                $excerpt    = get_field( 'excerpt', $case_study->ID );
                $sector     = get_field( 'sectors', $case_study->ID );
                $highlights = get_field( 'highlights', $case_study->ID );
                $tag        = $sector ? $sector->post_title : '';
            ?>
                <div class="case-item">
                    <?php if ( has_post_thumbnail( $case_study->ID ) ) : ?>
                        <div class="case-image">
                            <?php echo wp_get_attachment_image( get_post_thumbnail_id( $case_study->ID ), 'full' ); ?>
                        </div>
                    <?php endif; ?>
                    <div class="case-content">
                        <span class="tag"><?php echo esc_html( $tag ); ?></span>
                        <div class="case-mob">
                            <div class="lft-content">
                                <h3><?php echo esc_html( get_the_title( $case_study->ID ) ); ?></h3>
                                <p class="desc">
                                    <?php echo esc_html( $excerpt ); ?>
                                </p>
                            </div>
                            <?php if ( $highlights && is_array( $highlights ) ) : ?>
                                <div class="stats">
                                    <?php foreach ( array_slice( $highlights, 0, 4 ) as $highlight ) : ?>
                                        <div class="stat-item">
                                            <h4><?php echo esc_html( $highlight['label'] ?? '' ); ?></h4>
                                            <p><?php echo esc_html( $highlight['value'] ?? '' ); ?></p>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="btn-group">
                            <?php if ( get_permalink( $case_study->ID ) ) : ?>
                                <a href="<?php echo esc_url( get_permalink( $case_study->ID ) ); ?>" class="btn">
                                    <span>Explore</span>
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        
        <?php if ( $cta_text && $cta_link ) : ?>
            <div class="text-center action-row-with-knob mar-top-30">
                <a href="<?php echo esc_url( $cta_link ); ?>" class="btn">
                    <span><?php echo esc_html( $cta_text ); ?></span>
                </a>
                <div class="switch">
                    <div class="knob"></div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>