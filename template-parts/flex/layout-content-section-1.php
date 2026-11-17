<?php
$coffee_number = get_sub_field('coffee_number');
$name_bean     = get_sub_field('name_bean');
$description   = get_sub_field('description');
$bean_data     = get_sub_field('bean_data');
$image         = get_sub_field('image');
?>
<div class="content-section-1 row g-0">
  <div class="content-section-1__content col-12 <?php echo $image ? 'col-lg-6' : 'col-lg-12'; ?>">
    <?php if ($coffee_number): ?>
      <p class="content-section-1__number mb-2"><?php echo esc_html($coffee_number); ?></p>
    <?php endif; ?>

    <?php if ($name_bean): ?>
      <h2 class="content-section-1__title mb-3"><?php echo nl2br(esc_html($name_bean)); ?></h2>
    <?php endif; ?>

    <?php if ($description): ?>
      <p class="content-section-1__description mb-3"><?php echo nl2br(esc_html($description)); ?></p>
    <?php endif; ?>

    <?php if ($bean_data): ?>
      <p class="content-section-1__data mb-0"><?php echo nl2br(esc_html($bean_data)); ?></p>
    <?php endif; ?>
  </div>

  <?php if ($image): ?>
    <div class="content-section-1__media col-12 col-lg-6">
      <?php echo wp_get_attachment_image($image, 'large', false, [
        'class'    => 'content-section-1__image',
        'loading'  => 'lazy',
        'decoding' => 'async',
      ]); ?>
    </div>
  <?php endif; ?>
</div>
