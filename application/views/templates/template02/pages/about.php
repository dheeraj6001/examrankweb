<?php defined('APP_ROOT') || exit; ?>
<?php $this->layout('includes/base'); ?>

<?php $ui = $this->macros('includes/ui'); ?>

<?php $this->start('title'); ?>About Us<?php $this->stop(); ?>


<?php $this->start('content'); ?>

<?php $ui['page_hero']('Software shouldn\'t need a setup guide', 'We build small, focused tools that run in your browser: no installs, no uploads, no waiting. One account unlocks all of them.', crumb: 'About', eyebrow: 'About psofts'); ?>


<section class="ps-section">
  <div class="container">
    <div class="row g-5 align-items-center">
      <div class="col-lg-7">
        <div class="ps-eyebrow">Our story</div>
        <h2 class="ps-h2">From a few tools we kept rebuilding to one toolkit</h2>
        <div class="ps-story">
          <p>psofts started as a handful of small tools we kept rebuilding for ourselves: a QR generator here, a CSV previewer there. It turned into a single toolkit. Wherever we can, every tool runs client-side in your browser, so your files don't have to leave your machine.</p>
          <p>We're not trying to be the next bloated all-in-one suite. Each tool does one job well, whether that's generating a QR code, previewing a CSV or printing an ID card, and then gets out of your way. When a tool needs to save something for you, like your notes or task boards, we keep it tied to your account and nothing else.</p>
        </div>
      </div>
      <div class="col-lg-5">
        <div class="ps-stats" style="grid-template-columns: 1fr 1fr;">
          <div class="ps-stat"><strong><?= e(jlen(($psofts_tools ?? null))) ?></strong><span>Tools</span></div>
          <div class="ps-stat"><strong><?= e(jlen(jlist(jselectattr(($psofts_tools ?? null), 'free')))) ?></strong><span>Free forever</span></div>
          <div class="ps-stat" style="border-left:0;border-top:1px solid var(--ps-line)"><strong>0</strong><span>Installs</span></div>
          <div class="ps-stat" style="border-top:1px solid var(--ps-line)"><strong>1</strong><span>Login for all</span></div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="ps-section ps-soft ps-values" aria-labelledby="valuesTitle">
  <div class="container">
    <?php $ui['section_head']('What we believe', 'The principles behind every tool', '', 'valuesTitle'); ?>

    <div class="row g-4">
      <div class="col-md-6 col-lg-3"><div class="ps-card"><div class="ps-card-icon"><i class="fas fa-lock" aria-hidden="true"></i></div><h3>Privacy by default</h3><p class="mb-0">Most tools process everything locally in your browser. If we don't need your data, we don't ask for it.</p></div></div>
      <div class="col-md-6 col-lg-3"><div class="ps-card"><div class="ps-card-icon"><i class="fas fa-bolt" aria-hidden="true"></i></div><h3>Instant, no install</h3><p class="mb-0">Open a link and it works. No downloads, no plugins, no waiting for anything to finish installing.</p></div></div>
      <div class="col-md-6 col-lg-3"><div class="ps-card"><div class="ps-card-icon"><i class="fas fa-puzzle-piece" aria-hidden="true"></i></div><h3>Focused tools</h3><p class="mb-0">Each tool does one job well instead of trying to be a suite that's mediocre at everything.</p></div></div>
      <div class="col-md-6 col-lg-3"><div class="ps-card"><div class="ps-card-icon"><i class="fas fa-key" aria-hidden="true"></i></div><h3>One login</h3><p class="mb-0">Sign up once and use every tool in the toolkit, with no separate accounts to juggle.</p></div></div>
    </div>
  </div>
</section>

<section class="ps-section" aria-labelledby="catsTitle">
  <div class="container">
    <?php $ui['section_head']('The toolkit', 'Four categories, one login', '', 'catsTitle'); ?>

    <div class="row g-4">
      <?php foreach (jlist(($psofts_categories ?? null)) as [$key, $label]): ?>

      <?php $cat_tools = jlist(jselectattr(($psofts_tools ?? null), 'category', 'equalto', $key)); ?>

      <div class="col-md-6 col-lg-3">
        <div class="ps-card">
          <div class="d-flex gap-2 mb-3"><?php foreach (jlist(array_slice(jlist($cat_tools), 0, 3)) as $t): ?><?php $ui['tool_icon']($t); ?><?php endforeach; ?></div>
          <h3><?= e($label) ?></h3>
          <ul class="list-unstyled mb-0">
            <?php foreach (jlist($cat_tools) as $t): ?><li class="mb-1"><a href="<?= e($this->url(jget($t, 'url'))) ?>" class="text-decoration-none"><?= e(jget($t, 'name')) ?></a></li><?php endforeach; ?>

          </ul>
        </div>
      </div>
      <?php endforeach; ?>

    </div>
  </div>
</section>

<section class="ps-section ps-soft" aria-labelledby="aboutFaqTitle">
  <div class="container">
    <?php $ui['section_head']('FAQ', 'Common questions', '', 'aboutFaqTitle'); ?>

    <div class="ps-faq">
      <details open><summary>Do I need to install anything?</summary><p>No. Every tool runs in your browser tab. Open the link and start using it, with nothing to download or keep updated.</p></details>
      <details><summary>Is my data uploaded to your servers?</summary><p>Most tools, like the CSV Viewer, ID Card Maker and Design Canvas, process everything locally in your browser, so your files never leave your machine. Tools that need to save something for you, like the Online Notepad or Task Board, store it against your account so you can come back to it later.</p></details>
      <details><summary>Do I need a separate account for each tool?</summary><p>No. One signup unlocks every tool in the toolkit, with no separate passwords to manage.</p></details>
      <details><summary>Is it really free?</summary><p>Several tools, like the Online Notepad, Design Canvas and CSV Viewer, are free with no catch. Others are part of the Pro plan or can be bought on their own; the price is shown on each tool on the <a href="<?= BASE_PATH ?>/products">All tools</a> page.</p></details>
      <details><summary>Who is psofts for?</summary><p>Anyone who wants a quick tool for a specific job: shops, schools, freelancers, small teams and students, or anyone tired of installing an app for a five-minute task.</p></details>
    </div>
  </div>
</section>
<?php $this->stop(); ?>

