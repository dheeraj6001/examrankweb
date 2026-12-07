<?php defined('APP_ROOT') || exit; ?>
<?php $macros = []; ?>

<?php $macros['tool_icon'] = function ($t, $extra = '') use (&$macros, $er_brand, $psofts_tools, $psofts_categories, $psofts_pro, $request) { ?><span class="ps-tool-icon <?= e($extra) ?>" style="--c: <?= e(jget($t, 'color')) ?>" aria-hidden="true"><i class="fas <?= e(jget($t, 'icon')) ?>"></i></span><?php }; ?>


<?php $macros['price_badge'] = function ($t) use (&$macros, $er_brand, $psofts_tools, $psofts_categories, $psofts_pro, $request) { ?><?php if (jget($t, 'free')): ?><span class="ps-badge ps-badge-free">Free</span><?php else: ?><span class="ps-badge ps-badge-price"><?= e(jget($t, 'price')) ?></span><?php endif; ?><?php }; ?>


<?php $macros['tool_card'] = function ($t, $heading = 'h3') use (&$macros, $er_brand, $psofts_tools, $psofts_categories, $psofts_pro, $request) { ?><article class="ps-tool-card" data-category="<?= e(jget($t, 'category')) ?>" data-search="<?= e(mb_strtolower((string) (((((jget($t, 'name') . ' ') . jget($t, 'tagline')) . ' ') . jget($t, 'category_name'))))) ?>">
  <div class="ps-tool-card-top">
    <?php $macros['tool_icon']($t); ?>

    <?php $macros['price_badge']($t); ?>

  </div>
  <<?= e($heading) ?>><a href="<?= e($this->url(jget($t, 'url'))) ?>"><?= e(jget($t, 'name')) ?></a></<?= e($heading) ?>>
  <p><?= e(jget($t, 'tagline')) ?></p>
  <div class="ps-tool-card-foot">
    <span><?= e(jget($t, 'category_name')) ?></span>
    <span class="open">Open tool<i class="fas fa-arrow-right" aria-hidden="true"></i></span>
  </div>
</article><?php }; ?>


<?php $macros['section_head'] = function ($eyebrow, $title, $sub = '', $id = '') use (&$macros, $er_brand, $psofts_tools, $psofts_categories, $psofts_pro, $request) { ?><div class="ps-head">
  <?php if ($eyebrow): ?><div class="ps-eyebrow"><?= e($eyebrow) ?></div><?php endif; ?>

  <h2 class="ps-h2"<?php if ($id): ?> id="<?= e($id) ?>"<?php endif; ?>><?= e($title) ?></h2>
  <?php if ($sub): ?><p class="ps-lead-text"><?= e($sub) ?></p><?php endif; ?>

</div><?php }; ?>


<?php $macros['page_hero'] = function ($title, $sub = '', $crumb = '', $eyebrow = '') use (&$macros, $er_brand, $psofts_tools, $psofts_categories, $psofts_pro, $request) { ?><section class="ps-page-hero">
  <div class="container">
    <?php if ($crumb): ?>

    <nav aria-label="breadcrumb"><ol class="ps-crumbs"><li><a href="<?= BASE_PATH ?>/">Home</a></li><li aria-current="page"><?= e($crumb) ?></li></ol></nav>
    <?php endif; ?>

    <?php if ($eyebrow): ?><div class="ps-eyebrow"><?= e($eyebrow) ?></div><?php endif; ?>

    <h1><?= e($title) ?></h1>
    <?php if ($sub): ?><p class="ps-lead-text"><?= e($sub) ?></p><?php endif; ?>

  </div>
</section><?php }; ?>



<?php $macros['tool_header'] = function ($slug) use (&$macros, $er_brand, $psofts_tools, $psofts_categories, $psofts_pro, $request) { ?><?php $t = psofts_tool($slug); ?>

<header class="ps-tool-hero" data-tool-slug="<?= e(jget($t, 'slug')) ?>" data-tool-free="<?= e((jget($t, 'free') ? 'true' : 'false')) ?>">
  <div class="container">
    <nav aria-label="breadcrumb">
      <ol class="ps-crumbs"><li><a href="<?= BASE_PATH ?>/">Home</a></li><li><a href="<?= BASE_PATH ?>/products">Tools</a></li><li aria-current="page"><?= e(jget($t, 'name')) ?></li></ol>
    </nav>
    <div class="ps-tool-hero-main">
      <?php $macros['tool_icon']($t); ?>

      <div>
        <h1><?= e(jget($t, 'name')) ?></h1>
        <p><?= e(jget($t, 'tagline')) ?></p>
      </div>
    </div>
    <div class="ps-tool-hero-meta">
      <?php $macros['price_badge']($t); ?>

      <?php if (jget($t, 'server')): ?>

      <span class="ps-badge ps-badge-muted"><i class="fas fa-shield-halved" aria-hidden="true"></i> Never stored</span>
      <?php else: ?>

      <span class="ps-badge ps-badge-muted"><i class="fas fa-globe" aria-hidden="true"></i> Runs in your browser</span>
      <?php endif; ?>

      <span class="ps-badge ps-badge-muted"><i class="fas fa-download" aria-hidden="true"></i> Nothing to install</span>
    </div>
  </div>
</header><?php }; ?>



<?php $macros['related_tools'] = function ($slug) use (&$macros, $er_brand, $psofts_tools, $psofts_categories, $psofts_pro, $request) { ?><section class="ps-section-sm ps-soft" aria-labelledby="relatedToolsTitle">
  <div class="container">
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
      <div>
        <div class="ps-eyebrow mb-1">Keep going</div>
        <h2 class="ps-h2 mb-0" id="relatedToolsTitle" style="font-size:1.6rem;">More tools you might like</h2>
      </div>
      <a href="<?= BASE_PATH ?>/products" class="ps-link-arrow">All tools <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
    </div>
    <div class="row g-3 g-lg-4">
      <?php foreach (jlist(psofts_related($slug)) as $t): ?>

      <div class="col-md-4"><?php $macros['tool_card']($t); ?></div>
      <?php endforeach; ?>

    </div>
  </div>
</section><?php }; ?>


<?php return $macros; ?>
