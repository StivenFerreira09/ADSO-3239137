import React, {useEffect, useState} from 'react';
import {fetchCover} from '../api/client.js';

function CoverImage({id,name,token,version}){
 const [url,setUrl]=useState(null);
 useEffect(()=>{
  let active=true;let objectUrl=null;setUrl(null);
  fetchCover(id,token)
  .then(blob=>{if(active){objectUrl=URL.createObjectURL(blob);setUrl(objectUrl);}})
  .catch(()=>{});
  // Revoke the object URL during cleanup to release browser resources.
  return ()=>{active=false;if(objectUrl)URL.revokeObjectURL(objectUrl);};
 },[id,token,version]);
 return url?<img src={url} alt={name}/>:null;
}

export default function CostumesPage({
    costumes,
    categories,
    search,
    setSearch,
    filterCategory,
    setFilterCategory,
    token,
    role,
    perform,
    request,
    submit,
    newCostume,
    setNewCostume,
    busy
}) {
    const shown=costumes.filter(c=>(!search||`${c.name} ${c.designer} ${c.reference}`.toLowerCase().includes(search.toLowerCase()))&&(!filterCategory||c.category.id===filterCategory));
    return (
        <><section className="stats"><article><strong>{costumes.length}</strong><span>Trajes registrados</span></article><article><strong>{costumes.reduce((n,c)=>n+c.available_units,0)}</strong><span>Unidades disponibles</span></article><article><strong>{categories.length}</strong><span>Categorías</span></article></section><section className="panel"><div className="panel-head"><h2>Buscar trajes</h2></div><div className="filters"><input placeholder="Nombre, diseñador o referencia" value={search} onChange={e=>setSearch(e.target.value)}/><select value={filterCategory} onChange={e=>setFilterCategory(e.target.value)}><option value="">Todas las categorías</option>{categories.map(c=><option key={c.id} value={c.id}>{c.name}</option>)}</select></div><div className="costume-grid">{shown.map(c=><article className="costume" key={c.id}><div className="costume-art"><span>✦</span>{c.cover_key&&<CoverImage id={c.id} name={c.name} token={token} version={c.cover_key}/>}</div><div><span className="pill">{c.category.name}</span><h3>{c.name}</h3><p>{c.designer}</p><small>Ref. {c.reference}</small></div><div className="availability"><b>{c.available_units} / {c.total_units}</b><span> disponibles</span></div>{role==='admin'&&<div className="card-actions"><button className="outline compact" onClick={()=>{
  const name=window.prompt('Nombre del traje',c.name);if(name===null)return;
  const designer=window.prompt('Diseñador o taller',c.designer);if(designer===null)return;
  const total=window.prompt('Cantidad total de unidades',String(c.total_units));if(total===null)return;
  perform(()=>request(`/costumes/${c.id}`,{method:'PUT',data:{name,designer,category_id:c.category.id,total_units:Number(total)}}),'Traje actualizado.');
 }}>Editar</button><button className="outline compact" onClick={()=>{if(window.confirm('¿Retirar este traje del catálogo?'))perform(()=>request(`/costumes/${c.id}`,{method:'DELETE'}),'Traje retirado.');}}>Retirar</button><label className="file-action">Foto<input type="file" accept="image/png,image/jpeg" onChange={e=>{const file=e.target.files?.[0];if(!file)return;const form=new FormData();form.append('_method','PUT');form.append('file',file);perform(()=>request(`/costumes/${c.id}/cover`,{method:'POST',form}),'Fotografía actualizada.');}}/></label></div>}</article>)}{!shown.length&&<p>No hay trajes con esos filtros.</p>}</div></section>{role==='admin'&&<section className="panel"><h2>Registrar traje</h2><form className="form-grid" onSubmit={submit(()=>perform(()=>request('/costumes',{method:'POST',data:{...newCostume,total_units:Number(newCostume.total_units)}}),'Traje registrado.'))}><label>Nombre<input required value={newCostume.name} onChange={e=>setNewCostume({...newCostume,name:e.target.value})}/></label><label>Diseñador / taller<input required value={newCostume.designer} onChange={e=>setNewCostume({...newCostume,designer:e.target.value})}/></label><label>Referencia<input required value={newCostume.reference} onChange={e=>setNewCostume({...newCostume,reference:e.target.value})}/></label><label>Categoría<select required value={newCostume.category_id} onChange={e=>setNewCostume({...newCostume,category_id:e.target.value})}><option value="">Seleccionar</option>{categories.map(c=><option value={c.id} key={c.id}>{c.name}</option>)}</select></label><label>Total de unidades<input type="number" min="1" required value={newCostume.total_units} onChange={e=>setNewCostume({...newCostume,total_units:e.target.value})}/></label><button disabled={busy}>Guardar traje</button></form></section>}</>
    );
}
