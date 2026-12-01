<?php
$categories = get_sub_field('categories');

if (!is_array($categories) || empty($categories)) {
  return;
}
?>
<div class="menu-items__inner">
  <?php foreach ($categories as $category):
    if (!is_array($category)) {
      continue;
    }

    $title = trim((string) ($category['title'] ?? ''));
    $items = is_array($category['items'] ?? null) ? $category['items'] : [];
    $menu_items = [];

    foreach ($items as $item) {
      if (!is_array($item)) {
        continue;
      }

      $name = trim((string) ($item['name'] ?? ''));

      if ($name === '') {
        continue;
      }

      $menu_items[] = [
        'name' => $name,
        'price' => trim((string) ($item['price'] ?? '')),
      ];
    }

    if ($title === '' && empty($menu_items)) {
      continue;
    }
    ?>
    <section class="menu-items__category">
      <div class="menu-items__category-heading">
        <?php if ($title): ?>
          <h2 class="menu-items__category-title"><?php echo esc_html($title); ?></h2>
        <?php endif; ?>
        <span class="menu-items__price-heading">Price</span>
      </div>

      <?php if ($menu_items): ?>
        <ul class="menu-items__list">
          <?php foreach ($menu_items as $item): ?>
            <li class="menu-items__row">
              <span class="menu-items__name"><?php echo esc_html($item['name']); ?></span>
              <span class="menu-items__price"><?php echo esc_html($item['price']); ?></span>
            </li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>
    </section>
  <?php endforeach; ?>
</div>
