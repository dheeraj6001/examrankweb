<?php defined('APP_ROOT') || exit; ?>
<?php $this->layout('includes/base'); ?>

<?php $this->start('title'); ?>Contact Us<?php $this->stop(); ?>

<?php $this->start('content'); ?>
<main>
    <section class="about-us-section">
<div class="container">
<div class="row">
<div class="col-md-8 who">
<div class="edurnks-conct-bx w50">
    <div class="contact-image-left">
    <img fetchpriority="high" decoding="async" src="<?= e($this->url($this->asset('themes/examrankers/img/'))) ?>enquiry.png" alt="" width="320" height="294">
</div>
<div class="contact-box">
<h3>Address : Head Office</h3>
<p><strong> <i class="fa fa-map-marker" aria-hidden="true"></i> Location</strong> : 98/2, Vijay Nagar, Kanpur</p>
<p><strong>Mobile</strong>&nbsp; : +91 88749 54655</p>
<p><strong> <i class="fa fa-envelope" aria-hidden="true"></i> Mail</strong> : info@examrankers.com</p>
</div>
</div>
</div>
<div class="col-md-4 col-sm-4 col-xs-12">
<div class="contact-form">
<div class="about-section-1">
<p>We would like to hear from you</p>
</div>
<div class="pftext">
<div class="pftext">
<form id="enquiryForm">
  <div class="form-group">
    <label>Name:</label>
    <input class="form-control" name="name" id="name" type="text" placeholder="Enter Your Name">
    <div id="error-name" class="error"></div>
  </div>
  <div class="form-group">
    <label>Mobile:</label>
     <input class="form-control" maxlength="10" id="mobile" name="mobile" type="mobile" placeholder="Enter Your Mobile">
      <div id="error-mobile" class="error"></div>
  </div>
  <div class="form-group">
    <label>Email:</label>
     <input class="form-control" name="email" id="email" type="email" placeholder="Enter Your Email">
     <div id="error-email" class="error"></div>
  </div>
  <div class="form-group">
    <label>Message:</label>
    <textarea class="form-control" id="message" name="message"></textarea>
    <div id="error-message" class="error"></div>
  </div>
  <div class="form-group">
    <button class="btn btn-success" type="submit">Submit</button>
  </div>
</form>
<div id="clientMsg"></div>
</div>
</div>
</div>
</div>
</div>
</div>
</section>
<section class="gmap">
<div class="">
<div class="mapouter">
<div class="gmap_canvas">
    <iframe class="gmap_iframe" src="https://maps.google.com/maps?width=1532&amp;height=353&amp;hl=en&amp;q=98/2, Vijay Nagar, Kanpur&amp;t=&amp;z=13&amp;ie=UTF8&amp;iwloc=B&amp;output=embed" width="100%" frameborder="0" marginwidth="0" marginheight="0" scrolling="no"></iframe><br>
    <a href="https://pdflist.com/">Pdf download</a>
</div>
<style>.mapouter{position:relative;text-align:right;width:100%;height:353px;}.gmap_canvas {overflow:hidden;background:none!important;width:100%;height:353px;}.gmap_iframe {height:353px!important;}</style>
</div>
</div>
</section>  

</main>
<?php $this->stop(); ?>