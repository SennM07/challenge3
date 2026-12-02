<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>

    <?php require __DIR__ . '/../header.php'; ?>


    <div class="wrapper">

        <h1>games</h1>

        <main>
            <form action="/app/http/controllers/gamescontroller.php" method="POST">

                <div class="formgroup">
                    <label for="name">type game</label>
                    <input type="text" id="name" name="name">
                </div>
                <div class="formgroup">
                    <label for="platform">platform</label>
                    <input type="text" id="platform" name="platform">
                </div>

                <div class="formgroup">
                    <label for="genre">genre</label>
                    <input type="text" id="genre" name="genre">
                </div>

                <div class="formgroup">
                    <label for="jaar">release jaar</label>
                    <input type="text" id="jaar" name="jaar">
                </div>

                <div class="formgroup">
                    <label for="status">status</label>
                    <input type="text" id="status" name="status">
                </div>

                <div class="formgroup">
                    <label for="beoordeling">beoordeling</label>
                    <input type="text" id="beoordeling" name="beoordeling">
                </div>
                <input type="submit">


            </form>
        </main>
    </div>
    </div>
</body>

</html>