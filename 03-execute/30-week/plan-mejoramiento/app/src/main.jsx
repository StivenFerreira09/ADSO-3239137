import React, {useEffect, useState} from 'react';
import {createRoot} from 'react-dom/client';
import './style.css';
import {request as apiRequest} from './api/client.js';
import {useAuth} from './auth/useAuth.js';
import LoginPage from './pages/LoginPage.jsx';
import CostumesPage from './pages/CostumesPage.jsx';
import CustomersPage from './pages/CustomersPage.jsx';
import RentalsPage from './pages/RentalsPage.jsx';
import OverduePage from './pages/OverduePage.jsx';
import ReportsPage from './pages/ReportsPage.jsx';
import OperatorsPage from './pages/OperatorsPage.jsx';
const dateToday = () => new Date().toISOString().slice(0,10);

function CostumesApp(){
 const [tab,setTab]=useState('catalog');const [notice,setNotice]=useState('');const [busy,setBusy]=useState(false);
 const {token,role,login,setLogin,authenticate,logout}=useAuth({setBusy,setNotice});
 const [categories,setCategories]=useState([]);const [costumes,setCostumes]=useState([]);const [customers,setCustomers]=useState([]);const [rentals,setRentals]=useState([]);const [overdue,setOverdue]=useState([]);const [report,setReport]=useState([]);
 const [search,setSearch]=useState('');const [filterCategory,setFilterCategory]=useState('');
 const [newCostume,setNewCostume]=useState({name:'',designer:'',reference:'',category_id:'',total_units:1});
 const [newCustomer,setNewCustomer]=useState({full_name:'',document_number:''});
 const [newAdvisor,setNewAdvisor]=useState({username:'',password:'',role:'advisor'});
 const [selectedCustomer,setSelectedCustomer]=useState('');const [selectedCostumes,setSelectedCostumes]=useState([]);
 const [dates,setDates]=useState({from:dateToday(),to:dateToday()});
 // Attach the current session token to protected API requests.
 function request(path,options={}){
   return apiRequest(path,{...options,token});
 }
 async function load(){if(!token)return;setBusy(true);try{
   // Load independent resources concurrently to reduce waiting time.
   const [cats,cs,ms,rs,os]=await Promise.all([request('/categories'),request('/costumes?size=50'),request('/customers?size=50'),request('/rentals?size=50'),request('/rentals/overdue')]);
   setCategories(cats);setCostumes(cs.items);setCustomers(ms.items);setRentals(rs.items);setOverdue(os.items);
 }catch(e){setNotice(e.message);}finally{setBusy(false);}}
 useEffect(()=>{if(token)load();},[token]);
 // Refresh application data after a successful operation.
 async function perform(task,success='Operación realizada correctamente.'){setBusy(true);setNotice('');try{await task();setNotice(success);await load();}catch(e){setNotice(e.message);}finally{setBusy(false);}}
 const submit = (handler)=>(e)=>{e.preventDefault();handler();};
 if(!token)return <LoginPage authenticate={authenticate} login={login} setLogin={setLogin} busy={busy} notice={notice}/>;
 const menu=[['catalog','Catálogo'],['customers','Clientes'],['rentals','Alquileres'],['overdue','Vencidos'],...(role==='admin'?[['reports','Informe'],['advisors','Asesores']]:[])];
 return <div className="layout"><aside><div className="brand"><div className="symbol">✦</div><strong>Costumes</strong><small>Gestión de alquileres</small></div><nav>{menu.map(([id,label])=><button key={id} className={tab===id?'selected':''} onClick={()=>{setTab(id);setNotice('');}}>{label}</button>)}</nav><div className="aside-foot"><small>Sesión: {role==='admin'?'Administrador':'Asesor'}</small><button onClick={logout}>Cerrar sesión</button></div></aside><main><header><div><span className="eyebrow">ADMINISTRACIÓN DE TRAJES</span><h1>{menu.find(([id])=>tab===id)?.[1]}</h1></div><button className="outline" onClick={load} disabled={busy}>Actualizar datos</button></header>{notice&&<div role="status" className="notice">{notice}</div>}
 {tab==='catalog'&&<CostumesPage costumes={costumes} categories={categories} search={search} setSearch={setSearch} filterCategory={filterCategory} setFilterCategory={setFilterCategory} token={token} role={role} perform={perform} request={request} submit={submit} newCostume={newCostume} setNewCostume={setNewCostume} busy={busy}/>}
 {tab==='customers'&&<CustomersPage newCustomer={newCustomer} setNewCustomer={setNewCustomer} submit={submit} perform={perform} request={request} busy={busy} customers={customers}/>}
 {tab==='rentals'&&<RentalsPage submit={submit} perform={perform} request={request} selectedCustomer={selectedCustomer} setSelectedCustomer={setSelectedCustomer} selectedCostumes={selectedCostumes} setSelectedCostumes={setSelectedCostumes} customers={customers} costumes={costumes} busy={busy} rentals={rentals}/>}
 {tab==='overdue'&&<OverduePage overdue={overdue}/>}
 {tab==='reports'&&role==='admin'&&<ReportsPage submit={submit} perform={perform} request={request} dates={dates} setDates={setDates} setReport={setReport} busy={busy} report={report}/>}
 {tab==='advisors'&&role==='admin'&&<OperatorsPage submit={submit} perform={perform} request={request} newAdvisor={newAdvisor} setNewAdvisor={setNewAdvisor} busy={busy}/>}
 <footer>Costumes · Gestión responsable de inventario y devoluciones · Fechas en UTC</footer></main></div>
}
createRoot(document.getElementById('root')).render(<CostumesApp/>);
