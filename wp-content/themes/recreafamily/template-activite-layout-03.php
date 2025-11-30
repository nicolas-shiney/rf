<?php
/**
 * Activité page template.
 *
 * Created: 2025-11-27 21:12
 *
 * Provides the marketing-focused landing page highlighting key activities.
 */
/*
Template Name: Activités enfants – modèle 03 (Hybride)
*/
get_header();
?>

<div class="container my-5">

    <!-- HERO -->
    <section class="row mb-5">
        <div class="col-lg-8">
            <h1 class="h2 fw-bold mb-3 rf-text-activite">Les activités pour les enfants</h1>
            <p class="lead mb-3">
                Récréa Family est un lieu de vie pour les enfants : on y nage, on y crée, on y joue,
                on y fête les anniversaires… dans un cadre sécurisé et chaleureux.
            </p>
            <p>
                Voici un aperçu des grands univers proposés. Chaque activité dispose de sa propre page
                pour entrer dans le détail des horaires, tarifs et modalités.
            </p>
        </div>
    </section>

    <!-- GRID DE CARTES (résumé rapide) -->
    <section class="mb-5">
        <div class="row gy-4">

            <!-- Piscine -->
            <div class="col-md-6 col-xl-3">
                <div class="card h-100 shadow-sm border-0 rf-card-strip rf-card-piscine">
                    <div class="card-body d-flex flex-column">
                        <h2 class="h5 card-title mb-1">La Piscine</h2>
                        <p class="small text-muted mb-2">Bébés, enfants & adultes</p>
                        <p class="card-text">
                            Bébés nageurs, éveil aquatique, natation, bien-être dans l’eau.
                        </p>
                        <a href="<?php echo esc_url( home_url( '/la-piscine-recrea-family/' ) ); ?>"
                           class="btn btn-link ps-0 mt-auto">
                            En savoir plus →
                        </a>
                    </div>
                </div>
            </div>

            <!-- Mercredis -->
            <div class="col-md-6 col-xl-3">
                <div class="card h-100 shadow-sm border-0 rf-card-strip rf-card-mercredi">
                    <div class="card-body d-flex flex-column">
                        <h2 class="h5 card-title mb-1">Mercredis Fantastiques</h2>
                        <p class="small text-muted mb-2">3–12 ans</p>
                        <p class="card-text">
                            Journées complètes de loisirs : piscine, ateliers, jeux, temps calmes.
                        </p>
                        <a href="<?php echo esc_url( home_url( '/les-mercredis-fantastiques/' ) ); ?>"
                           class="btn btn-link ps-0 mt-auto">
                            En savoir plus →
                        </a>
                    </div>
                </div>
            </div>

            <!-- Stages -->
            <div class="col-md-6 col-xl-3">
                <div class="card h-100 shadow-sm border-0 rf-card-strip rf-card-stages">
                    <div class="card-body d-flex flex-column">
                        <h2 class="h5 card-title mb-1">Stages Vacances</h2>
                        <p class="small text-muted mb-2">Vacances scolaires</p>
                        <p class="card-text">
                            Semaines thématiques pour des vacances actives et ludiques.
                        </p>
                        <a href="<?php echo esc_url( home_url( '/stages-vacances/' ) ); ?>"
                           class="btn btn-link ps-0 mt-auto">
                            En savoir plus →
                        </a>
                    </div>
                </div>
            </div>

            <!-- Anniversaires -->
            <div class="col-md-6 col-xl-3">
                <div class="card h-100 shadow-sm border-0 rf-card-strip rf-card-anniversaire">
                    <div class="card-body d-flex flex-column">
                        <h2 class="h5 card-title mb-1">Anniversaires à thème</h2>
                        <p class="small text-muted mb-2">3–12 ans</p>
                        <p class="card-text">
                            Anniversaires clés en main dans un lieu sécurisé et festif.
                        </p>
                        <a href="<?php echo esc_url( home_url( '/anniversaires-a-theme/' ) ); ?>"
                           class="btn btn-link ps-0 mt-auto">
                            En savoir plus →
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <!-- POURQUOI RÉCRÉA FAMILY ? -->
    <section class="mb-5">
        <div class="p-4 p-md-5 bg-white shadow-sm rounded-4">
            <div class="row gy-4">
                <div class="col-md-6">
                    <h2 class="h4 fw-bold mb-3">Pourquoi choisir Récréa Family ?</h2>
                    <ul class="mb-0">
                        <li>Une équipe expérimentée et bienveillante.</li>
                        <li>Un cadre sécurisé, chaleureux et à taille humaine.</li>
                        <li>Des activités pensées pour l’épanouissement des enfants.</li>
                        <li>Une vraie écoute des besoins des familles.</li>
                    </ul>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item"><a href="https://rf.shiney-studio.eu/les-activites-pour-les-enfants-01/">Modèle 01</a></li>
                        <li class="list-group-item"><a href="https://rf.shiney-studio.eu/les-activites-pour-les-enfants-modele-02/">Modèle 02</a></li>
                        <li class="list-group-item"><a href="https://rf.shiney-studio.eu/les-activites-pour-les-enfants-modele-03/">Modèle 03</a></li>
                    </ul>
                </div>
                <div class="col-md-6">
                    <h2 class="h4 fw-bold mb-3">Et concrètement, comment ça marche ?</h2>
                    <ol class="mb-3">
                        <li>Vous découvrez les activités qui vous intéressent.</li>
                        <li>Vous consultez le <a href="<?php echo esc_url( home_url( '/planning/' ) ); ?>">planning en ligne</a>.</li>
                        <li>Vous réservez en ligne ou contactez Barbara &amp; Franck.</li>
                    </ol>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="<?php echo esc_url( home_url( '/planning/' ) ); ?>"
                           class="btn btn-primary btn-sm">
                            Voir le planning
                        </a>
                        <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"
                           class="btn btn-outline-secondary btn-sm">
                            Poser une question
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

</div>

<?php get_footer(); ?>
