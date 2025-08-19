<?php include "./assets/layouts/Header.php" ?>
<?php include "./assets/layouts/Navbar.php" ?>

<style>
    .card {
        position: relative;
        width: min(900px, 92vw);
        min-height: 220px;
        background: #fff;
        border-radius: 18px;
        box-shadow: 0 20px 50px rgba(0, 0, 0, .12);
        display: flex;
        grid-template-columns: 220px 1fr 20px;
        gap: 28px;
        padding: 28px 34px;
        align-items: center;
        overflow: visible;
        /* allow child elements to overflow */
    }

    /* Thumb will overlap card */
    .thumb {
        position: absolute;
        top: 50%;
        left: -100px;
        /* move outside left */
        transform: translateY(-50%);
        width: 330px;
        height: auto;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 14px 28px rgba(0, 0, 0, .15), 0 10px 18px rgba(0, 0, 0, .08);
        background: #fff;
    }

    .thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .content {
        align-self: start;
        padding-top: 8px;
        margin-left: 28%;
        /* give space for thumb */
    }

    .date {
        font-size: .82rem;
        color: var(--muted);
        margin-bottom: 8px;
    }

    .btn {
        display: inline-block;
        border: 0;
        padding: 10px 20px;
        border-radius: 999px;
        background: linear-gradient(145deg, #ff8333, #ff4747);
        color: #fff;
        font-weight: 600;
        letter-spacing: .3px;
        text-decoration: none;
        box-shadow: 0 10px 20px rgba(243, 58, 58, .25);
        transition: transform .15s ease, box-shadow .2s ease, filter .2s ease;
    }

    .btn:hover {
        transform: translateY(-1px);
        filter: saturate(1.05);
    }

    .btn:active {
        transform: translateY(0);
        box-shadow: 0 6px 14px rgba(243, 58, 58, .2);
    }

    .scroll-indicator {
        width: 6px;
        height: 110px;
        background: linear-gradient(180deg, #ededed, #f7f7f7);
        border-radius: 999px;
        position: relative;
        margin-left: auto;
    }

    .scroll-indicator::after {
        content: "";
        position: absolute;
        left: 50%;
        transform: translateX(-50%);
        top: 46%;
        width: 12px;
        height: 12px;
        border-radius: 50%;
        background: #ff4b4b;
        box-shadow: 0 6px 14px rgba(243, 58, 58, .35);
    }

    .card:before {
        content: "";
        position: absolute;
        left: 22px;
        bottom: -10px;
        width: 120px;
        height: 24px;
        background: var(--card);
        border-radius: 0 0 calc(var(--radius) + 6px) calc(var(--radius) + 6px);
        box-shadow: var(--shadow);
        filter: blur(.2px);
    }

    @media (max-width: 780px) {
        .card {
            display: block;
            padding: 22px;
        }

        .relative{
            padding: 15px 0px !important;
        }

        .thumb {
            position: relative;
            top: auto;
            left: auto;
            transform: none;
            margin-bottom: 16px;
        }

        .content {
            margin-left: 0;
        }

        .scroll-indicator {
            display: none;
        }

        p {
            max-width: unset;
        }
        h1{
                margin-top: 76px;
        }
    }
</style>

<main>
    <!-- Hero Section -->
    <section class="relative table w-full items-center py-36 bg-[url('./assets/images/bg/pb-1.jpg')] bg-top bg-no-repeat bg-cover" style="background-image: url(./assets/images/bg/pb-1.jpg);height:75vh;">
        <!-- Purple overlay -->
        <!-- <div class="absolute inset-0" style="background-color: rgb(68 68 68 / 56%);"></div> -->

        <div class="container relative">
            <div class="grid grid-cols-1 pb-8 text-center mt-10">
                <h1 class="text-4xl md:text-6xl text-white leading-normal tracking-wider font-semibold berkshire-swash-regular" style="font-size: 2.5rem;">Payment Option</h1>
            </div>
        </div>
    </section>


    <!-- Payment Section -->
    <section class="relative lg:py-24 py-16 my-5" style="margin: 30px 0px;">
        <div class="container">
            <div class="row flex items-center justify-center">
                <article class="card">
                    <div class="thumb">
                        <img src="assets/images/paymentoption.jpeg" alt="Card Image">
                    </div>

                    <div class="content">
                        <div class="lg:col-span-6 md:col-span-6" style="border-radius:7px;">
                            <div class="bg-white dark:bg-slate-900 rounded-md">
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

                    <div class="scroll-indicator" aria-hidden="true"></div>
                </article>
            </div>

        </div>
        </div>
    </section>
</main>

<?php include "./assets/layouts/Footer.php" ?>