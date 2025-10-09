<?php
//  1. Require necessary files FIRST
require_once 'includes/db_connection.php';
require_once 'includes/functions.php';

// 2. Now include the template files that USE the functions
include 'templates/header.php';
include 'templates/hero.php';
include 'templates/portfolio.php';
include 'templates/services.php';
include 'templates/testimonials.php'; // This now contains the form and the reviews
include 'templates/about.php';
include 'templates/contact.php';
include 'templates/footer.php';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>
       THE RELIANT PHOTOGRAPHY
    </title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com" rel="preconnect" />
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect" />
    <link href="./css/style.css" rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700;800&amp;family=Playfair+Display:wght@400;500;600;700&amp;display=swap"
        rel="stylesheet" />
</head>

<!-- Image Zoom Overlay -->
<div class="image-overlay" id="imageOverlay">
    <img alt="Zoomed Image" id="overlayImage" loading="lazy" src=""></img>
</div>