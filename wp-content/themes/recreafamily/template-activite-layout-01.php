<?php
/**
 * Activité page template.
 *
 * Created: 2025-11-27 21:08
 *
 * Provides the marketing-focused landing page highlighting key activities.
 */
/*
Template Name: Activités enfants – modèle 01 (Cartes)
*/
get_header();
?>

<div class="container my-5">

    <!-- HERO -->
    <section class="row mb-5">
        <div class="col-lg-8">
            <h1 class="h2 fw-bold mb-3 rf-text-activite">Les activités pour les enfants</h1>
            <p class="lead mb-3">
                De la piscine bébé dès 2&nbsp;mois aux mercredis, stages et anniversaires pour les 3–12 ans,
                Récréa Family propose un panel d’activités pour grandir et s’amuser toute l’année.
            </p>

            <p>
                Cette page vous donne un aperçu rapide de tout ce que votre enfant peut vivre
                chez Récréa Family. Cliquez sur chaque activité pour en savoir plus.
            </p>
        </div>
    </section>

    <!-- GRID DE CARTES -->
    <section class="mb-5">
        <div class="row gy-4">

            <!-- Piscine -->
            <div class="col-md-6 col-xl-3">
                <div class="card h-100 shadow-sm border-0 rf-card-strip rf-card-piscine">
                    <div class="card-body d-flex flex-column">
                        <h2 class="h5 card-title mb-1">🌊 La Piscine</h2>
                        <p class="small text-muted mb-2">Bébés, enfants & adultes</p>
                        <p class="card-text">
                            Bébés nageurs, éveil aquatique, aisance aquatique, natation et
                            activités bien-être dans une piscine chauffée.
                        </p>
                        <ul class="small mb-3">
                            <li>Dès 2 mois</li>
                            <li>Encadrement par maître-nageur</li>
                            <li>Groupes en petits effectifs</li>
                        </ul>
                        <a href="<?php echo esc_url( home_url( '/la-piscine-recrea-family/' ) ); ?>"
                           class="btn btn-rf-piscine mt-auto">
                            Découvrir la piscine
                        </a>
                    </div>
                </div>
            </div>

            <!-- Mercredis fantastiques -->
            <div class="col-md-6 col-xl-3">
                <div class="card h-100 shadow-sm border-0 rf-card-strip rf-card-mercredi">
                    <div class="card-body d-flex flex-column">
                        <h2 class="h5 card-title mb-1">⭐ Les Mercredis Fantastiques</h2>
                        <p class="small text-muted mb-2">3–12 ans</p>
                        <p class="card-text">
                            Journées complètes de loisirs : piscine, ateliers créatifs,
                            jeux, défis et temps calmes, par tranches d’âges.
                        </p>
                        <ul class="small mb-3">
                            <li>Solution clé en main pour les parents</li>
                            <li>Ambiance conviviale & bienveillante</li>
                        </ul>
                        <a href="<?php echo esc_url( home_url( '/les-mercredis-fantastiques/' ) ); ?>"
                           class="btn btn-rf-mercredi mt-auto">
                            Voir les mercredis
                        </a>
                    </div>
                </div>
            </div>

            <!-- Stages vacances -->
            <div class="col-md-6 col-xl-3">
                <div class="card h-100 shadow-sm border-0 rf-card-strip rf-card-stages">
                    <div class="card-body d-flex flex-column">
                        <h2 class="h5 card-title mb-1">🏖️ Stages Vacances</h2>
                        <p class="small text-muted mb-2">Vacances scolaires</p>
                        <p class="card-text">
                            Thèmes variés (sport, créativité, découvertes…) pour vivre
                            des vacances actives et ludiques en petit groupe.
                        </p>
                        <ul class="small mb-3">
                            <li>Programmes à la semaine</li>
                            <li>Horaires adaptés aux familles</li>
                        </ul>
                        <a href="<?php echo esc_url( home_url( '/stages-vacances/' ) ); ?>"
                           class="btn btn-rf-stages mt-auto">
                            Découvrir les stages
                        </a>
                    </div>
                </div>
            </div>

            <!-- Anniversaires -->
            <div class="col-md-6 col-xl-3">
                <div class="card h-100 shadow-sm border-0 rf-card-strip rf-card-anniversaire">
                    <div class="card-body d-flex flex-column">
                        <h2 class="h5 card-title mb-1">🎂 Anniversaires à thème</h2>
                        <p class="small text-muted mb-2">3–12 ans</p>
                        <p class="card-text">
                            Anniversaires clés en main : pool party, ateliers créatifs,
                            aventures & jeux… dans un lieu sécurisé et chaleureux.
                        </p>
                        <ul class="small mb-3">
                            <li>Durée 2–3h</li>
                            <li>Animations & matériel inclus</li>
                        </ul>
                        <a href="<?php echo esc_url( home_url( '/anniversaires-a-theme/' ) ); ?>"
                           class="btn btn-rf-anniversaire mt-auto">
                            Voir les formules
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <!-- CTA GLOBAL -->
    <section class="mb-5">
        <div class="p-4 p-md-5 bg-white shadow-sm rounded-4">
            <div class="row align-items-center gy-3">
                <div class="col-md-8">
                    <h2 class="h4 fw-bold mb-2">Comment réserver une activité ?</h2>
                    <p class="mb-0">
                        Le planning en ligne vous permet de voir les créneaux disponibles.
                        Pour toute question particulière (adaptation, besoins spécifiques, fratries…),
                        n’hésitez pas à contacter directement Barbara &amp; Franck.
                    </p>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item"><a href="https://rf.shiney-studio.eu/les-activites-pour-les-enfants-01/">Modèle 01</a></li>
                        <li class="list-group-item"><a href="https://rf.shiney-studio.eu/les-activites-pour-les-enfants-modele-02/">Modèle 02</a></li>
                        <li class="list-group-item"><a href="https://rf.shiney-studio.eu/les-activites-pour-les-enfants-modele-03/">Modèle 03</a></li>
                    </ul>
                </div>
                <div class="col-md-4 d-flex justify-content-md-end gap-2 flex-wrap">
                    <a href="<?php echo esc_url( home_url( '/planning/' ) ); ?>"
                       class="btn btn-primary">
                        Voir le planning
                    </a>
                    <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"
                       class="btn btn-outline-secondary">
                        Contacter Récréa Family
                    </a>
                </div>
            </div>
        </div>
    </section>

</div>

<?php get_footer(); ?>
