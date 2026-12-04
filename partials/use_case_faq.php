<?php defined('APP_ROOT') || exit; ?>
<?php /* Visible FAQ for a use-case page. The same seo.faq list feeds the page's
   FAQPage structured data, so the markup always matches what visitors read. */ ?>
<?php if ((!empty($seo) && !empty($seo['faq']))): ?>
<section class="py-5">
  <div class="container" style="max-width: 860px;">
    <h2 class="text-center fw-bold mb-4"><?= e((($faq_heading ?? null) ?: 'Frequently asked questions')) ?></h2>
    <?php $list1 = $seo['faq']; foreach ($list1 as $i1 => [$question, $answer]): $loop1 = $this->loop($i1, $list1); ?>
    <details class="border rounded-4 p-3 mb-3"<?php if (!empty($loop1['first'])): ?> open<?php endif; ?>>
      <summary class="fw-semibold" style="cursor:pointer;"><?= e($question) ?></summary>
      <p class="text-muted mb-0 mt-2"><?= e($answer) ?></p>
    </details>
    <?php endforeach; ?>
    <p class="text-center mt-4 mb-0"><a href="<?= BASE_PATH ?>/faqs">See all FAQs</a></p>
  </div>
</section>
<?php endif; ?>