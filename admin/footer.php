<!-- admin_footer.php -->
    

<!-- admin_footer.php -->
<style>
    .admin-footer {
        background: linear-gradient(90deg,rgb(232, 93, 144),rgb(237, 72, 127));
        color: white;
        padding: 30px 20px;
        font-family: 'Segoe UI', sans-serif;
        margin-top: 40px;
        box-shadow: 0 -2px 10px rgba(0,0,0,0.1);
    }

    .footer-container {
        display: flex;
        justify-content: space-between;
        flex-wrap: wrap;
        max-width: 1200px;
        margin: auto;
    }

    .footer-column {
        flex: 1 1 200px;
        margin: 10px;
    }

    .footer-column h4 {
        font-size: 18px;
        margin-bottom: 10px;
        border-bottom: 2px solid #ffebee;
        padding-bottom: 5px;
    }

    .footer-column ul {
        list-style: none;
        padding: 0;
    }

    .footer-column ul li {
        margin-bottom: 8px;
        font-size: 14px;
    }

    .footer-column ul li a {
        color: white;
        text-decoration: none;
    }

    .footer-column ul li a:hover {
        text-decoration: underline;
        color: #ffccdc;
    }

    .footer-bottom {
        text-align: center;
        margin-top: 20px;
        font-size: 13px;
        color: #fcdde7;
    }

    @media (max-width: 768px) {
        .footer-container {
            flex-direction: column;
            align-items: center;
            text-align: center;
        }

        .footer-column {
            margin-bottom: 20px;
        }
    }
</style>

<div class="admin-footer">
    <div class="footer-container">
        <div class="footer-column">
            <h4>Beauty Emporium</h4>
            <p>Your trusted platform for all things beauty. We help manage products, orders, and customer joy from one elegant admin panel.</p>
        </div>
        <div class="footer-column">
            <h4>Quick Links</h4>
            <ul>
                <li><a href="admin_dashboard.php">Dashboard</a></li>
                <li><a href="add_product.php">Add Product</a></li>
                <li><a href="view_product.php">Manage Products</a></li>
            </ul>
        </div>
        <div class="footer-column">
            <h4>Support</h4>
            <ul>
                <li><a href="#">Admin Help Center</a></li>
                <li><a href="#">FAQs</a></li>
                <li><a href="admin_logout.php">Logout</a></li>
            </ul>
        </div>
    </div>
    <div class="footer-bottom">
        &copy; <?= date('Y') ?> Beauty Emporium Admin. All rights reserved.
    </div>
</div>
