<?php
/**
 * Leadership Team
 * Fields: title, teams (repeater: name, position, image, description, linkedin)
 */
$title = get_sub_field( 'title' );
$teams = get_sub_field( 'teams' );

if ( empty( $teams ) ) {
    return;
}
?>

<section class="team-section" data-aos="fade-up" data-aos-duration="2000">
    <div class="container">
        <?php if ( $title ) : ?>
            <h2 class="center-title"><?php echo esc_html( $title ); ?></h2>
        <?php endif; ?>

        <div class="team-grid">

            <?php foreach ( $teams as $team ) : ?>

                <div class="team-member">
                    <div class="member-top">
                        <div class="member-img">
                            <?php if ( $team['image'] ) : ?>
                                <?php echo wp_get_attachment_image( $team['image'], 'full' ); ?>
                            <?php endif; ?>
                            
                            <?php if ( $team['linkedin'] ) : ?>
                                <span class="icon-btn">
                                    <img src="<?php echo esc_url( MATRIX_MEDIA_URI ); ?>/assets/icons/linkedin.svg" alt="linkedin" class="icon" />
                                </span>
                            <?php endif; ?>
                        </div>

                        <?php if ( $team['name'] ) : ?>
                            <h5><?php echo esc_html( $team['name'] ); ?></h5>
                        <?php endif; ?>
                        
                        <?php if ( $team['position'] ) : ?>
                            <span><?php echo esc_html( $team['position'] ); ?></span>
                        <?php endif; ?>
                    </div>

                    <div class="member-details">
                        <?php if ( $team['description'] ) : ?>
                            <p><?php echo esc_html( $team['description'] ); ?></p>
                        <?php endif; ?>
                        
                        <?php if ( $team['linkedin'] ) : ?>
                            <a class="btn-noarrow icon-btn" href="<?php echo esc_url( $team['linkedin'] ); ?>">
                                <span>Connect</span> 
                                <span>
                                    <img src="<?php echo esc_url( MATRIX_MEDIA_URI ); ?>/assets/icons/linkedin.svg" alt="linkedin" class="icon" />
                                </span>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
