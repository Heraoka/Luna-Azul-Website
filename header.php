<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <?php wp_head(); ?>
    <link rel="shortcut icon" href="images/image.png" type="image/x-icon">
</head>
<body <?php body_class(); ?>>
<header class="site-header"></header>

<div class="hero-section">
    <img src="<?php echo get_template_directory_uri(); ?>/images/header.jpg" alt="Resort Image">
    <div class="dark-overlay"></div>

    <nav class="navbar">
        <div class="logo">
            <a href="<?php echo home_url('/'); ?>"><img src="<?php echo get_template_directory_uri(); ?>/images/image.png" alt="Logo"> 
     
            
    </style></a>
        </div>

        <div class="burger" id="burger">
            <div></div>
            <div></div>
            <div></div>
        </div>

        <div class="nav-links" id="navLinks">
 
            <a href="<?php echo home_url('/'); ?>">Home</a>
            <a href="<?php echo home_url('/about-us'); ?>">About Us</a>
            <a href="<?php echo home_url('/contact'); ?>">Contact</a>
            <a href="<?php echo home_url('/rooms'); ?>">Rooms</a>
            <a href="<?php echo home_url('/faqs'); ?>">FAQs</a>
            <a href="<?php echo home_url('/booking'); ?>" class="booking">Booking</a>
        </div>
    </nav>

    <script>
const burger = document.getElementById('burger');
const navLinks = document.getElementById('navLinks');

burger.addEventListener('click', () => {
  navLinks.classList.toggle('active');
});

    </script>
</div>
 