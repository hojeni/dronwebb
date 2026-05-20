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

    <!-- Drones Gallery Section -->
    <section id="drones" class="py-16 px-6 md:px-12 bg-white rounded-lg mt-8 mx-4 md:mx-auto max-w-6xl shadow-md">
        <div class="container mx-auto text-center">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-6">Drónjaink</h2>
            <p class="text-lg text-gray-600 mb-12">Fedezd fel a preciziós növényvédelmet drónokkal.</p>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- T30 -->
                <div class="bg-gray-50 p-6 rounded-xl shadow-sm hover:shadow-lg transition-shadow duration-300 cursor-pointer drone-card relative group" data-drone="t30">
                    <img src="images/T30.png" alt="DJI Agras T30" class="w-full h-48 object-cover rounded-lg mb-4 shadow-md">
                    <h3 class="text-xl font-semibold mb-2 text-green-600">DJI Agras T30</h3>
                    <p class="text-gray-600 text-sm">Az Agras T30 mezőgazdasági drón 30 kg-os nagy teherbírású permetező drón hatékonyabbá teszi a permetezését. Az új dróntest hatékonyabban biztosítja a növényvédőszer-permetezést.</p>
                    <div class="absolute bottom-4 right-4 bg-green-600 text-white p-2 rounded-full shadow-md opacity-70 group-hover:opacity-100 transition-opacity duration-300">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7" />
                        </svg>
                    </div>
                </div>

                <!-- T50 -->
                <div class="bg-gray-50 p-6 rounded-xl shadow-sm hover:shadow-lg transition-shadow duration-300 cursor-pointer drone-card relative group" data-drone="t50">
                    <img src="images/T50.png" alt="DJI Agras T50" class="w-full h-48 object-cover rounded-lg mb-4 shadow-md">
                    <h3 class="text-xl font-semibold mb-2 text-green-600">DJI Agras T50</h3>
                    <p class="text-gray-600 text-sm">A DJI Agras T50 nem csak tartálykapacitásával változtatja meg az eddigi standardokat: a drón új rotor- és kijuttatórendszerével is szintet lépett a technológiának köszönhetően.</p>
                    <div class="absolute bottom-4 right-4 bg-green-600 text-white p-2 rounded-full shadow-md opacity-70 group-hover:opacity-100 transition-opacity duration-300">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7" />
                        </svg>
                    </div>
                </div>

                <!-- Mavic DJI -->
                <div class="bg-gray-50 p-6 rounded-xl shadow-sm hover:shadow-lg transition-shadow duration-300 cursor-pointer drone-card relative group" data-drone="mavic">
                    <img src="images/Mavic.jpg" alt="Mavic DJI felmérő" class="w-full h-48 object-cover rounded-lg mb-4 shadow-md">
                    <h3 class="text-xl font-semibold mb-2 text-green-600">Mavic DJI felmérő</h3>
                    <p class="text-gray-600 text-sm">A hatékony légi felmérésnek látnia kell a láthatatlant. Ezért a Mavic 3 Multispectral kétféle látásmóddal rendelkezik. Egy RGB-kamerát kombinál egy multispektrális kamerával, hogy teljes tisztasággal pásztázza és elemezze a növényzet növekedését.</p>
                    <div class="absolute bottom-4 right-4 bg-green-600 text-white p-2 rounded-full shadow-md opacity-70 group-hover:opacity-100 transition-opacity duration-300">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Gallery Model -->
    <div id="gallery-modal" class="fixed inset-0 z-[60] hidden bg-black/80 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl max-w-5xl w-full max-h-[90vh] overflow-hidden relative shadow-2xl flex flex-col">
            <button id="close-modal" class="absolute top-4 right-4 z-10 bg-white/80 hover:bg-white p-2 rounded-full transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-gray-800" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
            
            <div class="p-6 border-b">
                <h2 id="modal-title" class="text-2xl font-bold text-gray-900"></h2>
            </div>

            <div class="relative flex-1 flex flex-col bg-gray-50 overflow-hidden">
                <!-- Navigation Buttons -->
                <button id="prev-btn" class="absolute left-4 top-1/2 -translate-y-1/2 z-20 bg-white/90 hover:bg-white p-3 rounded-full shadow-lg transition-all text-gray-800 focus:outline-none">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" /></svg>
                </button>
                <button id="next-btn" class="absolute right-4 top-1/2 -translate-y-1/2 z-20 bg-white/90 hover:bg-white p-3 rounded-full shadow-lg transition-all text-gray-800 focus:outline-none">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
                </button>

                <!-- Content Display Area -->
                <div id="modal-content" class="flex-1 flex items-center justify-center p-6 min-h-[400px]">
                    <!-- Current media will be injected here -->
                </div>

                <!-- Slide Counter -->
                <div id="modal-counter" class="text-center pb-4 text-sm font-medium text-gray-500">
                    1 / 1
                </div>
            </div>
        </div>
    </div>

    <script>
        // You can easily add more images or videos here
        const droneData = {
            't30': {
                title: 'DJI Agras T30 Galéria',
                media: [
                    { type: 'image', url: 'images/T30.png' },
                    { type: 'image', url: 'images/T30kep.jpg' },
                ]
            },
            't50': {
                title: 'DJI Agras T50 Galéria',
                media: [
                    { type: 'image', url: 'images/T50.png' },
                    { type: 'video', url: 'images/t50video.mp4' },
                    { type: 'video', url: 'images/t50video2.mp4' },
                    { type: 'video', url: 'images/t50video3.mp4' },
                ]
            },
            'mavic': {
                title: 'Mavic DJI Multispectral Galéria',
                media: [
                    { type: 'image', url: 'images/Mavic.jpg' },
                ]
            }
        };

        document.addEventListener('DOMContentLoaded', () => {
            const modal = document.getElementById('gallery-modal');
            const modalTitle = document.getElementById('modal-title');
            const modalContent = document.getElementById('modal-content');
            const modalCounter = document.getElementById('modal-counter');
            const closeModal = document.getElementById('close-modal');
            const prevBtn = document.getElementById('prev-btn');
            const nextBtn = document.getElementById('next-btn');
            const cards = document.querySelectorAll('.drone-card');

            let currentDroneId = null;
            let currentIndex = 0;

            const updateModal = () => {
                const data = droneData[currentDroneId];
                if (!data) return;

                modalTitle.textContent = data.title;
                modalCounter.textContent = `${currentIndex + 1} / ${data.media.length}`;
                modalContent.innerHTML = '';

                const item = data.media[currentIndex];
                const wrapper = document.createElement('div');
                wrapper.className = 'w-full h-full flex items-center justify-center';
                
                if (item.type === 'image') {
                    const img = document.createElement('img');
                    img.src = item.url;
                    img.className = 'max-w-full max-h-[65vh] object-contain rounded-lg shadow-xl';
                    wrapper.appendChild(img);
                } else if (item.type === 'video') {
                    const video = document.createElement('video');
                    video.src = item.url;
                    video.controls = true;
                    video.className = 'max-w-full max-h-[65vh] rounded-lg shadow-xl bg-black';
                    wrapper.appendChild(video);
                }
                
                modalContent.appendChild(wrapper);

                // Toggle navigation visibility if there's only one item
                const showNav = data.media.length > 1;
                prevBtn.style.display = showNav ? 'block' : 'none';
                nextBtn.style.display = showNav ? 'block' : 'none';
            };

            cards.forEach(card => {
                card.addEventListener('click', () => {
                    currentDroneId = card.getAttribute('data-drone');
                    currentIndex = 0;
                    updateModal();
                    modal.classList.remove('hidden');
                    document.body.style.overflow = 'hidden';
                });
            });

            prevBtn.addEventListener('click', () => {
                const data = droneData[currentDroneId];
                currentIndex = (currentIndex - 1 + data.media.length) % data.media.length;
                updateModal();
            });

            nextBtn.addEventListener('click', () => {
                const data = droneData[currentDroneId];
                currentIndex = (currentIndex + 1) % data.media.length;
                updateModal();
            });

            // Keyboard Navigation
            document.addEventListener('keydown', (e) => {
                if (modal.classList.contains('hidden')) return;
                if (e.key === 'ArrowLeft') prevBtn.click();
                if (e.key === 'ArrowRight') nextBtn.click();
                if (e.key === 'Escape') hideModal();
            });

            const hideModal = () => {
                modal.classList.add('hidden');
                document.body.style.overflow = ''; // Re-enable scrolling
                // Stop any playing videos in the modal
                modalContent.querySelectorAll('video').forEach(v => v.pause());
            };

            closeModal.addEventListener('click', hideModal);
            
            // Close modal if clicking outside the content area
            modal.addEventListener('click', (e) => {
                if (e.target === modal) hideModal();
            });
        });
    </script>

    <?php include 'footer.php'; ?>

</body>
</html>
