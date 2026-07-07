<?php
/**
 * Single Post
 */

get_header();

if ( have_posts() ) :
    while ( have_posts() ) : the_post(); ?>
        <section class="blog-detail-content-section hero-section">
            <div class="container">
                <div class="blog-detail-header text-left" data-aos="fade-up" data-aos-duration="2000">
                    <h1 class="blog-detail-title"><?php the_title(); ?></h1>
                    <p class="blog-detail-subtitle"><?php echo get_the_excerpt(); ?></p>
                    <div class="blog-detail-meta">
                        <span>Created on: <?php echo get_the_date('M j, Y'); ?></span>
                        <span class="meta-divider"></span>
                        <span>Last updated: <?php echo get_the_modified_date('M j, Y'); ?></span>
                        <span class="meta-divider"></span>
                        <span><?php echo Theme_Templates::get_reading_time(); ?></span>
                    </div>
                </div>

                <div class="blog-detail-grid top-grid">
                    <div class="blog-detail-content-wrapper" data-aos="fade-up" data-aos-duration="2000">
                        <!-- Featured Image -->
                        <div class="blog-detail-featured">
                            <?php if ( has_post_thumbnail() ) : ?>
                                <?php the_post_thumbnail( 'full', array( 'class' => 'img-fluid', 'alt' => get_the_title() ) ); ?>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Sidebar -->
                    <aside class="blog-sidebar-right" data-aos="fade-up" data-aos-duration="2000" data-aos-delay="600">
                        <?php if ( is_active_sidebar( 'blog-capabilities-desktop' ) ) : ?>
                            <?php dynamic_sidebar( 'blog-capabilities-desktop' ); ?>
                        <?php endif; ?>
                    </aside>
                </div>

                <div class="blog-detail-grid bottom-grid">
                    <!-- Left Sidebar: Table of Contents and Main Content -->
                    <div class="blog-detail-content-wrapper" data-aos="fade-up" data-aos-duration="2000">
                        <div class="blog-detail-col-wrap">
                            <!-- Left Sidebar: Table of Contents -->
                            <aside class="blog-sidebar-left">
                                <div class="sticky-toc-wrapper">
                                    <nav class="blog-toc" id="blog-toc-nav">
                                        <button class="blog-toc-mobile-arrow-btn">
                                            <img src="<?php echo esc_url( MATRIX_MEDIA_URI . '/assets/icons/accrodian-down-arrow.svg' ); ?>" alt="Close" />
                                        </button>
                                        <?php 
                                        $toc_data = Theme_Templates::generate_toc( get_the_content() );
                                        if ( $toc_data['html'] ) {
                                            echo $toc_data['html'];
                                        }
                                        ?>
                                    </nav>
                                </div>
                            </aside>

                            <!-- Middle Content Area -->
                            <article class="blog-content-middle">
                                <section class="blog-section">
                                    <?php the_content(); ?>
                                </section>

                                <div class="share-article-wrapper">
                                    <span class="share-title">Share this article</span>
                                    <div class="share-social-list">
                                        <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode( get_permalink() ); ?>"
                                           class="social-share-btn fb" target="_blank" rel="noopener noreferrer">
                                            <img src="<?php echo esc_url( MATRIX_MEDIA_URI . '/assets/icons/facebook-icon.svg' ); ?>" alt="Facebook" />
                                        </a>
                                        <a href="https://twitter.com/intent/tweet?url=<?php echo urlencode( get_permalink() ); ?>&text=<?php echo urlencode( get_the_title() ); ?>"
                                           class="social-share-btn tw" target="_blank" rel="noopener noreferrer">
                                            <img src="<?php echo esc_url( MATRIX_MEDIA_URI . '/assets/icons/x-twitter-icon.svg' ); ?>" alt="X" />
                                        </a>
                                        <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?php echo urlencode( get_permalink() ); ?>"
                                           class="social-share-btn li" target="_blank" rel="noopener noreferrer">
                                            <img src="<?php echo esc_url( MATRIX_MEDIA_URI . '/assets/icons/linkedin-icon.svg' ); ?>" alt="LinkedIn" />
                                        </a>
                                    </div>
                                </div>
                                <script>
                                document.addEventListener('DOMContentLoaded', function(){
                                    var toc = document.getElementById('blog-toc-nav');
                                    var tocLinks = toc.querySelectorAll('a[href^="#"]');
                                    var clickLock = false;

                                    // 1. Assign IDs to headings matching TOC links
                                    tocLinks.forEach(function(link){
                                        var id = link.getAttribute('href').substring(1);
                                        if (!document.getElementById(id)) {
                                            var hTags = document.querySelectorAll('h2,h3,h4,h5,h6');
                                            var text = link.textContent.trim();
                                            for (var i = 0; i < hTags.length; i++) {
                                                if (hTags[i].textContent.trim() === text) {
                                                    hTags[i].id = id;
                                                    break;
                                                }
                                            }
                                        }
                                    });

                                    // 2. Mobile dropdown toggle
                                    var arrowBtn = toc.querySelector('.blog-toc-mobile-arrow-btn');
                                    if (arrowBtn) {
                                        arrowBtn.addEventListener('click', function() {
                                            toc.classList.toggle('active');
                                        });
                                    }

                                    // 3. Active class on click + smooth scroll
                                    tocLinks.forEach(function(link){
                                        link.addEventListener('click', function(e) {
                                            e.preventDefault();
                                            clickLock = true;
                                            setTimeout(function(){ clickLock = false; }, 800);
                                            tocLinks.forEach(function(l){ l.classList.remove('active'); });
                                            link.classList.add('active');
                                            var id = link.getAttribute('href').substring(1);
                                            var target = document.getElementById(id);
                                            if (target) {
                                                target.scrollIntoView({ behavior: 'smooth' });
                                                history.pushState(null, null, '#' + id);
                                            }
                                        });
                                    });

                                    // 4. Scroll-spy via IntersectionObserver
                                    var headings = [];
                                    tocLinks.forEach(function(link){
                                        var id = link.getAttribute('href').substring(1);
                                        var el = document.getElementById(id);
                                        if (el) headings.push(el);
                                    });
                                    if (headings.length && 'IntersectionObserver' in window) {
                                        var observer = new IntersectionObserver(function(entries){
                                            if (clickLock) return;
                                            entries.forEach(function(entry){
                                                if (entry.isIntersecting) {
                                                    var id = entry.target.id;
                                                    tocLinks.forEach(function(l){
                                                        l.classList.toggle('active', l.getAttribute('href') === '#' + id);
                                                    });
                                                }
                                            });
                                        }, { rootMargin: '-80px 0px -60% 0px' });
                                        headings.forEach(function(h){ observer.observe(h); });
                                    }
                                });
                                </script>
                            </article>
                        </div>
                    </div>

                    <!-- Right Sidebar: Widgets -->
                    <aside class="blog-sidebar-right">
                        <!-- Capabilities Widget -->
                        <?php if ( is_active_sidebar( 'blog-capabilities-mobile' ) ) : ?>
                            <div data-aos="fade-up" data-aos-duration="2000" data-aos-delay="200">
                                <?php dynamic_sidebar( 'blog-capabilities-mobile' ); ?>
                            </div>
                        <?php endif; ?>

                        <!-- Popular Posts Widget -->
                        <?php if ( is_active_sidebar( 'blog-popular-posts' ) ) : ?>
                            <div data-aos="fade-up" data-aos-duration="2000" data-aos-delay="400">
                                <?php dynamic_sidebar( 'blog-popular-posts' ); ?>
                            </div>
                        <?php endif; ?>

                        <!-- Category Widget -->
                        <?php if ( is_active_sidebar( 'blog-category' ) ) : ?>
                            <div data-aos="fade-up" data-aos-duration="2000" data-aos-delay="600">
                                <?php dynamic_sidebar( 'blog-category' ); ?>
                            </div>
                        <?php endif; ?>
                    </aside>
                </div>

                <!-- Bottom Related Posts Section -->
                <?php
                $categories = get_the_category();
                if ( $categories ) :
                    $related = new WP_Query( array(
                        'category__in'       => wp_list_pluck( $categories, 'term_id' ),
                        'post__not_in'       => array( get_the_ID() ),
                        'posts_per_page'     => 3,
                        'ignore_sticky_posts' => true,
                    ) );
                    if ( $related->have_posts() ) : ?>
                        <div class="blog-detail-related mar-bottom-70" data-aos="fade-up" data-aos-duration="2000">
                            <h2 class="related-heading">More on <?php echo esc_html( $categories[0]->name ); ?></h2>
                            <div class="blog-listing">
                                <?php while ( $related->have_posts() ) : $related->the_post(); ?>
                                    <div class="blog-box">
                                        <div class="pic">
                                            <a href="<?php the_permalink(); ?>">
                                                <?php if ( has_post_thumbnail() ) : ?>
                                                    <?php the_post_thumbnail( 'matrix-card' ); ?>
                                                <?php endif; ?>
                                            </a>
                                        </div>
                                        <a href="<?php the_permalink(); ?>" class="blog-title"><?php the_title(); ?></a>
                                        <div class="date-time">
                                            <span><?php echo get_the_date( 'M j, Y' ); ?></span>
                                            <span><?php echo Theme_Templates::get_reading_time(); ?></span>
                                        </div>
                                    </div>
                                <?php endwhile; ?>
                            </div>
                        </div>
                    <?php endif;
                    wp_reset_postdata();
                endif;
                ?>
            </div>
        </section>
    <?php endwhile;
endif;

get_footer();
