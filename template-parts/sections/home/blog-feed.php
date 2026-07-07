<?php
/**
 * Blog Feed layout
 * Fields: heading, blogs, cta_text, cta_link
 */
$heading  = get_sub_field( 'heading' );
$blogs    = get_sub_field( 'blogs' );
$cta_text = get_sub_field( 'cta_text' );
$cta_link = get_sub_field( 'cta_link' );

if ( empty( $blogs ) ) {
    return;
}
?>

<section class="blog-section pad-top-70" data-aos="fade-up" data-aos-duration="2000">
    <div class="container">
        <h2 class="pad-bottom-50">From Our Blog</h2>
        <div class="blog-row">
            <?php foreach ( $blogs as $blog ) : ?>
                <div class="blog-box">
                    <div class="pic">
                        <a href="<?php echo esc_url( get_permalink( $blog->ID ) ); ?>">
                            <?php echo get_the_post_thumbnail( $blog->ID, 'matrix-card' ); ?>
                        </a>
                    </div>

                    <?php
                    $categories = get_the_category( $blog->ID );
                    if ( $categories ) : ?>
                        <div class="blog-tag">
                            <?php foreach ( $categories as $category ) : ?>
                                <span class="item"><?php echo esc_html( $category->name ); ?></span>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <?php
                    $title = get_the_title( $blog->ID );
                    if ( $title ) : ?>
                        <div class="blog-title"><?php echo esc_html( $title ); ?></div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>

        <?php if ( $cta_text ) : ?>
            <div class="center-align">
                <a class="btn" href="<?php echo esc_url( $cta_link ?: '#' ); ?>">
                    <span><?php echo esc_html( $cta_text ); ?></span>
                </a>
            </div>
        <?php endif; ?>
    </div>
</section>
