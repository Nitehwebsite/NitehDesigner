<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ChanNiteh - Designer & Developer</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700&display=swap" rel="stylesheet">
    <!-- Feather Icons -->
    <script src="https://unpkg.com/feather-icons"></script>
    <!-- AOS Animate On Scroll Library -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <style>
        /* Custom styles for the page */
        body {
            font-family: 'Inter', sans-serif;
        }

        /* --- Navigation Bar Styles --- */
        nav a {
            color: #4A5568; /* Sets a neutral dark gray color for links */
            font-weight: 500;
            transition: color 0.3s ease; /* Adds a smooth transition for the hover effect */
            position: relative;
            padding-bottom: 4px;
        }

        nav a:hover {
            color: #2563EB; /* Changes link color to blue on hover */
        }

        /* Underline effect for nav links */
        nav a::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: 0;
            left: 0;
            background-color: #2563EB;
            transition: width 0.3s ease;
        }

        nav a:hover::after,
        nav a.active::after {
            width: 100%;
        }
        
        nav a.active {
            color: #2563EB; /* Keeps the active link blue */
        }

        /* --- Typing Animation Cursor --- */
        .cursor {
            display: inline-block;
            width: 2px;
            height: 1.5rem; /* Match text size */
            background-color: #4f46e5;
            animation: blink 0.7s infinite;
            vertical-align: middle;
        }

        @keyframes blink {
            0%, 100% { opacity: 1; }
            50% { opacity: 0; }
        }

        /* --- Info Box Style --- */
        .info-box {
            border: 1px solid #E2E8F0;
            border-radius: 1.5rem; /* 24px */
            padding: 1.5rem; /* 24px */
            text-align: center;
            width: 100%;
            background-color: #FFFFFF;
            box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -2px rgb(0 0 0 / 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .info-box:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 15px -3px rgb(0 0 0 / 0.1), 0 4px 6px -4px rgb(0 0 0 / 0.1);
        }

        .info-icon {
            margin-bottom: 0.75rem; /* 12px */
            width: 24px;
            height: 24px;
            stroke-width: 2;
            margin-left: auto;
            margin-right: auto;
            color: #4A5568;
        }
        
        /* Ensure smooth scrolling */
        html {
            scroll-behavior: smooth;
        }
    </style>
</head>
<body class="bg-gray-50 text-gray-800">

    <div class="container mx-auto px-4">

        <!-- Header Navigation -->
        <header class="flex justify-between items-center py-8">
            <div class="text-2xl font-bold" data-aos="fade-down">Niteh Designer</div>
            <nav class="hidden md:flex items-center space-x-8" data-aos="fade-down" data-aos-delay="100">
                <a href="index.php" class="active">Home</a>
                <a href="about.php">About</a>
                <a href="#experience">Experience</a>
                <a href="#projects">Projects</a>
                <a href="#contact">Contact</a>
            </nav>
        </header>

        <!-- Hero Section -->
        <main id="home" class="flex flex-col md:flex-row items-center justify-center text-center md:text-left min-h-[calc(100vh-128px)] py-20 md:py-32">
            <div class="md:mr-16 mb-10 md:mb-0" data-aos="fade-right">
                <img src="https://fv5-2.files.fm/thumb_show.php?i=4twdgqcsuv&view&v=1&PHPSESSID=3ccee2bc0e9eb047aaa320b11540c263290a35a5" alt="ChanNiteh Profile Picture" class="rounded-full w-48 h-48 md:w-64 md:h-64 object-cover border-4 border-white shadow-lg">
            </div>
            <div data-aos="fade-left" data-aos-delay="200">
                <p class="text-lg text-gray-600">Hello, I'm</p>
                <h1 class="text-5xl md:text-6xl font-bold my-2">ChanNiteh</h1>
                <!-- Animated Subtitle -->
                <h2 class="text-2xl text-gray-700 font-medium mb-6">
                    <span id="typing-text"></span><span class="cursor">&nbsp;</span>
                </h2>
                <div class="flex justify-center md:justify-start space-x-4 mb-6">
                    <button class="bg-white border border-gray-300 text-gray-800 font-semibold py-2 px-6 rounded-full hover:bg-gray-100 transition shadow-sm">Download CV</button>
                    <a href="#contact" class="bg-gray-800 text-white font-semibold py-2 px-6 rounded-full hover:bg-gray-900 transition shadow-sm">Contact Info</a>
                </div>
                <div class="flex justify-center md:justify-start space-x-5">
                    <a href="#" class="text-gray-600 hover:text-gray-900 transition">
                        <i data-feather="linkedin" class="w-7 h-7"></i>
                    </a>
                    <a href="#" class="text-gray-600 hover:text-gray-900 transition">
                        <i data-feather="github" class="w-7 h-7"></i>
                    </a>
                </div>
            </div>
        </main>

        <!-- About Section -->
        <section id="about" class="py-16 md:py-24">
            <div class="text-center mb-12">
                 <p class="text-lg text-gray-600" data-aos="fade-up">Get To Know More</p>
                 <h2 class="text-4xl font-bold" data-aos="fade-up" data-aos-delay="100">About Me</h2>
            </div>
            <div class="flex flex-col md:flex-row items-center justify-center gap-12">
                <!-- About Image -->
                <div class="w-full md:w-80 flex-shrink-0" data-aos="fade-right" data-aos-delay="200">
                    <img src="https://fv5-2.files.fm/thumb_show.php?i=j4pqjktme3&view&v=1&PHPSESSID=3ccee2bc0e9eb047aaa320b11540c263290a35a5" alt="About Me Image" class="rounded-3xl shadow-lg mx-auto">
                </div>

                <!-- About Content -->
                <div class="w-full md:w-2/3 text-center md:text-left" data-aos="fade-left" data-aos-delay="300">
                    <div class="flex flex-col sm:flex-row gap-6 mb-8 justify-center md:justify-start">
                        <!-- Experience Box -->
                        <div class="info-box" data-aos="fade-up" data-aos-delay="400">
                            <i data-feather="award" class="info-icon"></i>
                            <h3 class="font-bold text-lg">Experience</h3>
                            <p class="text-gray-600">2+ years</p>
                            <p class="text-gray-600">Designer & Frontend</p>
                        </div>
                        <!-- Education Box -->
                        <div class="info-box" data-aos="fade-up" data-aos-delay="500">
                            <i data-feather="book-open" class="info-icon"></i>
                            <h3 class="font-bold text-lg">Education</h3>
                            <p class="text-gray-600">B.Sc. & M.Sc. Degree</p>
                             <p class="text-gray-600">&nbsp;</p> <!-- Placeholder for alignment -->
                        </div>
                    </div>
                    <p class="text-gray-700 leading-relaxed max-w-2xl mx-auto md:mx-0">
                        Lorem ipsum dolor sit amet consectetur adipisicing elit. Labore omnis sapiente hic odio quod voluptates alias nobis excepturi perspiciatis natus voluptatem exercitationem voluptas quibusdam deserunt impedit libero rerum adipisci, quos nisi velit sunt! Quibusdam magni laborum perspiciatis, eaque quos nobis?
                    </p>
                </div>
            </div>
        </section>
    </div>

    <!-- AOS Animate On Scroll JS -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
      // Initialize AOS
      AOS.init({
          duration: 800, // values from 0 to 3000, with step 50ms
          once: true, // whether animation should happen only once - while scrolling down
      });

      // Feather Icons
      feather.replace();

      // Typing Animation Script
      const typingText = document.getElementById('typing-text');
      const cursor = document.querySelector('.cursor');
      const roles = ["Designer", "Frontend Developer"];
      const colors = ["#4f46e5", "#db2777"]; // Indigo and Pink
      let roleIndex = 0;
      let charIndex = 0;
      let isDeleting = false;

      function type() {
          const currentRole = roles[roleIndex];
          
          if (isDeleting) {
              // Deleting text
              typingText.textContent = currentRole.substring(0, charIndex - 1);
              charIndex--;
          } else {
              // Typing text
              typingText.textContent = currentRole.substring(0, charIndex + 1);
              charIndex++;
          }

          // If word is fully typed
          if (!isDeleting && charIndex === currentRole.length) {
              setTimeout(() => isDeleting = true, 2000); // Wait 2s
          } 
          // If word is fully deleted
          else if (isDeleting && charIndex === 0) {
              isDeleting = false;
              roleIndex = (roleIndex + 1) % roles.length;
              
              // Change color when role changes
              const newColor = colors[roleIndex];
              typingText.style.color = newColor;
              cursor.style.backgroundColor = newColor;
          }

          const typingSpeed = isDeleting ? 50 : 100;
          setTimeout(type, typingSpeed);
      }

      document.addEventListener('DOMContentLoaded', () => {
          // Set initial color
          typingText.style.color = colors[0];
          cursor.style.backgroundColor = colors[0];
          type();
      });
    </script>
</body>
</html>
