<?php
/* Template Name: Booking Page */
get_header(); ?>



  


<section class="booking-section">
    <div class="booking-form">
        <div class="form-field">
            <label for="checkin">რეგისტრაცია</label>
            <input type="text" id="checkin" name="checkin" placeholder="Select date">
        </div>
        <div class="form-field">
            <label for="checkout">გასვლა</label>
            <input type="text" id="checkout" name="checkout" placeholder="Select date">
        </div>
        <div class="form-field">
            <label for="guests">სტუმრები</label>
            <input type="number" id="guests" name="guests" min="1" value="1">
        </div>
        <div class="button-field">
            <button class="check-availability-btn">ხელმისაწვდომობის შემოწმება</button>
        </div>
    </div>
</section>


<section class="map-reviews-section">
    <div class="map-container">
        <iframe
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3936.5931591387597!2d-83.99999999999999!3d9.666666666666666!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2sLuna%20Azul!5e0!3m2!1sen!2s!4v1611111111111"
            allowfullscreen="" loading="lazy">
        </iframe>
    </div>
    <div class="reviews-container">
        <h3>Guest Reviews</h3>
        <div class="review">
            <p>🌟🌟🌟🌟🌟 "საოცარი გამოცდილება! ხედი და მომსახურება უმაღლესი დონის იყო."</p>
            <span>- მარია</span>
        </div>
        <div class="review">
            <p>🌟🌟🌟🌟 "ძალიან მომეწონა აუზი და წყნარი გარემო. კიდევ ვესტუმრები."</p>
            <span>- ჯონი</span>
        </div>
        <div class="review">
            <p>🌟🌟🌟🌟🌟 "იდეალური ადგილი დასასვენებლად! მეგობრული პერსონალი და სუფთა ნომრები."</p>
            <span>- სოფია</span>
        </div>
    </div>
</section>




<?php get_footer(); ?>