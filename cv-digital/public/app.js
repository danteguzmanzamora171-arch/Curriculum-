const view=document.querySelector('#view'), statusBox=document.querySelector('#status');
const sections={cursos:'Cursos aprobados',habilidades:'Habilidades técnicas',experiencias:'Experiencias laborales',proyectos:'Proyectos desarrollados'};
function el(tag,text,cls){const n=document.createElement(tag);if(text!==undefined)n.textContent=text;if(cls)n.className=cls;return n;}
function button(text,fn,cls){const b=el('button',text,cls);b.type='button';b.onclick=()=>run(fn);return b;}
function token(){return localStorage.getItem('cv_token');}
function nav(){document.querySelector('#login').textContent=token()?'Mi currículum':'Iniciar sesión';document.querySelector('#logout').hidden=!token();}
function message(s){statusBox.textContent=s;}
async function run(fn){try{message('');await fn();}catch(e){message(e.message);}}
async function api(path,method='GET',body,auth=false){const headers={Accept:'application/json'};if(body!==undefined)headers['Content-Type']='application/json';if(auth&&token())headers.Authorization='Bearer '+token();const r=await fetch('/api/'+path,{method,headers,body:body===undefined?undefined:JSON.stringify(body)});if(r.status===429)throw new Error('Demasiados intentos. Espera un minuto.');if(r.status>=500)throw new Error('El servidor no está disponible. Inténtalo de nuevo.');const data=await r.json();if(!r.ok){if(r.status===401&&auth&&headers.Authorization==='Bearer '+token()){localStorage.removeItem('cv_token');nav();login();}throw new Error(data.message||'No se pudo completar la solicitud');}return data;}
function photo(p){const img=el('img');img.src=p.foto||'/photos/default.svg';img.alt='Fotografía de '+p.nombre;img.className=p.foto?.includes('martin')?'martin':'dante';return img;}
function hero(label,title,desc){const d=el('div',undefined,'hero');d.append(el('div',label,'eyebrow'),el('h1',title),el('p',desc));return d;}
async function home(){
    const profiles=await api('perfiles');
    const grid=el('div',undefined,'cards');
    for(const p of profiles){
        const card=el('article',undefined,'card');
        const portrait=el('div',undefined,'portrait');
        const img=photo(p);
        img.className={'/photos/martin.webp':'martin','/photos/dante.webp':'dante'}[p.foto]||'';
        portrait.append(img);
        const title=el('h2');
        const link=button(p.nombre,()=>profile(p.id));
        link.setAttribute('aria-label','Ver currículum de '+p.nombre);
        title.append(link);
        const arrow=el('span','↗','card-arrow');
        arrow.setAttribute('aria-hidden','true');
        card.append(portrait,title,el('p',p.descripcion||'Perfil profesional'),el('span','Ver currículum','card-link'),arrow);
        grid.append(card);
    }
    view.replaceChildren(hero('Ingeniería Civil Informática','Conoce al equipo.','Selecciona un perfil para explorar su formación, habilidades y proyectos.'),grid);
}
function sectionTitle(key,label,items){
    return key==='cursos' && items.some(item=>item.titulo.endsWith(' (Cursando)'))
        ? 'Cursos aprobados y en curso' : label;
}

function entryDescription(item,key){
    const text=item.descripcion||'';
    if(key!=='proyectos')return el('p',text);
    const paragraph=el('p',undefined,'project-description');
    let offset=0;
    for(const match of text.matchAll(/\b(?:https?:\/\/|www\.)[^\s<>"']+/gi)){
        let address=match[0].replace(/[.,;:!?]+$/,'');
        while(address.endsWith(')') && address.split(')').length>address.split('(').length){
            address=address.slice(0,-1);
        }
        let url;
        try{
            url=new URL(/^www\./i.test(address)?'https://'+address:address);
        }catch{continue;}
        if(!['http:','https:'].includes(url.protocol))continue;
        const link=el('a',address);
        link.href=url.href;
        link.target='_blank';
        link.rel='noopener noreferrer';
        link.title='Abrir en una pestaña nueva';
        paragraph.append(text.slice(offset,match.index),link);
        offset=match.index+address.length;
    }
    paragraph.append(text.slice(offset));
    return paragraph;
}

function profileEntry(item,key){
    if(!item.descripcion?.trim()) return el('h4',item.titulo,'cv-entry');
    const row=el('details',undefined,'cv-entry');
    row.append(el('summary',item.titulo),entryDescription(item,key));
    return row;
}

function renderCourses(card,courses){
    const limit=3;
    const list=el('div',undefined,'course-list');
    list.id='profile-courses';
    const rows=courses.map(profileEntry);
    list.append(...rows);
    card.append(list);
    if(rows.length<=limit)return;

    const toggle=el('button',undefined,'course-toggle');
    toggle.type='button';
    toggle.setAttribute('aria-controls',list.id);
    function expand(open){
        rows.slice(limit).forEach(row=>{row.hidden=!open;});
        list.classList.toggle('expanded',open);
        toggle.setAttribute('aria-expanded',String(open));
        toggle.textContent=open?'Ver menos':'Ver más ('+(rows.length-limit)+')';
        list.scrollTop=0;
    }
    toggle.onclick=()=>expand(toggle.getAttribute('aria-expanded')!=='true');
    expand(false);
    card.append(toggle);
}

async function profile(id){const p=await api('perfiles/'+id);const head=el('div',undefined,'panel profile-head');const info=el('div');info.append(el('h1',p.nombre),el('p',p.descripcion||'Sin descripción'));head.append(photo(p),info);const grid=el('div',undefined,'sections');const education=el('article',undefined,'panel');education.append(el('h3','Formación académica'),el('p',p.formacion||'Sin información registrada'));grid.append(education);for(const [key,label] of Object.entries(sections)){const card=el('article',undefined,'panel');card.append(el('h3',sectionTitle(key,label,p[key])));if(!p[key].length)card.append(el('p','Sin información registrada'));if(key==='cursos')renderCourses(card,p[key]);else card.append(...p[key].map(item=>profileEntry(item,key)));grid.append(card);}
    const personal=el('article',undefined,'panel');
    personal.append(el('h3','Información personal'),el('p',p.informacion_personal||'Sin información registrada'));
    grid.append(personal);
    view.replaceChildren(button('← Volver al equipo',home,'secondary'),head,grid);}
function field(form,name,label,value='',type='text',required=false){const l=el('label',label);const i=el(type==='textarea'?'textarea':'input');if(type!=='textarea')i.type=type;i.name=name;i.value=value||'';i.required=required;l.append(i);form.append(l);return i;}
function submit(form,text,fn){const b=el('button',text);b.type='submit';form.append(b);form.onsubmit=e=>{e.preventDefault();run(()=>fn(Object.fromEntries(new FormData(form))));};}
function login(){
    const panel=el('div',undefined,'panel login');
    const form=el('form');
    const usuario=field(form,'usuario','Usuario','','text',true);
    usuario.autocomplete='username';
    usuario.placeholder='Nombre de usuario';
    const password=field(form,'password','Contraseña','','password',true);
    password.autocomplete='current-password';
    const toggle=button('Mostrar',()=>{
        password.type=password.type==='password'?'text':'password';
        toggle.textContent=password.type==='password'?'Mostrar':'Ocultar';
    },'secondary');
    const row=el('div',undefined,'password-row');
    password.id='current-password';
    password.parentElement.htmlFor=password.id;
    row.append(password,toggle);
    form.append(row);
    const error=el('p','','error');
    error.setAttribute('role','alert');
    const enter=el('button','Iniciar sesión');
    enter.type='submit';
    const question=el('span');
    question.setAttribute('aria-live','polite');
    const label=el('label');
    const answer=el('input');
    answer.name='respuesta';
    answer.required=true;
    answer.inputMode='numeric';
    answer.pattern='[0-9]{1,2}';
    answer.maxLength=2;
    answer.autocomplete='off';
    answer.placeholder='Resultado';
    label.append(question,answer);
    const retry=button('Reintentar suma',()=>loadCaptcha(),'secondary');
    form.append(label,retry,error,enter);
    let challengeId;
    async function loadCaptcha(){
        enter.disabled=true;
        retry.hidden=true;
        answer.disabled=true;
        answer.value='';
        question.textContent='Cargando suma…';
        try{
            const challenge=await api('captcha');
            challengeId=challenge.id;
            question.textContent='¿Cuánto es '+challenge.a+' + '+challenge.b+'?';
            answer.disabled=false;
            enter.disabled = false;
        }catch(e){
            question.textContent='No se pudo cargar la suma.';
            retry.hidden=false;
        }
    }
    loadCaptcha();
    form.onsubmit=async event=>{
        event.preventDefault();
        if(enter.disabled)return;
        enter.disabled=true;
        enter.textContent='Ingresando…';
        error.textContent='';
        message('');
        try{
            const result=await api('login','POST',{usuario:usuario.value.trim(),password:password.value,captcha_id:challengeId,respuesta:answer.value});
            if(!form.isConnected)return;
            password.value='';
            localStorage.setItem('cv_token',result.token);
            nav();
            await admin();
        }catch(e){
            if(token()){
                message('Sesión iniciada. Vuelve a abrir Mi currículum para cargar tus datos.');
            }else{
                error.textContent=e instanceof TypeError?'No se pudo conectar al servidor. Inténtalo de nuevo.':e.message;
                await loadCaptcha();
                if(form.isConnected)(answer.disabled?retry:answer).focus();
            }
        }finally{
            enter.disabled=answer.disabled;
            enter.textContent='Iniciar sesión';
        }
    };
    panel.append(el('div','Acceso de integrantes','eyebrow'),el('h1','Iniciar sesión'),
        el('p','Ingresa con tu cuenta para editar tu currículum.'),form,
        button('← Volver al equipo',home,'secondary'));
    view.replaceChildren(panel);
    usuario.focus();
}
function profileTextCard(profile,key,label){
    const card=el('article',undefined,'panel');
    const entry=el('div',undefined,'entry');
    card.append(el('h3',label),entry);
    async function save(value){
        const updated=await api('perfiles/'+profile.id,'PUT',{[key]:value},true);
        profile[key]=updated[key];
        render();
        entry.append(el('p',value?'Cambios guardados':'Información eliminada','feedback'));
    }
    function edit(){
        const form=el('form');
        const input=field(form,key,'Descripción',profile[key],'textarea',true);
        input.maxLength=3000;
        submit(form,'Guardar cambios',data=>save(data[key]));
        form.append(button('Cancelar',render,'secondary'));
        entry.replaceChildren(form);
        input.focus();
    }
    function render(){
        entry.replaceChildren();
        if(!profile[key]){
            entry.append(button('Agregar nuevo registro',edit,'secondary'));
            return;
        }
        entry.append(el('p',profile[key]),button('Editar',edit,'secondary'),
            button('Eliminar',async()=>{
                if(confirm('¿Eliminar el contenido de «'+label+'»?'))await save(null);
            },'secondary'));
    }
    render();
    return card;
}
async function admin(){const session=token();const user=await api('me','GET',undefined,true),p=await api('perfiles/'+user.perfil.id);if(session!==token())return;const main=el('div',undefined,'panel'),form=el('form');main.append(el('h2','Editar perfil'),photo(p));field(form,'nombre','Nombre completo',p.nombre,'text',true);field(form,'descripcion','Presentación profesional',p.descripcion,'textarea');submit(form,'Guardar perfil',async data=>{await api('perfiles/'+p.id,'PUT',data,true);await admin();message('Perfil actualizado');});main.append(form);const grid=el('div',undefined,'sections');grid.append(profileTextCard(p,'formacion','Formación académica'));for(const [key,label] of Object.entries(sections)){const card=el('article',undefined,'panel');card.append(el('h3',sectionTitle(key,label,p[key])));const editor=(item)=>{const f=el('form');field(f,'titulo','Título',item?.titulo,'text',true);const description=field(f,'descripcion','Descripción',item?.descripcion,'textarea');if(key==='proyectos')description.placeholder='Describe tu proyecto y pega uno o más enlaces, por ejemplo https://github.com/usuario/proyecto';submit(f,item?'Guardar cambios':'Agregar',async data=>{await api(key+(item?'/'+item.id:''),item?'PUT':'POST',data,true);await admin();message('Información guardada');});return f;};const entries=p[key];for(const item of entries){const line=el('div',undefined,'entry');line.append(el('strong',item.titulo),entryDescription(item,key),button('Editar',()=>{line.replaceChildren(editor(item));},'secondary'),button('Eliminar',async()=>{if(confirm('¿Eliminar este registro?')){await api(key+'/'+item.id,'DELETE',undefined,true);await admin();message('Registro eliminado');}},'secondary'));card.append(line);}const details=el('details');details.append(el('summary','Agregar nuevo registro'),editor());card.append(details);grid.append(card);}grid.append(profileTextCard(p,'informacion_personal','Información personal'));view.replaceChildren(hero('Panel privado','Mi currículum','Administra únicamente tu información.'),main,grid);}
document.querySelector('#home').onclick=()=>run(home);document.querySelector('#login').onclick=()=>run(token()?admin:login);document.querySelector('#logout').onclick=()=>run(async()=>{try{await api('logout','POST',undefined,true);}catch(e){message('Sesión cerrada en este navegador. No se pudo confirmar la revocación en el servidor.');return;}finally{localStorage.removeItem('cv_token');nav();login();}message('Sesión cerrada');});nav();run(home);

window.addEventListener('storage',event=>{
    if(event.key==='cv_token'||event.key===null){
        nav();
        view.replaceChildren();
        run(token()?home:login);
    }
});
