<?php
/**
 * Anniversaires à thème page template.
 *
 * Created: 2025-11-27 21:08
 *
 * Provides the marketing-focused landing page highlighting key activities.
 */
/*
Template Name: Anniversaires à thème – Récréa Family
*/
get_header();
?>

<div class="container my-5">

    <!-- HERO / INTRO -->
    <section class="row align-items-center mb-5">
        <div class="col-lg-7 mb-4 mb-lg-0">
            <h1 class="h2 fw-bold mb-3 rf-text-anniversaire">Anniversaires à thème</h1>
            <p class="lead mb-3">
                Offrez à votre enfant un anniversaire inoubliable dans un lieu magique,
                sécurisé et pensé spécialement pour lui.
            </p>
            <p>
                À Récréa Family, nous organisons des anniversaires clés en main,
                adaptés à l’âge, aux envies et au thème préféré de votre enfant :
                piscine, jeux, créations artistiques, défis, danse, et bien plus encore.
            </p>

            <div class="d-flex flex-wrap gap-2 mt-4">
                <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"
                   class="btn btn-rf-anniversaire btn-lg">
                    Demander une réservation
                </a>
                <a href="<?php echo esc_url( home_url( '/planning/' ) ); ?>"
                   class="btn btn-outline-secondary btn-lg">
                    Voir les disponibilités
                </a>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="p-4 bg-white shadow-sm rounded-4 rf-bg-anniversaire-soft">
                <h2 class="h5 fw-bold mb-3">En résumé</h2>
                <ul class="mb-3">
                    <li>Pour les enfants de 3 à 12 ans</li>
                    <li>Durée moyenne : 2h à 3h</li>
                    <li>Groupe : 6 à 12 enfants (ajustable)</li>
                    <li>Animation + matériel inclus</li>
                </ul>
                <p class="small mb-0">
                    Goûter, déco et options personnalisées possibles sur demande.
                </p>
            </div>
        </div>
    </section>

    <!-- FORMULES D'ANNIVERSAIRE -->
    <section class="mb-5">
        <h2 class="h3 fw-bold mb-4">Nos formules anniversaire</h2>

        <div class="row gy-4">

            <!-- Piscine Party -->
            <div class="col-md-4">
                <div class="card h-100 shadow-sm border-0 rf-card-strip rf-card-anniversaire">
                    <div class="card-body d-flex flex-column">
                        <h3 class="h5 card-title mb-2">🎈 Pool Party</h3>
                        <p class="small text-muted mb-2">Le grand classique aquatique</p>
                        <p class="card-text">
                            Jeux d’eau, parcours, défis ludiques et éclaboussures dans une piscine chauffée,
                            encadrés par un professionnel diplômé.
                        </p>
                        <ul class="small mb-0 mt-auto">
                            <li>Accès piscine + animation encadrée</li>
                            <li>Jeux & défi aquatiques</li>
                            <li>Goûter possible en option</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Creative party -->
            <div class="col-md-4">
                <div class="card h-100 shadow-sm border-0 rf-card-strip rf-card-anniversaire">
                    <div class="card-body d-flex flex-column">
                        <h3 class="h5 card-title mb-2">🎨 Creative Party</h3>
                        <p class="small text-muted mb-2">Pour les artistes en herbe</p>
                        <p class="card-text">
                            Atelier créatif autour d’un thème choisi : peinture, bricolage,
                            fabrication d’objets, maquillage, etc.
                        </p>
                        <ul class="small mb-0 mt-auto">
                            <li>Matériel inclus</li>
                            <li>Créations à emporter</li>
                            <li>Décoration thématique possible</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Adventure party -->
            <div class="col-md-4">
                <div class="card h-100 shadow-sm border-0 rf-card-strip rf-card-anniversaire">
                    <div class="card-body d-flex flex-column">
                        <h3 class="h5 card-title mb-2">🗺️ Aventure & Jeux</h3>
                        <p class="small text-muted mb-2">Pour les explorateurs</p>
                        <p class="card-text">
                            Chasse au trésor, escape game junior, jeux coopératifs et défis amusants
                            adaptés à l’âge des enfants.
                        </p>
                        <ul class="small mb-0 mt-auto">
                            <li>Jeux de groupe & défis</li>
                            <li>Animation dynamique</li>
                            <li>Grand final surprise</li>
                        </ul>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <!-- DÉROULEMENT TYPE -->
    <section class="mb-5">
        <h2 class="h3 fw-bold mb-4">Comment se déroule un anniversaire ?</h2>

        <div class="row gy-4">
            <div class="col-lg-7">
                <ul class="list-group list-group-flush">
                    <li class="list-group-item">
                        <strong>Accueil des enfants</strong> et présentation du programme.
                    </li>
                    <li class="list-group-item">
                        <strong>Activité principale</strong> (piscine / création / jeux d’aventure).
                    </li>
                    <li class="list-group-item">
                        <strong>Goûter & gâteau</strong> (fourni par les parents ou en option).
                    </li>
                    <li class="list-group-item">
                        <strong>Jeux libres encadrés</strong> et temps festif.
                    </li>
                    <li class="list-group-item">
                        <strong>Ouverture des cadeaux</strong> et photos souvenirs.
                    </li>
                </ul>

                <p class="small text-muted mt-3 mb-0">
                    Le déroulement est bien sûr ajustable selon l’âge des enfants et le thème choisi.
                </p>
            </div>

            <div class="col-lg-5">
                <div class="p-4 bg-white shadow-sm rounded-4 rf-bg-anniversaire-soft">
                    <h3 class="h5 fw-bold mb-3">Pourquoi choisir Récréa Family ?</h3>
                    <ul class="mb-0">
                        <li>Un cadre sécurisé & chaleureux</li>
                        <li>Une équipe expérimentée avec les enfants</li>
                        <li>Une organisation clé en main</li>
                        <li>Un moment inoubliable pour votre enfant</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- INFOS PRATIQUES & RESERVATION -->
    <section class="mb-5">
        <h2 class="h4 fw-bold mb-3">Infos pratiques & réservation</h2>
        <div class="row gy-4">
            <div class="col-md-6">
                <h3 class="h6 fw-bold mb-2">Âge recommandé</h3>
                <p class="mb-2">De 3 à 12 ans (ajustable au cas par cas).</p>

                <h3 class="h6 fw-bold mb-2">Nombre d’enfants</h3>
                <p class="mb-2">Minimum : 6 &nbsp;&nbsp;|&nbsp;&nbsp; Maximum : 12 (flexible selon la formule).</p>

                <h3 class="h6 fw-bold mb-2">Tarification</h3>
                <p class="mb-0">
                    Les tarifs varient selon la formule choisie et les options souhaitées.
                    Contactez-nous pour un devis personnalisé.
                </p>
            </div>

            <div class="col-md-6">
                <h3 class="h6 fw-bold mb-2">Réserver un anniversaire</h3>
                <p class="mb-3">
                    Les anniversaires sont organisés sur réservation uniquement.
                    Merci de nous contacter au moins 2 semaines à l’avance.
                </p>

                <div class="d-flex flex-wrap gap-2">
                    <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"
                       class="btn btn-rf-anniversaire btn-sm fw-semibold">
                        Demander un devis
                    </a>
                    <a href="<?php echo esc_url( home_url( '/planning/' ) ); ?>"
                       class="btn btn-outline-secondary btn-sm">
                        Voir les disponibilités
                    </a>
                </div>
            </div>
        </div>
    </section>

</div>

<?php get_footer(); ?>
