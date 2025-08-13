document.addEventListener('DOMContentLoaded',()=>{
  document.querySelectorAll('textarea[data-autosize]').forEach(t=>{
    const r=()=>{t.style.height='auto'; t.style.height=(t.scrollHeight+4)+'px'}; t.addEventListener('input',r); r();
  });
});