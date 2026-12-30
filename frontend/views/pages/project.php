<?php
$project = get_project_by_id(id: get_the_ID());
js_log(content: $project);
?>



<main data-page="project">
    <div class="projects-link"><a class="projects-link1" href="/projekt" >← Zurück zur Projektübersicht</a></div>
    <p class="category">
        <?= esc_html( implode( ' / ', array_map( fn( $cat ) => ucwords( str_replace( '_', ' ', $cat ) ), $project['category'] ) ) ) ?>
    </p>
    <h1><?= $project['title'] ?></h1>
    <p><?= $project['description'] ?></p>
    <?php render_modules(); ?>
</main>