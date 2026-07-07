<?php
/**
 * Hero Area
 * Fields: tags (taxonomy field), title, description, impact_metrics (repeater), image
 */
$title          = get_sub_field( 'title' );
$tags           = get_sub_field( 'tags' );
$description    = get_sub_field( 'description' );
$image          = get_sub_field( 'image' );
$impact_metrics = get_sub_field( 'impact_metrics' );

if ( empty( $title ) || empty( $image ) ) {
    return;
}
?>

<section class="hero-section case-stdy-2-hero" data-aos="fade-in" data-aos-duration="1000">
    <div class="container">
        <div class="home-banner _mar-bottom-30">
            <div class="left">
                <?php if ( $tags ) : ?>
                    <div class="banner-badges" data-aos="fade-in" data-aos-duration="1000">
                        <?php foreach ( $tags as $tag ) : ?>
                            <div class="banner-badge"><?php echo esc_html( $tag->name ); ?></div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <?php if ( $title ) : ?>
                    <h1 data-aos="fade-in" data-aos-duration="1000" data-aos-delay="600">
                        <?php echo esc_html( $title ); ?>
                    </h1>
                <?php endif; ?>

                <?php if ( $description ) : ?>
                    <p data-aos="fade-in" data-aos-duration="1000" data-aos-delay="700">
                        <?php echo esc_html( $description ); ?>
                    </p>
                <?php endif; ?>
                
                <?php if ( $impact_metrics ) : ?>
                    <ul class="banner-counter-row">
                    <?php foreach ( $impact_metrics as $index => $metric ) : ?>
                        <li data-aos="zoom-in" data-aos-duration="500" data-aos-delay="<?php echo esc_attr( 800 + ( $index * 100 ) ); ?>">
                            <?php if ( $metric['label'] ) : ?>
                                <div class="counter"><?php echo esc_html( $metric['label'] ); ?></div>
                            <?php endif; ?>
                            <?php if ( $metric['information'] ) : ?>
                                <div class="counter-title"><?php echo esc_html( $metric['information'] ); ?></div>
                            <?php endif; ?>
                        </li>
                    <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
            <div class="right">
                <?php if ( $image ) : ?>
                    <img
                        src="<?php echo esc_url( $image['url'] ); ?>"
                        class="left-image"
                        alt="<?php echo esc_attr( $image['alt'] ); ?>"
                        data-aos="zoom-in"
                        data-aos-duration="500"
                        data-aos-delay="800"
                    />
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
