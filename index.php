<?php
// Connect to my jobsite database using db.php.
require __DIR__ . '/db.php';

$error = '';
// Process the form when someone clicks Submit Request.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $jobsite = trim($_POST['jobsite'] ?? '');
    $floor = trim($_POST['floor'] ?? '');
    $category = trim($_POST['work_category'] ?? '');
    $description = trim($_POST['work_description'] ?? '');

    if ($jobsite === '' || $floor === '' || $category === '' || $description === '') {
        $error = 'Please fill in all four fields.';
    } else {
        try {
            $statement = $conn->prepare(
                'INSERT INTO work_requests (jobsite, floor, work_category, work_description)
                 VALUES (?, ?, ?, ?)'
            );

            // The four s letters tell PHP to treat the four form values as strings.
            $statement->bind_param('ssss', $jobsite, $floor, $category, $description);
            $statement->execute();

            header('Location: index.php?saved=1', true, 303);
            exit;
        } catch (mysqli_sql_exception $e) {
            $error = 'The request could not be saved.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>

<style>
    * {
        box-sizing: border-box;
    }

    body {
        max-width: 1000px;
        margin: 40px auto;
        padding: 0 20px;
        background: #eff6ff;
        color: #172554;
        font-family: Arial, sans-serif;
        line-height: 1.5;
    }

    h1 {
        color: #173b78;
        font-size: clamp(1.8rem, 4vw, 2.5rem);
        line-height: 1.2;
    }

    h2 {
        margin-top: 32px;
    }

    /* Give the form a white card and stack the labels above the fields. */
    form {
        max-width: 600px;
        padding: 24px;
        background: #fff;
        border: 1px solid #bfdbfe;
        border-radius: 14px;
    }

    form p {
        margin: 0 0 16px;
    }

    label {
        display: block;
        font-weight: 600;
    }

    input, textarea {
        display: block;
        width: 100%;
        margin-top: 6px;
        padding: 10px 12px;
        border: 1px solid #8eaad0;
        border-radius: 8px;
        color: inherit;
        font: inherit;
    }

    textarea {
        min-height: 90px;
        resize: vertical;
    }

    button {
        padding: 10px 18px;
        border: 0;
        border-radius: 8px;
        background: #1d4ed8;
        color: #fff;
        font: inherit;
        font-weight: bold;
        cursor: pointer;
    }

    button:hover {
        background: #1e40af;
    }

    p[role="status"] {
        padding: 10px 14px;
        border-left: 4px solid #2563eb;
        background: #dbeafe;
    }

    /* Add space between the columns so the requests are easier to scan. */
    table {
        width: 100%;
        border-collapse: collapse;
        background: #fff;
    }

    th, td {
        padding: 12px 14px;
        border-bottom: 1px solid #bfdbfe;
        text-align: left;
        vertical-align: top;
        overflow-wrap: anywhere;
    }

    th {
        background: #dbeafe;
        color: #173b78;
    }

    @media (max-width: 640px) {
        table {
            display: block;
            overflow-x: auto;
        }
    }
</style>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Jobsite Work Request Tracker</title>
</head>
<body>
    <h1>Jobsite Work Request Tracker</h1>

    <?php if ($error !== ''): ?>
        <p role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
    <?php elseif (($_GET['saved'] ?? '') === '1'): ?>
        <p role="status">Work request saved!</p>
    <?php endif; ?>

    <form method="post" action="index.php">
        <p><label>Jobsite <input name="jobsite" maxlength="100" required></label></p>
        <p><label>Floor <input name="floor" maxlength="20" required></label></p>
        <p><label>Work category <input name="work_category" maxlength="50" required></label></p>
        <p><label>Work description <textarea name="work_description" maxlength="500" required></textarea></label></p>
        <button type="submit">Submit Request</button>
    </form>

        <h2>Submitted Requests</h2>

<?php

// Get the saved work requests and show the newest ones first.
$requests = $conn->query(
    'SELECT request_id, jobsite, floor, work_category, work_description, status
     FROM work_requests
     ORDER BY request_id DESC'
);
?>

<?php if ($requests->num_rows === 0): ?>
    <p>No work requests yet.</p>
<?php else: ?>
    <table>
        <thead>
            <tr>
                <th scope="col">Request #</th>
                <th scope="col">Jobsite</th>
                <th scope="col">Floor</th>
                <th scope="col">Category</th>
                <th scope="col">Description</th>
                <th scope="col">Status</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($request = $requests->fetch_assoc()): ?>
                <tr>
                    <td><?= (int) $request['request_id'] ?></td>
                    <td><?= htmlspecialchars($request['jobsite'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($request['floor'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($request['work_category'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($request['work_description'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($request['status'], ENT_QUOTES, 'UTF-8') ?></td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
<?php endif; ?>

</body>
</html>