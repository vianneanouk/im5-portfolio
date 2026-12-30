<?php
$data = $args['data'];
$status = isset($_GET['kontakt']) ? sanitize_key($_GET['kontakt']) : '';
?>

<section data-module="about_me">
    <h1><?= $data['title'] ?></h1>
    <div class="content">
        <div class="description">
            <?= $data['description'] ?>
            <a href="mailto:<?= esc_attr($data['link']) ?>" aria-label="E-Mail senden">
                <img class="icon" src="<?= $data['icon']['src'] ?>" alt="<?= $data['icon']['alt'] ?>">
            </a>
        </div>

        <div class="image-hover-wrapper">
            <img class="image img-default" src="<?= $data['image']['src'] ?>" alt="<?= $data['image']['alt'] ?>">
            <img class="image img-hover" src="<?= $data['image2']['src'] ?>" alt="<?= $data['image2']['alt'] ?>">
        </div>
    </div>
</section>

<?php if (!is_front_page()) : ?>
<section id="kontakt" class="module module-contact-form">
    <h2>Schreib mir!</h2>

    <?php if ($status === 'ok') : ?>
        <p role="status">Deine Nachricht wurde gesendet.</p>
    <?php elseif ($status === 'fehler') : ?>
        <p role="alert">Das hat nicht geklappt. Bitte prüfe deine Angaben und versuche es nochmals.</p>
    <?php endif; ?>

    <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
        <input type="hidden" name="action" value="kontakt_senden">
        <input type="hidden" name="kontakt_seite" value="<?php echo (int) get_the_ID(); ?>">
        <?php wp_nonce_field('kontakt_senden', 'kontakt_nonce'); ?>

        <p><label>Name<br><input type="text" name="kontakt_name" required></label></p>
        <p><label>E-Mail<br><input type="email" name="kontakt_email" required></label></p>
        <p><label>Betreff<br><input type="text" name="kontakt_betreff" required></label></p>
        <p><label>Nachricht<br><textarea name="kontakt_nachricht" rows="6" required></textarea></label></p>

        <!-- Honeypot gegen Spam -->
        <p style="position:absolute;left:-9999px" aria-hidden="true">
            <label>Website<input type="text" name="kontakt_website" tabindex="-1" autocomplete="off"></label>
        </p>

        <p><button type="submit">Senden</button></p>
    </form>
</section>
<?php endif; ?>
