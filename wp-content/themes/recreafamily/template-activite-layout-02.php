<?php
/**
 * Activité page template.
 *
 * Created: 2025-11-27 21:10
 *
 * Provides the marketing-focused landing page highlighting key activities.
 */
/*
Template Name: Activités enfants – modèle 02 (Sections)
*/
get_header();
?>
<div class="container my-5">

    <!-- HERO -->
    <section class="row mb-5">
        <div class="col-lg-8">
            <h1 class="h2 fw-bold mb-3 rf-text-activite">Les activités pour les enfants</h1>
            <p class="lead mb-3">
                Toutes les activités de Récréa Family sont pensées pour accompagner les enfants
                dans leur développement, leur bien-être et leurs envies de jouer.
            </p>
            <p>
                Vous trouverez ci-dessous une présentation structurée de nos principaux univers :
                piscine, mercredis, stages de vacances et anniversaires à thème.
            </p>
        </div>
    </section>

</div>

<!-- SECTION PISCINE -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row align-items-center gy-4">
            <div class="col-md-7">
                <h2 class="h3 fw-bold mb-2 rf-text-piscine">La Piscine Récréa Family</h2>
                <p class="mb-3">
                    Bébés nageurs, éveil aquatique, aisance aquatique, natation et activités bien-être pour adultes.
                    Une piscine chauffée, un accompagnement bienveillant et des groupes en petits effectifs.
                </p>
                <ul class="mb-3">
                    <li>Dès 2 mois (bébés nageurs)</li>
                    <li>Encadrement par un maître-nageur sauveteur</li>
                    <li>Créneaux adaptés aux différents âges et niveaux</li>
                </ul>
                <a href="<?php echo esc_url( home_url( '/la-piscine-recrea-family/' ) ); ?>"
                   class="btn btn-outline-primary">
                    En savoir plus sur la piscine
                </a>
            </div>
        </div>
    </div>
</section>

<!-- SECTION MERCREDIS -->
<section class="py-5">
    <div class="container">
        <div class="row align-items-center gy-4">
            <div class="col-md-7">
                <h2 class="h3 fw-bold mb-2 rf-text-mercredi">Les Mercredis Fantastiques</h2>
                <p class="mb-3">
                    Journées complètes de loisirs pour les enfants de 3 à 12 ans : piscine, ateliers créatifs,
                    activités sportives, jeux collectifs et temps calmes.
                </p>
                <ul class="mb-3">
                    <li>Groupes par tranches d’âges</li>
                    <li>Programme équilibré entre activités dynamiques et repos</li>
                    <li>Solution pratique pour les parents le mercredi</li>
                </ul>
                <a href="<?php echo esc_url( home_url( '/les-mercredis-fantastiques/' ) ); ?>"
                   class="btn btn-outline-primary">
                    Découvrir les mercredis
                </a>
            </div>
        </div>
    </div>
</section>

<!-- SECTION STAGES -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row align-items-center gy-4">
            <div class="col-md-7">
                <h2 class="h3 fw-bold mb-2 rf-text-stages">Stages de Vacances</h2>
                <p class="mb-3">
                    Des semaines thématiques pendant les vacances scolaires : sport, créativité, découvertes,
                    projets collectifs… pour des vacances actives et ludiques.
                </p>
                <ul class="mb-3">
                    <li>Formules à la semaine ou à la journée</li>
                    <li>Petits groupes et accompagnement individualisé</li>
                    <li>Horaires adaptés au rythme des familles</li>
                </ul>
                <a href="<?php echo esc_url( home_url( '/stages-vacances/' ) ); ?>"
                   class="btn btn-outline-primary">
                    Voir les stages vacances
                </a>
            </div>
        </div>
    </div>
</section>

<!-- SECTION ANNIVERSAIRES -->
<section class="py-5">
    <div class="container">
        <div class="row align-items-center gy-4">
            <div class="col-md-7">
                <h2 class="h3 fw-bold mb-2 rf-text-anniversaire">Anniversaires à thème</h2>
                <p class="mb-3">
                    Des anniversaires sur-mesure pour les enfants de 3 à 12 ans : pool party, ateliers créatifs,
                    aventures & jeux… dans un cadre sécurisé et festif.
                </p>
                <ul class="mb-3">
                    <li>Durée 2 à 3 heures</li>
                    <li>Animations et matériel inclus</li>
                    <li>Options goûter & décoration possibles</li>
                </ul>
                <a href="<?php echo esc_url( home_url( '/anniversaires-a-theme/' ) ); ?>"
                   class="btn btn-outline-primary">
                    En savoir plus sur les anniversaires
                </a>
            </div>
        </div>
    </div>
</section>

<!-- CTA GLOBAL -->
<section class="py-5 bg-white">
    <div class="container">
        <div class="p-4 p-md-5 bg-white shadow-sm rounded-4">
            <div class="row align-items-center gy-3">
                <div class="col-md-8">
                    <h2 class="h4 fw-bold mb-2">Besoin d’aide pour choisir l’activité ?</h2>
                    <p class="mb-0">
                        Barbara &amp; Franck peuvent vous conseiller en fonction de l’âge de votre enfant,
                        de ses besoins et de vos contraintes. N’hésitez pas à les contacter.
                    </p>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item"><a href="https://rf.shiney-studio.eu/les-activites-pour-les-enfants-01/">Modèle 01</a></li>
                        <li class="list-group-item"><a href="https://rf.shiney-studio.eu/les-activites-pour-les-enfants-modele-02/">Modèle 02</a></li>
                        <li class="list-group-item"><a href="https://rf.shiney-studio.eu/les-activites-pour-les-enfants-modele-03/">Modèle 03</a></li>
                    </ul>
                </div>
                <div class="col-md-4 d-flex justify-content-md-end gap-2 flex-wrap">
                    <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"
                       class="btn btn-primary">
                        Contacter Récréa Family
                    </a>
                    <a href="<?php echo esc_url( home_url( '/planning/' ) ); ?>"
                       class="btn btn-outline-secondary">
                        Voir le planning
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php get_footer(); ?>

