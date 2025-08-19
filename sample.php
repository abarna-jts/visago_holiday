<?php include "./assets/layouts/Header.php" ?>
<?php include "./assets/layouts/Navbar.php" ?>

<main>
    <!-- Hero Section -->
    <section class="relative table w-full items-center py-36 bg-[url('./assets/images/bg/paymentbanner.png')] bg-top bg-no-repeat bg-cover" style="background-image: url(./assets/images/bg/paymentbanner.png);height:75vh;">
        <!-- Purple overlay -->
        <!-- <div class="absolute inset-0" style="background-color: rgb(68 68 68 / 56%);"></div> -->

        <div class="container relative">
            <div class="grid grid-cols-1 pb-8 text-center mt-10">
                <h1 class="text-4xl md:text-6xl text-white leading-normal tracking-wider font-semibold berkshire-swash-regular">Payment Option</h1>
            </div>
        </div>
    </section>
    


    <!-- Payment Section -->
    <section class="relative lg:py-24 py-16">
        <div class="container">
            <div class="grid md:grid-cols-12 grid-cols-1 items-center gap-6">

                <!-- Payment Image -->
                <div class="lg:col-span-6 md:col-span-6">
                    <img src="assets/images/paymentoption.jpeg" class="mx-auto rounded-lg shadow-lg" style="width: 350px; height:auto" alt="Payment Methods">
                </div>

                <!-- Payment Info -->
                <div class="lg:col-span-6 md:col-span-6" style="border: 1px solid #0758a9;border-radius:7px;">
                    <div class="bg-white dark:bg-slate-900 rounded-md shadow-lg p-6">
                        <h3 class="mb-6 text-2xl leading-normal text-center" style="font-weight: 600;">
                            Complete Your <span class="text-red-500">Payment</span>
                        </h3>

                        <p class="text-gray-700 dark:text-gray-300 text-center mb-6">
                            Please use the following details to complete your booking payment securely.
                        </p>

                        <div class="space-y-4">
                            <div>
                                <h4 class="font-bold text-lg">Bank Transfer</h4>
                                <p>Account Name: <b>VISAGO HOLIDAYS</b></p>
                                <p>Bank Name: <b>Axis Bank</b></p>
                                <p>Account No: <b>924020019085480</b></p>
                                <p>Account Type: <b>Current Account </b></p>
                                <p>IFSC Code: <b>UTIB0000486</b></p>
                                <p>Branch: <b>Nanganallur</b></p>
                            </div>
                        </div>

                        <div class="text-center mt-6">
                            <a href="contact.php" class="bg-red-500 hover:bg-red-700 text-white px-6 py-3 rounded-md">Contact Us</a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>
</main>

<?php include "./assets/layouts/Footer.php" ?>