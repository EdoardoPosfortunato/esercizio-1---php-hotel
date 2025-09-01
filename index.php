<?php
$hotels = [

    [
        'name' => 'Hotel Belvedere',
        'description' => 'Hotel Belvedere Descrizione',
        'parking' => true,
        'vote' => 4,
        'distance_to_center' => 10.4
    ],
    [
        'name' => 'Hotel Futuro',
        'description' => 'Hotel Futuro Descrizione',
        'parking' => true,
        'vote' => 2,
        'distance_to_center' => 2
    ],
    [
        'name' => 'Hotel Rivamare',
        'description' => 'Hotel Rivamare Descrizione',
        'parking' => false,
        'vote' => 1,
        'distance_to_center' => 1
    ],
    [
        'name' => 'Hotel Bellavista',
        'description' => 'Hotel Bellavista Descrizione',
        'parking' => false,
        'vote' => 5,
        'distance_to_center' => 5.5
    ],
    [
        'name' => 'Hotel Milano',
        'description' => 'Hotel Milano Descrizione',
        'parking' => true,
        'vote' => 2,
        'distance_to_center' => 50
    ],

];

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <h1 class="bs-danger">PHP Hotel</h1>


    <form action="./index.php" method="GET" class="my-4 container p-3 border rounded shadow-sm bg-light">

        <div class="row justify-content-center">

            <div class="col-md-4 mb-3">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="parking" id="parking">
                    <label class="form-check-label" for="parking">
                        Parcheggio
                    </label>
                </div>
            </div>

            <div class="col-md-4 mb-3">
                <label for="vote" class="form-label">Voto minimo</label>
                <input type="number" min="1" max="5" name="vote" id="vote" class="form-control" placeholder="da 1 a 5">
            </div>

            <div class="col-12 mt-3 text-center">
                <button type="submit" class="btn btn-primary">Filtra</button>
            </div>
        </div>

    </form>


    <?php

    $parking = $_GET['parking'] ?? null;

    $vote = $_GET['vote'] ?? null;

    if ($parking != null || $vote != null) {

        foreach ($hotels as $hotel) {

            if (
                ($parking === null || $hotel['parking'] === true)
                && ($vote === null || $hotel['vote'] >= (int) $vote)
            ) {

                echo "<div class='card mb-3 container'>";

                foreach ($hotel as $key => $value) {
                    if ($key === "name") {
                        echo "<h3 class='primary my-3'>" . $value . "<br></h3>";
                    } else {
                        if ($key === "parking") {
                            $value = $value ? 'Sì' : 'No';
                        }
                        echo "<p class='primary'>" . $key . ': ' . $value . "<br></p>";
                    }
                }

                echo "</div>";
            }


            echo "</div>";

        }

    } else {

        foreach ($hotels as $hotel) {

            echo "<div class='card mb-3 container'>";

            foreach ($hotel as $key => $value) {

                if ($key === "name") {
                    echo "<h3 class='primary my-3'>" . $value . "<br></h3>";

                } else {

                    if ($key === "parking") {

                        $value = $value ? 'Sì' : 'No';

                    }

                    echo "<p class='primary'>" . $key . ': ' . $value . "<br></p>";
                }
            }

            echo "</div>";

        }
    }

    ?>
</body>

</html>