<?php include "./assets/layouts/Header.php" ?>
<?php include "./assets/layouts/Navbar.php" ?>
<style>
    /* Professional Font Settings */
    body {
        /*font-family: 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;*/
        color: #333;
    }

    h1,
    h2,
    h3,
    h4,
    h5,
    h6 {
        /*font-family: 'Georgia', 'Times New Roman', serif;*/
        font-weight: 600;
    }

    /* Color Scheme */
    .primary-color {
        color: #2c3e50;
    }

    .secondary-color {
        color: #7f8c8d;
    }

    .accent-color {
        color: #dd2f42;
    }

    .highlight-bg {
        background-color: #f8f9fa;
    }

    .border-accent {
        border-color: #dd2f42;
    }

    /* Card Design */
    .professional-card {
        background: white;
        border-radius: 8px;
        box-shadow: 0 2px 15px rgba(0, 0, 0, 0.05);
        overflow: hidden;
        border: 1px solid #e0e0e0;
    }

    /* Itinerary Styling */
    .itinerary-day {
        background-color: white;
        border-left: 4px solid #dd2f42;
        padding: 20px;
        margin-bottom: 20px;
        border-radius: 0 4px 4px 0;
    }.space-y-3 li{
            display: flex;
    align-items: center;
        margin-bottom: 3px;
    }

    .time-badge {
        background-color: #ecf0f1;
        color: #2c3e50;
        padding: 4px 8px;
        border-radius: 4px;
        font-size: 0.85rem;
        font-weight: 500;
            white-space: nowrap;
    }

    /* List Styling */
    .inclusion-list,
    .exclusion-list {
        list-style-type: none;
        padding-left: 0;
    }

    .inclusion-list li {
        position: relative;
        padding-left: 25px;
        margin-bottom: 10px;
    }

    .inclusion-list li:before {
        content: "✓";
        color: #27ae60;
        position: absolute;
        left: 0;
        font-weight: bold;
    }

    .exclusion-list li {
        position: relative;
        padding-left: 25px;
        margin-bottom: 10px;
    }

    .exclusion-list li:before {
        content: "✕";
        color: #e74c3c;
        position: absolute;
        left: 0;
    }

    /* Table Styling */
    .policy-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.95rem;
    }

    .policy-table th {
        background-color: #2c3e50;
        color: white;
        padding: 12px;
        text-align: left;
    }

    .policy-table td {
        padding: 12px;
        border-bottom: 1px solid #e0e0e0;
    }

    .policy-table tr:nth-child(even) {
        background-color: #f8f9fa;
    }

    /* Price Tag */
    .price-tag {
        background-color: #dd2f42;
        color: white;
        padding: 8px 20px;
        border-radius: 4px;
        font-weight: 600;
        display: inline-block;
    }

    /* Contact Card */
    .contact-card {
        padding: 25px;
        border-radius: 8px;
    }

    /* Print Button Styling */
    .print-btn-container {
        text-align: center;
        margin-bottom: 20px;
    }

    .print-btn {
        background-color: #dd2f42;
        color: white;
        border: none;
        padding: 10px 20px;
        border-radius: 4px;
        font-weight: 600;
        cursor: pointer;
        transition: background-color 0.3s;
    }

    .print-btn:hover {
        background-color: #c12a3a;
    }

    /* Responsive Typography */
    @media (min-width: 768px) {
        h1 {
            font-size: 2rem;
        }

        h2 {
            font-size: 1.75rem;
        }

        h3 {
            font-size: 1.5rem;
        }
    }

    /* Print-specific styles */
    @media print {
        body * {
            visibility: hidden;
        }

        .professional-card,
        .professional-card * {
            visibility: visible;
        }

        .professional-card {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
            box-shadow: none;
            border: none;
        }

        .print-btn-container {
            display: none;
        }
    }
    @media(max-width:680px){
        .tmp-aling{
            flex-direction: column;
                margin-bottom: 20px;
        }
    }
    
    .print-logo {
    display: none;
    
}

@media print {
    .print-logo {
        display: block;
        text-align: center;
        margin-bottom: 20px;
        background-color: #fff239; 
        display:flex;
        justify-content:center;
        align-items:center;
    }
    .bg-gradient-to-r h1{
        color:#dd2f42;
        font-size: 1.6rem;
    }
    .print-logo img {
        max-width: 200px;
        height: auto;
    }
}
</style>

<!-- Start -->
<section class="relative md:py-16 py-12 highlight-bg ">
    <div class="container relative">
        <!-- Print Button -->


        <div class="professional-card max-w-5xl mx-auto mt-20">
            <!-- Header -->
            <div class="print-logo">
    <img style="background:'#fff239';" src="assets/images/print_logo.webp" alt="VisaGo Holidays Logo">
</div>
            <div class="bg-gradient-to-r from-[#2c3e50] to-[#dd2f42] text-white p-6 text-center">
                <h1 class="text-2xl md:text-3xl font-bold bg-red-500 ">CHENNAI TO SHIRDI <br > <span>Direct Flight</span></span></h1>
                <p class="mt-2 text-lg">2 Days Spiritual Journey</p>
            </div>

            <div class="p-6 md:p-8">
                <!-- Gallery -->
                <div class="grid grid-cols-1 md:grid-cols-1 gap-4 mb-8">
                    <div>
                        <img src="assets/images/bg/3old.jpg" class="w-full h-full md:h-full object-cover rounded" alt="Shirdi Temple">
                    </div>
                    <!--<div>-->
                    <!--    <img src="./assets/images/tour_place_image/shirdi/1.jpg" class="w-full h-48 md:h-56 object-cover rounded" alt="Sai Baba">-->
                    <!--</div>-->
                    <!--<div>-->
                    <!--    <img src="./assets/images/tour_place_image/shirdi/2.jpg" class="w-full h-48 md:h-56 object-cover rounded" alt="Shirdi View">-->
                    <!--</div>-->
                </div>

                <!-- Highlights -->
                <div class="flex flex-wrap items-center justify-between mb-8 tmp-aling">
                    <div class="flex items-center mb-4 md:mb-0">
                        <i data-feather="map-pin" class="size-5 accent-color mr-2"></i>
                        <span class="font-medium">Shirdi, Maharashtra</span>
                    </div>
                    <div class="flex items-center mb-4 md:mb-0">
                        <i data-feather="clock" class="size-5 accent-color mr-2"></i>
                        <span class="font-medium">2 Days / 1 Night</span>
                    </div>
                    <div class="flex items-center">
                        <i data-feather="star" class="size-5 accent-color mr-2"></i>
                        <span class="font-medium">VIP Darshan Included</span>
                    </div>
                </div>

                <!-- Price -->
                <div class="text-center my-8">
                    <div>
                        <div class="secondary-color">Starting from</div>
                    <div class="price-tag text-xl mt-2">
                        ₹18,000 -  ₹23,000 <span class="text-sm font-normal">PER PERSON</span>
                    </div>
                        </div>
                </div>

                <hr class="my-8 border-t border-gray-200">

                <!-- Itinerary -->
                <div class="mb-10">
                    <h2 class="text-xl md:text-2xl font-bold mb-6 text-center primary-color border-b border-accent pb-2 inline-block ">Tour Itinerary</h2>

                    <div class="itinerary-day">
                        <h3 class="font-bold text-lg md:text-xl mb-3 primary-color">DAY 1: CHENNAI TO SHIRDI</h3>
                        <ul class="space-y-3">
                            <li class="flex items-start">
                                <span class="time-badge mr-3">02:10 PM</span>
                                <span>Departure Chennai to Shirdi by flight</span>
                            </li>
                            <li class="flex items-start">
                                <span class="time-badge mr-3">03:50 PM</span>
                                <span>Arrive Shirdi - Pickup and proceed to hotel - Check in - Fresh up</span>
                            </li>
                            <li class="flex items-start">
                                <span class="time-badge mr-3">06:30 PM</span>
                                <span>Darshan of Shri Sai Baba Samadhi Mandir, Sree Chavadi, Dwarka Mai</span>
                            </li>
                        </ul>
                    </div>

                    <div class="itinerary-day">
                        <h3 class="font-bold text-lg md:text-xl mb-3 primary-color">DAY 2: SHIRDI TO CHENNAI</h3>
                        <ul class="space-y-3">
                            <li class="flex items-start">
                                <span class="time-badge mr-3">06:00 AM</span>
                                <span>Darshan of Shri Sai Baba (Optional)</span>
                            </li>
                            <li class="flex items-start">
                                <span class="time-badge mr-3">08:00 AM</span>
                                <span>Check out - Visit Kandoba Temple - Proceed to Shanishignapur - Darshan</span>
                            </li>
                            <li class="flex items-start">
                                <span class="time-badge mr-3">02:00 PM</span>
                                <span>Drop at Airport</span>
                            </li>
                            <li class="flex items-start">
                                <span class="time-badge mr-3">04:10 PM</span>
                                <span>Departure Shirdi to Chennai</span>
                            </li>
                        </ul>
                    </div>

                    <p class="text-center mt-6 text-lg font-medium accent-color mb-5">Tour Ends With Shri Sai Baba's Blessings</p>
                </div>

                <hr class="my-8 border-t border-gray-200">

                <!-- Inclusions/Exclusions -->
                <div class="grid md:grid-cols-2 grid-cols-1 gap-8 mb-10">
                    <div>
                        <h3 class="text-xl font-bold mb-4 primary-color border-b border-accent pb-2 inline-block">Inclusions</h3>
                        <ul class="inclusion-list space-y-3">
                            <li>Both way airfare (Chennai - Shirdi - Chennai)</li>
                            <li>AC transportation for pickup and drop to airport</li>
                            <li>AC accommodation for one night stay at Shirdi</li>
                            <li>Food (1 Breakfast, 1 Lunch, 1 Dinner)</li>
                            <li>VIP Darshan pass once per person</li>
                        </ul>
                    </div>

                    <div>
                        <h3 class="text-xl font-bold mb-4 primary-color border-b border-accent pb-2 inline-block">Exclusions</h3>
                        <ul class="exclusion-list space-y-3">
                            <li>Expenses other than mentioned</li>
                            <li>Travel insurance</li>
                            <li>Laundry services</li>
                            <li>Mineral water/beverages</li>
                            <li>Any other items not mentioned in inclusions</li>
                        </ul>
                    </div>
                </div>

                <!-- Cancellation Policy -->
                <div class="mb-10">
                    <h3 class="text-xl md:text-2xl font-bold mb-6 text-center primary-color border-b border-accent pb-2 inline-block">Cancellation Policy</h3>
                    <table class="policy-table">
                        <tr>
                            <th>Cancellation Period</th>
                            <th>Charges</th>
                        </tr>
                        <tr>
                            <td>20 Days in Advance</td>
                            <td>20% of package cost</td>
                        </tr>
                        <tr>
                            <td>10 Days in Advance</td>
                            <td>50% of package cost</td>
                        </tr>
                        <tr>
                            <td>8 Days in Advance</td>
                            <td>75% of package cost</td>
                        </tr>
                        <tr>
                            <td>Less than 8 Days</td>
                            <td>100% of package cost</td>
                        </tr>
                    </table>

                    <div class="mt-6 bg-blue-50 p-4 rounded border-l-4 border-blue-400">
                        <p class="font-semibold text-blue-800">Important Notes:</p>
                        <ul class="list-disc pl-5 mt-2 space-y-1 text-blue-700">
                            <li>Flight cancellations by airlines will incur ₹1800/person as processing fees</li>
                            <li>Darshan passes once obtained are non-refundable</li>
                        </ul>
                    </div>
                </div>
                <div class="print-btn-container">
                    <button onclick="window.print()" class="print-btn">
                        Download Package Details
                    </button>
                </div>

                <!-- Contact -->
                <div class="contact-card ">
                    <h3 class="text-xl md:text-2xl font-bold mb-2 text-center text-red-500">Ready for Your Spiritual Journey?</h3>
                    <p class="mb-6 text-center secondary-color">Let us handle everything for your perfect pilgrimage</p>

                    <div class="flex flex-col items-center">
                        <div class="mb-4 text-center">
                            <p class="text-lg font-medium">Contact VisaGo Holidays</p>
                            <p class="text-sm mt-1">044-2224 4343</p>
                            <p class="text-sm mt-1">+91-7448 711 911</p>
                            <p class="text-sm mt-1">+91-7448 511 911</p>
                        </div>
                        <div class="flex mt-4">
                                            <i data-feather="map-pin" class="size-4 text-red-500 me-2 mt-1"></i>
                                            <div class="">
                                                <p class="text-center">No 59/26, G-2,  <br> Balaji Srinivas Apartments, <br> 1st Main Road, Nanganallur, <br>Chennai – 600 061.</p>
                                            </div>
                                        </div>
                                        <a href="https://visagoholidays.in"><span class="text-red-500">Website</span>: visagoholidays.in</a>
                    </div>
                    <p class="mt-6 text-sm text-center secondary-color">With Best Regards,<br>VisaGo Holidays ®</p>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- End -->

<script>
    // Print functionality
    function printContent() {
        window.print();
    }
</script>

<?php include "./assets/layouts/Footer.php" ?>