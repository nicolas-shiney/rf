<?php
/**
 * Mercredi fantastique page template.
 *
 * Created: 2025-11-27 20:58
 *
 * Provides the marketing-focused landing page highlighting key activities.
 */

/*
Template Name: Les Mercredis Fantastiques – Récréa Family
*/
get_header();
?>
<div class="container my-5">

    <!-- HERO / INTRO -->
    <section class="row align-items-center mb-5">
        <div class="col-lg-7 mb-4 mb-lg-0">
            <h1 class="h2 fw-bold mb-3 rf-text-mercredi">Les Mercredis Fantastiques</h1>
            <p class="lead mb-3">
                Un mercredi pas comme les autres : activités créatives, sportives et ludiques, dans un cadre
                sécurisé et bienveillant, pour les enfants de 3 à 12 ans.
            </p>
            <p>
                Vos enfants passent la journée avec l’équipe Récréa Family : piscine, ateliers manuels, jeux,
                temps calmes… le tout organisé par tranches d’âges pour que chacun y trouve sa place.
            </p>
            <div class="d-flex flex-wrap gap-2 mt-3">
                <a href="<?php echo esc_url( home_url( '/planning/' ) ); ?>"
                   class="btn btn-warning btn-lg fw-semibold">
                    Voir les mercredis disponibles
                </a>
                <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"
                   class="btn btn-outline-secondary btn-lg">
                    Poser une question
                </a>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="p-4 bg-white shadow-sm rounded-4 rf-bg-mercredi-soft">
                <h2 class="h5 fw-bold mb-3">En bref</h2>
                <ul class="mb-3">
                    <li>Pour les enfants de 3 à 12 ans.</li>
                    <li>Journée complète ou demi-journée selon les besoins.</li>
                    <li>Activités variées : piscine, créativité, jeux, temps calmes.</li>
                    <li>Encadrement par une équipe diplômée et bienveillante.</li>
                </ul>
                <p class="small mb-0">
                    Les horaires précis, tarifs et modalités d’inscription seront fournis par Barbara &amp; Franck.
                </p>
            </div>
        </div>
    </section>

    <!-- TRANCHES D’ÂGE -->
    <section class="mb-5">
        <h2 class="h3 fw-bold mb-4">Des groupes adaptés à chaque âge</h2>

        <div class="row gy-4">

            <!-- 3–5 ans -->
            <div class="col-md-4">
                <div class="card h-100 shadow-sm border-0 rf-card-strip rf-card-mercredi">
                    <div class="card-body d-flex flex-column">
                        <h3 class="h5 card-title mb-1">Les petits explorateurs</h3>
                        <p class="small text-muted mb-2">3–5 ans (maternelle)</p>
                        <p class="card-text">
                            Jeux d’éveil, histoires, ateliers créatifs simples, premières découvertes aquatiques
                            et beaucoup de douceur.
                        </p>
                        <ul class="small mb-0 mt-auto">
                            <li>Rythme respecté (temps calme, sieste si besoin).</li>
                            <li>Groupes réduits pour un accompagnement rassurant.</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- 6–8 ans -->
            <div class="col-md-4">
                <div class="card h-100 shadow-sm border-0 rf-card-strip rf-card-mercredi">
                    <div class="card-body d-flex flex-column">
                        <h3 class="h5 card-title mb-1">Les curieux créatifs</h3>
                        <p class="small text-muted mb-2">6–8 ans (CP–CE2)</p>
                        <p class="card-text">
                            Ateliers manuels, jeux de coopération, piscine, petits défis sportifs et grands moments
                            de rire entre copains.
                        </p>
                        <ul class="small mb-0 mt-auto">
                            <li>Alternance entre activités dynamiques et temps calmes.</li>
                            <li>Mise en valeur de la créativité et de l’imagination.</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- 9–12 ans -->
            <div class="col-md-4">
                <div class="card h-100 shadow-sm border-0 rf-card-strip rf-card-mercredi">
                    <div class="card-body d-flex flex-column">
                        <h3 class="h5 card-title mb-1">Les aventuriers</h3>
                        <p class="small text-muted mb-2">9–12 ans</p>
                        <p class="card-text">
                            Activités de groupe, projets créatifs, défis sportifs, jeux de rôle… pour gagner en
                            confiance et en autonomie.
                        </p>
                        <ul class="small mb-0 mt-auto">
                            <li>Responsabilisation progressive dans un cadre sécurisé.</li>
                            <li>Ambiance conviviale et respectueuse.</li>
                        </ul>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <!-- UNE JOURNÉE TYPE -->
    <section class="mb-5">
        <h2 class="h3 fw-bold mb-4">Une journée type (exemple)</h2>

        <div class="row gy-4">
            <div class="col-lg-7">
                <ul class="list-group list-group-flush">
                    <li class="list-group-item">
                        <strong>7h30–9h00</strong> – Accueil échelonné, jeux calmes, temps d’installation.
                    </li>
                    <li class="list-group-item">
                        <strong>9h00–10h30</strong> – Activités créatives ou sportives par tranches d’âges.
                    </li>
                    <li class="list-group-item">
                        <strong>10h30–11h30</strong> – Piscine ou jeux d’eau selon le planning.
                    </li>
                    <li class="list-group-item">
                        <strong>11h30–13h00</strong> – Déjeuner + temps calme / lecture / sieste pour les plus petits.
                    </li>
                    <li class="list-group-item">
                        <strong>13h00–15h00</strong> – Ateliers thématiques (science, arts, cuisine, etc.).
                    </li>
                    <li class="list-group-item">
                        <strong>15h00–16h00</strong> – Goûter + jeux libres encadrés.
                    </li>
                    <li class="list-group-item">
                        <strong>16h00–17h30</strong> – Activité de fin de journée & départ échelonné.
                    </li>
                </ul>
                <p class="small text-muted mt-3 mb-0">
                    Les horaires et activités sont donnés à titre d’exemple et seront ajustés par Récréa Family.
                </p>
            </div>

            <div class="col-lg-5">
                <div class="p-4 bg-white shadow-sm rounded-4 rf-bg-mercredi-soft">
                    <h3 class="h5 fw-bold mb-3">Les mercredis, c’est…</h3>
                    <ul class="mb-0">
                        <li>Une solution clé en main pour les parents.</li>
                        <li>Un environnement sécurisant, chaleureux et structuré.</li>
                        <li>Un vrai temps de loisirs pour les enfants (pas une “deuxième école”).</li>
                        <li>Des activités pensées par des professionnels de l’enfance.</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- INFOS PRATIQUES -->
    <section class="mb-5">
        <h2 class="h4 fw-bold mb-3">Infos pratiques</h2>
        <div class="row gy-4">
            <div class="col-md-6">
                <h3 class="h6 fw-bold mb-2">Horaires & formules</h3>
                <p class="mb-2">
                    Les mercredis peuvent se réserver en journée complète ou en demi-journée, selon vos besoins.
                </p>
                <p class="mb-2">
                    Les horaires précis, les modalités d’arrivée / départ et les formules (au mois, à la séance…)
                    seront confirmés par Récréa Family.
                </p>

                <h3 class="h6 fw-bold mb-2 mt-4">Tarifs</h3>
                <p class="mb-0">
                    Les tarifs dépendent de la formule choisie (mercredis réguliers, occasionnels, fratries…).
                    Barbara &amp; Franck vous donneront tous les détails.
                </p>
            </div>

            <div class="col-md-6">
                <h3 class="h6 fw-bold mb-2">Ce qu’il faut prévoir</h3>
                <ul class="mb-3">
                    <li>Sac à dos nominatif.</li>
                    <li>Tenue confortable, chaussures fermées.</li>
                    <li>Affaires de piscine les jours concernés.</li>
                    <li>Goûter selon l’organisation définie avec Récréa Family.</li>
                </ul>

                <h3 class="h6 fw-bold mb-2">Réservation</h3>
                <p class="mb-3">
                    Les mercredis se réservent via le planning en ligne ou directement auprès de Barbara &amp; Franck.
                </p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="<?php echo esc_url( home_url( '/planning/' ) ); ?>"
                       class="btn btn-warning btn-sm fw-semibold">
                        Voir le planning
                    </a>
                    <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"
                       class="btn btn-outline-secondary btn-sm">
                        Contacter Récréa Family
                    </a>
                </div>
            </div>
        </div>
    </section>

</div>

<?php get_footer(); ?>
