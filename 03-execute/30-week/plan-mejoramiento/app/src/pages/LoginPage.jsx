import React from 'react';

export default function LoginPage({
    authenticate,
    login,
    setLogin,
    busy,
    notice
}) {
    return (
        <div className="login-layout"><div className="login-panel"><div className="symbol">✦</div><span className="eyebrow">CONTROL DE ALQUILERES</span><h1>Costumes</h1><p>Organiza los trajes, clientes y devoluciones desde un solo lugar.</p><form onSubmit={authenticate}><label>Usuario<input autoComplete="username" value={login.username} onChange={e=>setLogin({...login,username:e.target.value})} required/></label><label>Contraseña<input type="password" autoComplete="current-password" value={login.password} onChange={e=>setLogin({...login,password:e.target.value})} required/></label><button disabled={busy}>Ingresar al sistema</button></form>{notice&&<div role="alert" className="notice">{notice}</div>}<small>Solo personal autorizado. Los clientes no requieren usuario.</small></div></div>
    );
}
