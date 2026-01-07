<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task Board</title>
    <link rel="stylesheet" href="./styles/index.css">
</head>
<body>
    <!-- HEADER -->
    <?php include 'components/header.php'; ?>

    <!-- CONTENT -->
    <div class="boxes">
        <div class="box-pending">
            <p>pendiente</p>
        </div>

        <div class="box-process">
            <p>proceso</p>
        </div>

        <div class="box-completed">
            <p>completado</p>
        </div>

    </div>

    <!-- FOOTER -->
    <?php include 'components/footer.php'; ?>
</body>
</html>