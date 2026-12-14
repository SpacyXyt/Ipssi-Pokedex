function searchPokemonById(id) {
  return allPokemons.find(pokemon => pokemon.id === id);
}