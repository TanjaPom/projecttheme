<?php
$coffee_number = get_sub_field('coffee_number');
$name_bean     = get_sub_field('name_bean');
$description   = get_sub_field('description');
$bean_data     = get_sub_field('bean_data');
$image         = get_sub_field('image');
?>
<div class="coffee-beans-workshops">
  <div class="coffee-beans-workshops__content">
    <?php if ($coffee_number): ?>
      <p class="coffee-beans-workshops__number"><?php echo esc_html($coffee_number); ?></p>
    <?php endif; ?>

    <?php if ($name_bean): ?>
      <h2 class="coffee-beans-workshops__title"><?php echo nl2br(esc_html($name_bean)); ?></h2>
    <?php endif; ?>

    <?php if ($description): ?>
      <p class="coffee-beans-workshops__description"><?php echo esc_html($description); ?></p>
    <?php endif; ?>

    <?php if ($bean_data): ?>
      <p class="coffee-beans-workshops__data"><?php echo esc_html($bean_data); ?></p>
    <?php endif; ?>
  </div>

  <?php if ($image): ?>
    <div class="coffee-beans-workshops__media">
      <?php echo wp_get_attachment_image($image, 'large', false, [
        'class'    => 'coffee-beans-workshops__image',
        'loading'  => 'lazy',
        'decoding' => 'async',
      ]); ?>
    </div>
  <?php endif; ?>
</div>