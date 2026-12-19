// AJAX: fetch matching records as JSON without reloading the page.
let searchNumber=0;
function hidden(form,name,value) {
    const input=document.createElement('input'); input.type='hidden'; input.name=name; input.value=value; form.appendChild(input);
}
function addButton(form,label,action,danger=false) {
    const button=document.createElement('button'); button.name='action'; button.value=action; button.textContent=label;
    if(danger) { button.className='danger'; button.onclick=()=>confirm('Delete customer and associated records?'); }
    form.appendChild(button);
}
function actionForm(row) {
    const form=document.createElement('form'); form.method='post';
    hidden(form,'token',document.getElementById('ajaxToken').value); hidden(form,'id',row.id);
    form.className='inline-form'; hidden(form,'status',row.status==='active'?'blocked':'active');
    addButton(form,row.status==='active'?'Block':'Activate','customer_status');
    addButton(form,'Delete','delete_customer',true);
    return form;
}
async function searchCustomers() {
    const current=++searchNumber;
    const query=document.getElementById('search').value;
    const status=document.getElementById('searchStatus'); status.textContent='Searching...';
    try {
        const response=await fetch('../control/admin_search_control.php?q='+encodeURIComponent(query));
        if(!response.ok) throw new Error('Search failed');
        const rows=await response.json();
        if(current!==searchNumber) return;
        const results=document.getElementById('results'); results.replaceChildren();
        const fields=['fullname','email','phone','status'];
        rows.forEach(row=>{
            const tr=document.createElement('tr'); fields.forEach(field=>{const td=document.createElement('td');td.textContent=row[field];tr.appendChild(td);});
            const td=document.createElement('td'); td.appendChild(actionForm(row)); tr.appendChild(td); results.appendChild(tr);
        });
        status.textContent=rows.length+' result(s)';
    } catch(error) { if(current===searchNumber) status.textContent='Search unavailable. Refresh or log in again.'; }
}
