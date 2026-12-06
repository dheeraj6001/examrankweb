<?php defined('APP_ROOT') || exit; ?>
<?php $this->layout('includes/base'); ?>

<?php $ui = $this->macros('includes/ui'); ?>

<?php $this->start('title'); ?>All Tools<?php $this->stop(); ?>


<?php $this->start('content'); ?>

<?php $ui['page_hero']('Every tool, one login', 'Search or filter the toolkit. Every tool runs in your browser; start with the free ones and unlock the rest with one Pro plan.', crumb: 'All tools', eyebrow: 'The toolkit'); ?>


<section class="ps-section-sm">
  <div class="container">
    <div class="ps-search">
      <i class="fas fa-magnifying-glass" aria-hidden="true"></i>
      <label for="toolSearch" class="visually-hidden">Search tools</label>
      <input type="search" id="toolSearch" placeholder="Search tools, e.g. invoice, QR, notes" autocomplete="off">
    </div>
    <div class="ps-filter" role="group" aria-label="Filter tools by category">
      <button type="button" class="active" data-filter="all">All (<?= e(jlen(($psofts_tools ?? null))) ?>)</button>
      <?php foreach (jlist(($psofts_categories ?? null)) as [$key, $label]): ?>

      <button type="button" data-filter="<?= e($key) ?>"><?= e($label) ?> (<?= e(jlen(jlist(jselectattr(($psofts_tools ?? null), 'category', 'equalto', $key)))) ?>)</button>
      <?php endforeach; ?>

      <button type="button" data-filter="free">Free</button>
    </div>

    <div class="row g-3 g-lg-4" id="toolGrid">
      <?php foreach (jlist(($psofts_tools ?? null)) as $t): ?>

      <div class="col-sm-6 col-lg-4" data-category="<?= e(jget($t, 'category')) ?>" data-free="<?= e((jget($t, 'free') ? 1 : 0)) ?>" data-search="<?= e(mb_strtolower((string) (((((((jget($t, 'name') . ' ') . jget($t, 'tagline')) . ' ') . jget($t, 'description')) . ' ') . jget($t, 'category_name'))))) ?>">
        <?php $ui['tool_card']($t, heading: 'h2'); ?>

      </div>
      <?php endforeach; ?>

    </div>
    <p class="ps-no-results" id="noResults" hidden>No tools match your search. <a href="<?= BASE_PATH ?>/contact-us" data-demo-popup>Tell us what you need</a> and we may build it.</p>

    <div class="ps-cta-band mt-5">
      <h2>Need every tool?</h2>
      <p>Pro unlocks the whole toolkit with one subscription, or you can buy only the tools you use.</p>
      <div class="d-flex flex-wrap justify-content-center gap-2">
        <a href="<?= BASE_PATH ?>/pricing" class="ps-btn ps-btn-light ps-btn-lg">Compare plans</a>
        <a href="<?= BASE_PATH ?>/signup" class="ps-btn ps-btn-outline-light ps-btn-lg">Create free account</a>
      </div>
    </div>
  </div>
</section>
<?php $this->stop(); ?>


<?php $this->start('scripts'); ?>

<script>
  (function () {
    var input = document.getElementById('toolSearch');
    var buttons = document.querySelectorAll('.ps-filter [data-filter]');
    var cols = document.querySelectorAll('#toolGrid > [data-category]');
    var filter = 'all';
    function apply() {
      var q = input.value.trim().toLowerCase();
      var shown = 0;
      cols.forEach(function (col) {
        var okCat = filter === 'all' || (filter === 'free' ? col.dataset.free === '1' : col.dataset.category === filter);
        var okText = !q || col.dataset.search.indexOf(q) !== -1;
        col.hidden = !(okCat && okText);
        if (!col.hidden) shown++;
      });
      document.getElementById('noResults').hidden = shown > 0;
    }
    buttons.forEach(function (btn) {
      btn.addEventListener('click', function () {
        filter = btn.dataset.filter;
        buttons.forEach(function (b) { b.classList.toggle('active', b === btn); });
        apply();
      });
    });
    input.addEventListener('input', apply);
  })();
</script>
<?php $this->stop(); ?>

