<?php 
/* Template Name: Contact Us Page */
get_header(); ?>



<section class="contact-form">
  <form method="post" action="">
    <div class="form-group">
      <label>სახელი (საჭიროა)</label>
      <input type="text" name="first_name" placeholder="სახელი" required>
    </div>
    <div class="form-group">
      <label>გვარი</label>
      <input type="text" name="last_name" placeholder="გვარი">
    </div>
    <div class="form-group full-width">
      <label>ელფოსტის მისამართი (საჭიროა)</label>
      <input type="email" name="email" placeholder="Email Address" required>
    </div>
    <div class="form-group full-width">
      <label>მესიჯი</label>
      <textarea name="message" placeholder="მესიჯი"></textarea>
    </div>
    <button type="submit" class="submit-btn">დადასტურება</button>
  </form>
</section>

<?php get_footer(); ?>


 