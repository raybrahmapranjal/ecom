<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Responsive Flat Image Slider</title>
    
    <style>
        /* Flat Slider */
        .flat-slider {
            width: 100%;
            overflow: hidden; /* Hide overflow to maintain a neat appearance */
            height: 350px; /* Adjust the height as needed */
            position: relative;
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
            height: 100%; /* Adjust the image height to fit the container */
            object-fit: cover; /* Ensures the image covers the entire area */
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

        /* Media Queries for Responsiveness */
     

       /* Very small screens (portrait phones, below 480px) */
@media (max-width: 480px) {
    .flat-slider {
        height: 70px !important; /* Even smaller height on very small screens */
    }

    .prev-btn, .next-btn {
        display: none; /* Hide navigation buttons */
    }

    .flat-slider .slider-content {
        padding: 0 5px; /* Adjust content padding for smaller screens */
    }
}

/* Small devices (portrait tablets and smaller phones, below 720px) */
@media (max-width: 720px) {
    .flat-slider {
        height: 120px; /* A bit bigger than on very small screens */
    }

    .prev-btn, .next-btn {
        font-size: 15px; /* Smaller buttons */
        padding: 8px;
        top: 50%;
    }

    /* Optionally adjust slider content for smaller screens */
    .flat-slider .slider-content {
        padding: 0 10px; /* Less padding for small screens */
    }
}

/* Medium devices (tablets, between 720px and 1024px) */
@media (max-width: 1024px) {
    .flat-slider {
        height: 150px; /* Adjust height for tablets */
    }

    .prev-btn, .next-btn {
        font-size: 21px; /* Slightly larger buttons */
        padding: 2px;
        top: 32%;
    }

    /* Adjust padding for larger devices */
    .flat-slider .slider-content {
        padding: 0 15px;
    }
}

/* Larger devices (desktops, wider than 1024px) */
@media (min-width: 1025px) {
    .flat-slider {
        height: 250px; /* Adjust height for larger screens */
    }

    .prev-btn, .next-btn {
        font-size: 20px; /* Larger buttons for desktop */
        padding: 12px;
        top: 50%;
    }

    .flat-slider .slider-content {
        padding: 0 20px; /* More padding for a spacious layout */
    }
}


        
    </style>
</head>
<body>

    <!-- Flat Image Slider Section -->
    <section class="flat-slider" style="padding: 0">
        <div class="slider-container">
             <?php 
                // $products = $crud->Read('product_details', "1 order by `c_id` desc limit 8");
                $slider = $crud->Read('home_slider', "1");
                if ($slider) {
                    foreach ($slider as $readKey) {
                        $slider_id = $readKey['id']; 
                        $slider_name = $readKey['name']; 
                        // $product_price = $readKey['new_price']; 
                        $slider_img = $readKey['image']; 
                        $s_id = base64_encode($slider_id);
                ?>
            <div class="slide">
                <img src="admin/<?php echo $slider_img;?>" alt="Slide 1">
            </div>
        <?php }}?>
            <!-- <div class="slide">
                <img src="assets/images/c.jpeg" alt="Slide 2">
            </div>
            <div class="slide">
                <img src="assets/images/d.jpeg" alt="Slide 3">
            </div> -->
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
            // Hide all slides
            slides.forEach((slide) => {
                slide.style.display = 'none';
            });

            // Show the current slide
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

        // Optional: Auto-slide every 8 seconds
        setInterval(nextSlide, 6000);
    </script>

</body>
</html>
