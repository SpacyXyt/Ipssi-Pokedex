<?php
// Step 5 ★★★ (bonus): GET api/pokemon.php?id=25 -> one clean Pokémon, in JSON.
//   400 if the id is missing or is not a whole number, 404 if no Pokémon has this id.

require __DIR__ . '/../src/db.php';
require __DIR__ . '/../src/json.php';
require __DIR__ . '/../src/pokemon.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if ($id === false || $id === null) {
    sendJson(['error' => 'Identifiant invalide.'], 400);
}
$pokemon = findPokemon(getDb(), $id);
if ($pokemon === null) {
    sendJson(['error' => 'Pokémon introuvable.'], 404);
}
sendJson($pokemon);
