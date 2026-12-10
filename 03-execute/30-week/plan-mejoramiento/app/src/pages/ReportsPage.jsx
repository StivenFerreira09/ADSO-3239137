import React from 'react';

export default function ReportsPage({
    submit,
    perform,
    request,
    dates,
    setDates,
    setReport,
    busy,
    report
}) {
    return (
        <section className="panel"><h2>Trajes más solicitados</h2><form className="filters" onSubmit={submit(()=>perform(async()=>{const d=await request(`/reports/most-rented?from=${dates.from}&to=${dates.to}`);setReport(d.rows);},'Informe actualizado.'))}><label>Desde<input type="date" required value={dates.from} onChange={e=>setDates({...dates,from:e.target.value})}/></label><label>Hasta<input type="date" required value={dates.to} onChange={e=>setDates({...dates,to:e.target.value})}/></label><button disabled={busy}>Consultar informe</button></form><div className="table-wrap"><table><thead><tr><th>Traje</th><th>Categoría histórica</th><th>Veces alquilado</th></tr></thead><tbody>{report.map((r,i)=><tr key={i}><td>{r.costume_name}</td><td>{r.category_name}</td><td><strong>{r.times_rented}</strong></td></tr>)}</tbody></table></div></section>
    );
}
