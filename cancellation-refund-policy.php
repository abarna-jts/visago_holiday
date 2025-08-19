<?php include "./assets/layouts/Header.php" ?>
<?php include "./assets/layouts/Navbar.php" ?>

<style>
    .policy-container {
        max-width: 800px;
        margin: 0px auto;
        margin-top: 120px;
        background: #fff;
        box-shadow: 0 0 20px rgba(0,0,0,0.05);
        border-radius: 8px;
        font-family: 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
        line-height: 1.6;
        color: #333;
        padding: 30px;
    }
    
    .policy-header {
        text-align: center;
        margin-bottom: 30px;
        padding-bottom: 15px;
        border-bottom: 2px solid #16a085;
    }
    
    .policy-header h1 {
        color: #2c3e50;
        font-size: 28px;
        font-weight: 600;
        margin-bottom: 10px;
    }
    
    .policy-header p {
        color: #7f8c8d;
        font-size: 16px;
    }
    
    .policy-section {
        margin-bottom: 25px;
    }
    
    .policy-section h2 {
        color: #dd2f42;
        font-size: 20px;
        font-weight: 600;
        margin-bottom: 10px;
    }
    
    .policy-section p, .policy-section ul {
        margin-bottom: 15px;
        font-size: 15px;
    }
    
    .policy-section ul {
        padding-left: 20px;
    }
    
    .policy-section li {
        margin-bottom: 8px;
    }
    
    .non-refundable {
        background: #fff8f8;
        padding: 15px;
        border-left: 4px solid #e74c3c;
        margin: 20px 0;
        border-radius: 0 4px 4px 0;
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
    
    .note-box {
        background: #f0f7ff;
        padding: 15px;
        border-left: 4px solid #3498db;
        margin: 20px 0;
        border-radius: 0 4px 4px 0;
    }
    
    @media (max-width: 768px) {
        .policy-container {
            padding: 20px;
            margin: 20px;
        }
    }
</style>

<div class="policy-container">
    <div class="policy-header">
        <h1>Cancellation & Refund Policy</h1>
        <p>Thank you for choosing Visago Holidays as your Travel Partner</p>
    </div>
    
    <div class="policy-section">
        <p>We value your trust in our services and strive to provide exceptional travel experiences. If you need to cancel or modify your booking, please review our refund policy below.</p>
    </div>
    
    <div class="policy-section">
        <h2>1. Cancellations and Refunds</h2>
        <ul>
            <li>Cancellation requests must be made at least <span class="highlight">15 days</span> before the scheduled departure date.</li>
            <li>Refund eligibility depends on the type of booking and the policies of our travel partners (airlines, hotels, tour operators).</li>
            <li>Non-refundable bookings or tickets will not be eligible for refunds.</li>
            <li>Proof of purchase or booking confirmation is required for all refund requests.</li>
        </ul>
    </div>
    
    <div class="policy-section">
        <h2>2. Non-Refundable Services</h2>
        <div class="non-refundable">
            <p>The following services are non-refundable:</p>
            <ul>
                <li>Promotional or discounted packages</li>
                <li>Last-minute bookings (within 7 days of departure)</li>
                <li>Visa processing fees</li>
                <li>Travel insurance premiums</li>
                <li>Service charges and convenience fees</li>
            </ul>
        </div>
    </div>
    
    <div class="policy-section">
        <h2>3. Refund Process</h2>
        <ul>
            <li>Once we receive your cancellation request, we will review it and notify you of the status of your refund.</li>
            <li>If approved, your refund will be processed to your original method of payment within <span class="highlight">7-10 business days</span>.</li>
            <li>Service fees and administrative charges are non-refundable.</li>
        </ul>
    </div>
    
    <div class="policy-section">
        <h2>4. Changes to Bookings</h2>
        <ul>
            <li>Changes to bookings may incur additional charges depending on the policies of airlines, hotels, and other travel partners.</li>
            <li>Please contact us at <a href="mailto:travel@visago.co.in">travel@visago.co.in</a> or <a href="tel:7448711911">7448711911</a> to request changes to your booking.</li>
        </ul>
    </div>
    
    <div class="policy-section">
        <h2>5. No-Show Policy</h2>
        <p>Failure to show up for a booked trip without prior notice will result in forfeiture of the entire booking amount.</p>
    </div>
    
    <div class="policy-section">
        <h2>6. Late or Missing Refunds</h2>
        <div class="note-box">
            <ul>
                <li>If you haven't received a refund yet, first check your bank account again.</li>
                <li>Then contact your credit card company; it may take some time before your refund is officially posted.</li>
                <li>If you've done all of this and still have not received your refund, please contact us immediately.</li>
            </ul>
        </div>
    </div>
    
    <div class="contact-info">
        <h3>Contact Us</h3>
        <p>If you have any questions about our refund policy, please contact us at:</p>
        <p><strong>Visago Holidays</strong></p>
        <p>No 26/59, G-2, Balaji Srinivas Apartments,</p>
        <p>1st main road, Nanganallur,</p>
        <p>Chennai – 600 061.</p>
        <p>Email: <a href="mailto:travel@visago.co.in">travel@visago.co.in</a></p>
        <p>Phone: <a href="tel:7448711911">7448711911</a></p>
    </div>
    
    <div class="policy-section" style="text-align: center; margin-top: 30px;">
        <p>We appreciate your business and look forward to serving you again!</p>
    </div>
</div>

<?php include "./assets/layouts/Footer.php" ?>