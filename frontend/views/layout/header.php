<meta name="viewport" content="width=device-width, initial-scale=1">

<?php
$menu = get_menu_by_slug('main');
$logo = get_globals_logo();

// Aktuellen URL-Pfad holen (ohne Domain und ohne abschließenden Slash)
$current_path = untrailingslashit(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
?>

<header data-layout="header">
    <a class="logo-link" href="/startseite">
        <img class="logo" src="<?= $logo['src'] ?>" alt="<?= $logo['alt'] ?>" />
    </a>
    <nav class="nav-container">
        <ul class="nav">
            <?php foreach ($menu as $item) :
                $item_path = untrailingslashit(parse_url($item['url'], PHP_URL_PATH));
                $is_active = ($current_path === $item_path);
                ?>
                <li class="nav-item">
                    <a class="<?= $is_active ? 'active' : '' ?>" target="<?= $item['target'] ?>" href="<?= $item['url'] ?>">
                        <?= $item['title'] ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </nav>
</header>