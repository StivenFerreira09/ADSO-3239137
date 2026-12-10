import React from 'react';

export default function CustomersPage({
    newCustomer,
    setNewCustomer,
    submit,
    perform,
    request,
    busy,
    customers
}) {
    return (
        <><section className="panel"><h2>Registrar cliente</h2><form className="form-grid" onSubmit={submit(()=>perform(()=>request('/customers',{method:'POST',data:newCustomer}),'Cliente creado.'))}><label>Nombre completo<input required value={newCustomer.full_name} onChange={e=>setNewCustomer({...newCustomer,full_name:e.target.value})}/></label><label>Documento<input required value={newCustomer.document_number} onChange={e=>setNewCustomer({...newCustomer,document_number:e.target.value})}/></label><button disabled={busy}>Guardar cliente</button></form></section><section className="panel"><h2>Listado de clientes</h2><div className="table-wrap"><table><thead><tr><th>Nombre</th><th>Documento</th></tr></thead><tbody>{customers.map(m=><tr key={m.id}><td>{m.full_name}</td><td>{m.document_number}</td></tr>)}</tbody></table></div></section></>
    );
}
