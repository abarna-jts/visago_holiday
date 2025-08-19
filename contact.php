<?php include "./assets/layouts/Header.php" ?>
<?php include "./assets/layouts/Navbar.php" ?>

<main>
    <!-- Hero Section -->
    <section class="relative table w-full items-center py-36 bg-[url('./assets/images/bg/0ld3.jpg')] bg-top bg-no-repeat bg-cover dark:shadow-gray-800 bg-white dark:bg-slate-90" style="background-image: url(./assets/images/contact-ban.jpg); height: 80vh;">
        <div class="absolute inset-0 bg-gradient-to-b from-black/50 to-transparent"></div>
        <div class="container relative">
            <div class="grid grid-cols-1 pb-8 text-center mt-10">
                <h1 class="text-4xl md:text-6xl text-white leading-normal tracking-wider font-semibold berkshire-swash-regular">Contact Page</h1>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="relative lg:py-24 py-16">
        <div class="container">
            <div class="grid md:grid-cols-12 grid-cols-1 items-center gap-6">
                <div class="lg:col-span-7 md:col-span-6">
                    <img src="assets/images/travel-train-station.svg" class="w-full max-w-[500px] mx-auto" alt="Travel Illustration">
                </div>

                <div class="lg:col-span-5 md:col-span-6">
                    <div class="lg:ms-5">
                        <div class="bg-white dark:bg-slate-900 rounded-md shadow-lg dark:shadow-gray-800 p-6">
                            <h3 class="mb-6 text-2xl leading-normal berkshire-swash-regular text-center">Plan Your <span class="yesteryear-regular md:text-3xl text-4xl text-red-500">Dream Vacation</span></h3>

                            <form action="form.php" method="post"  onsubmit="return validateForm()">
                                <p class="mb-0" id="error-msg"></p>
                                <div id="simple-msg"></div>
                                <div class="grid lg:grid-cols-12 grid-cols-1 gap-3">
                                    <div class="lg:col-span-6">
                                        <label for="name" class="font-semibold">Your Name:</label>
                                        <input name="name" id="name" type="text" class="mt-2 w-full py-2 px-3 h-10 bg-transparent dark:bg-slate-900 dark:text-slate-200 rounded outline-none border border-gray-200 dark:border-gray-700 focus:border-red-500 focus:ring-1 focus:ring-red-500" placeholder="Your Name">
                                    </div>

                                    <div class="lg:col-span-6">
                                        <label for="email" class="font-semibold">Your Email:</label>
                                        <input name="email" id="email" type="email" class="mt-2 w-full py-2 px-3 h-10 bg-transparent dark:bg-slate-900 dark:text-slate-200 rounded outline-none border border-gray-200 dark:border-gray-700 focus:border-red-500 focus:ring-1 focus:ring-red-500" placeholder="Your Email">
                                    </div>
                                    <div class="lg:col-span-12">
                                        <label for="Phone" class="font-semibold">Your Phone Number:</label>
                                        <input name="Phone" id="Phone" type="number" class="mt-2 w-full py-2 px-3 h-10 bg-transparent dark:bg-slate-900 dark:text-slate-200 rounded outline-none border border-gray-200 dark:border-gray-700 focus:border-red-500 focus:ring-1 focus:ring-red-500" placeholder="Your Phone Number">
                                    </div>

                                    <div class="lg:col-span-12">
                                        <label for="subject" class="font-semibold">Subject:</label>
                                        <input name="subject" id="subject" class="mt-2 w-full py-2 px-3 h-10 bg-transparent dark:bg-slate-900 dark:text-slate-200 rounded outline-none border border-gray-200 dark:border-gray-700 focus:border-red-500 focus:ring-1 focus:ring-red-500" placeholder="Subject">
                                    </div>

                                    <div class="lg:col-span-12">
                                        <label for="comments" class="font-semibold">Your Message:</label>
                                        <textarea name="comments" id="comments" class="mt-2 w-full py-2 px-3 h-28 bg-transparent dark:bg-slate-900 dark:text-slate-200 rounded outline-none border border-gray-200 dark:border-gray-700 focus:border-red-500 focus:ring-1 focus:ring-red-500" placeholder="Tell us about your travel plans..."></textarea>
                                    </div>
                                </div>
                                <button type="submit" id="submit" name="send" class="w-full py-3 px-5 inline-block tracking-wide align-middle duration-500 text-base text-center bg-red-500 hover:bg-red-700 text-white rounded-md mt-4 transition-all">Send Message</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Contact Cards -->
        <div class="container lg:mt-24 mt-16">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

                <!-- Phone Card -->
                <div class="h-full">
                    <div class="flex flex-col justify-between h-full text-center px-6 py-10 bg-white dark:bg-slate-800 rounded-lg shadow-md hover:shadow-xl transition-all duration-300">
                        <div class="relative mx-auto w-20 h-20 bg-red-100 bg-yellow-500 dark:bg-red-900/20 text-red-500 dark:text-red-400 rounded-full flex items-center justify-center shadow-md">
                            <i data-feather="phone" class="w-8 h-8"></i>
                        </div>
                        <div class="content mt-7">
                            <h5 class="text-xl font-bold text-gray-800 dark:text-white">Call Us</h5>
                            <p class="text-gray-600 dark:text-gray-300 mt-3">Reach out to our travel experts for personalized assistance</p>
                            <div class="mt-5 space-y-2">
                                <a href="tel:04422244343" class="block text-red-500 dark:text-red-400 font-medium hover:text-red-800 dark:hover:text-red-500">044-2224 4343</a>
                                <a href="tel:+917448711911" class="block text-red-500 dark:text-red-400 font-medium hover:text-red-800 dark:hover:text-red-500">+91-7448 711 911</a>
                                <a href="tel:+917448511911" class="block text-red-500 dark:text-red-400 font-medium hover:text-red-800 dark:hover:text-red-500">+91-7448 511 911</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Email Card -->
                <div class="h-full">
                    <div class="flex flex-col justify-between h-full text-center px-6 py-10 bg-white dark:bg-slate-800 rounded-lg shadow-md hover:shadow-xl transition-all duration-300">
                        <div class="relative mx-auto w-20 h-20 bg-yellow-500 bg-red-100 dark:bg-red-900/20 text-red-500 dark:text-red-400 rounded-full flex items-center justify-center shadow-md">
                            <i data-feather="mail" class="w-8 h-8"></i>
                        </div>
                        <div class="content mt-7">
                            <h5 class="text-xl font-bold text-gray-800 dark:text-white">Email Us</h5>
                            <p class="text-gray-600 dark:text-gray-300 mt-3">Send us your queries and we'll get back to you promptly</p>
                            <div class="mt-5">
                                <a href="mailto:visagoholidays@gmail.com" class="text-red-500 dark:text-red-400 font-medium hover:text-red-800 dark:hover:text-red-300">visagoholidays@gmail.com</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Location Card -->
                <div class="h-full">
                    <div class="flex flex-col justify-between h-full text-center px-6 py-10 bg-white dark:bg-slate-800 rounded-lg shadow-md hover:shadow-xl transition-all duration-300">
                        <div class="relative mx-auto w-20 h-20 bg-yellow-500 bg-red-100 dark:bg-red-900/20 text-red-500 dark:text-red-400 rounded-full flex items-center justify-center shadow-md">
                            <i data-feather="map-pin" class="w-8 h-8"></i>
                        </div>
                        <div class="content mt-7">
                            <h5 class="text-xl font-bold text-gray-800 dark:text-white">Visit Us</h5>
                            <p class="text-gray-600 dark:text-gray-300 mt-3 leading-relaxed">
                                No – 59/26 Balaji Srinivas Apartments,<br>
                                1st Main Road, Nanganallur,<br>
                                Chennai 600 061
                            </p>
                            <div class="mt-5">
                                <a href="https://maps.google.com/?q=Balaji+Srinivas+Apartments+Nanganallur+Chennai" target="_blank" class="inline-flex items-center text-red-500 dark:text-red-400 font-medium hover:text-red-800 dark:hover:text-red-300">
                                    View on Map
                                    <i data-feather="arrow-right" class="w-4 h-4 ml-1"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>

    </section>

    <!-- Google Map -->
    <div class="container-fluid relative mt-10">
        <div class="grid grid-cols-1">
            <div class="w-full leading-[0] border-0">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d11866.09154675759!2d80.17720992627608!3d12.980402997369387!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3a525df9583a8713%3A0x964492291c2d6fb8!2sBalaji&#39;s%20Srinivasa!5e1!3m2!1sen!2sus!4v1754642730984!5m2!1sen!2sus" class="w-full h-[500px]" allowfullscreen loading="lazy"></iframe>
            </div>
        </div>
    </div>
</main>

<?php include "./assets/layouts/Footer.php" ?>

<style>
    .berkshire-swash-regular {
        font-family: "Berkshire Swash", serif;
        font-weight: 400;
        font-style: normal;
    }

    /* Add smooth transitions */
    input,
    textarea,
    button {
        transition: all 0.3s ease;
    }

    /* Hover effects for cards */
    .hover-scale:hover {
        transform: translateY(-5px);
    }
</style>

<script>
    // Form validation function
    function validateForm() {
        let name = document.forms["myForm"]["name"].value;
        let email = document.forms["myForm"]["email"].value;
        let subject = document.forms["myForm"]["subject"].value;
        let comments = document.forms["myForm"]["comments"].value;

        if (name == "" || email == "" || subject == "" || comments == "") {
            alert("Please fill all required fields");
            return false;
        }

        // Additional validation logic can be added here

        return true;
    }

    // Feather icons replacement
    document.addEventListener('DOMContentLoaded', function() {
        feather.replace();
    });
</script>