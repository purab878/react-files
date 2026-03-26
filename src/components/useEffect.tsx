import react, { useEffect, useState } from "react";

function Side_effect() {
    const [count,setCount]= useState(0);
    const [message,setMessage]= useState('');
    const [sec, setTimer]=useState(0);
    useEffect(()=>{
        setMessage(`counter is now ${count} hi pura`)
         

    },[count]);

    useEffect(()=>{
        const timer =setInterval(() => {
            setTimer(prev=>prev+=1)
            
            
        }, 1000);

        return ()=>clearInterval(timer)


    },[sec])



    return(<>

        <div className="border">
            <h1>ex:1</h1>

    <button onClick={()=>setCount(prev=>prev+1)}>inc</button>
    <h1>{message}</h1>
    <h1>{count}</h1>
    <button onClick={()=>setCount(prev=>prev-1)}>inc</button>
</div>


<div className="border p-4 mt-5 ">
<h1> ex 2 </h1>
    <h1> whats the time: {sec}</h1>



</div>


<div className="border p-4 mt-5 ">
<h1> ex 3 users  </h1>
    



</div>



    
    
    
    
    
    
    
    
    </>);
    
}
export default Side_effect;
