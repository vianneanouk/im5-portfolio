<?php
$data = $args['data'] ?? [];
?>
    <section class="module module--impressum">
<?php if (!empty($data['impressumstext'])) : ?>
    <div class="rich-text">
        <?php echo wp_kses_post($data['impressumstext']); ?>
    </div>
<?php endif; ?>
    </section>
