<?php
/**
 * Home/landing page template.
 *
 * Created: 2025-11-27 20:55
 *
 * Provides the marketing-focused landing page highlighting key activities.
 */

/*
Template Name: Accueil
*/
get_header();
?>

<section class="bg-light">
    <div class="row align-items-center">
        <div class="col-lg-6 mb-4 mb-lg-0">
            <p class="lead">
                Bienvenue chez
                <strong>
                    <span class="rf-text-stages">R</span><!--
                    --><span class="rf-text-anniversaire">é</span><!--
                    --><span class="rf-text-activite">c</span><!--
                    --><span class="rf-text-location">r</span><!--
                    --><span class="rf-text-stages">é</span><!--
                    --><span class="rf-text-mercredi">a</span><!--
                    -->
                    <span class="rf-text-anniversaire">F</span><!--
                    --><span class="rf-text-activite">a</span><!--
                    --><span class="rf-text-location">m</span><!--
                    --><span class="rf-text-piscine">i</span><!--
                    --><span class="rf-text-mercredi">ly</span>
                </strong>
                , le lieu où les familles respirent, s’amusent et grandissent ensemble !
            </p>
            <p>
                Ici, on mélange activité, créativité, bien-être et éclats de rire dans un environnement sécurisé,
                chaleureux et bienveillant.
            </p>
            <div class="d-flex flex-wrap gap-2 mt-3">
                <a href="<?php echo esc_url( home_url( '/planning/' ) ); ?>"
                   class="btn btn-primary btn-lg">
                    Voir le planning
                </a>
                <a href="#activites" class="btn btn-outline-primary btn-lg">
                    Découvrir les activités
                </a>
            </div>
        </div>
        <div class="col-lg-6 text-center">
            <div class="p-4 border rounded-4 bg-white shadow-sm">
                <p class="fw-semibold mb-1 text-uppercase text-muted small">Pour les familles de 2 à 12 ans</p>
                <h2 class="h4 mb-3">Piscine, mercredis créatifs, stages vacances & anniversaires à thème</h2>
                <p class="mb-0">
                    Un seul lieu pour faire bouger, créer et rêver vos enfants… tout en vous simplifiant la vie.
                </p>
            </div>
        </div>
    </div>
</section>

<section id="piscine" class="py-5">
    <div class="row mb-4">
        <div class="col-lg-8">
            <h2 class="h3 fw-bold mb-3">La Piscine Récréa Family</h2>
            <p>
                Une piscine chauffée, une ambiance cocooning, des activités adaptées à tous les âges… et une carte piscine familiale pour nager en toute liberté avec Bastien, maître-nageur sauveteur.
            </p>
        </div>
        <div class="col-lg-4 text-lg-end">
            <span class="badge rf-bg-piscine-soft rf-text-piscine rounded-pill px-3 py-2">
                Carte piscine familiale
            </span>
        </div>
    </div>

    <div class="row gy-4">
        <div class="col-md-6 col-xl-3">
            <div class="card h-100 shadow-sm border-0 rf-card-strip rf-card-piscine rf-bg-piscine-soft">
            <div class="card-body">
                    <h3 class="h5 card-title">Bébé nageur</h3>
                    <p class="small text-muted mb-2">Dès 2 mois</p>
                    <p class="card-text">
                        Un moment doux et complice pour découvrir l’eau en sécurité, avec un parent.
                    </p>
                    <ul class="small mb-0">
                        <li>Mercredi 9h30</li>
                        <li>Samedi 9h30 ou 11h00</li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card h-100 shadow-sm border-0 rf-card-strip rf-card-piscine rf-bg-piscine-soft">
                <div class="card-body">
                    <h3 class="h5 card-title">Éveil aquatique</h3>
                    <p class="small text-muted mb-2">2 à 4 ans</p>
                    <p class="card-text">On barbote, on joue, on explore : apprivoiser l’eau en s’amusant.</p>
                    <ul class="small mb-0">
                        <li>Mercredi 9h30</li>
                        <li>Samedi 10h15</li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card h-100 shadow-sm border-0 rf-card-strip rf-card-piscine rf-bg-piscine-soft">
                <div class="card-body">
                    <h3 class="h5 card-title">Aisance & natation</h3>
                    <p class="small text-muted mb-2">À partir de 6 ans</p>
                    <p class="card-text">
                        De l’aisance aquatique aux premières vraies nages, expliquées de manière ludique.
                    </p>
                    <ul class="small mb-0">
                        <li>Lun / Mer / Jeu : 16h30–17h30</li>
                        <li>Mar : 16h30–17h30</li>
                        <li>Mer : 15h30–16h30</li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card h-100 shadow-sm border-0 rf-card-strip rf-card-piscine rf-bg-piscine-soft">
                <div class="card-body">
                    <h3 class="h5 card-title">Adultes & bien-être</h3>
                    <p class="small text-muted mb-2">Aquagym, aquabike, grossesse…</p>
                    <p class="card-text">
                        Remise en forme dans l’eau, ambiance détente et bonne humeur au programme.
                    </p>
                    <p class="small mb-0">
                        Aquabike / Aquatonic / Aquagym<br>
                        Gym prénatale – nous consulter pour les tarifs.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-4 p-3 p-md-4 bg-light rounded-4">
        <h3 class="h5 mb-2">Carte piscine</h3>
        <p class="mb-1">
            <strong>10 séances&nbsp;:</strong> 120 € · <strong>Séance unique&nbsp;:</strong> 15 €
        </p>
        <p class="small mb-0">
            Une seule carte pour toute la famille, flexible, économique et simple à utiliser.
        </p>
    </div>
</section>

<section id="activites" class="py-5 bg-light">
    <div class="text-center mb-5">
        <h2 class="h3 fw-bold mb-3">Les activités pour les enfants</h2>
        <p class="mb-0">
            Des activités ludiques, créatives et sportives pensées pour accompagner les enfants de 3 à 12 ans
            tout au long de l’année.
        </p>
    </div>

    <div class="row gy-4">
        <div class="col-md-4">
            <div class="card h-100 shadow-sm border-0 rf-card-strip rf-card-mercredi rf-bg-mercredi-soft">
                <div class="card-body d-flex flex-column">
                    <h3 class="h5 card-title rf-text-mercredi">Les Mercredis Fantastiques</h3>
                    <p class="small text-muted mb-2">3 à 12 ans · 9h–16h</p>
                    <p class="card-text">
                        Chaque mercredi devient une aventure unique : bricolage, jeux sportifs, explorations
                        sensorielles, histoires, enquêtes… parfois même piscine !
                    </p>
                    <p class="small mt-auto mb-0">
                        Garderie possible de 8h00 à 18h00.
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card h-100 shadow-sm border-0 rf-card-strip rf-card-stages rf-bg-stages-soft">
                <div class="card-body d-flex flex-column">
                    <h3 class="h5 card-title rf-text-stages">Stages Vacances</h3>
                    <p class="small text-muted mb-2">Vacances scolaires</p>
                    <p class="card-text">
                        Journées complètes sous un thème immersif : nature, arts, mini-explorateurs, défis
                        sportifs, enquêtes… Une solution flexible et fun pour les vacances.
                    </p>
                    <p class="small mt-auto mb-0">
                        Réservation à la journée ou à la session, tarifs dégressifs sur plusieurs jours.
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card h-100 shadow-sm border-0 rf-card-strip rf-card-anniversaire rf-bg-anniversaire-soft">
                <div class="card-body d-flex flex-column">
                    <h3 class="h5 card-title rf-text-anniversaire">Anniversaires à thème</h3>
                    <p class="small text-muted mb-2">Mercredis, samedis & vacances</p>
                    <p class="card-text">
                        Des fêtes scénarisées clés en main : chasses au trésor, mini escape games, univers de
                        pirates, super-héros, licornes, jeux façon Koh Lanta…
                    </p>
                    <p class="small mt-auto mb-0">
                        Formules Fun & Super Fun Birthday pour des souvenirs mémorables.
                    </p>
                    <p class="small mt-auto mb-0">
                        <span class="rf-pill rf-pill-location">Location / privatisation possible</span>
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="contact" class="py-5">
    <div class="row gy-4">
        <div class="col-md-6">
            <h2 class="h4 fw-bold mb-3">Contact & Infos pratiques</h2>
            <p>
                Vous avez des questions, besoin d’aide pour choisir une activité ou envie de réserver&nbsp;?
                L’équipe Récréa Family est là pour vous accompagner.
            </p>
            <ul class="list-unstyled mb-3">
                <li><strong>Adresse&nbsp;:</strong> 216 rue Marius et Ary Leblond – Saint-Pierre</li>
                <li><strong>Téléphone&nbsp;:</strong> 06 92 12 75 02</li>
                <li><strong>Email&nbsp;:</strong> lejardindebraslong@gmail.com</li>
            </ul>
            <p class="mb-0">
                Suivez les actualités et nouveautés sur le planning en ligne, et parlez-en autour de vous :
                vos enfants vont adorer bouger, créer et rêver chez Récréa Family.
            </p>
        </div>
        <div class="col-md-6">
            <div class="p-4 bg-light rounded-4 h-100">
                <h3 class="h5 mb-3">Envie de voir le planning&nbsp;?</h3>
                <p>
                    Accédez au planning en ligne pour découvrir les créneaux piscine, les mercredis, les stages
                    et les disponibilités pour les anniversaires.
                </p>
                <a href="<?php echo esc_url( home_url( '/planning/' ) ); ?>"
                   class="btn btn-rf-piscine btn-lg">
                    Accéder au planning
                </a>

            </div>
        </div>
    </div>
</section>

<?php get_footer(); ?>
