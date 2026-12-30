<?php
use Carbon_Fields\Container;
use Carbon_Fields\Field;

// -> Konfiguration der verschiedenen Module
Container::make('post_meta', 'Module')
    ->where('post_type', '=', 'page')
    ->add_fields([
        Field::make('complex', 'modules', 'Module')
            // -> example
            ->add_fields('example', 'Beispiel', [
                Field::make('text', 'title', 'Titel')->set_required(),
                Field::make('image', 'image', 'Bild')->set_required(),
            ])
            // -> hero_front
            ->add_fields('hero_front', 'Hero Startseite', [
                Field::make('text', 'title', 'Titel'),
                Field::make('text', 'name', 'Name'),
            ])
            // -> overview_projects
            ->add_fields('overview_projects', 'Übersicht Projekte', [
                Field::make('text', 'title', 'Titel'),
                Field::make('association', 'selection', 'Auswahl Projekte' )
                    ->set_types([
                        [
                            'type' => 'post',
                            'post_type' => 'project',
                        ]
                    ]),
                Field::make('text', 'link', 'Link'),
            ])

            // -> about_me
            ->add_fields('about_me', 'Über mich', [
                Field::make('text', 'title', 'Titel'),
                Field::make('image', 'image', 'Bild'),
                Field::make('image', 'image2', 'Bild2'),
                Field::make('textarea', 'description', 'Beschreibung'),
                Field::make('image', 'icon', 'Icon'),
                Field::make('text', 'link', 'E-Mail Link'),
            ])

            // -> contact_form
            ->add_fields('contact_form', 'Kontaktformular', [
                Field::make('text', 'title', 'Titel'),
                Field::make('text', 'recipient', 'Empfänger-E-Mail')
                    ->set_attribute('type', 'email'),
                Field::make('text', 'success', 'Erfolgsmeldung')
                    ->set_default_value('Danke, deine Nachricht wurde gesendet.'),

            ])

            // -> impressum
            ->add_fields('impressum', 'Impressum', [
                Field::make('rich_text', 'impressumstext', 'Impressumstext'),
                ])

            // -> datenschutz
            ->add_fields('datenschutz', 'Datenschutz', [
                Field::make('rich_text', 'datenschutztext', 'Datenschutztext'),





            ])

            // todo: add new modules here
            // -> SETTINGS
            ->set_layout('tabbed-vertical')
    ]);

// -> Funktion, um die Module und die entsprechenden Templates auf der Seite zu laden
function render_modules(): void {
    $field_name = get_post_type() === 'project' ? 'project_modules' : 'modules';
    $modules = carbon_get_the_post_meta($field_name);

    if (empty($modules)) {
        return;
    }

    foreach ($modules as $module) {
        // -> Modifiziere die Daten des Moduls, falls nötig, basierend auf dem Modultyp
        switch ($module['_type']) {

            // --- Seiten-Module ---
            case 'example':
                $module['image'] = get_media_by_id($module['image'], 'full');
                break;

            case 'overview_projects':
                $module['selection'] = array_map(function ($item) {
                    return (int) $item['id'];
                }, $module['selection']);
                break;

            case 'about_me':
                $module['image'] = get_media_by_id($module['image'], 'full');
                $module['image2'] = get_media_by_id($module['image2'], 'full');
                $module['icon']  = get_media_by_id($module['icon'], 'full');
                $module['description'] = wpautop(esc_html($module['description']));
                break;

            case 'contact_form':
                // Empfängeradresse nicht ans Template weitergeben
                unset($module['recipient']);
                break;

            // --- Projekt-Module ---
            case 'pdf':
                $module['pdf'] = [
                    'id'    => $module['pdf'],
                    'url'   => wp_get_attachment_url($module['pdf']),
                    'title' => get_the_title($module['pdf']),
                ];
                break;

            case 'gallery':
                $module['gallery'] = array_map(function ($id) {
                    return [
                        'id'  => $id,
                        'url' => wp_get_attachment_image_url($id, 'full'),
                        'alt' => get_post_meta($id, '_wp_attachment_image_alt', true),
                    ];
                }, (array) $module['gallery']);
                break;

            case 'audio_or_image':
                $id        = $module['audio_or_image'];
                $mime_type = get_post_mime_type($id) ?: '';

                $module['audio_or_image'] = [
                    'id'   => $id,
                    'url'  => wp_get_attachment_url($id),
                    'kind' => str_starts_with($mime_type, 'audio') ? 'audio' : 'image',
                    'alt'  => get_post_meta($id, '_wp_attachment_image_alt', true),
                ];
                break;

            case 'link':
                $module['link'] = esc_url($module['link']);
                break;

            case 'impressum':
                $module['impressumstext'] = wpautop($module['impressumstext']);
                break;

            case 'datenschutz':
                $module['datenschutztext'] = wpautop($module['datenschutztext']);
                break;

            // todo: add data modifications for modules here as a new case
        }


        // -> Laden des Templates basierend auf dem Modultyp und weitergeben der Daten
        get_template_part(
            'frontend/views/modules/' . $module['_type'],
            null,
            [
                'data' => $module,
            ]
        );
    }
}
