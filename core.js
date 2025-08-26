
// shared/core.js — versión PHP JSON store
const API_BASE = ''; // mismo dominio

const TOKEN_KEY = 'jm_token';
export function setToken(t){ if(t) localStorage.setItem(TOKEN_KEY, t); }
export function getToken(){ return localStorage.getItem(TOKEN_KEY); }
export function hasToken(){ return !!getToken(); }
export function logout(){ localStorage.removeItem(TOKEN_KEY); }

function isFormData(b){ return typeof FormData!=='undefined' && b instanceof FormData; }
export async function authFetch(path, options={}){
  const url = path.startsWith('http')? path : `${API_BASE}${path}`;
  const headers = new Headers(options.headers || {});
  const token = getToken();
  if(token) headers.set('Authorization', `Bearer ${token}`);
  if(options.body && !isFormData(options.body)) headers.set('Content-Type','application/json');
  const res = await fetch(url, { ...options, headers, credentials:'include' });
  const txt = await res.text();
  let data = null; try{ data = txt? JSON.parse(txt): null; }catch{ data = txt || null; }
  if(!res.ok){ if(res.status===401) logout(); throw data || {error:'request_failed', status:res.status}; }
  return data;
}
export function ensureAuthOrRedirect(){ if(!hasToken()){ window.location.href='index.html'; return false;} return true; }
export function fmtDateTime(ts){ try{return new Date(ts).toLocaleString();}catch{return String(ts);} }
export function absoluteUrl(p){ if(!p) return ''; if(p.startsWith('http')) return p; return p; } // uploads ya es ruta absoluta /uploads/...

export async function login({name,isAdmin=false,cat=''}){
  const r = await fetch(`/api/login.php`, {method:'POST', headers:{'Content-Type':'application/json'}, body: JSON.stringify({name,isAdmin,cat})});
  const d = await r.json(); if(!r.ok) throw d; setToken(d.token); return d;
}
export async function me(){ return authFetch('/api/me.php'); }
export async function updateMe(payload){ return authFetch('/api/me.php',{method:'PUT', body: JSON.stringify(payload)}); }
export async function uploadPhoto(file){ const fd=new FormData(); fd.append('photo', file); return authFetch('/api/me_photo.php',{method:'POST', body: fd}); }

export async function listEvents(){ return authFetch('/api/events.php'); }
export async function createEvent(p){ return authFetch('/api/events.php',{method:'POST', body: JSON.stringify(p)}); }
export async function joinEvent(id){ return authFetch(`/api/join_event.php?event_id=${encodeURIComponent(id)}`,{method:'POST'}); }
export async function leaveEvent(id){ return authFetch(`/api/leave_event.php?event_id=${encodeURIComponent(id)}`,{method:'POST'}); }
export async function myEvents(){ return authFetch('/api/events_mine.php'); }

export async function deck({scope='global', eventId=null}={}){ const qs = new URLSearchParams({scope}); if(scope==='event'&&eventId) qs.set('eventId', eventId); return authFetch(`/api/deck.php?${qs.toString()}`); }
export async function like({targetId, scope='global', eventId=null, action='like'}={}){ return authFetch('/api/like.php',{method:'POST', body: JSON.stringify({targetId, scope, eventId, action})}); }
export async function myMatches(){ return authFetch('/api/matches.php'); }
export async function usersByIds(ids=[]){ const qs=new URLSearchParams({ids: ids.join(',')}); return authFetch(`/api/users.php?${qs.toString()}`); }
// Likes recibidos (por defecto solo no correspondidos aún)
export async function likesReceived({ unmatchedOnly = true } = {}) {
  const qs = new URLSearchParams();
  if (unmatchedOnly) qs.set('unmatched', '1');
  return authFetch(`/api/likes_received.php?${qs.toString()}`);
}
