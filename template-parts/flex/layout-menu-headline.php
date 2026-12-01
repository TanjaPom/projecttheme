<?php
$title = get_sub_field('title');

if (!$title) {
  return;
}
?>
<div class="menu-headline__inner">
  <h1 class="menu-headline__title"><?php echo esc_html($title); ?></h1>
</div>
