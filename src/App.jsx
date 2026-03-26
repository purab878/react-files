import { useState } from 'react'
import reactLogo from './assets/react.svg'
import viteLogo from '/vite.svg'
import './App.css'
import ListGroup from './components/ListGroup'
import ScoreGame from './components/Score_counter'
import Todo from './components/to_go_list'
import Shopping from './components/shopping'
import Cart from './components/cart'
import Side_effect from './components/useEffect'
import Fetch_user from "./components/fetch_user" 
import Pokemon from './components/pokemon'
function App() {

  return <div>
    <ListGroup/>
    <ScoreGame/>
    <Todo/>
    <Shopping/>
    <Cart/>
    <Side_effect/>
    <Fetch_user/>
    <Pokemon/>
    </div>

  

  

}

export default App
