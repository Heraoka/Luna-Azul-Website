<?php
 
function theme_enqueue_styles() {
  
    wp_enqueue_style('theme-style', get_stylesheet_uri());

  
}

add_action('wp_enqueue_scripts', 'theme_enqueue_styles');



function custom_page_styles() {
  if ( is_page_template('about-us.php') ) {
    wp_enqueue_style('about-us-style', get_template_directory_uri() . '/about-us.css');
  }

  if ( is_page_template('contact.php') ) {
    wp_enqueue_style('contact-style', get_template_directory_uri() . '/contact.css');
  }

  if ( is_page_template('rooms.php') ) {
    wp_enqueue_style('rooms-style', get_template_directory_uri() . '/rooms.css');
  }

  if ( is_page_template('faqs.php') ) {
    wp_enqueue_style('faqs-style', get_template_directory_uri() . '/faqs.css');
  }

  if ( is_page_template('booking.php') ) {
    wp_enqueue_style('booking-style', get_template_directory_uri() . '/booking.css');
  }
}
add_action('wp_enqueue_scripts', 'custom_page_styles');

?>