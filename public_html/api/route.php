<?php
// IJkpunten van de route: op seconde X vaart de boot op positie Y.
require __DIR__ . '/../../includes/db.php';

json_antwoord(fn () => array_map(
    fn ($r) => array_map('floatval', $r),
    db('api')->query('SELECT tijd, lat, lng FROM route ORDER BY tijd')->fetchAll()
));
