<?php
include "connection.php";
mysqli_select_db($connection, "Website_db");

$sql = "SELECT Num, name, email, message, submitted_at FROM Message ORDER BY Num DESC";
$res = mysqli_query($connection, $sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Messages</title>
    <style>
        table { border-collapse: collapse; width: 100%; font-family: Arial, sans-serif; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; vertical-align: top; }
        th { background: #f4f4f4; }
    </style>
</head>
<body>
    <h2>Submitted Messages</h2>
    <p><a href="contact.html">Back to contact form</a></p>

    <?php if ($res && mysqli_num_rows($res) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Message</th>
                    <th>Submitted At</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($res)): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['Num'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars($row['email'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo nl2br(htmlspecialchars($row['message'], ENT_QUOTES, 'UTF-8')); ?></td>
                        <td><?php echo htmlspecialchars($row['submitted_at'], ENT_QUOTES, 'UTF-8'); ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php elseif (!$res): ?>
        <p>Error loading messages: <?php echo htmlspecialchars(mysqli_error($connection), ENT_QUOTES, 'UTF-8'); ?></p>
    <?php else: ?>
        <p>No messages yet.</p>
    <?php endif; ?>

    <?php
    if ($res) {
        mysqli_free_result($res);
    }
    mysqli_close($connection);
    ?>
</body>
</html>
