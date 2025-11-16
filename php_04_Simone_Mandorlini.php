<?php

$users = [
    ['name' => 'Simone', 'surname' => 'Mandorlini', 'gender' => 'Male'],
    ['name' => 'Maria', 'surname' => 'Maestri', 'gender' => 'Female'],
    ['name' => 'Marco', 'surname' => 'Paoli', 'gender' => 'Male'],
    ['name' => 'Davide', 'surname' => 'Pisano', 'gender' => 'NB'],
    ['name' => 'Lola', 'surname' => 'Jillian', 'gender' => 'Female'],
    ['name' => 'Karol', 'surname' => 'Gucci', 'gender' => 'Female']
];

foreach ($users as $user) {
    switch ($user['gender']) {
        case 'Male':
            echo "Buongiorno Sig. " . $user['name'] . ", " . $user['surname'] . "\n"; 
            break;
        
        case 'Female':
            echo "Buongiorno Sig.ra " . $user['name'] . ", " . $user['surname'] . "\n"; 
            break;

        default:
            echo "Buongiorno " . $user['name'] . ", " . $user['surname'] . "\n"; 
            break;
    }
};