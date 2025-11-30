<?php
/**
 * Piscine page template.
 *
 * Created: 2025-11-28 10:15
 *
 * Provides the marketing-focused landing page highlighting key activities.
 */

/*
Template Name: La Piscine – Récréa Family
*/
get_header();
?>

<div class="container my-5">

    <!-- HERO / INTRO -->
    <section class="row align-items-center mb-5">
        <div class="col-lg-7 mb-4 mb-lg-0">
            <h1 class="h2 fw-bold mb-3 rf-text-piscine">La Piscine Récréa Family</h1>
            <p class="lead mb-3">
                Une piscine chauffée, une ambiance cocooning, des activités adaptées à tous les âges… et une carte
                piscine familiale pour nager en toute liberté.
            </p>
            <p>
                À Récréa Family, l’eau est un terrain de jeu, de découverte et de bien-être. Bastien, maître-nageur
                sauveteur, accompagne vos enfants (et vous !) avec douceur, sécurité et bonne humeur.
            </p>
            <div class="d-flex flex-wrap gap-2 mt-3">
                <a href="<?php echo esc_url( home_url( '/planning/' ) ); ?>"
                   class="btn btn-rf-piscine btn-lg">
                    Voir les créneaux piscine
                </a>
                <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"
                   class="btn btn-outline-primary btn-lg">
                    Nous contacter
                </a>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="p-4 bg-white shadow-sm rounded-4 rf-bg-piscine-soft">
                <h2 class="h5 fw-bold mb-3">Pour qui&nbsp;?</h2>
                <ul class="mb-3">
                    <li>Bébés dès 2 mois</li>
                    <li>Enfants 2–6 ans</li>
                    <li>Enfants à partir de 6 ans (aisance & natation)</li>
                    <li>Adultes (aquagym, aquabike, remise en forme)</li>
                </ul>
                <p class="small mb-1"><strong>Eau chauffée</strong> et petit groupe pour plus de confort.</p>
                <p class="small mb-0">Vestiaires familiaux, ambiance chaleureuse, respect du rythme de chacun.</p>
            </div>
        </div>
    </section>

    <!-- NOS ACTIVITÉS AQUATIQUES -->
    <section class="mb-5">
        <h2 class="h3 fw-bold mb-4">Nos activités aquatiques</h2>

        <div class="row gy-4">

            <!-- Bébé nageur -->
            <div class="col-md-6 col-xl-3">
                <div class="card h-100 shadow-sm border-0 rf-card-strip rf-card-piscine">
                    <div class="card-body d-flex flex-column">
                        <h3 class="h5 card-title mb-1">Bébé nageur</h3>
                        <p class="small text-muted mb-2">Dès 2 mois – avec un parent</p>
                        <p class="card-text">
                            Un moment privilégié pour découvrir l’eau en douceur, renforcer le lien parent-enfant
                            et développer la motricité.
                        </p>
                        <ul class="small mb-0 mt-auto">
                            <li>Mercredi 9h30</li>
                            <li>Samedi 9h30 ou 11h00</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Éveil aquatique -->
            <div class="col-md-6 col-xl-3">
                <div class="card h-100 shadow-sm border-0 rf-card-strip rf-card-piscine">
                    <div class="card-body d-flex flex-column">
                        <h3 class="h5 card-title mb-1">Éveil aquatique</h3>
                        <p class="small text-muted mb-2">2 à 4 ans</p>
                        <p class="card-text">
                            Jeux, parcours et petites expériences sensorielles pour apprivoiser l’eau en
                            s’amusant et en toute sécurité.
                        </p>
                        <ul class="small mb-0 mt-auto">
                            <li>Mercredi 9h30</li>
                            <li>Samedi 10h15</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Aisance & natation -->
            <div class="col-md-6 col-xl-3">
                <div class="card h-100 shadow-sm border-0 rf-card-strip rf-card-piscine">
                    <div class="card-body d-flex flex-column">
                        <h3 class="h5 card-title mb-1">Aisance & natation</h3>
                        <p class="small text-muted mb-2">À partir de 6 ans</p>
                        <p class="card-text">
                            De l’aisance aquatique aux premières nages, expliquées de façon ludique et rassurante,
                            pour gagner en confiance.
                        </p>
                        <ul class="small mb-0 mt-auto">
                            <li>Lundi / Mercredi / Jeudi : 16h30–17h30</li>
                            <li>Mardi : 16h30–17h30</li>
                            <li>Mercredi : 15h30–16h30</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Adultes & bien-être -->
            <div class="col-md-6 col-xl-3">
                <div class="card h-100 shadow-sm border-0 rf-card-strip rf-card-piscine">
                    <div class="card-body d-flex flex-column">
                        <h3 class="h5 card-title mb-1">Adultes & bien-être</h3>
                        <p class="small text-muted mb-2">Aquagym, aquabike, grossesse…</p>
                        <p class="card-text">
                            Remise en forme dans l’eau, travail en douceur sur les muscles profonds et détente
                            garantie dans une ambiance conviviale.
                        </p>
                        <p class="small mb-0 mt-auto">
                            Aquabike, Aquatonic, Aquagym, gym prénatale… nous consulter pour les horaires et tarifs.
                        </p>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <!-- CARTE PISCINE FAMILIALE -->
    <section class="mb-5">
        <div class="p-4 p-md-5 bg-white shadow-sm rounded-4 rf-bg-piscine-soft">
            <div class="row align-items-center gy-3">
                <div class="col-md-7">
                    <h2 class="h4 fw-bold mb-3">Carte piscine familiale</h2>
                    <p class="mb-2">
                        Une seule carte pour toute la famille, à utiliser selon vos envies et votre rythme.
                    </p>
                    <ul class="mb-0">
                        <li>Valable pour toutes les activités piscine (selon niveau / âge de l’enfant).</li>
                        <li>Utilisable pour les parents et les enfants.</li>
                        <li>Créneaux à choisir librement sur le planning en ligne.</li>
                    </ul>
                </div>
                <div class="col-md-5">
                    <div class="p-3 p-md-4 bg-white rounded-4 border text-center">
                        <p class="mb-1 text-muted text-uppercase small">Tarifs indicatifs</p>
                        <p class="display-6 fw-bold mb-1">10 séances&nbsp;: 120&nbsp;€</p>
                        <p class="mb-3">Séance unique&nbsp;: 15&nbsp;€</p>
                        <p class="small mb-3">
                            Nous contacter pour les tarifs précis et possibles ajustements selon les activités.
                        </p>
                        <a href="<?php echo esc_url( home_url( '/planning/' ) ); ?>"
                           class="btn btn-rf-piscine">
                            Voir le planning piscine
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- INFOS PRATIQUES -->
    <section class="mb-5">
        <h2 class="h4 fw-bold mb-3">Infos pratiques</h2>
        <div class="row gy-4">
            <div class="col-md-6">
                <h3 class="h6 fw-bold mb-2">Ce qu’il faut apporter</h3>
                <ul class="mb-3">
                    <li>Maillot de bain adapté (et couche piscine pour les plus petits).</li>
                    <li>Serviette, change complet, bonnet de bain si demandé.</li>
                    <li>Sandales ou tongs pour le bord du bassin.</li>
                </ul>

                <h3 class="h6 fw-bold mb-2">Sécurité & bien-être</h3>
                <ul class="mb-0">
                    <li>Encadrement par un maître-nageur sauveteur diplômé.</li>
                    <li>Groupes réduits pour un accompagnement personnalisé.</li>
                    <li>Respect des besoins et du rythme de chaque enfant.</li>
                </ul>
            </div>

            <div class="col-md-6">
                <h3 class="h6 fw-bold mb-2">Adresse</h3>
                <p class="mb-2">
                    216 rue Marius et Ary Leblond – Saint-Pierre
                </p>
                <p class="mb-2">
                    Parking à proximité et accès facile pour les familles.
                </p>

                <h3 class="h6 fw-bold mb-2">Réservation</h3>
                <p class="mb-3">
                    Les créneaux piscine se réservent via le planning en ligne ou directement auprès de
                    Barbara &amp; Franck.
                </p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="<?php echo esc_url( home_url( '/planning/' ) ); ?>"
                       class="btn btn-outline-primary btn-sm">
                        Accéder au planning
                    </a>
                    <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"
                       class="btn btn-outline-secondary btn-sm">
                        Poser une question
                    </a>
                </div>
            </div>
        </div>
    </section>

</div>

<?php get_footer(); ?>
