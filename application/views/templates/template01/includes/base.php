<?php defined('APP_ROOT') || exit; ?>
<!DOCTYPE html>
<html lang="en-IN">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php if (!empty($seo)): ?><?= e($seo['title']) ?><?php else: if (!$this->block('title')): ?>Online Exam Software<?php endif; ?> | ExamRankers<?php endif; ?></title>
  <?php if (!$this->block('meta')): endif; ?>
  <?php $this->insert('includes/head', get_defined_vars()); ?>
  <?php if (!$this->block('extra_css')): endif; ?>
    
</head>
<body>
<a class="visually-hidden-focusable position-absolute top-0 start-0 m-2 p-2 bg-white" href="#main-content" style="z-index:2000;">Skip to content</a>

<?php $lead = $this->macros('includes/lead'); ?>
<?php $lead_page = ((((!empty($seo) && !empty($seo['page_name'])) ? $seo['page_name'] : '') ?: ((isset($post) && !empty($post)) ? $post['title'] : '')) ?: 'ExamRankers'); ?>
<?php $lead_wa = $er_brand['whatsapp']; ?>
<?php if (!$this->block('topbar')): $lead['topbar'](); endif; ?>
<?php $this->insert('includes/navbar', get_defined_vars()); ?>
<div id="main-content">
<?php if (!$this->block('content')): endif; ?>
</div>
<?php if (!$this->block('lead_section')): $lead['section']($lead_page, $lead_wa); endif; ?>
<?php $this->insert('includes/footer', get_defined_vars()); ?>
<?php $lead['popup']($lead_page, $lead_wa); ?>
<?php if (!$this->block('scripts')): endif; ?>
<?php $this->insert('includes/scripts', get_defined_vars()); ?>
</body>
</html>