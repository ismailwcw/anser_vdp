
const type = document.getElementById('type');
const excel = document.getElementById('excel');
const sheet = document.getElementById('sheet');


type.onchange = () => {
excel.style.display = type.value === 'excel' ? 'block' : 'none';
sheet.style.display = type.value === 'sheet' ? 'block' : 'none';
};


document.getElementById('importForm').onsubmit = e => {
e.preventDefault();
fetch('preview', { method:'POST', body:new FormData(e.target) })
.then(r=>r.text())
.then(d=>{
document.getElementById('preview').innerHTML=d;
document.getElementById('confirm').style.display='block';
});
};


document.getElementById('confirm').onclick = ()=>{
fetch('import.php').then(r=>r.text()).then(alert);
};
// bulk-upload.js END
