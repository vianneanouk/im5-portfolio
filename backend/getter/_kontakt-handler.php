<?php
/**
 * Verarbeitet das Kontaktformular. In functions.php einbinden:
 * require get_template_directory() . '/inc/kontakt-handler.php';
 */
defined('ABSPATH') || exit;

add_action('admin_post_nopriv_kontakt_senden', 'portfolio_kontakt_senden');
add_action('admin_post_kontakt_senden', 'portfolio_kontakt_senden');

function portfolio_kontakt_senden(): void {
    $zurueck = wp_get_referer() ?: home_url('/');
    $status  = 'fehler';

    $nonce_ok = isset($_POST['kontakt_nonce'])
        && wp_verify_nonce(sanitize_key($_POST['kontakt_nonce']), 'kontakt_senden');

    if ($nonce_ok && empty($_POST['kontakt_website'])) {
        $name      = sanitize_text_field(wp_unslash($_POST['kontakt_name'] ?? ''));
        $email     = sanitize_email(wp_unslash($_POST['kontakt_email'] ?? ''));
        $betreff   = sanitize_text_field(wp_unslash($_POST['kontakt_betreff'] ?? ''));
        $nachricht = sanitize_textarea_field(wp_unslash($_POST['kontakt_nachricht'] ?? ''));

        // Empfänger serverseitig aus dem Modul lesen, nie aus dem Formular
        $seite      = absint($_POST['kontakt_seite'] ?? 0);
        $empfaenger = 'vianne.haefeli@gmail.com';
        if ($seite && get_post_status($seite) === 'publish') {
            foreach ((array) carbon_get_post_meta($seite, 'modules') as $module) {
                $type = $module['_type'] ?? '';

                if ($type === 'contact_form') {
                    $empfaenger = $module['recipient'] ?: get_option('admin_email');
                    break;
                }
                if ($type === 'about_me') {
                    $empfaenger = $module['link'] ?: get_option('admin_email');
                    break;
                }
            }
        }

        if ($empfaenger && $name && is_email($email) && $betreff && $nachricht) {
            $gesendet = wp_mail(
                $empfaenger,
                'Kontaktformular: ' . $betreff,
                "Name: $name\nE-Mail: $email\n\n$nachricht",
                ['Reply-To: ' . $email]
            );
            if ($gesendet) {
                $status = 'ok';
            }
        }
    }

    // TEST: nach dem Testen diesen Block entfernen
    if ($status === 'fehler' && current_user_can('manage_options')) {
        global $phpmailer;
        $id = $seite ?? 0;
        wp_die('<pre>' . esc_html(print_r([
                'nonce_ok'   => $nonce_ok,
                'seite'      => $id,
                'status'     => get_post_status($id),
                'module'     => array_column((array) carbon_get_post_meta($id, 'modules'), '_type'),
                'empfaenger' => $empfaenger ?? '',
                'mailfehler' => $phpmailer->ErrorInfo ?? '',
            ], true)) . '</pre>');
    }

    wp_safe_redirect(add_query_arg('kontakt', $status, $zurueck) . '#kontakt');
    exit;
}