<?php
/**
 * Archive template
 */

get_header();

$queried = get_queried_object();
?>

<section class="hero-section aiml-hero-section">
    <div class="container">
        <div class="home-banner blog-banner mar-bottom-30">
            <div class="left">
                <?php if ( is_home() && get_option( 'page_for_posts' ) ) : ?>
                    <h1><?php echo esc_html( get_the_title( get_option( 'page_for_posts' ) ) ); ?></h1>
                    <?php
                    $excerpt = get_post_field( 'post_excerpt', get_option( 'page_for_posts' ) );
                    if ( $excerpt ) : ?>
                        <p><?php echo esc_html( $excerpt ); ?></p>
                    <?php else : ?>
                        <p>Inspire better thinking and stronger business outcomes</p>
                    <?php endif; ?>
                <?php elseif ( is_post_type_archive() ) : ?>
                    <h1><?php post_type_archive_title(); ?></h1>
                <?php else : ?>
                    <h1><?php echo get_the_archive_title(); ?></h1>
                <?php endif; ?>
            </div>
            <div class="right">
                <svg xmlns="http://www.w3.org/2000/svg" width="120" height="120" viewBox="0 0 120 120" fill="none">
                    <g class="circle1">
                        <circle cx="28.3347" cy="91.6618" r="28.3347" fill="url(#paint0_linear_476_658)" />
                    </g>
                    <g class="circle2">
                        <circle cx="91.6638" cy="28.3347" r="28.3347" fill="url(#paint1_linear_476_658)" />
                    </g>
                    <path
                        d="M28.335 1.52588e-05C43.9835 0.000182246 56.6687 12.6865 56.6689 28.335C56.6689 30.7085 56.3749 33.0136 55.8252 35.2168C54.8823 57.0341 65.2928 62.4401 83.2764 64.5879C85.9266 63.7679 88.7435 63.3272 91.6631 63.3272C107.312 63.3272 119.998 76.0135 119.998 91.6621C119.998 107.311 107.312 119.996 91.6631 119.996C76.0145 119.996 63.3292 107.311 63.3291 91.6621C63.3291 89.747 63.5197 87.8759 63.8818 86.0674C66.5345 55.4072 42.0859 54.0466 29.3711 57.2617C29.6593 57.0653 29.977 56.8431 30.3232 56.5986C29.6663 56.6442 29.0034 56.6699 28.335 56.6699C12.6862 56.6699 0 43.9838 0 28.335C0.000205743 12.6864 12.6863 1.52588e-05 28.335 1.52588e-05Z"
                        fill="url(#paint2_linear_476_658)"
                    />
                    <defs>
                        <linearGradient
                            id="paint0_linear_476_658"
                            x1="28.3347"
                            y1="63.3272"
                            x2="28.3347"
                            y2="119.996"
                            gradientUnits="userSpaceOnUse"
                        >
                            <stop stop-color="#D9D9D9" />
                            <stop offset="1" stop-color="#76D3FF" />
                        </linearGradient>
                        <linearGradient
                            id="paint1_linear_476_658"
                            x1="91.6638"
                            y1="0"
                            x2="91.6638"
                            y2="56.6693"
                            gradientUnits="userSpaceOnUse"
                        >
                            <stop stop-color="#D9D9D9" />
                            <stop offset="1" stop-color="#76D3FF" />
                        </linearGradient>
                        <linearGradient
                            id="paint2_linear_476_658"
                            x1="58.0389"
                            y1="34.5486"
                            x2="58.0389"
                            y2="87.2227"
                            gradientUnits="userSpaceOnUse"
                        >
                            <stop stop-color="#D9D9D9" />
                            <stop offset="1" stop-color="#B6DBED" />
                        </linearGradient>
                    </defs>
                </svg>
            </div>
        </div>
    </div>
</section>

<section class="pad-bottom-70" data-aos="fade-up" data-aos-duration="2000">
    <div class="container">
        <?php if ( is_home() ) : ?>
        <div class="filter-wrapper filter-wrapper-blog">
            <div class="custom-select-wrapper">
                <div class="custom-select-box">
                    <div class="select-left">
                        <div class="filter-icon">
                            <img src="<?php echo esc_url( MATRIX_MEDIA_URI . '/assets/icons/case-icon-3.svg' ); ?>" alt="" />
                        </div>
                        <span class="selected-text"> Filter by Category </span>
                    </div>
                    <svg class="arrow-icon" fill="none" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                    </svg>
                </div>
                <ul class="custom-options">
                    <?php
                    $blog_url = get_permalink( get_option( 'page_for_posts' ) );
                    $current_cat = ( $queried instanceof WP_Term && $queried->taxonomy === 'category' ) ? $queried->term_id : 0;
                    ?>
                    <li class="<?php echo ! $current_cat ? 'active' : ''; ?>">
                        <a href="<?php echo esc_url( $blog_url ); ?>">All</a>
                    </li>
                    <?php
                    $categories = get_categories( array( 'hide_empty' => true ) );
                    foreach ( $categories as $cat ) :
                        $active_class = ( $current_cat === $cat->term_id ) ? 'active' : '';
                    ?>
                        <li class="<?php echo esc_attr( $active_class ); ?>">
                            <a href="<?php echo esc_url( get_category_link( $cat->term_id ) ); ?>">
                                <?php echo esc_html( $cat->name ); ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
        <?php endif; ?>

        <div class="blog-listing">
            <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
            <div class="blog-box">
                <?php if ( has_post_thumbnail() ) : ?>
                <div class="pic">
                    <a href="<?php the_permalink(); ?>"><?php the_post_thumbnail( 'matrix-card' ); ?></a>
                </div>
                <?php endif; ?>
                <div class="blog-title">
                    <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                </div>
                <div class="date-time">
                    <div class="date"><?php echo get_the_date( 'M j, Y' ); ?></div>
                    <div class="time"><?php echo Theme_Templates::get_reading_time(); ?></div>
                </div>
            </div>
            <?php endwhile; endif; ?>
        </div>

        <?php Theme_Templates::pagination(); ?>
    </div>
</section>

<?php
get_footer();
