import React from 'react';

export default function OperatorsPage({
    submit,
    perform,
    request,
    newAdvisor,
    setNewAdvisor,
    busy
}) {
    return (
        <section className="panel"><h2>Agregar asesor</h2><p className="muted">Solo el administrador puede crear cuentas de asesor.</p><form className="form-grid" onSubmit={submit(()=>perform(()=>request('/users',{method:'POST',data:newAdvisor}),'Asesor registrado.'))}><label>Usuario<input value={newAdvisor.username} required onChange={e=>setNewAdvisor({...newAdvisor,username:e.target.value})}/></label><label>Contraseña segura<input type="password" minLength="12" required value={newAdvisor.password} onChange={e=>setNewAdvisor({...newAdvisor,password:e.target.value})}/></label><button disabled={busy}>Crear asesor</button></form></section>
    );
}
