<?php include "./assets/layouts/Header.php" ?>
<?php include "./assets/layouts/Navbar.php" ?>

<style>
.swiper-slider-hero {
    & .swiper-container-horizontal {
        >.swiper-pagination-bullets {
            display: none;
        }
    }
}
</style>
<!-- Start Hero -->
<section class="swiper-slider-hero relative block h-screen" id="home">
    <div class="swiper-container absolute end-0 top-0 w-full h-full">
        <div class="swiper-wrapper">
            <div class="swiper-slide flex items-center overflow-hidden">
                <div class="slide-inner absolute end-0 top-0 w-full h-full slide-bg-image flex items-center ;" id="custom-mobile-bgs" style="background-size: cover;" data-background="assets/images/bg/1.jpg">
                    <div class="absolute inset-0 "></div>
                    <div class="container relative">
                        <div class="grid grid-cols-1">
                            <div class="text-start">
                                <img class="bg-bg-img text-white/70" src="assets/images/map-plane.png" class="mx-auto w-[300px]" loading="lazy" alt="">
                                <h1 class="font-bold text-white lg:leading-normal leading-normal text-4xl lg:text-6xl mb-6 mt-5 berkshire-swash-regular">Find Your Best <br> Travels Package</h1>
                                <p class="text-white text-xl max-w-xl ">Planning for a trip? We will organize your trip with the best places and within best budget!</p>
                            </div>
                        </div><!--end grid-->
                    </div><!--end container-->
                </div><!-- end slide-inner -->
            </div> <!-- end swiper-slide -->
        </div>
        <!-- end swiper-wrapper -->

        <!-- swipper controls -->
        <div class="swiper-pagination"></div>
    </div><!--end container-->
</section><!--end section-->

<!-- Start -->
<section class="relative md:py-24 py-16 overflow-hidden">
    <section class=" bg-gradient-to-b from-white to-gray-50">
        <div class="container relative">
            <div class="grid md:grid-cols-12 grid-cols-1 items-center gap-6 relative">
                <div class="md:col-span-5">
                    <div class="relative">
                        <img src="assets/images/home/saibaba-img.jpg" class="mx-auto rounded-3xl shadow-lg dark:shadow-gray-700 w-[90%] transform transition duration-500 hover:scale-105" loading="lazy" alt="Shirdi Sai Baba Temple">

                        <!-- Popular Package Badge with Animation -->
                        <div class=" flex items-center bottom-16 md:-start-10 -start-5 p-4 rounded-lg shadow-lg bg-white dark:bg-slate-900 w-64 m-3 animate-bounce">
                            <div class="flex items-center justify-center h-[65px] min-w-[65px] bg-green-500/10 text-green-500 text-center rounded-xl me-3">
                                <i data-feather="star" class="size-6"></i>
                            </div>
                            <div class="flex-1">
                                <span class="text-neutral-950 font-medium">Most Popular Package</span>
                                <p class="text-xl font-bold text-red-500 animate-pulse">
                                    <span style="font-family: sans-serif;">₹ </span>18,000 - <span style="font-family: sans-serif;">₹ </span>23,000
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="md:col-span-7">
                    <div class="lg:ms-8">
                        <h3 class="mb-6 md:text-3xl text-4xl md:leading-normal leading-normal font-semibold berkshire-swash-regular">Experience Spiritual Bliss at <br> <span class="text-red-500 md:text-4xl text-5xl yesteryear-regular">Shirdi Sai Baba</span>Temple</h3>

                        <p class="text-neutral-950 max-w-xl mb-6">Shirdi is one of India's most revered pilgrimage destinations, attracting millions of devotees annually. Our exclusive packages (<span style="font-family: sans-serif;">₹ </span>18,000 - <span style="font-family: sans-serif;">₹ </span>23,000) include darshan facilitation, comfortable accommodation, and guided tours to make your spiritual journey seamless.</p>

                        <ul class="grid md:grid-cols-2 grid-cols-1 gap-4 mb-6">
                            <li class="flex items-center">
                                <i class="mdi mdi-check-circle text-green-500 me-2 text-red-600"></i> Priority Darshan Access
                            </li>
                            <li class="flex items-center">
                                <i class="mdi mdi-check-circle text-green-500 me-2 text-red-600"></i> 1 Nights Luxury Stay
                            </li>
                            <li class="flex items-center">
                                <i class="mdi mdi-check-circle text-green-500 me-2 text-red-600"></i> Daily Prasad & Aarti
                            </li>
                            <li class="flex items-center">
                                <i class="mdi mdi-check-circle text-green-500 me-2 text-red-600"></i> Guided Temple Tour
                            </li>
                        </ul>

                        <div class="flex flex-wrap gap-4">
                            <a href="./shirdi_template.php" class="py-3 px-6 inline-flex items-center tracking-wide align-middle duration-500 text-base text-center bg-red-500 hover:bg-red-600 text-white rounded-md transform transition hover:-translate-y-1">
                                Explore Now<i class="mdi mdi-chevron-right align-middle ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Decorative elements -->
                <div class="absolute bottom-0 start-1/3 -z-1 opacity-20">
                    <img src="assets/images/map-plane-big.png" class="lg:w-[600px] w-96" loading="lazy" alt="">
                </div>

                <!-- Animated decorative elements -->
                <div class="absolute top-10 right-10 -z-1 animate-float">
                    <div class="w-16 h-16 rounded-full bg-red-500/10"></div>
                </div>
            </div>
        </div>
    </section>

</section><!--end section-->

<?php include "./assets/layouts/Footer.php" ?>

<!-- Add this script at the end of your HTML -->
<script>
// Lazy load images using Intersection Observer
document.addEventListener('DOMContentLoaded', function() {
    // Check if IntersectionObserver is supported
    if ('IntersectionObserver' in window) {
        const lazyImages = document.querySelectorAll('img[loading="lazy"]');
        
        const imageObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    img.src = img.dataset.src || img.src;
                    img.removeAttribute('loading');
                    observer.unobserve(img);
                }
            });
        }, {
            rootMargin: '200px 0px' // Load images 200px before they come into view
        });

        lazyImages.forEach(img => {
            // Store original src in data-src if not already there
            if (!img.dataset.src) {
                img.dataset.src = img.src;
            }
            // Set a placeholder or empty src
            img.src = 'data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHZpZXdCb3g9IjAgMCAzIDIiPjwvc3ZnPg==';
            imageObserver.observe(img);
        });
    }
});

// Preload critical resources
const preloadLinks = [
    'assets/images/bg/1.jpg',
    'assets/images/map-plane.png',
    'assets/images/home/saibaba-img.jpg'
];

preloadLinks.forEach(link => {
    const preloadLink = document.createElement('link');
    preloadLink.rel = 'preload';
    preloadLink.as = 'image';
    preloadLink.href = link;
    document.head.appendChild(preloadLink);
});
</script>