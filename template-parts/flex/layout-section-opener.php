<?php
$title = get_sub_field('title');
$description = get_sub_field('description');
$cta = get_sub_field('cta');
$image_id = (int) get_sub_field('image');
$image_position = $image_id && get_sub_field('image_position') === 'left' ? 'left' : 'right';

$cta_url = is_array($cta) && !empty($cta['url']) ? $cta['url'] : '';
$cta_title = is_array($cta) && !empty($cta['title']) ? $cta['title'] : 'Visit Café & Menu →';
$cta_target = is_array($cta) && !empty($cta['target']) ? $cta['target'] : '_self';
$cta_rel = $cta_target === '_blank' ? 'noopener noreferrer' : '';
?>
<div class="section-opener__inner section-opener__inner--image-<?php echo esc_attr($image_position); ?>">
  <div class="section-opener__content">
    <?php if ($title): ?>
      <h2 class="section-opener__title"><?php echo esc_html($title); ?></h2>
    <?php endif; ?>

    <?php if ($description): ?>
      <p class="section-opener__description"><?php echo nl2br(esc_html($description)); ?></p>
    <?php endif; ?>

    <?php if ($cta_url): ?>
      <a class="section-opener__link" href="<?php echo esc_url($cta_url); ?>" target="<?php echo esc_attr($cta_target); ?>" rel="<?php echo esc_attr($cta_rel); ?>">
        <?php echo esc_html($cta_title); ?>
      </a>
    <?php endif; ?>
  </div>

  <?php if ($image_id): ?>
    <div class="section-opener__media">
      <?php echo wp_get_attachment_image($image_id, 'large', false, [
        'class' => 'section-opener__image',
        'loading' => 'lazy',
        'decoding' => 'async',
      ]); ?>
    </div>
  <?php endif; ?>
</div>
