<?php
$title            = get_sub_field('title');
$subtitle         = get_sub_field('subtitle');
$logo             = get_sub_field('logo');
$background_image = get_sub_field('background_image');
$background_url   = $background_image ? wp_get_attachment_image_url($background_image, 'full') : '';
?>
<section class="hero"<?php if ($background_url): ?> style="--hero-background-image: url('<?php echo esc_url($background_url); ?>');"<?php endif; ?>>
  <?php get_template_part('template-parts/components/header'); ?>

  <div class="hero__overlay" aria-hidden="true"></div>
  <div class="hero__content">
    <?php if ($title || $logo): ?>
      <h1 class="hero__title">
        <?php if ($logo): ?>
          <?php echo wp_get_attachment_image($logo, 'full', false, [
            'class' => 'hero__logo',
            'alt'   => $title ?: __('Crema Coffee', 'projecttheme'),
          ]); ?>
        <?php else: ?>
          <?php echo esc_html($title); ?>
        <?php endif; ?>
      </h1>
    <?php endif; ?>

    <?php if ($subtitle): ?>
      <p class="hero__subtitle"><?php echo esc_html($subtitle); ?></p>
    <?php endif; ?>
  </div>
</section>
