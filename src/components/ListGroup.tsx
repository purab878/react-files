import { useState } from "react";

function ListGroup() {

   let items=[
    'ktm',
    'bktp',
    'lis'
   ];
   const [count,setCount] =useState(0);
  return (
   


   
    <>
    <h1>lists</h1>
    {items.length===0 && <p>no items found</p>}
    {/* {items.length===0 ?<p>no items found</p> : null } */}
    <ul className="list-group">
    {items.map((item,index)=>(
     
      <li onClick={()=> console.log(item,index+1)} key={index} className="list-group-item">{item}</li>
    ))}
    </ul>


    <button onClick={() =>setCount(countprev =>countprev-2) }>-</button>

    <span>{count}</span>
    <button onClick={() =>setCount(countprev =>countprev+1) }>+</button>

    </>
  );
}
export default ListGroup;
