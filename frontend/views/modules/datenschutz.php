<?php
$data = $args['data'] ?? [];
?>
<section class="module module--datenschutz">
    <?php if (!empty($data['datenschutztext'])) : ?>
        <div class="rich-text">
            <?php echo wp_kses_post($data['datenschutztext']); ?>
        </div>
    <?php endif; ?>
</section>
