<?php
$title = get_sub_field('title');
$description = get_sub_field('description');
$form_shortcode = trim((string) get_sub_field('form_shortcode'));
?>
<div class="contact__panel">
  <div class="contact__content">
    <?php if ($title): ?>
      <h2 class="contact__title"><?php echo esc_html($title); ?></h2>
    <?php endif; ?>

    <?php if ($description): ?>
      <p class="contact__description"><?php echo esc_html($description); ?></p>
    <?php endif; ?>

    <?php if ($form_shortcode): ?>
      <div class="contact__form">
        <?php echo do_shortcode($form_shortcode); ?>
      </div>
    <?php endif; ?>
  </div>
</div>
