import React from 'react';

export default function OverduePage({
    overdue
}) {
    return (
        <section className="panel"><h2>Devoluciones vencidas</h2><p className="muted">Las líneas pendientes con más de cuatro días se muestran aquí.</p>{overdue.length===0?<div className="empty">No hay devoluciones vencidas.</div>:<div className="table-wrap"><table><thead><tr><th>Cliente</th><th>Traje</th><th>Vencimiento</th><th>Días tarde</th></tr></thead><tbody>{overdue.map(o=><tr key={o.item_id}><td>{o.customer_name}</td><td>{o.costume_name}</td><td>{new Date(o.due_at).toLocaleDateString('es-CO')}</td><td>{o.days_late}</td></tr>)}</tbody></table></div>}</section>
    );
}
