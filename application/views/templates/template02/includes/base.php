<?php defined('APP_ROOT') || exit; ?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title><?php if (($seo ?? null)): ?><?= e(jget(($seo ?? null), 'title')) ?><?php else: ?><?php if (!$this->block('title')): ?>Free Online Business Tools<?php endif; ?> | psofts<?php endif; ?></title>
        <?php if (!$this->block('meta')): ?><?php endif; ?>

        <?php $this->insert('includes/head', get_defined_vars()); ?>

        <?php if (!$this->block('extra_css')): ?><?php endif; ?>

        
    </head>
    <body>
        <?php $lead = $this->macros('includes/lead'); ?>

        <?php $ui = $this->macros('includes/ui'); ?>

        <?php $lead_page = ((((((($seo ?? null) && jget(($seo ?? null), 'page_name')) && (jget(($seo ?? null), 'page_name') != 'Home')) ? jget(($seo ?? null), 'page_name') : '')) ?: (((isset($post) && ($post ?? null)) ? jget(($post ?? null), 'title') : ''))) ?: 'psofts'); ?>

        <?php $lead_wa = jget(jget(($brands ?? null), 'psofts'), 'whatsapp'); ?>


        <a class="visually-hidden-focusable position-absolute top-0 start-0 m-2 p-2 bg-white" href="#main-content" style="z-index:2000;">Skip to content</a>

        <?php $this->insert('includes/loader', get_defined_vars()); ?>


        <?php if (!$this->block('topbar')): ?><?php $lead['topbar'](); ?><?php endif; ?>

        <?php $this->insert('includes/navbar', get_defined_vars()); ?>


        <main id="main-content">
        <?php if (!$this->block('content')): ?><?php endif; ?>

        
        <?php if ((isset($tool_slug) && psofts_tool(($tool_slug ?? null)))): ?><?php $ui['related_tools'](($tool_slug ?? null)); ?><?php endif; ?>

        </main>

        <?php if (!$this->block('lead_section')): ?><?php $lead['section']($lead_page, $lead_wa); ?><?php endif; ?>

        <?php $this->insert('includes/footer', get_defined_vars()); ?>


        <a href="#" class="btn btn-primary btn-lg-square back-to-top" aria-label="Back to top"><i class="fa fa-arrow-up" aria-hidden="true"></i></a>

        <?php $lead['popup']($lead_page, $lead_wa); ?>


        <?php $this->insert('includes/ai-assistant', get_defined_vars()); ?>


        <?php if (!$this->block('scripts')): ?><?php endif; ?>

        <?php $this->insert('includes/scripts', get_defined_vars()); ?>

    </body>
</html>
