<!DOCTYPE html>
<html>
<head>
    <title>Feedback - Beauty Emporium</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #fff0f5;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .form-box {
            background: #ffffff;
            border: 1px solid #f8bbd0;
            padding: 40px 35px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(233, 30, 99, 0.15);
            width: 100%;
            max-width: 420px;
            animation: fadeIn 0.5s ease-in-out;
        }

        .form-box h2 {
            text-align: center;
            color: #e91e63;
            margin-bottom: 25px;
            font-size: 26px;
        }

        .form-box input,
        .form-box textarea {
            width: 100%;
            padding: 12px 15px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 10px;
            outline: none;
            font-size: 15px;
            transition: border 0.3s;
        }

        .form-box input:focus,
        .form-box textarea:focus {
            border-color: #e91e63;
        }

        .form-box button {
            width: 100%;
            padding: 12px;
            background: #e91e63;
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            cursor: pointer;
            transition: background 0.3s;
        }

        .form-box button:hover {
            background: #d81b60;
        }

        .star-rating {
            display: flex;
            justify-content: center;
            gap: 8px;
            margin: 15px 0 25px;
            flex-direction: row-reverse;
        }

        .star-rating input {
            display: none;
        }

        .star-rating label {
            font-size: 50px;
            color: #ccc;
            cursor: pointer;
            transition: color 0.3s;
        }

        .star-rating input:checked ~ label,
        .star-rating label:hover,
        .star-rating label:hover ~ label {
            color:rgb(229, 78, 129);
        }

        .back-link {
            text-align: center;
            margin-top: 20px;
        }

        .back-link a {
            text-decoration: none;
            color: #e91e63;
            font-weight: bold;
            font-size: 15px;
        }

        .back-link a:hover {
            text-decoration: underline;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @media (max-width: 500px) {
            .form-box {
                padding: 30px 25px;
                width: 90%;
            }
        }
    </style>
</head>
<body>
    <div class="form-box">
        <h2>💬 Send Us Feedback</h2>
        <form action="submit_feedback.php" method="POST">
            <input type="text" name="name" placeholder="Your Name" required>
            <input type="email" name="email" placeholder="Your Email" required>
            <textarea name="message" placeholder="Your Message" rows="5" required></textarea>

            <div class="star-rating">
                <input type="radio" name="rating" value="5" id="rate-5" required>
                <label for="rate-5" title="5 stars">★</label>
                <input type="radio" name="rating" value="4" id="rate-4">
                <label for="rate-4" title="4 stars">★</label>
                <input type="radio" name="rating" value="3" id="rate-3">
                <label for="rate-3" title="3 stars">★</label>
                <input type="radio" name="rating" value="2" id="rate-2">
                <label for="rate-2" title="2 stars">★</label>
                <input type="radio" name="rating" value="1" id="rate-1">
                <label for="rate-1" title="1 star">★</label>
            </div>

            <button type="submit">Send Feedback</button>
        </form>
        <div class="back-link">
            <a href="dashboard.php">← Back to Home</a>
        </div>
    </div>
</body>
</html>
