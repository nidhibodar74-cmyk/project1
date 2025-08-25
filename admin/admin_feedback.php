<?php
include 'db.php';
$result = $conn->query("SELECT * FROM feedback ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Feedback Received - Admin</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #fff0f5;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 1000px;
            margin: 40px auto;
            padding: 20px;
            background: #ffffff;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        h2 {
            text-align: center;
            color: #e91e63;
            margin-bottom: 30px;
            font-size: 28px;
        }

        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0 10px;
        }

        th, td {
            padding: 14px 18px;
            background: #ffe4ec;
            color: #333;
            text-align: left;
        }

        th {
            background: #f8bbd0;
            font-weight: 600;
            text-transform: uppercase;
            border-top-left-radius: 10px;
            border-top-right-radius: 10px;
        }

        td {
            border-radius: 10px;
        }

        tr:hover td {
            background: #fce1ea;
            transition: 0.3s;
        }

        .stars {
            color: #e91e63;
            font-size: 18px;
        }

        @media (max-width: 768px) {
            .container {
                width: 95%;
                padding: 10px;
            }

            table, thead, tbody, th, td, tr {
                display: block;
            }

            th {
                display: none;
            }

            td {
                position: relative;
                padding-left: 50%;
                margin-bottom: 10px;
                background: #ffe4ec;
                border-radius: 10px;
            }

            td::before {
                position: absolute;
                top: 12px;
                left: 15px;
                font-weight: bold;
                color: #e91e63;
            }

            td:nth-of-type(1)::before { content: "Name"; }
            td:nth-of-type(2)::before { content: "Email"; }
            td:nth-of-type(3)::before { content: "Message"; }
            td:nth-of-type(4)::before { content: "Rating"; }
            td:nth-of-type(5)::before { content: "Date"; }
        }
    </style>
</head>
<body>
    <?php include "header.php"; ?>

    <div class="container">
        <h2>📬 User Feedback</h2>
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Message</th>
                    <th>Rating</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()) { ?>
                    <tr>
                        <td><?= htmlspecialchars($row['name']) ?></td>
                        <td><?= htmlspecialchars($row['email']) ?></td>
                        <td><?= nl2br(htmlspecialchars($row['message'])) ?></td>
                        <td class="stars"><?= str_repeat("★", $row['rating']) ?></td>
                        <td><?= date("d M Y, h:i A", strtotime($row['created_at'])) ?></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

    <?php include "footer.php"; ?>
</body>
</html>
