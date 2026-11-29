<?php
$items = get_sub_field('items') ?: [];
$allowed_sizes = ['4x3', '3x3', '2x3', '3x2', '4x5', '2x2', '2x1'];
$column_spans = [
  '4x3' => 4,
  '3x3' => 3,
  '2x3' => 2,
  '3x2' => 3,
  '4x5' => 4,
  '2x2' => 2,
  '2x1' => 2,
];

if (empty($items)) {
  return;
}
?>
<div class="gallery__grid">
  <?php foreach ($items as $item):
    $type = $item['item_type'] ?? '';
    $size = $item['item_size'] ?? '4x3';

    if (!in_array($type, ['image', 'text'], true)) {
      continue;
    }

    if (!in_array($size, $allowed_sizes, true)) {
      $size = '4x3';
    }

    $column_start = filter_var($item['column_start'] ?? '', FILTER_VALIDATE_INT);
    $row_start = filter_var($item['row_start'] ?? '', FILTER_VALIDATE_INT);
    $placement_style = '';

    if ($column_start !== false && $row_start !== false && $column_start > 0 && $row_start > 0 && $row_start <= 40) {
      $max_column_start = 8 - $column_spans[$size] + 1;
      $column_start = min($column_start, $max_column_start);
      $placement_style = sprintf('--gallery-column-start:%d;--gallery-row-start:%d;', $column_start, $row_start);
    }

    if ($type === 'image') {
      $image_id = (int) ($item['image'] ?? 0);

      if (!$image_id) {
        continue;
      }

      $image = wp_get_attachment_image($image_id, 'large', false, ['class' => 'gallery__image', 'loading' => 'lazy', 'decoding' => 'async']);

      if (!$image) {
        continue;
      }
    } else {
      $content = $item['content'] ?? '';

      if (!$content) {
        continue;
      }
    }
    ?>
    <div class="gallery__item gallery__item--<?php echo esc_attr($type); ?> gallery__item--<?php echo esc_attr($size); ?>"<?php if ($placement_style): ?> style="<?php echo esc_attr($placement_style); ?>"<?php endif; ?>>
      <?php if ($type === 'image'): ?>
        <?php echo $image; ?>
      <?php else: ?>
        <div class="gallery__text"><?php echo wp_kses_post($content); ?></div>
      <?php endif; ?>
    </div>
  <?php endforeach; ?>
</div>
