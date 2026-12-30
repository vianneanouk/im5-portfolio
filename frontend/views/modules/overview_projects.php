<?php
$data = $args['data'];
$img_path = get_template_directory_uri() . '/frontend/assets/img_hover/';

// Aus "social_media" wird "Social Media"
$label = function ($k) {
    return ucwords(str_replace('_', ' ', $k));
};

// Projekte laden und die verwendeten Kategorien sammeln
$projekte = [];
$alle_kategorien = [];
foreach ($data['selection'] as $project_id) {
    $kategorien = (array) (carbon_get_post_meta($project_id, 'category') ?: []);
    $projekte[] = [
            'project'    => get_project_by_id(id: $project_id),
            'kategorien' => $kategorien,
    ];
    $alle_kategorien = array_merge($alle_kategorien, $kategorien);
}
$alle_kategorien = array_unique($alle_kategorien);
sort($alle_kategorien);
?>

<section data-module="overview_projects" id="projekte">
    <h1><?= esc_html($data['title']) ?></h1>

    <?php if (!is_front_page()) : ?>
        <div class="projekt-filter" role="group" aria-label="Projekte nach Kategorie filtern">
            <button type="button" data-filter="alle" aria-pressed="true">Alle</button>
            <?php foreach ($alle_kategorien as $kategorie) : ?>
                <button type="button" data-filter="<?= esc_attr($kategorie) ?>" aria-pressed="false">
                    <?= esc_html($label($kategorie)) ?>
                </button>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <div class="projects">
        <?php foreach ($projekte as $eintrag) :
            $project    = $eintrag['project'];
            $kategorien = $eintrag['kategorien'];
            ?>
            <a href="<?= esc_url($project['link']) ?>" target="_self" class="projekt-kachel"
               data-kategorien="<?= esc_attr(implode(' ', $kategorien)) ?>">
                <img src="<?= esc_url($project['image']['src']) ?>" alt="<?= esc_attr($project['image']['alt']) ?>" class="projekt-bild">

                <?php if (!empty($kategorien)) : ?>
                    <div class="wiggle-overlay" aria-hidden="true">
                        <?php foreach ($kategorien as $kategorie) : ?>
                            <div class="wiggle-item">
                                <?php for ($i = 1; $i <= 3; $i++) : ?>
                                    <img src="<?= esc_url($img_path . $kategorie . '-' . $i . '.png') ?>" class="wiggle-frame frame-<?= $i ?>" alt="">
                                <?php endfor; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </a>
        <?php endforeach; ?>
    </div>

    <?php if (is_front_page()) : ?>
        <a href="/projekte" target="_self" class="projects-link">
            <?= esc_html($data['link']) ?>
        </a>
    <?php else : ?>
        <script>
            (() => {
                const section = document.currentScript.closest('section');
                const buttons = section.querySelectorAll('.projekt-filter button');
                const kacheln = section.querySelectorAll('.projekt-kachel');

                buttons.forEach((button) => {
                    button.addEventListener('click', () => {
                        const filter = button.dataset.filter;

                        buttons.forEach((b) => b.setAttribute('aria-pressed', String(b === button)));
                        kacheln.forEach((kachel) => {
                            const kategorien = kachel.dataset.kategorien.split(' ');
                            kachel.hidden = filter !== 'alle' && !kategorien.includes(filter);
                        });
                    });
                });
            })();
        </script>
    <?php endif; ?>
</section>
