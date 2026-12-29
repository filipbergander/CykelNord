<?php

/**
 * Mall för enskilda och specifika cykelresor/turer
 */
get_header();
?>
<main id="main-content">
    <?php
    if (have_posts()) :
        while (have_posts()) :
            the_post();
            // Hämtar data för cykelresan som lagrats i custom field på wp-admin
            $trip_id    = get_the_ID();
            $badge      = get_post_meta($trip_id, 'badge', true);
            $distance   = get_post_meta($trip_id, 'distance', true);
            $elevation  = get_post_meta($trip_id, 'elevation', true);
            $price      = get_post_meta($trip_id, 'price', true);
            $meta_parts = array();
            // Sätter distans och höjdskillnad i arrayen om de finns, annars visas de inte på sidan
            if ($distance !== '') {
                $meta_parts[] = esc_html($distance);
            }
            if ($elevation !== '') {
                $meta_parts[] = esc_html($elevation);
            }

            $trips_url = home_url('/cykelresor-turer/');

            // Kontrollerar direkt om en cykelresa har någon RSVP för anmälning där datumintervallet är öppet just nu
            $has_booking = false;
            if (class_exists('Tribe__Tickets__Tickets')) {
                foreach (Tribe__Tickets__Tickets::get_all_event_tickets($trip_id) as $ticket) {
                    if (method_exists($ticket, 'date_in_range') && $ticket->date_in_range()) {
                        $has_booking = true;
                        break;
                    }
                }
            }
    ?>
            <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                <!-- Utvald bild och snabbinformation om cykelresan -->
                <section class="section section-surface">
                    <div class="container">
                        <!-- Navigering för brödsmulor -->
                        <nav class="breadcrumbs" aria-label="Navigering för brödsmulor">
                            <ol>
                                <li>
                                    <a href="<?php echo esc_url(home_url('/')); ?>">Hem</a>
                                    <span class="breadcrumb-separator" aria-hidden="true">/</span>
                                </li>
                                <li>
                                    <a href="<?php echo esc_url($trips_url); ?>">Cykelresor &amp; turer</a>
                                    <span class="breadcrumb-separator" aria-hidden="true">/</span>
                                </li>
                                <li aria-current="page"><?php the_title(); ?></li>
                            </ol>
                        </nav>
                    </div>
                    <div class="container grid-2 trip-hero">
                        <div class="trip-header">
                            <!-- Om en badge lagts till för typ av cykelresan så visas det -->
                            <?php if ($badge !== '') : ?>
                                <span class="badge"><?php echo esc_html($badge); ?></span>
                            <?php endif; ?>
                            <!-- Titel på cykelresan -->
                            <h1><?php the_title(); ?></h1>
                            <!-- Distans/höjdskillnad för cykelresan om de finns och lagts till av admin -->
                            <?php if (! empty($meta_parts)) : ?>
                                <p class="meta-text"><?php echo implode(' &middot; ', $meta_parts); ?></p>
                            <?php endif; ?>
                            <!-- Om priset är satt, visa det -->
                            <?php if ($price !== '') : ?>
                                <p class="card-price"><?php echo esc_html($price); ?></p>
                            <?php endif; ?>
                            <!-- Knappar för att boka + ställa en fråga om RSVP, event tickets finns, annars fallback-knapp till kontaktsidan -->
                            <?php if ($has_booking) : ?>
                                <div class="trip-cta-actions">
                                    <a href="#boka" class="btn btn-primary">
                                        Boka plats
                                        <span class="material-symbols-outlined icon" aria-hidden="true">arrow_downward</span>
                                    </a>
                                    <a href="<?php echo esc_url(home_url('/kontakt/')); ?>" class="btn btn-secondary">
                                        Ställ en fråga
                                        <span class="material-symbols-outlined icon" aria-hidden="true">arrow_forward</span>
                                    </a>
                                </div>
                            <?php else : ?>
                                <a href="<?php echo esc_url(home_url('/kontakt/')); ?>" class="btn btn-primary">
                                    Ställ en fråga
                                    <span class="material-symbols-outlined icon" aria-hidden="true">arrow_forward</span>
                                </a>
                            <?php endif; ?>
                        </div>
                        <!-- Utvald bild -->
                        <?php if (has_post_thumbnail()) : ?>
                            <div class="trip-image-wrap">
                                <?php the_post_thumbnail('cykelnord-card', array('class' => 'rounded-img trip-image')); ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </section>
                <!-- Själva innehållet samt rsvp bokningsformuläret som visas på sidan och administreras från wp-admin -->
                <section class="trip-details" aria-labelledby="trip-about-heading">
                    <div class="container">
                        <div class="trip-content">
                            <h2 id="trip-about-heading" class="trip-details-heading">Om resan</h2>
                            <?php the_content(); ?>
                            <div class="trip-footer">
                                <!-- Tillbaka-länk till alla cykelresor -->
                                <a href="<?php echo esc_url($trips_url); ?>" class="text-link">
                                    <span class="material-symbols-outlined" aria-hidden="true">arrow_back</span>
                                    <span class="text-link-label">Alla cykelresor &amp; turer</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </section>
            </article>
    <?php
        endwhile;
    endif;
    ?>
</main>
<?php
get_footer();
