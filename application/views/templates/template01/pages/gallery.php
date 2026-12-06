<?php defined('APP_ROOT') || exit; ?>
<?php $this->layout('includes/base'); ?>

<?php $this->start('title'); ?>Gallery<?php $this->stop(); ?>

<?php $this->start('content'); ?>
<main>
    <section class="onlineexamsoftwarepage">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center py-5">
                    <h1 class="title">See the Panel in Action</h1>
                    <p>A quick look at the tools you'll use to build, secure, and grade your exams.</p>
                </div>
            </div>

            <div class="row g-4 pb-5">
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 shadow-sm border-0">
                        <img loading="lazy" decoding="async" src="<?= e($this->url($this->asset('themes/examrankers/img/'))) ?>mcqtype.png" class="card-img-top" alt="Question type editor">
                        <div class="card-body">
                            <p class="card-text text-center mb-0">Question type editor — MCQ, MAQ, numerical &amp; more</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 shadow-sm border-0">
                        <img loading="lazy" decoding="async" src="<?= e($this->url($this->asset('themes/examrankers/img/'))) ?>subtest.png" class="card-img-top" alt="Subject-wise test builder">
                        <div class="card-body">
                            <p class="card-text text-center mb-0">Subject-wise test builder</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 shadow-sm border-0">
                        <img loading="lazy" decoding="async" src="<?= e($this->url($this->asset('themes/examrankers/img/'))) ?>create-qs.webp" class="card-img-top" alt="Bulk question import">
                        <div class="card-body">
                            <p class="card-text text-center mb-0">Bulk question import from Word/PDF</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 shadow-sm border-0">
                        <img loading="lazy" decoding="async" src="<?= e($this->url($this->asset('themes/examrankers/img/'))) ?>nocheat.png" class="card-img-top" alt="Anti-cheating safeguards">
                        <div class="card-body">
                            <p class="card-text text-center mb-0">Anti-cheating safeguards during the exam</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 shadow-sm border-0">
                        <img loading="lazy" decoding="async" src="<?= e($this->url($this->asset('themes/examrankers/img/'))) ?>secmesure.png" class="card-img-top" alt="Security controls">
                        <div class="card-body">
                            <p class="card-text text-center mb-0">Security &amp; access controls per test</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 shadow-sm border-0">
                        <img loading="lazy" decoding="async" src="<?= e($this->url($this->asset('themes/examrankers/img/'))) ?>online-proctor.webp" class="card-img-top" alt="Live proctoring">
                        <div class="card-body">
                            <p class="card-text text-center mb-0">Live &amp; automated proctoring</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 shadow-sm border-0">
                        <img loading="lazy" decoding="async" src="<?= e($this->url($this->asset('themes/examrankers/img/'))) ?>real-time-results.webp" class="card-img-top" alt="Instant results">
                        <div class="card-body">
                            <p class="card-text text-center mb-0">Instant, subject-wise results</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 shadow-sm border-0">
                        <img loading="lazy" decoding="async" src="<?= e($this->url($this->asset('themes/examrankers/img/'))) ?>domain-subdomain-test.webp" class="card-img-top" alt="Branded test domain">
                        <div class="card-body">
                            <p class="card-text text-center mb-0">Your own branded test domain</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 shadow-sm border-0">
                        <img loading="lazy" decoding="async" src="<?= e($this->url($this->asset('themes/examrankers/img/'))) ?>payment-gateway-integration.webp" class="card-img-top" alt="Payment integration">
                        <div class="card-body">
                            <p class="card-text text-center mb-0">Built-in payment gateway for paid tests</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
<?php $this->stop(); ?>