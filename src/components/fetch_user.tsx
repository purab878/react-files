import { useState, useEffect } from "react";

function Fetch_user() {
  type detail_pokemon = {
    name: string;
    sprites: {
      front_default: string;
      front_shiny: string;
    };
    types: { type: { name: string } }[];
  };

  const [pok, setUser] = useState<detail_pokemon | null>(null);
  const [load, setLoad] = useState(false);
  // const[fetch,setfetch]= useState('');

  useEffect(() => {
    const timer = setInterval(() => {
      users();
    }, 2000);

    return () => clearInterval(timer);
  }, []);

  function users() {
    setLoad(true);
    const randomID = Math.floor(Math.random() * 1302);
    fetch(`https://pokeapi.co/api/v2/pokemon/${randomID}`)
      .then((res) => res.json())
      .then((data) => {
        setUser(data);
        setLoad(false);
      });
  }

  return (
    <>
      <button onClick={() => users()}>Get New User</button>
      {load ? (
        <p className="text-muted">Loading...</p>
      ) : (
        <>
          <p>{pok?.name}</p>
          <p>shiny</p>
          <img src={pok?.sprites.front_shiny} alt={pok?.name} />

          <img src={pok?.sprites.front_default} alt={pok?.name} />
          <p>{pok?.types[0].type.name}</p>
          <p>{pok?.types[1]?.type.name}</p>
        </>
      )}
    </>
  );
}
export default Fetch_user;
