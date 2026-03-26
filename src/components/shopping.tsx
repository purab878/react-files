import { useState } from "react";
function Shopping(){
    type Item ={
        id:number
        name:string
        qtt:number
        bought:boolean
    }
    const [input,setInput]= useState("");
    const [qty,setQty] = useState(0);
    const [item,setItem] = useState<Item[]>([])

    function addTOitem(name:string, qty:number ) {
        const newItem ={
            id : Date.now(),
            name : name,
            qtt : qty,
            bought: false
            
        

        }
        setItem([...item,newItem])
        setInput("")
        setQty(0)

        
        
    }
    function checkbox(index:number){
        setItem(item.filter((_,i) => i !== index))




    }



    return(
     <>
     <div className="mt-5 container">
     <h1>shopping thingy:</h1>

     <input type="text" value={input} onChange={(e)=> setInput(e.target.value)} /> <br />
     <input type="number"  min={1} value={qty} onChange={(e)=> setQty(Number(e.target.value))} />
     <button onClick={()=>addTOitem(input,qty)}>Add</button>

     {
        item.map((item)=>(

            <li key={item.id}>  {item.name} - {item.qtt} - <input value={input} checked={item.bought} type="checkbox" onChange={()=>checkbox(item.id)}   /></li>


        )


            
        )



        

       
    
    
     }
    





     </div>
    
    </>
    );
}
export default Shopping;