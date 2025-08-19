<?php include "./assets/layouts/Header.php" ?>
<?php include "./assets/layouts/Navbar.php" ?>

<style>
    .terms-container {
        max-width: 800px;
        margin: 0px auto;
        margin-top: 120px;
        padding: 30px;
        background: #fff;
        box-shadow: 0 0 20px rgba(0,0,0,0.05);
        border-radius: 8px;
        font-family: 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
        line-height: 1.6;
        color: #333;
        padding: 30px;
    }
    
    .terms-header {
        text-align: center;
        margin-bottom: 30px;
        padding-bottom: 15px;
        border-bottom: 2px solid #0577af;
    }
    
    .terms-header h1 {
        color: #2c3e50;
        font-size: 28px;
        font-weight: 600;
        margin-bottom: 10px;
    }
    
    .terms-header p {
        color: #7f8c8d;
        font-size: 16px;
    }
    
    .terms-section {
        margin-bottom: 25px;
    }
    
    .terms-section h2 {
        color: #dd2f42;
        font-size: 20px;
        font-weight: 600;
        margin-bottom: 10px;
    }
    
    .terms-section p, .terms-section ul {
        margin-bottom: 15px;
        font-size: 15px;
    }
    
    .terms-section ul {
        padding-left: 20px;
    }
    
    .terms-section li {
        margin-bottom: 8px;
    }
    
    .contact-info {
        background: #f8f9fa;
        padding: 20px;
        border-radius: 6px;
        margin-top: 30px;
        border-left: 4px solid #16a085;
    }
    
    .contact-info h3 {
        color: #2c3e50;
        margin-bottom: 15px;
        font-size: 18px;
    }
    
    .contact-info p {
        margin-bottom: 5px;
    }
    
    .highlight {
        font-weight: 600;
        color: #2c3e50;
    }
    
    @media (max-width: 768px) {
        .terms-container {
            padding: 20px;
            /* margin: 20px; */
        }
    }
</style>

<div class="terms-container">
    <div class="terms-header">
        <h1>Terms & Conditions</h1>
        <p>Welcome to Visago Holidays. Please read our terms carefully before booking.</p>
    </div>
    
    <div class="terms-section">
        <h2>1. Booking and Payment</h2>
        <ul>
            <li>All bookings are subject to availability and confirmation.</li>
            <li>A deposit of <span class="highlight">30%</span> is required at the time of booking, with the balance due <span class="highlight">15 days</span> before departure.</li>
            <li>Full payment is required for bookings made within <span class="highlight">7 days</span> of departure.</li>
        </ul>
    </div>
    
    <div class="terms-section">
        <h2>2. Cancellations and Refunds</h2>
        <ul>
            <li>Cancellation requests must be made in writing and are subject to our Refund Policy.</li>
            <li>Refunds depend on the cancellation period and the policies of our travel partners.</li>
            <li>No refunds will be processed for no-shows or early departures.</li>
        </ul>
    </div>
    
    <div class="terms-section">
        <h2>3. Travel Documents</h2>
        <p>Travelers are responsible for ensuring they have valid passports, visas, and any other required travel documents. Visago Holidays is not liable for any travel disruptions due to incomplete documentation.</p>
    </div>
    
    <div class="terms-section">
        <h2>4. Travel Insurance</h2>
        <p>We strongly recommend purchasing comprehensive travel insurance to cover cancellations, medical emergencies, and other unforeseen events. Insurance is the sole responsibility of the traveler.</p>
    </div>
    
    <div class="terms-section">
        <h2>5. Changes to Itinerary</h2>
        <p>Visago Holidays reserves the right to alter itineraries due to weather, safety concerns, or other circumstances beyond our control. We will notify you of any significant changes as soon as possible.</p>
    </div>
    
    <div class="terms-section">
        <h2>6. Liability</h2>
        <p>Visago Holidays acts only as an agent for airlines, hotels, and other service providers. We are not liable for injury, loss, or damage resulting from acts or defaults of these suppliers. We are not responsible for delays, cancellations, or other interruptions caused by force majeure events (natural disasters, strikes, pandemics, etc.).</p>
    </div>
    
    <div class="terms-section">
        <h2>7. Health and Safety</h2>
        <ul>
            <li>Travelers must meet the health and safety requirements of their destination.</li>
            <li>Any special medical or dietary needs must be communicated to us in advance.</li>
            <li>COVID-19 protocols of the destination must be strictly followed.</li>
        </ul>
    </div>
    
    <div class="terms-section">
        <h2>8. Conduct</h2>
        <p>Travelers are expected to behave respectfully and follow local laws and customs. Visago Holidays reserves the right to terminate services without refund for any disruptive or illegal behavior.</p>
    </div>
    
    <div class="terms-section">
        <h2>9. Complaints</h2>
        <ul>
            <li>Any complaints must be reported during the trip to allow us to resolve issues promptly.</li>
            <li>Formal complaints must be submitted in writing within <span class="highlight">15 days</span> of trip completion.</li>
        </ul>
    </div>
    
    <div class="terms-section">
        <h2>10. Governing Law</h2>
        <p>These terms and conditions are governed by the laws of India and subject to the jurisdiction of courts in Chennai.</p>
    </div>
    
    <div class="contact-info">
        <h3>Contact Us</h3>
        <p>If you have any questions about these Terms & Conditions, please contact us at:</p>
        <p><strong>Visago Holidays</strong></p>
        <p>No 26/59, G-2, Balaji Srinivas Apartments,</p>
        <p>1st main road, Nanganallur,</p>
        <p>Chennai – 600 061.</p>
        <p>Email: <a href="mailto:travel@visago.co.in">travel@visago.co.in</a></p>
        <p>Phone: <a href="tel:7448711911">7448711911</a></p>
    </div>
    
    <div class="terms-section" style="text-align: center; margin-top: 30px;">
        <p>Thank you for choosing <strong>Visago Holidays</strong> as your Travel Partner. We look forward to providing you with an unforgettable travel experience!</p>
    </div>
</div>

<?php include "./assets/layouts/Footer.php" ?>