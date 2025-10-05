<?php
/* Template Name: faqs Page */
get_header(); ?>



<section class="modern-faq">
  <div class="faq-wrapper">
    <h2>ხშირად დასმული შეკითხვები</h2>

    <div class="faq-item">
      <button class="faq-question">რა კეთილმოწყობა შედის ოთახებში?</button>
      <div class="faq-answer">
        <p>თითოეულ ნომერში არის კონდიციონერი, Wi-Fi, ბრტყელეკრანიანი ტელევიზორი, საკუთარი სააბაზანო და უფასო საპირფარეშო ნივთები.</p>
      </div>
    </div>

    <div class="faq-item">
      <button class="faq-question">საუზმე შედის დაჯავშნაში?</button>
      <div class="faq-answer">
        <p>დიახ, ყველა სტუმრისთვის უფასო საუზმის ბუფეტი შედის ფასში.</p>
      </div>
    </div>

    <div class="faq-item">
      <button class="faq-question">შემიძლია თუ არა ჩემი ჯავშნის გაუქმება ან შეცვლა?</button>
      <div class="faq-answer">
        <p>დიახ, უფასო გაუქმება შესაძლებელია თქვენს დაგეგმილ ჩამოსვლამდე 48 საათით ადრე.</p>
      </div>
    </div>

    <div class="faq-item">
      <button class="faq-question">აეროპორტის ტრანსპორტირებას სთავაზობთ?</button>
      <div class="faq-answer">
        <p>დიახ, მოთხოვნის შემთხვევაში, ჩვენ გთავაზობთ ტრანსპორტირების სერვისს აეროპორტიდან და აეროპორტიდან.</p>
      </div>
    </div>
    
  </div>
</section>

<script>
  document.addEventListener('DOMContentLoaded', function () {
    const faqButtons = document.querySelectorAll('.faq-question');

    faqButtons.forEach(button => {
      button.addEventListener('click', function () {
        const answer = this.nextElementSibling;
        const isOpen = answer.classList.contains('open');

        
        document.querySelectorAll('.faq-answer').forEach(a => a.classList.remove('open'));
        document.querySelectorAll('.faq-question').forEach(q => q.classList.remove('active'));

        
        if (!isOpen) {
          answer.classList.add('open');
          this.classList.add('active');
        }
      });
    });
  });
</script>

<?php get_footer(); ?>

