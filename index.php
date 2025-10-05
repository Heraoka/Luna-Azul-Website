<?php

/* Template Name: Home Page */

get_header(); ?>
    

<section class="guest-section">
    <h2>გვესტუმრეთ</h2>
    <hr>
    <div class="guest-features">
        <div class="feature">
            <div class="icon"><i class="bi bi-geo-alt-fill"></i></div>
            <h3>მოქმედების ცენტრი</h3>
            <p>მდებარეობს ჰიპ კანგუს ზონის გულში</p>
        </div>
        <div class="feature">
            <div class="icon"><i class="bi bi-sun-fill"></i></div>
            <h3>სანაპიროდან 5 წუთის სავალზე</h3>
            <p>მოკლე ფეხით დაშორებით კუნძულის საუკეთესო სერფინგის ადგილიდან</p>
        </div>
        <div class="feature">
            <div class="icon"><i class="bi bi-flower1"></i></div>
            <h3>სიმშვიდე, სილამაზე, კონფიდენციალურობა</h3>
            <p>პატარა, სუფთა და მყუდრო დასვენება საერთო ბაღის ოაზისთან</p>
        </div>
    </div>
</section>

<section class="content-box">
    <div class="slider">
        <div class="slides">
            <?php
            $images = ['si1.jpg', 'si2.jpg', 'si3.jpg']; 
            foreach ($images as $index => $image) {
                echo '<img src="' . get_template_directory_uri() . '/images/' . $image . '" alt="Slide" class="slide' . ($index === 0 ? ' active' : '') . '">';
            }
            ?>
        </div>

        <div class="slider-btn prev">&#10094;</div>
        <div class="slider-btn next">&#10095;</div>

        <script>
document.addEventListener('DOMContentLoaded', function () {
    const slides = document.querySelectorAll('.slide');
    const prevBtn = document.querySelector('.prev');
    const nextBtn = document.querySelector('.next');
    let currentIndex = 0;
    let interval;

    function showSlide(index) {
        slides.forEach(slide => slide.classList.remove('active'));
        slides[index].classList.add('active');
    }

    function nextSlide() {
        currentIndex = (currentIndex + 1) % slides.length;
        showSlide(currentIndex);
    }

    function prevSlide() {
        currentIndex = (currentIndex - 1 + slides.length) % slides.length;
        showSlide(currentIndex);
    }

    prevBtn.addEventListener('click', prevSlide);
    nextBtn.addEventListener('click', nextSlide);

    interval = setInterval(nextSlide, 2000);
});
</script>

    </div>
    
</section>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const slides = document.querySelectorAll('.slide');
        const prevBtn = document.querySelector('.prev');
        const nextBtn = document.querySelector('.next');
        let currentIndex = 0;

        function showSlide(index) {
            slides.forEach(slide => slide.classList.remove('active'));
            slides[index].classList.add('active');
        }

        prevBtn.addEventListener('click', function() {
            currentIndex = (currentIndex > 0) ? currentIndex - 1 : slides.length - 1;
            showSlide(currentIndex);
        });

        nextBtn.addEventListener('click', function() {
            currentIndex = (currentIndex < slides.length - 1) ? currentIndex + 1 : 0;
            showSlide(currentIndex);
        });
    });
</script>


<section class="info-section">
    <hr>
    <h2>მოგესალმებათ Luna Azul</h2>
    <p>ახალაშენებული, ეკოლოგიურად სუფთა ხისგან დამზადებული კოტეჯი მდებარეობს ავლაბარში, ელიას მთაზე <div class="hide"> , ძველი თბილისის ისტორიული უბნიდან 15 წუთის სავალ მანძილზე. </div><p>სახლის წინ არის 80 კვ.მ ფართის კეთილმოწყობილი ეზო და მყუდრო გარემო.</p><div class="hide"> კოტეჯი აღჭურვილია კომფორტისათვის საჭირო საყოფაცხოვრებო ტექნიკით, ჭურჭლით, თეთრეულით, პირსახოცებით და ა.შ. საზოგადოებრივი ტრანსპორტი მოძრაობს 10 წუთში ერთხელ.
<br><br><br>
    კოტეჯი იდეალურია მშვიდ გარემოში დასვენების მსურველებისთვის – ბუნებასთან სიახლოვე, სუფთა ჰავა და ქალაქის ხედები ქმნის უნიკალურ ატმოსფეროს. ინტერიერი თბილი და მყუდროა, ყველაფერი მოწესრიგებულია კომფორტული ცხოვრებისათვის. მდებარეობა საშუალებას იძლევა მარტივად იმოძრაოთ როგორც ძველ, ისე ახალ თბილისშიც.</p></div>
    <hr>
</section>

<section class="photo-album">
    <div class="album-header"><p>ფოტო გალერეა</p></div>
    <div class="album-grid">
        <?php
        
        $album_images = ['1.jpg', '2.jpg', '3.jpg', '4.jpg', '5.jpg', '6.jpg', '7.jpg', '8.jpg', '9.jpg', '10.jpg', '11.jpg', '12.jpg'];
        foreach ($album_images as $image) {
            echo '<img src="' . get_template_directory_uri() . '/images/' . $image . '" alt="Album">';
        }
        ?>
    </div>
</section>



<?php get_footer(); ?>
