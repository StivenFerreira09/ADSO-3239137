import React from 'react';

export default function RentalsPage({
    submit,
    perform,
    request,
    selectedCustomer,
    setSelectedCustomer,
    selectedCostumes,
    setSelectedCostumes,
    customers,
    costumes,
    busy,
    rentals
}) {
    return (
        <><section className="panel"><h2>Registrar alquiler</h2><p className="muted">Hasta tres trajes por operación; máximo cinco sin devolver por cliente, con plazo de cuatro días.</p><form onSubmit={submit(()=>perform(()=>request('/rentals',{method:'POST',data:{customer_id:selectedCustomer,items:selectedCostumes.map(costume_id=>({costume_id}))}}),'Alquiler registrado.'))}><label>Cliente<select required value={selectedCustomer} onChange={e=>setSelectedCustomer(e.target.value)}><option value="">Seleccionar cliente</option>{customers.map(m=><option key={m.id} value={m.id}>{m.full_name}</option>)}</select></label><div className="choice-grid">{costumes.filter(c=>c.available_units>0).map(c=><label key={c.id} className="check"><input type="checkbox" checked={selectedCostumes.includes(c.id)} onChange={e=>setSelectedCostumes(old=>e.target.checked?[...old,c.id]:old.filter(id=>id!==c.id))}/><span>{c.name} <small>({c.available_units} disponibles)</small></span></label>)}</div><button disabled={busy||!selectedCustomer||selectedCostumes.length<1||selectedCostumes.length>3}>Registrar alquiler ({selectedCostumes.length}/3)</button></form></section><section className="panel"><h2>Alquileres recientes</h2>{rentals.map(r=><article className="rental" key={r.id}><div className="rental-top"><strong>{customers.find(m=>m.id===r.customer_id)?.full_name||'Cliente'}</strong><span className={'pill '+r.status}>{r.status==='open'?'Abierto':r.status==='overdue'?'Vencido':'Cerrado'}</span></div><small>Fecha: {new Date(r.rented_at).toLocaleString('es-CO')}</small>{r.items.map(item=><div className="rental-item" key={item.id}><span>{item.costume_name} <small>Vence: {new Date(item.due_at).toLocaleDateString('es-CO')}</small></span>{item.returned_at?<span className="muted">Devuelto</span>:<button className="outline compact" disabled={busy} onClick={()=>perform(()=>request(`/rentals/${r.id}/items/${item.id}/return`,{method:'POST'}),'Devolución registrada.')}>Devolver</button>}</div>)}</article>)}</section></>
    );
}
