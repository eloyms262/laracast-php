<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task List</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            padding: 40px;
        }

        h1 {
            font-size: 26px;
            margin-bottom: 20px;
        }

        ul {
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            max-width: 400px;
            list-style: none;
        }

        li {
            padding: 8px 0;
            font-size: 18px;
            border-bottom: 1px solid #eee;
        }

        li:last-child {
            border-bottom: none;
        }

        strike {
            color: #888;
        }
    </style>
</head>

<body>

    <h1>My Tasks</h1>

    <ul>
        <?php foreach ($tasks as $task): ?>
            <li><?= $task->description ?></li>
        <?php endforeach; ?>
    </ul>

</body>

</html>