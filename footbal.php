<!DOCTYPE html>
<html lang="en">
<head>
    <title>footbal chalange</title>
    <style>
table {
    border-collapse: collapse;
    width: 100%; 
    margin-bottom: 20px; 
}
th, td {
    border: 1px solid black;
    padding: 10px; 
    text-align: left; 
}
th {
    background-color:rgb(90, 90, 87); 
}
td {
    background-color: #f0f0f0;
}
tr:hover td{
    background-color:rgb(181, 181, 181);
}
</style>
</head>
<body>
<?php
$uitslagen = [
    ['thuis' => 'Feyenoord', 'uit' => 'FC Twente', 'uitslag' => [1, 2]],
    ['thuis' => 'AZ', 'uit' => 'RKC Waalwijk', 'uitslag' => [1, 3]],
    ['thuis' => 'PEC Zwolle', 'uit' => 'PSV', 'uitslag' => [1, 2]],
    ['thuis' => 'Heracles Almelo', 'uit' => 'Sparta Rotterdam', 'uitslag' => [1, 3]],
    ['thuis' => 'sc Heerenveen', 'uit' => 'Go Ahead Eagles', 'uitslag' => [3, 1]],
    ['thuis' => 'FC Groningen', 'uit' => 'SC Cambuur', 'uitslag' => [2, 3]],
    ['thuis' => 'Vitesse', 'uit' => 'Ajax', 'uitslag' => [2, 2]],
    ['thuis' => 'Willem I', 'uit' => 'FC Utrecht', 'uitslag' => [3, 0]],
    ['thuis' => 'N.E.C.', 'uit' => 'Fortuna Sittard', 'uitslag' => [0, 1]],

    ['thuis' => 'Ajax', 'uit' => 'sc Heerenveen', 'uitslag' => [3, 0]],
    ['thuis' => 'RKC Waalwijk', 'uit' => 'Heracles Almelo', 'uitslag' => [2, 0]],
    ['thuis' => 'Fortuna Sittard', 'uit' => 'Vitesse', 'uitslag' => [1, 2]],
    ['thuis' => 'Sparta Rotterdam', 'uit' => 'PEC Zwolle', 'uitslag' => [2, 0]],
    ['thuis' => 'Go Ahead Eagles', 'uit' => 'Feyenoord', 'uitslag' => [0, 1]],
    ['thuis' => 'SC Cambuur', 'uit' => 'Willem I', 'uitslag' => [1, 1]],
    ['thuis' => 'PSV', 'uit' => 'N.E.C.', 'uitslag' => [3, 2]],
    ['thuis' => 'FC Twente', 'uit' => 'FC Groningen', 'uitslag' => [3, 0]],
    ['thuis' => 'FC Utrecht', 'uit' => 'AZ', 'uitslag' => [2, 2]],

    ['thuis' => 'Feyenoord', 'uit' => 'PSV', 'uitslag' => [2, 3]],
    ['thuis' => 'AZ', 'uit' => 'Ajax', 'uitslag' => [2, 2]],
    ['thuis' => 'Vitesse', 'uit' => 'sc Heerenveen', 'uitslag' => [1, 2]],
    ['thuis' => 'N.E.C.', 'uit' => 'Go Ahead Eagles', 'uitslag' => [1, 0]],
    ['thuis' => 'FC Groningen', 'uit' => 'Sparta Rotterdam', 'uitslag' => [1, 2]],
    ['thuis' => 'PEC Zwolle', 'uit' => 'FC Utrecht', 'uitslag' => [1, 1]],
    ['thuis' => 'Willem I', 'uit' => 'Heracles Almelo', 'uitslag' => [4, 0]],
    ['thuis' => 'FC Twente', 'uit' => 'Fortuna Sittard', 'uitslag' => [1, 2]],
    ['thuis' => 'SC Cambuur', 'uit' => 'RKC Waalwijk ', 'uitslag' => [0, 0]],

    ['thuis' => 'N.E.C.', 'uit' => 'Fortuna Sittard', 'uitslag' => [0, 0]],
    ['thuis' => 'PEC Zwolle', 'uit' => 'Go Ahead Eagles', 'uitslag' => [1, 1]],
    ['thuis' => 'Vitesse', 'uit' => 'FC Groningen', 'uitslag' => [1, 1]]
];

// Initialisatie van lege arrays om punten en gespeelde wedstrijden bij te houden
$punten = [];
$gespeeld = [];

// Loop door alle uitslagen
foreach ($uitslagen as $uitslag) {
    // Identificeer de teams
    $thuis = $uitslag['thuis'];
    $uit = $uitslag['uit'];

    // Controleer of de teams al in de arrays voorkomen
    if (!isset($punten[$thuis])) {
        // Initialisatie van punten en gespeelde wedstrijden voor het thuis team
        $punten[$thuis] = 0;
        $gespeeld[$thuis] = 0;
    }
    if (!isset($punten[$uit])) {
        // Initialisatie van punten en gespeelde wedstrijden voor het uit team
        $punten[$uit] = 0;
        $gespeeld[$uit] = 0;
    }

    // Verhoog het aantal gespeelde wedstrijden voor beide teams
    $gespeeld[$thuis]++;
    $gespeeld[$uit]++;

    // Bepaal de uitslag en update de punten
    if ($uitslag['uitslag'][0] > $uitslag['uitslag'][1]) {
        // Thuis team wint: 3 punten
        $punten[$thuis] += 3;
    } elseif ($uitslag['uitslag'][0] < $uitslag['uitslag'][1]) {
        // Uit team wint: 3 punten
        $punten[$uit] += 3;
    } else {
        // Gelijkspel: 1 punt voor beide teams
        $punten[$thuis] += 1;
        $punten[$uit] += 1;
    }
}

// Sorteer de array met punten in aflopende volgorde
arsort($punten);

echo "<table border=1>";
echo "<tr><th>Club</th><th>Punten</th><th>Gespeeld</th></tr>";
foreach ($punten as $club => $puntenValue) {
    echo "<tr>";
    echo "<td>".$club."</td>";
    echo "<td>".$puntenValue."</td>";
    echo "<td>".$gespeeld[$club]."</td>";
    echo "</tr>";
}
echo "</table>";
?>  
</body>
</html>
