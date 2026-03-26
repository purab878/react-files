import { useState } from "react";

function ScoreGame() {

  const [score, setScore] = useState(0);


  const [history, setHistory] = useState<number[]>([]);

  function updateScore(change:number) {
    setScore(prev => {
      const newScore = prev + change;

      // Update history at the same time
      setHistory(prevHistory => [...prevHistory, newScore]);

      return newScore;
    });
  }


  function resetScore() {
    setScore(0);
    setHistory([]);
  }

  return (
    <div>
      <h1>Score: {score}</h1>

      {/* Buttons to change score */}
      <button  className="" onClick={() => updateScore(1)}>+1</button>
      <button onClick={() => updateScore(5)}>+5</button>
      <button onClick={() => updateScore(-1)}>-1</button>
      <button onClick={resetScore}>Reset</button>

      {/* History */}
      <h2>History:</h2>
      <ul>
        {history.map((value, index) => (
          <li key={index}>{value}</li>
        ))}
      </ul>
    </div>
  );
}

export default ScoreGame;