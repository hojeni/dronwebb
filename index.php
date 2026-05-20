<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SprayDrone</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Custom CSS -->
    <link rel="stylesheet" href="style.css">
    <!-- Google Fonts - Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="antialiased text-gray-800 pt-20">

    <?php include 'header.php'; ?>

    <!-- Hero Section -->
    <section class="bg-gradient-to-r from-green-500 to-emerald-600 text-white py-20 px-6 md:px-12 text-center rounded-lg mt-8 mx-4 md:mx-auto max-w-6xl">
        <div class="container mx-auto">
            <h1 class="text-4xl md:text-6xl font-extrabold leading-tight mb-4 drop-shadow-lg">
                Elevate Your Perspective with SkyHigh Drones
            </h1>
            <p class="text-lg md:text-xl mb-8 opacity-90">
                Cutting-edge drone technology for aerial photography, surveying, inspections, and more.
            </p>
            <a href="#contact" class="inline-block bg-white text-green-700 hover:bg-green-100 font-bold py-3 px-8 rounded-full shadow-lg transition-all duration-300 transform hover:scale-105">
                Get a Quote
            </a>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="py-16 px-6 md:px-12 bg-white rounded-lg mt-8 mx-4 md:mx-auto max-w-6xl shadow-md">
        <div class="container mx-auto text-center">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-12">Why Choose SkyHigh Drones?</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
                <div class="bg-gray-50 p-8 rounded-xl shadow-sm hover:shadow-lg transition-shadow duration-300">
                    <div class="flex justify-center mb-4">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold mb-3">Advanced Technology</h3>
                    <p class="text-gray-600">Equipped with the latest sensors and AI for superior performance and data accuracy.</p>
                </div>
                <div class="bg-gray-50 p-8 rounded-xl shadow-sm hover:shadow-lg transition-shadow duration-300">
                    <div class="flex justify-center mb-4">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold mb-3">Reliable & Safe</h3>
                    <p class="text-gray-600">Our drones undergo rigorous testing to ensure maximum safety and operational reliability.</p>
                </div>
                <div class="bg-gray-50 p-8 rounded-xl shadow-sm hover:shadow-lg transition-shadow duration-300">
                    <div class="flex justify-center mb-4">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c1.657 0 3 .895 3 2s-1.343 2-3 2-3 .895-3 2 1.343 2 3 2m0-8c1.11 0 2.08.402 2.592 1L12 20l-4.592-8.592A2 2 0 0112 8z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold mb-3">Expert Team</h3>
                    <p class="text-gray-600">Certified pilots and experienced technicians dedicated to your project's success.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section id="services" class="py-16 px-6 md:px-12 bg-gray-100 rounded-lg mt-8 mx-4 md:mx-auto max-w-6xl shadow-md">
        <div class="container mx-auto text-center">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-12">Our Services</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
                <div class="bg-white p-8 rounded-xl shadow-sm hover:shadow-lg transition-shadow duration-300">
                    <h3 class="text-xl font-semibold mb-3 text-green-600">Aerial Photography & Videography</h3>
                    <p class="text-gray-600">Stunning high-resolution images and cinematic videos for real estate, events, and marketing.</p>
                </div>
                <div class="bg-white p-8 rounded-xl shadow-sm hover:shadow-lg transition-shadow duration-300">
                    <h3 class="text-xl font-semibold mb-3 text-green-600">Precision Agriculture</h3>
                    <p class="text-gray-600">Crop monitoring, health analysis, and yield optimization with multi-spectral imaging.</p>
                </div>
                <div class="bg-white p-8 rounded-xl shadow-sm hover:shadow-lg transition-shadow duration-300">
                    <h3 class="text-xl font-semibold mb-3 text-green-600">Infrastructure Inspection</h3>
                    <p class="text-gray-600">Safe and efficient inspection of bridges, power lines, wind turbines, and more.</p>
                </div>
                <div class="bg-white p-8 rounded-xl shadow-sm hover:shadow-lg transition-shadow duration-300">
                    <h3 class="text-xl font-semibold mb-3 text-green-600">Mapping & Surveying</h3>
                    <p class="text-gray-600">Accurate topographic maps, 3D models, and volumetric calculations for construction and mining.</p>
                </div>
                <div class="bg-white p-8 rounded-xl shadow-sm hover:shadow-lg transition-shadow duration-300">
                    <h3 class="text-xl font-semibold mb-3 text-green-600">Environmental Monitoring</h3>
                    <p class="text-gray-600">Monitoring wildlife, forest health, and environmental changes with advanced sensors.</p>
                </div>
                <div class="bg-white p-8 rounded-xl shadow-sm hover:shadow-lg transition-shadow duration-300">
                    <h3 class="text-xl font-semibold mb-3 text-green-600">Emergency Response Support</h3>
                    <p class="text-gray-600">Providing crucial aerial intelligence for search and rescue, disaster assessment, and fire fighting.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="py-16 px-6 md:px-12 bg-white rounded-lg mt-8 mx-4 md:mx-auto max-w-6xl shadow-md">
        <div class="container mx-auto text-center">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-12">Contact Us</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
                <!-- Phone -->
                <div class="flex flex-col items-center p-6 bg-gray-50 rounded-xl shadow-sm hover:shadow-md transition-shadow">
                    <div class="bg-green-100 p-4 rounded-full mb-4">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold mb-2 text-gray-900">Telefonszám:</h3>
                    <a href="tel:+36705076218" class="text-lg text-green-600 hover:underline">+36 70 507 6218</a>
                </div>
                <!-- Email -->
                <div class="flex flex-col items-center p-6 bg-gray-50 rounded-xl shadow-sm hover:shadow-md transition-shadow">
                    <div class="bg-green-100 p-4 rounded-full mb-4">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold mb-2 text-gray-900">Email:</h3>
                    <a href="mailto:spraydrone.hu@gmail.com" class="text-lg text-green-600 hover:underline">spraydrone.hu@gmail.com</a>
                </div>
                <!-- Basic Info -->
                <div class="flex flex-col items-center p-6 bg-gray-50 rounded-xl shadow-sm hover:shadow-md transition-shadow">
                    <div class="bg-green-100 p-4 rounded-full mb-4">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold mb-2 text-gray-900">Céginformáció:</h3>
                    <p class="text-gray-600">Monday - Friday: 9am - 5pm<br>Kiskunmajsa</p>
                </div>
            </div>
        </div>
    </section>

    <?php include 'footer.php'; ?>

</body>
</html>
