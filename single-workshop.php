<?php

/**
 * Mall för enskilda kurser i mekarskolan
 */
get_header();
?>
<main id="main-content">
    <?php
    if (have_posts()) :
        while (have_posts()) :
            the_post();
            // Hämtar data för kurstillfället som lagrats i custom fields på wp-admin
            $workshop_id = get_the_ID();
            $date        = get_post_meta($workshop_id, 'workshop_date', true);
            $location    = get_post_meta($workshop_id, 'workshop_location', true);
            $spots       = get_post_meta($workshop_id, 'workshop_spots', true);
            $price       = get_post_meta($workshop_id, 'price', true);

            // Kontrollerar direkt om en kurs har någon RSVP för anmälning där datumintervallet är öppet just nu
            $has_booking = false;
            if (class_exists('Tribe__Tickets__Tickets')) {
                foreach (Tribe__Tickets__Tickets::get_all_event_tickets($workshop_id) as $ticket) {
                    if (method_exists($ticket, 'date_in_range') && $ticket->date_in_range()) {
                        $has_booking = true;
                        break;
                    }
                }
            }

            $meta_parts = array();
            if ($date !== '') {
                $meta_parts[] = esc_html($date);
            }
            if ($location !== '') {
                $meta_parts[] = esc_html($location);
            }
            // Visar antal platser lediga manuellt, enbart när RSVP bokningspluginet, inte sköter nedräkningen själv
            if (! $has_booking && $spots !== '') {
                $spots_text   = is_numeric($spots) ? $spots . ' platser' : $spots;
                $meta_parts[] = esc_html($spots_text);
            }

            $mekarskola_url = home_url('/mekarskola/');
    ?>
            <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                <!-- Utvald bild och snabbinformation om kursen -->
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
                                    <a href="<?php echo esc_url($mekarskola_url); ?>">Mekarskola</a>
                                    <span class="breadcrumb-separator" aria-hidden="true">/</span>
                                </li>
                                <li aria-current="page"><?php the_title(); ?></li>
                            </ol>
                        </nav>
                    </div>
                    <div class="container grid-2 trip-hero">
                        <div class="trip-header">
                            <span class="badge">Mekarskola</span>
                            <!-- Kurstitel -->
                            <h1><?php the_title(); ?></h1>
                            <!-- Datum, plats och eventuellt antal platser manuellt -->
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
                <section class="trip-details" aria-labelledby="workshop-about-heading">
                    <div class="container">
                        <div class="trip-content">
                            <h2 id="workshop-about-heading" class="trip-details-heading">Om kursen</h2>
                            <?php the_content(); ?>
                            <div class="trip-footer">
                                <!-- Tillbaka-länk till översiktssidan för mekarskolan -->
                                <a href="<?php echo esc_url($mekarskola_url); ?>" class="text-link">
                                    <span class="material-symbols-outlined" aria-hidden="true">arrow_back</span>
                                    <span class="text-link-label">Tillbaka till mekarskolan</span>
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
