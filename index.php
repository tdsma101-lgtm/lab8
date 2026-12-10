
<?php
$url = "https://lab.vntu.org/api-server/lab8.php?"
     . http_build_query([
         "user" => "student",
         "pass" => "p@ssw0rd"
     ]);

$json = @file_get_contents($url);
if ($json === false) {
    $json = file_get_contents(__DIR__ . "/data.json");
    echo "<p>API недоступний. Використовуються тестові дані.</p>";
}
$data = $json !== false ? json_decode($json, true) : null;

$people = [];

function collectPeople($data, &$people) {
    if (!is_array($data)) {
        return;
    }

    $nested = false;

    foreach ($data as $value) {
        if (is_array($value)) {
            $nested = true;
            collectPeople($value, $people);
        }
    }

    if (!$nested && !array_is_list($data)) {
        $people[] = $data;
    }
}

collectPeople($data, $people);

$columns = [];

foreach ($people as $person) {
    $columns = array_unique(
        array_merge($columns, array_keys($person))
    );
}

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Лабораторна робота №8</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #e8eef5;
            text-align: center;
            padding: 30px;
        }

        table {
            border-collapse: collapse;
            width: 90%;
            margin: 25px auto;
            background: white;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 12px;
        }

        th {
            background: #2563eb;
            color: white;
        }

        tr:nth-child(even) {
            background: #f1f5f9;
        }

        button {
            background: #2563eb;
            color: white;
            padding: 12px 25px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }
    </style>
</head>

<body>

<h1>Лабораторна робота №8</h1>
<h2>Використання REST API та JSON</h2>

<button onclick="location.reload()">
    Оновити дані
</button>

<?php if ($json === false): ?>

    <p>Помилка підключення до API.</p>

<?php elseif (empty($people)): ?>

    <p>Не вдалося отримати записи.</p>

<?php else: ?>

    <p>Отримано записів: <?= count($people) ?></p>

    <table>
        <tr>
            <th>№</th>

            <?php foreach ($columns as $column): ?>
                <th><?= e($column) ?></th>
            <?php endforeach; ?>
        </tr>

        <?php foreach ($people as $i => $person): ?>
            <tr>
                <td><?= $i + 1 ?></td>

                <?php foreach ($columns as $column): ?>
                    <td><?= e($person[$column] ?? "") ?></td>
                <?php endforeach; ?>
            </tr>
        <?php endforeach; ?>
    </table>

<?php endif; ?>

</body>
</html>
