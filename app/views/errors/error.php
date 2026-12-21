<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Error <?= (int) $code ?> - FIX IT</title>
</head>
<body>
    <main>
        <h1>Error <?= (int) $code ?></h1>
        <p><?= e($message) ?></p>
    </main>
</body>
</html>
