<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Slider</title>

    <style>
        /* Flat Slider */
        /* Flat Slider */
.flat-slider {
    width: 100%;
    overflow: hidden; /* Hide overflow to maintain a neat appearance */
     /* Container height remains unchanged for large screens */
    position: relative;
    background-size: cover;
    background-position: center;
}

.slider-container {
    display: flex; /* Flexbox to align the slides horizontally */
    transition: transform 0.5s ease; /* Smooth transition between slides */
}

.slide {
    flex: 0 0 100%; /* Each slide will take up 100% width of the container */
}

.slide img {
    width: 100%; /* Ensure the image takes up the full width of its container */
    height: 100%; /* Image height adjusts to fit the container */
    object-fit: cover; /* Ensures the image covers the entire area without distortion */
}

/* Style for navigation buttons */
.prev-btn, .next-btn {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    background-color: rgba(0, 0, 0, 0.5);
    color: white;
    border: none;
    padding: 10px;
    cursor: pointer;
    font-size: 20px;
    border-radius: 20%; /* Round buttons */
    z-index: 10;
}

.prev-btn {
    left: 10px;
}

.next-btn {
    right: 10px;
}

.prev-btn:hover, .next-btn:hover {
    background-color: rgba(0, 0, 0, 0.8);
}

/* Mobile screens (portrait phones, below 480px) */
@media (max-width: 480px) {
    .flat-slider {
        height: 100px !important; /* Fixed height for the slider */
        width: 100% !important; /* Full width of the container */
        overflow: hidden !important; /* Hide anything that overflows the container */
        position: relative; /* Ensure child elements are positioned inside */
    }

    .prev-btn, .next-btn {
        display: none; /* Hide navigation buttons on mobile */
    }

    .slide img {
        width: auto !important; /* Make sure the image fills the container width */
        height: auto !important; /* Maintain aspect ratio of the image */
        max-height: 100px !important; /* Ensure the height does not exceed the container height */
        object-fit: cover !important; /* Crop the image while maintaining aspect ratio */
        object-position: center !important; /* Center the image */
    }
}



/* Small devices (portrait tablets and smaller phones, below 720px) */
@media (max-width: 720px) {
    .flat-slider {
        height: 180px;
        width: 100% !important;
        object-fit: cover !important;
        object-position: center !important;
    }

    .prev-btn, .next-btn {
        font-size: 15px;
        padding: 8px;
    }

    .slide img {
        height: 180px !important; /* Adjust image height for small devices */
        width: 100% !important;
        object-fit: cover !important;
        object-position: center !important;
    }
}

/* Medium devices (portrait tablets, 720px to 1024px) */
@media (min-width: 721px) and (max-width: 1024px) {
    .flat-slider {
        height: 200px;
    }

    .prev-btn, .next-btn {
        font-size: 18px;
        padding: 10px;
    }

    .slide img {
        height: 200px; /* Adjust image height for medium devices */
    }
}

/* Large devices (Desktops, 1024px to 1440px) */
@media (min-width: 1025px) and (max-width: 1440px) {
    .flat-slider {
        height: 220px;
    }

    .prev-btn, .next-btn {
        font-size: 20px;
        padding: 12px;
    }

    .slide img {
        height: 220px; /* Standard image height for larger screens */
    }
}

/* Extra Large devices (Desktops, 1440px and above) */
@media (min-width: 1441px) {
    .flat-slider {
        height: 250px;
    }

    .prev-btn, .next-btn {
        font-size: 22px;
        padding: 15px;
    }

    .slide img {
        height: 250px; /* Larger image height for extra large screens */
    }
}



    </style>
</head>
<body>

    <!-- Flat Image Slider Section -->
    <section class="flat-slider" style="padding: 0">
        <div class="slider-container">
            <?php 
                $slider = $crud->Read('home_slider', "1");
                if ($slider) {
                    foreach ($slider as $readKey) {

                        $slider_id    = $readKey['id']; 
                        $slider_name  = $readKey['name']; 
                        $slider_img   = $readKey['image']; 
                        
                        // Category ID
                        $cat_ID = $readKey['cat_ID']; 
                        $catId  = base64_encode($cat_ID);

                        // Slider ID encoded (if needed elsewhere)
                        // $s_id = base64_encode($slider_id);
            ?>
                <div class="slide">
                    <a href="all-products?catId=<?php echo $catId; ?>">
                        <img src="admin/<?php echo $slider_img; ?>" alt="<?php echo $slider_name; ?>">
                    </a>
                </div>

            <?php }} ?>
        </div>

        <!-- Navigation Buttons -->
        <button class="prev-btn">&#10094;</button>
        <button class="next-btn">&#10095;</button>
    </section>


    <script>
        let currentIndex = 0;
        const slides = document.querySelectorAll('.slide');
        const totalSlides = slides.length;

        // Function to show the current slide
        function showSlide(index) {
            slides.forEach((slide) => {
                slide.style.display = 'none';
            });
            slides[index].style.display = 'block';
        }

        // Function to go to the next slide
        function nextSlide() {
            currentIndex = (currentIndex + 1) % totalSlides;
            showSlide(currentIndex);
        }

        // Function to go to the previous slide
        function prevSlide() {
            currentIndex = (currentIndex - 1 + totalSlides) % totalSlides;
            showSlide(currentIndex);
        }

        // Show the first slide initially
        showSlide(currentIndex);

        // Add event listeners for next and previous buttons
        document.querySelector('.next-btn').addEventListener('click', nextSlide);
        document.querySelector('.prev-btn').addEventListener('click', prevSlide);

        // Optional: Auto-slide every 6 seconds
        setInterval(nextSlide, 6000);
    </script>

</body>
</html>
