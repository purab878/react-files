import { useState } from "react";

function Todo(){

    const [todo,setTodo]=useState([""]);
    const [input,setInput]=useState("");

    function addtodo(){
        setTodo([...todo,input])
        setInput("")

    }
    function delte(index: number){
        setTodo(todo.filter((_,i) => i!==index))




    }


    return <>

    <div className="container mt-5">

    <h1>Todo list</h1>
    <input type="text"  value={input} onChange={(e)=>setInput(e.target.value)}/>
    <button onClick={addtodo} >ADD</button>

    <ul>
        {
            todo.map((todo,index) => (


                <li key={index}>{todo} <button onClick={()=>delte(index)}>delte</button></li>
            )


            )
         
        }
    </ul>

  
</div>
    </>




}
export default Todo;