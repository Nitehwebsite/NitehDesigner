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
            /* Style for page transition */
            opacity: 1;
            transition: opacity 0.4s ease-in-out;
        }

        /* Class to apply when fading out for page transition */
        body.fade-out {
            opacity: 0;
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
        
        /* Ensure smooth scrolling (handled by JS now for transitions) */
        html {
            scroll-behavior: smooth;
        }

        /* --- Experience Section Styles --- */
        .experience-container {
            border: 1px solid #D1D5DB;
            border-radius: 1.5rem;
            padding: 2rem;
            background-color: white;
            box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -2px rgb(0 0 0 / 0.1);
        }

        /* --- Project Section Styles --- */
        .project-card {
            border: 1px solid #D1D5DB;
            border-radius: 1.5rem;
            padding: 1.5rem;
            background-color: white;
            box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -2px rgb(0 0 0 / 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .project-card:hover {
             transform: translateY(-5px);
            box-shadow: 0 10px 15px -3px rgb(0 0 0 / 0.1), 0 4px 6px -4px rgb(0 0 0 / 0.1);
        }
        .project-btn {
            border: 1px solid #4B5563;
            color: #4B5563;
            padding: 0.5rem 1.5rem;
            border-radius: 9999px;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        .project-btn:hover {
            background-color: #4B5563;
            color: white;
        }
        
        /* --- Contact Section Styles --- */
        .contact-info-box {
             border: 1px solid #4B5563;
             border-radius: 9999px;
             padding: 1rem 1.5rem;
             display: inline-flex;
             align-items: center;
             gap: 1.5rem;
        }
    </style>
</head>
<body class="bg-gray-50 text-gray-800">

    <div class="container mx-auto px-4">

        <!-- Header Navigation -->
        <header class="flex justify-between items-center py-8 sticky top-0 bg-gray-50/80 backdrop-blur-sm z-10">
            <div class="text-2xl font-bold" data-aos="fade-down">Niteh Designer</div>
            <nav id="main-nav" class="hidden md:flex items-center space-x-8" data-aos="fade-down" data-aos-delay="100">
                <a href="#home" class="active">Home</a>
                <a href="#about">About</a>
                <a href="#experience">Experience</a>
                <a href="#projects">Projects</a>
                <a href="#contact">Contact</a>
            </nav>
        </header>

        <!-- Hero Section -->
        <main id="home" class="flex flex-col md:flex-row items-center justify-center text-center md:text-left min-h-[calc(100vh-128px)] py-20 md:py-32">
            <div class="md:mr-16 mb-10 md:mb-0" data-aos="fade-right">
                <img src="https://placehold.co/256x256/E2E8F0/4A5568?text=Niteh" alt="ChanNiteh Profile Picture" class="rounded-full w-48 h-48 md:w-64 md:h-64 object-cover border-4 border-white shadow-lg">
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
                    <a href="#contact" class="bg-gray-800 text-white font-semibold py-2 px-6 rounded-full hover:bg-gray-900 transition shadow-sm page-transition-link">Contact Info</a>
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
                    <img src="https://placehold.co/320x320/E2E8F0/4A5568?text=About" alt="About Me Image" class="rounded-3xl shadow-lg mx-auto">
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

        <!-- Experience Section -->
        <section id="experience" class="py-16 md:py-24">
            <div class="text-center mb-12">
                 <p class="text-lg text-gray-600" data-aos="fade-up">Explore My</p>
                 <h2 class="text-4xl font-bold" data-aos="fade-up" data-aos-delay="100">Experience</h2>
            </div>
            <div class="flex flex-col md:flex-row justify-center gap-8">
                <!-- Frontend Development -->
                <div class="experience-container w-full md:w-1/2" data-aos="fade-right" data-aos-delay="200">
                    <h3 class="text-2xl font-semibold text-center mb-6">Frontend Development</h3>
                    <div class="grid grid-cols-2 gap-x-8 gap-y-6">
                        <article class="flex items-start space-x-3">
                            <i data-feather="check-circle" class="w-6 h-6 text-blue-600 mt-1"></i>
                            <div>
                                <h4 class="font-semibold">HTML</h4>
                                <p class="text-gray-600">Experienced</p>
                            </div>
                        </article>
                         <article class="flex items-start space-x-3">
                            <i data-feather="check-circle" class="w-6 h-6 text-blue-600 mt-1"></i>
                            <div>
                                <h4 class="font-semibold">CSS</h4>
                                <p class="text-gray-600">Experienced</p>
                            </div>
                        </article>
                         <article class="flex items-start space-x-3">
                            <i data-feather="check-circle" class="w-6 h-6 text-blue-600 mt-1"></i>
                            <div>
                                <h4 class="font-semibold">SASS</h4>
                                <p class="text-gray-600">Intermediate</p>
                            </div>
                        </article>
                         <article class="flex items-start space-x-3">
                            <i data-feather="check-circle" class="w-6 h-6 text-blue-600 mt-1"></i>
                            <div>
                                <h4 class="font-semibold">JavaScript</h4>
                                <p class="text-gray-600">Basic</p>
                            </div>
                        </article>
                         <article class="flex items-start space-x-3">
                            <i data-feather="check-circle" class="w-6 h-6 text-blue-600 mt-1"></i>
                            <div>
                                <h4 class="font-semibold">TypeScript</h4>
                                <p class="text-gray-600">Basic</p>
                            </div>
                        </article>
                         <article class="flex items-start space-x-3">
                            <i data-feather="check-circle" class="w-6 h-6 text-blue-600 mt-1"></i>
                            <div>
                                <h4 class="font-semibold">Material UI</h4>
                                <p class="text-gray-600">Intermediate</p>
                            </div>
                        </article>
                    </div>
                </div>
                <!-- Backend Development -->
                <div class="experience-container w-full md:w-1/2" data-aos="fade-left" data-aos-delay="300">
                    <h3 class="text-2xl font-semibold text-center mb-6">Backend Development</h3>
                    <div class="grid grid-cols-2 gap-x-8 gap-y-6">
                        <article class="flex items-start space-x-3">
                            <i data-feather="check-circle" class="w-6 h-6 text-blue-600 mt-1"></i>
                            <div>
                                <h4 class="font-semibold">PostgreSQL</h4>
                                <p class="text-gray-600">Basic</p>
                            </div>
                        </article>
                         <article class="flex items-start space-x-3">
                            <i data-feather="check-circle" class="w-6 h-6 text-blue-600 mt-1"></i>
                            <div>
                                <h4 class="font-semibold">Node JS</h4>
                                <p class="text-gray-600">Intermediate</p>
                            </div>
                        </article>
                         <article class="flex items-start space-x-3">
                            <i data-feather="check-circle" class="w-6 h-6 text-blue-600 mt-1"></i>
                            <div>
                                <h4 class="font-semibold">Express JS</h4>
                                <p class="text-gray-600">Intermediate</p>
                            </div>
                        </article>
                         <article class="flex items-start space-x-3">
                            <i data-feather="check-circle" class="w-6 h-6 text-blue-600 mt-1"></i>
                            <div>
                                <h4 class="font-semibold">Git</h4>
                                <p class="text-gray-600">Intermediate</p>
                            </div>
                        </article>
                    </div>
                </div>
            </div>
        </section>

        <!-- Projects Section -->
        <section id="projects" class="py-16 md:py-24">
            <div class="text-center mb-12">
                 <p class="text-lg text-gray-600" data-aos="fade-up">Browse My Recent</p>
                 <h2 class="text-4xl font-bold" data-aos="fade-up" data-aos-delay="100">Projects</h2>
            </div>
            <div class="grid md:grid-cols-3 gap-8">
                <!-- Project One -->
                <div class="project-card text-center" data-aos="fade-up" data-aos-delay="200">
                    <img src="https://fv5-2.files.fm/thumb_show.php?i=2mv5bwatzz&view&v=1&PHPSESSID=3ccee2bc0e9eb047aaa320b11540c263290a35a5" alt="Project One Image" class="rounded-2xl mb-6 w-full">
                    <h3 class="text-2xl font-semibold mb-4">Project DesignerPoster</h3>
                    <div class="flex justify-center space-x-4">
                        <a href="#" class="project-btn">GitHub</a>
                        <a href="#" class="project-btn">Live Demo</a>
                    </div>
                </div>
                 <!-- Project Two -->
                <div class="project-card text-center" data-aos="fade-up" data-aos-delay="300">
                    <img src="https://fv5-2.files.fm/thumb_show.php?i=2n6kc2f7fc&view&v=1&PHPSESSID=3ccee2bc0e9eb047aaa320b11540c263290a35a5" alt="Project Two Image" class="rounded-2xl mb-6 w-full">
                    <h3 class="text-2xl font-semibold mb-4">Project Website FrondEndBackEnd</h3>
                    <div class="flex justify-center space-x-4">
                        <a href="#" class="project-btn">GitHub</a>
                        <a href="#" class="project-btn">Live Demo</a>
                    </div>
                </div>
                 <!-- Project Three -->
                <div class="project-card text-center" data-aos="fade-up" data-aos-delay="400">
                    <img src="https://fv5-3.files.fm/thumb_show.php?i=ru6tx9zbnx&view&v=1&PHPSESSID=3ccee2bc0e9eb047aaa320b11540c263290a35a5" alt="Project Three Image" class="rounded-2xl mb-6 w-full">
                    <h3 class="text-2xl font-semibold mb-4">Project Blender Editon video3D</h3>
                    <div class="flex justify-center space-x-4">
                        <a href="#" class="project-btn">GitHub</a>
                        <a href="#" class="project-btn">Live Demo</a>
                    </div>
                </div>
            </div>
        </section>

        <!-- Contact Section -->
        <section id="contact" class="py-16 md:py-24">
             <div class="text-center">
                 <p class="text-lg text-gray-600" data-aos="fade-up">Get In Touch</p>
                 <h2 class="text-4xl font-bold mb-8" data-aos="fade-up" data-aos-delay="100">Contact Me</h2>
                 <div class="contact-info-box" data-aos="fade-up" data-aos-delay="200">
                     <a href="mailto:example@email.com" class="flex items-center space-x-2 text-gray-800 hover:text-blue-600 transition">
                         <i data-feather="mail" class="w-6 h-6"></i>
                         <span class="font-semibold">Example@email.com</span>
                     </a>
                     <div class="border-l h-6 border-gray-400"></div>
                     <a href="#" class="flex items-center space-x-2 text-gray-800 hover:text-blue-600 transition">
                         <i data-feather="linkedin" class="w-6 h-6"></i>
                         <span class="font-semibold">LinkedIn</span>
                     </a>
                 </div>
             </div>
        </section>

    </div>
    
    <!-- Footer -->
    <footer class="py-8 border-t">
        <div class="container mx-auto px-4 text-center text-gray-600">
            <nav class="flex justify-center space-x-6 mb-4">
                <a href="#about" class="page-transition-link">About</a>
                <a href="#experience" class="page-transition-link">Experience</a>
                <a href="#projects" class="page-transition-link">Projects</a>
                <a href="#contact" class="page-transition-link">Contact</a>
            </nav>
            <p>Copyright &copy; 2025 ChanNiteh. All Rights Reserved.</p>
        </div>
    </footer>


    <!-- AOS Animate On Scroll JS -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
      document.addEventListener('DOMContentLoaded', () => {
          // Initialize AOS
          AOS.init({
              duration: 800,
              once: true, 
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
                  typingText.textContent = currentRole.substring(0, charIndex - 1);
                  charIndex--;
              } else {
                  typingText.textContent = currentRole.substring(0, charIndex + 1);
                  charIndex++;
              }

              if (!isDeleting && charIndex === currentRole.length) {
                  setTimeout(() => isDeleting = true, 2000);
              } else if (isDeleting && charIndex === 0) {
                  isDeleting = false;
                  roleIndex = (roleIndex + 1) % roles.length;
                  const newColor = colors[roleIndex];
                  typingText.style.color = newColor;
                  cursor.style.backgroundColor = newColor;
              }

              const typingSpeed = isDeleting ? 50 : 100;
              setTimeout(type, typingSpeed);
          }

          // Set initial color and start typing
          typingText.style.color = colors[0];
          cursor.style.backgroundColor = colors[0];
          type();

          // --- Page Transition Animation ---
          const navLinks = document.querySelectorAll('#main-nav a, .page-transition-link, footer a');

          navLinks.forEach(link => {
              link.addEventListener('click', function(e) {
                  e.preventDefault();
                  const targetId = this.getAttribute('href');
                  const targetElement = document.querySelector(targetId);
                  
                  if (targetElement) {
                    document.body.classList.add('fade-out');

                    setTimeout(() => {
                        // Using scrollIntoView for smooth scrolling
                        targetElement.scrollIntoView({ behavior: 'smooth' });
                        
                        // Update hash in URL without a page jump
                        if(history.pushState) {
                            history.pushState(null, null, targetId);
                        } else {
                            location.hash = targetId;
                        }
                        document.body.classList.remove('fade-out');
                    }, 400); // This duration should match the CSS transition
                  }
              });
          });

          // --- Active Nav Link on Scroll ---
          const sections = document.querySelectorAll('main, section');
          const mainNav = document.getElementById('main-nav');

          const observerOptions = {
              root: null, // relative to the viewport
              rootMargin: '0px',
              threshold: 0.5 // 50% of the section must be visible
          };

          const observer = new IntersectionObserver((entries, observer) => {
              entries.forEach(entry => {
                  if (entry.isIntersecting) {
                      const link = mainNav.querySelector(`a[href="#${entry.target.id}"]`);
                      if (link) {
                          mainNav.querySelectorAll('a').forEach(a => a.classList.remove('active'));
                          link.classList.add('active');
                      }
                  }
              });
          }, observerOptions);

          sections.forEach(section => {
              observer.observe(section);
          });
      });
    </script>
</body>
</html>
