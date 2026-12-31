<?php defined('APP_ROOT') || exit; ?>
<nav class="navbar navbar-expand-lg site-navbar sticky-top" aria-label="Main navigation">
  <div class="container">
    <a class="navbar-brand" href="<?= BASE_PATH ?>/" aria-label="ExamRankers home">Exam<span>Rankers</span></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="mainNav">
      <ul class="navbar-nav mx-auto gap-1">
        <li class="nav-item d-lg-none d-xl-block"><a class="nav-link" href="<?= BASE_PATH ?>/">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= BASE_PATH ?>/about">About Us</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= BASE_PATH ?>/services">Features</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= BASE_PATH ?>/products">Products</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= BASE_PATH ?>/pricing">Pricing</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= BASE_PATH ?>/case-studies">Case Studies</a></li>
        <?php if (Blog::enabled()): ?><li class="nav-item"><a class="nav-link" href="<?= BASE_PATH ?>/blog">Blog</a></li><?php endif; ?>
        <li class="nav-item"><a class="nav-link" href="<?= BASE_PATH ?>/contact">Contact Us</a></li>
      </ul>
      <div class="d-flex align-items-center gap-3 mt-2 mt-lg-0">
        <a href="<?= BASE_PATH ?>/online-exam-software" class="btn btn-outline-light" style="font-size:.9rem;font-weight:500;padding:.45rem 1.25rem;border-radius:6px;">Online Exam Software</a>
        <a href="<?= BASE_PATH ?>/contact" class="btn btn-demo" data-demo-popup>Start Free Trial</a>
      </div>
    </div>
  </div>
</nav>