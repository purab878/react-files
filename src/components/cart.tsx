import { useState } from "react";

function Cart() {
  const prod = [
    { id: 1, name: "BANANA", price: 5 },
    { id: 2, name: "apple", price: 6 },
    { id: 3, name: "mango", price: 7 },
    { id: 4, name: "kiwi", price: 8 },
  ];

  const [item, setItem] = useState<
    { name: string; price: number; qty: number }[]
  >([]);

  function addtocart(name: string, price: number, qty: number = 1) {
    setItem([...item, { name, price, qty: qty }]);
  }
  function dec(index: number) {
    const updated = [...item];
    if (updated[index].qty >= 1) {
      updated[index].qty -= 1;
      setItem(updated);
    }
  }
  function inc(index: number) {
    const updated = [...item];

    updated[index].qty += 1;
    setItem(updated);
  }
  const total = item.reduce((sum, i) => sum + i.price * i.qty, 0);

  return (
    <>
      <div className="container">
        <h1 className="text-center">Products</h1>
        <div className="row">
          {prod.map((pro) => (
            <div className="col-3">
              <div className="card" key={pro.id}>
                <h3>{pro.name}</h3>
                <h3>£{pro.price}</h3>
                <button onClick={() => addtocart(pro.name, pro.price)}>
                  Add
                </button>
              </div>
            </div>
          ))}

          {item.map((it, index) => (
            <div key={index} className=" mt-5 d-flex justify-content-center">
              <h3>
                {it.name} -- {it.price}{" "}
              </h3>
              <button onClick={() => dec(index)}>-</button>
              <p>{it.qty}</p>
              <button onClick={() => inc(index)}>+</button>
            </div>
          ))}
        </div>
      </div>

      <p>{total}</p>
      {item.map((i) => {
  return <h1 className="text-center">{i.price * i.qty}</h1>;
})}
    </>
  );
}
export default Cart;
