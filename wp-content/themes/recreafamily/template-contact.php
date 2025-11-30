<?php
/**
 * Contact page template.
 *
 * Created: 2025-11-29 09:47
 *
 * Provides the marketing-focused landing page highlighting key activities.
 */
/*
Template Name: Contact – Récréa Family
*/

$session_title = isset($_GET['session_title']) ? sanitize_text_field($_GET['session_title']) : '';
$session_date  = isset($_GET['session_date'])  ? sanitize_text_field($_GET['session_date'])  : '';
$session_time  = isset($_GET['session_time'])  ? sanitize_text_field($_GET['session_time'])  : '';
$session_type  = isset($_GET['session_type'])  ? sanitize_text_field($_GET['session_type'])  : '';

$prefill_subject = '';
$prefill_message = '';

if ($session_title || $session_date || $session_time) {
    $prefill_subject = 'Pré-réservation : ' . $session_title . ' – ' . $session_date;
    $prefill_message = "Bonjour,\n\nJe souhaite pré-réserver le créneau suivant :\n\n"
        . "Activité : " . $session_title . "\n";

    if ($session_type) {
        $prefill_message .= "Type : " . $session_type . "\n";
    }

    $prefill_message .=
        "Jour : " . $session_date . "\n"
      . "Horaires : " . $session_time . "\n\n"
      . "Merci de me confirmer les disponibilités.\n";
}

// ---------- Traitement du formulaire ----------
$rf_errors  = [];
$rf_success = false;

// Valeurs par défaut (pour repopuler le formulaire en cas d'erreur)
$rf_nom      = '';
$rf_email    = '';
$rf_tel      = '';
$rf_sujet    = $prefill_subject;
$rf_message  = $prefill_message;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['rf_form_submitted'])) {

    // Vérif nonce
    if ( ! isset($_POST['rf_contact_nonce']) || ! wp_verify_nonce($_POST['rf_contact_nonce'], 'rf_contact') ) {
        $rf_errors[] = "Une erreur de sécurité s'est produite. Merci de réessayer.";
    } else {

        // Récupération + nettoyage
        $rf_nom     = isset($_POST['rf_nom'])     ? sanitize_text_field($_POST['rf_nom'])     : '';
        $rf_email   = isset($_POST['rf_email'])   ? sanitize_email($_POST['rf_email'])        : '';
        $rf_tel     = isset($_POST['rf_telephone']) ? sanitize_text_field($_POST['rf_telephone']) : '';
        $rf_sujet   = isset($_POST['rf_sujet'])   ? sanitize_text_field($_POST['rf_sujet'])   : '';
        $rf_message = isset($_POST['rf_message']) ? wp_kses_post($_POST['rf_message'])        : '';

        // Validation
        if (empty($rf_nom)) {
            $rf_errors[] = "Merci d’indiquer votre nom.";
        }
        if (empty($rf_email) || ! is_email($rf_email)) {
            $rf_errors[] = "Merci d’indiquer une adresse e-mail valide.";
        }
        if (empty($rf_sujet)) {
            $rf_errors[] = "Merci d’indiquer le sujet de votre demande.";
        }
        if (empty($rf_message)) {
            $rf_errors[] = "Merci d’indiquer votre message.";
        }

        // Si tout est OK, on envoie l’e-mail
        if (empty($rf_errors)) {
            $to      = get_option('admin_email'); // ou une adresse spécifique
            $subject = '[Récréa Family] ' . $rf_sujet;

            $body  = "Nom : " . $rf_nom . "\n";
            $body .= "E-mail : " . $rf_email . "\n";
            if ($rf_tel) {
                $body .= "Téléphone : " . $rf_tel . "\n";
            }
            $body .= "\nMessage :\n" . $rf_message . "\n";

            $headers = [
                'Reply-To: ' . $rf_nom . ' <' . $rf_email . '>',
            ];

            if (wp_mail($to, $subject, $body, $headers)) {
                $rf_success = true;

                // On vide le formulaire après succès
                $rf_nom     = '';
                $rf_email   = '';
                $rf_tel     = '';
                $rf_sujet   = '';
                $rf_message = '';
            } else {
                $rf_errors[] = "L’e-mail n’a pas pu être envoyé. Merci de réessayer plus tard.";
            }
        }
    }
}

get_header();

// Pré-remplissage depuis le planning
$session_title = isset($_GET['session_title']) ? sanitize_text_field($_GET['session_title']) : '';
$session_date  = isset($_GET['session_date'])  ? sanitize_text_field($_GET['session_date'])  : '';
$session_time  = isset($_GET['session_time'])  ? sanitize_text_field($_GET['session_time'])  : '';
$session_type  = isset($_GET['session_type'])  ? sanitize_text_field($_GET['session_type'])  : '';

// Construire un texte pour le sujet/message
$prefill_subject = '';
$prefill_message = '';

if ($session_title || $session_date || $session_time) {
    $prefill_subject = 'Pré-réservation : ' . $session_title . ' – ' . $session_date;
    $prefill_message = "Bonjour,\n\nJe souhaite pré-réserver le créneau suivant :\n\n"
        . "Activité : " . $session_title . "\n";

    if ( $session_type ) {
        $prefill_message .= "Type : " . $session_type . "\n";
    }

    $prefill_message .=
        "Jour : " . $session_date . "\n"
        . "Horaires : " . $session_time . "\n\n"
        . "Merci de me confirmer les disponibilités.\n";
}






?>

<div class="container my-5">

    <!-- HERO -->
    <section class="row mb-5">
        <div class="col-lg-8">
            <h1 class="h1 fw-bold mb-3">Contact</h1>
            <p class="lead mb-3">
                Une question, un doute sur l’activité la plus adaptée, un besoin spécifique pour votre enfant ?
                Barbara &amp; Franck sont là pour vous répondre.
            </p>
            <p>
                Vous pouvez nous écrire via le formulaire ci-dessous, nous téléphoner ou passer nous voir sur place.
                Nous reviendrons vers vous dès que possible.
            </p>
        </div>
    </section>

    <section class="row gy-4 mb-5">

        <!-- FORMULAIRE -->
        <div class="col-lg-7">
            <div class="p-4 bg-white shadow-sm rounded-4">
                <h2 class="h5 fw-bold mb-3">Écrire à Récréa Family</h2>

                <?php if ($rf_success): ?>
                    <div class="alert alert-success">
                        Merci ! Votre message a bien été envoyé. Récréa Family vous répondra dès que possible.
                    </div>
                <?php endif; ?>

                <?php if (!empty($rf_errors)): ?>
                    <div class="alert alert-danger">
                        <p class="mb-1"><strong>Oups…</strong> Merci de corriger les points suivants :</p>
                        <ul class="mb-0">
                            <?php foreach ($rf_errors as $err): ?>
                                <li><?php echo esc_html($err); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form method="post" action="">
                    <input type="hidden" name="rf_form_submitted" value="1">
                    <?php wp_nonce_field('rf_contact', 'rf_contact_nonce'); ?>
                    <div class="mb-3">
                        <label for="rf_nom" class="form-label">Votre nom *</label>
                        <input type="text" class="form-control" id="rf_nom" name="rf_nom" value="<?php echo esc_attr($rf_nom); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="rf_email" class="form-label">Votre e-mail *</label>
                        <input type="email" class="form-control" id="rf_email" name="rf_email" value="<?php echo esc_attr($rf_email); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="rf_telephone" class="form-label">Téléphone</label>
                        <input type="tel" class="form-control" id="rf_telephone" name="rf_telephone" value="<?php echo esc_attr($rf_tel); ?>">
                    </div>

                    <!--
                    <div class="mb-3">
                        <label for="rf_sujet" class="form-label">Sujet de votre demande *</label>
                        <select class="form-select" id="rf_sujet" name="rf_sujet" required>
                            <option value="">Choisissez une option…</option>
                            <option value="piscine">Piscine</option>
                            <option value="mercredis">Mercredis Fantastiques</option>
                            <option value="stages">Stages Vacances</option>
                            <option value="anniversaires">Anniversaire à thème</option>
                            <option value="autre">Autre demande</option>
                        </select>
                    </div>
                     -->

                    <div class="mb-3">
                        <label for="rf_sujet" class="form-label">Sujet de votre demande *</label>
                        <input type="text" class="form-control" id="rf_sujet" name="rf_sujet" value="<?php echo esc_attr($rf_sujet); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="rf_message" class="form-label">Votre message *</label>
                        <textarea class="form-control" id="rf_message" name="rf_message" rows="16" required><?php echo esc_textarea($rf_message); ?></textarea>
                    </div>
                    <p class="small text-muted mb-3">
                        Les champs marqués d’un * sont obligatoires. Vos informations ne seront utilisées que pour
                        répondre à votre demande.
                    </p>
                    <button type="submit" class="btn btn-primary">
                        Envoyer mon message
                    </button>
                </form>
            </div>
        </div>

        <!-- INFOS PRATIQUES -->
        <div class="col-lg-5">
            <div class="p-4 bg-white shadow-sm rounded-4 mb-4">
                <h2 class="h5 fw-bold mb-3">Coordonnées</h2>
                <p class="mb-2">
                    <strong>Récréa Family</strong><br>
                    216 rue Marius et Ary Leblond<br>
                    97410 Saint-Pierre
                </p>
                <p class="mb-2">
                    <strong>Téléphone :</strong><br>
                    <a href="tel:0000000000">00 00 00 00 00</a> <!-- à remplacer par le vrai numéro -->
                </p>
                <p class="mb-2">
                    <strong>E-mail :</strong><br>
                    <a href="mailto:contact@recreafamily.fr">contact@recreafamily.fr</a> <!-- à ajuster -->
                </p>
                <p class="small text-muted mb-0">
                    <span class="text-danger">(Ces coordonnées sont des placeholders tant que le site est en cours de construction)</span>
                </p>
            </div>

            <div class="p-4 bg-white shadow-sm rounded-4">
                <h2 class="h5 fw-bold mb-3">Horaires d’accueil</h2>
                <p class="mb-2">
                    Les horaires ci-dessous sont indicatifs et pourront être ajustés avec Récréa Family :
                </p>
                <ul class="mb-3">
                    <li>Lundi au vendredi : 8h00 – 18h00</li>
                    <li>Mercredi : horaires adaptés aux activités</li>
                    <li>Samedi : selon planning des activités</li>
                </ul>
                <p class="small mb-0">
                    Pour une visite sur place, il est préférable de prévenir à l’avance.
                </p>
            </div>
        </div>
    </section>

</div>

<?php get_footer(); ?>
