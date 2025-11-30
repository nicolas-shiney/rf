<?php
/**
 * Vacances page template.
 *
 * Created: 2025-11-29 09:24
 *
 * Provides the marketing-focused landing page highlighting key activities.
 */
/*
Template Name: Stages Vacances – Récréa Family
*/
get_header();
?>

<div class="container my-5">

    <!-- HERO / INTRO -->
    <section class="row align-items-center mb-5">
        <div class="col-lg-7 mb-4 mb-lg-0">
            <h1 class="h2 fw-bold mb-3 rf-text-stages">Stages Vacances</h1>
            <p class="lead mb-3">
                Pendant les vacances scolaires, Récréa Family propose des stages à la semaine
                pour bouger, créer, découvrir et s’amuser entre copains.
            </p>
            <p>
                Sport, créativité, découvertes, projets collectifs… Les stages sont pensés pour les enfants
                de 3 à 12 ans, avec des groupes par tranches d’âges et des journées équilibrées
                entre activités dynamiques et temps calmes.
            </p>

            <div class="d-flex flex-wrap gap-2 mt-4">
                <a href="<?php echo esc_url( home_url( '/planning/' ) ); ?>"
                   class="btn btn-rf-stages btn-lg">
                    Voir les prochaines semaines
                </a>
                <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"
                   class="btn btn-outline-secondary btn-lg">
                    Poser une question
                </a>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="p-4 bg-white shadow-sm rounded-4 rf-bg-stages-soft">
                <h2 class="h5 fw-bold mb-3">En résumé</h2>
                <ul class="mb-3">
                    <li>Pour les enfants de 3 à 12 ans</li>
                    <li>Pendant les vacances scolaires</li>
                    <li>Inscription à la semaine ou à la journée</li>
                    <li>Groupes par tranches d’âges</li>
                </ul>
                <p class="small mb-0">
                    Thèmes, horaires précis et tarifs seront confirmés par Barbara &amp; Franck pour chaque période.
                </p>
            </div>
        </div>
    </section>

    <!-- TYPES DE STAGES -->
    <section class="mb-5">
        <h2 class="h3 fw-bold mb-4">Des stages pour tous les profils</h2>

        <div class="row gy-4">

            <!-- Sport & mouvement -->
            <div class="col-md-6 col-xl-4">
                <div class="card h-100 shadow-sm border-0 rf-card-strip rf-card-stages">
                    <div class="card-body d-flex flex-column">
                        <h3 class="h5 card-title mb-1">⚽ Sport & mouvement</h3>
                        <p class="small text-muted mb-2">Pour se dépenser et se défouler</p>
                        <p class="card-text">
                            Jeux sportifs, parcours, challenges, piscine selon les semaines… le tout
                            dans une ambiance bienveillante, sans esprit de compétition.
                        </p>
                        <ul class="small mb-0 mt-auto">
                            <li>Idéal pour les enfants qui aiment bouger</li>
                            <li>Adapté aux différents niveaux</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Créatif & artistique -->
            <div class="col-md-6 col-xl-4">
                <div class="card h-100 shadow-sm border-0 rf-card-strip rf-card-stages">
                    <div class="card-body d-flex flex-column">
                        <h3 class="h5 card-title mb-1">🎨 Créatif & artistique</h3>
                        <p class="small text-muted mb-2">Pour les artistes en herbe</p>
                        <p class="card-text">
                            Peinture, bricolage, projets collectifs, théâtre, danse, musique…
                            chaque semaine peut avoir son thème artistique.
                        </p>
                        <ul class="small mb-0 mt-auto">
                            <li>Matériel fourni</li>
                            <li>Créations à emporter</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Découvertes & projets -->
            <div class="col-md-6 col-xl-4">
                <div class="card h-100 shadow-sm border-0 rf-card-strip rf-card-stages">
                    <div class="card-body d-flex flex-column">
                        <h3 class="h5 card-title mb-1">🔍 Découvertes & projets</h3>
                        <p class="small text-muted mb-2">Pour les curieux</p>
                        <p class="card-text">
                            Sciences amusantes, nature, cuisine, petits défis, projets d’équipe…
                            l’occasion d’apprendre en s’amusant.
                        </p>
                        <ul class="small mb-0 mt-auto">
                            <li>Encourager la curiosité et l’autonomie</li>
                            <li>Projets sur plusieurs jours</li>
                        </ul>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <!-- UNE SEMAINE TYPE -->
    <section class="mb-5">
        <h2 class="h3 fw-bold mb-4">Une semaine type (exemple)</h2>

        <div class="row gy-4">
            <div class="col-lg-7">
                <ul class="list-group list-group-flush">
                    <li class="list-group-item">
                        <strong>Lundi :</strong> accueil du groupe, jeux de présentation, démarrage du thème.
                    </li>
                    <li class="list-group-item">
                        <strong>Mardi :</strong> ateliers, jeux et activités liés au thème (sport, créatif, découvertes).
                    </li>
                    <li class="list-group-item">
                        <strong>Mercredi :</strong> mélange d’activités + temps piscine si prévu.
                    </li>
                    <li class="list-group-item">
                        <strong>Jeudi :</strong> poursuite du projet de la semaine, activités en petits groupes.
                    </li>
                    <li class="list-group-item">
                        <strong>Vendredi :</strong> grand jeu / petite présentation / temps festif de fin de stage.
                    </li>
                </ul>
                <p class="small text-muted mt-3 mb-0">
                    Le contenu précis dépendra bien sûr du thème, de l’âge des enfants et des idées de l’équipe.
                </p>
            </div>

            <div class="col-lg-5">
                <div class="p-4 bg-white shadow-sm rounded-4 rf-bg-stages-soft">
                    <h3 class="h5 fw-bold mb-3">Organisation des journées</h3>
                    <ul class="mb-0">
                        <li>Accueil échelonné le matin</li>
                        <li>Alternance entre activités dynamiques et temps calmes</li>
                        <li>Pause déjeuner et goûter (selon l’organisation définie)</li>
                        <li>Départ échelonné en fin de journée</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- INFOS PRATIQUES -->
    <section class="mb-5">
        <h2 class="h4 fw-bold mb-3">Infos pratiques & réservation</h2>
        <div class="row gy-4">
            <div class="col-md-6">
                <h3 class="h6 fw-bold mb-2">Horaires & formules</h3>
                <p class="mb-2">
                    Les stages se déroulent généralement en journées complètes, avec possibilité
                    de demi-journées selon les périodes et les places disponibles.
                </p>
                <p class="mb-2">
                    Les horaires précis (accueil du matin, départ du soir) seront indiqués pour chaque
                    semaine de stage.
                </p>

                <h3 class="h6 fw-bold mb-2 mt-4">Tarifs</h3>
                <p class="mb-0">
                    Les tarifs varient en fonction de la formule (à la semaine, à la journée, fratries,
                    options…) et du thème. Récréa Family vous communiquera les tarifs à jour.
                </p>
            </div>

            <div class="col-md-6">
                <h3 class="h6 fw-bold mb-2">Ce qu’il faut apporter</h3>
                <ul class="mb-3">
                    <li>Sac à dos nominatif</li>
                    <li>Tenue confortable (et affaires de piscine si prévues)</li>
                    <li>Déjeuner et goûter selon l’organisation convenue</li>
                    <li>Éventuels documents fournis par Récréa Family</li>
                </ul>

                <h3 class="h6 fw-bold mb-2">Réserver un stage</h3>
                <p class="mb-3">
                    Les places étant limitées, il est conseillé de réserver le plus tôt possible.
                    Vous pouvez passer par le planning en ligne ou contacter directement Barbara &amp; Franck.
                </p>

                <div class="d-flex flex-wrap gap-2">
                    <a href="<?php echo esc_url( home_url( '/planning/' ) ); ?>"
                       class="btn btn-rf-stages btn-sm fw-semibold">
                        Voir les semaines disponibles
                    </a>
                    <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"
                       class="btn btn-outline-secondary btn-sm">
                        Demander des informations
                    </a>
                </div>
            </div>
        </div>
    </section>

</div>

<?php get_footer(); ?>
