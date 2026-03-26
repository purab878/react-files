import { useState, useEffect } from "react";

function Pokemon() {
  type detail_pokemon = {
    name: string;
   sprites: { front_default: string }
types: { type: { name: string } }[]
  };
  const [pok, setPok] = useState<detail_pokemon | null>(null);
  const [query, setQuery] = useState("");

  useEffect(() => {
    if (!query) return;

    const time = setTimeout(() => {
        getpok(query)
        
    }, 500);

    return () => clearTimeout(time) 

  }, [query]);

  function getpok(query: string) {
    fetch(`https://pokeapi.co/api/v2/pokemon/${query}`)
      .then((res) => res.json())
      .then((data) => {
        setPok(data);
      });
  }

  return (
    <>
      <input
        onChange={(e) => setQuery(e.target.value)}
        value={query}
        type="text"
      />
      <button  onClick={() => getpok(query)}> church</button>

      {
        <>
          <p>{pok?.name}</p>
         <img src={pok?.sprites.front_default} alt={pok?.name} />
<p>{pok?.types[0].type.name}</p>
        </>
      }
    </>
  );
}
export default Pokemon;
