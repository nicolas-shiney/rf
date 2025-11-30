<?php
/**
 * Planning page template with FullCalendar.
 *
 * Created: 2025-11-26 21:03
 */

/* Template Name: Planning – Récréa Family*/

get_header();
?>

<h1 class="h1 fw-bold mb-3 rf-text-location">Planning des activités js fullcalendar 09</h1>

<section class="mb-4">
    <div class="row gy-3">
        <div class="col-md-4">
            <div class="d-flex align-items-start">
                <span class="badge fs-5 text-bg-secondary text-white text- mx-2">1</span>
                <div>
                    <h2 class="h6 fw-bold mb-1">Choisissez une activité</h2>
                    <p class="mb-0 small">
                        Piscine, Mercredis Fantastiques, Stages Vacances ou Anniversaire à thème.
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="d-flex align-items-start">
                <span class="badge fs-5 text-bg-secondary text-white text- mx-2">2</span>
                <div>
                    <h2 class="h6 fw-bold mb-1">Cliquez sur un créneau</h2>
                    <p class="mb-0 small">
                        Vérifiez le jour, l’horaire et le type de séance qui vous intéressent.
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="d-flex align-items-start">
                <span class="badge fs-5 text-bg-secondary text-white text- mx-2">3</span>
                <div>
                    <h2 class="h6 fw-bold mb-1">Réservez ou contactez-nous</h2>
                    <p class="mb-0 small">
                        Utilisez le système de réservation en ligne (à venir) ou contactez Récréa Family
                        pour finaliser l’inscription.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>


<div class="text-center mb-4">
    <div class="btn-group" role="group">
        <button id="view-day" class="btn btn-outline-primary active">
            Voir par jour
        </button>
        <button id="view-activity" class="btn btn-outline-primary">
            Voir par activité
        </button>
    </div>
</div>

<div id="calendar"></div>

<!-- Modal de pré-réservation -->
<div class="modal fade" id="rfBookingModal" tabindex="-1" aria-labelledby="rfBookingModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="rfBookingModalLabel">Détail du créneau</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <div class="modal-body">
                <p class="mb-1"><strong>Activité :</strong> <span id="rfSessionTitle"></span></p>
                <p class="mb-1"><strong>Jour :</strong> <span id="rfSessionDate"></span></p>
                <p class="mb-1"><strong>Horaires :</strong> <span id="rfSessionTime"></span></p>
                <p class="mb-1" id="rfSessionTypeRow"><strong>Type :</strong> <span id="rfSessionType"></span></p>
                <p class="mb-1" id="rfSessionCapacityRow"><strong>Places :</strong> <span id="rfSessionCapacity"></span></p>
                <p class="small text-muted mt-3 mb-0">
                    La réservation en ligne complète arrive bientôt. Pour l’instant, merci de
                    valider ce choix avec Récréa Family via le formulaire de contact.
                </p>
            </div>
            <div class="modal-footer">
                <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" id="rfBookingContactLink"
                   class="btn btn-primary">
                    Pré-réserver ce créneau
                </a>
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Fermer</button>
            </div>
        </div>
    </div>
</div>



<!--
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>
 -->


<?php get_footer(); ?>





