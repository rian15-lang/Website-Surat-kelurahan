<?php
include '../includes/auth.php';
include '../config/database.php';
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Menu Manager</title>


<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
.nested-sortable{
    list-style:none;
    padding-left:25px;
    position:relative;
}

.nested-sortable::before{
    content:'';
    position:absolute;
    left:10px;
    top:0;
    bottom:0;
    width:2px;
    background:#e5e7eb;
}

.nested-sortable li{
    position:relative;
    margin-bottom:10px;
}

.nested-sortable li::before{
    content:'';
    position:absolute;
    top:18px;
    left:-15px;
    width:15px;
    height:2px;
    background:#e5e7eb;
}

.menu-card{
    background:#ffffff;
    border-radius:14px;
    padding:12px 16px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    box-shadow:0 2px 8px rgba(0,0,0,0.05);
    transition:all .2s ease;
}

.menu-card:hover{
    transform:translateY(-2px);
    box-shadow:0 6px 18px rgba(0,0,0,0.08);
}

.menu-left{
    display:flex;
    align-items:center;
    gap:10px;
}

.menu-title{
    font-weight:500;
}

.drag-handle{
    cursor:move;
    color:#9ca3af;
}

.menu-location{
    font-size:12px;
    color:#6b7280;
}


.menu-group{
    border:1px solid #e5e7eb;
    padding:15px;
    border-radius:14px;
    background:#f9fafb;
}

.toggle-collapse{
    cursor:pointer;
    margin-right:6px;
    color:#6b7280;
}

.menu-card{
    background:#fff;
    border-radius:14px;
    padding:12px 16px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    box-shadow:0 2px 8px rgba(0,0,0,0.05);
}

</style>
<?php include 'includes/header.php'; ?>
</head>
<body>
<div class="d-flex">

<?php include 'includes/sidebar.php'; ?>

<div class="main w-100">

<?php include 'includes/topbar.php'; ?>

<div class="container mt-4">
<h4>Menu Manager</h4>

<button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#modalForm">
+ Tambah Menu
</button>

<div id="menuList"></div>
</div>

<!-- MODAL -->
<div class="modal fade" id="modalForm">
<div class="modal-dialog">
<div class="modal-content">
<form id="formMenu">

<div class="modal-header">
<h5>Form Menu</h5>
<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
</div>

<div class="modal-body">

<input type="hidden" name="id" id="id">

<div class="mb-2">
<label>Nama Menu</label>
<input type="text" name="nama" class="form-control" required>
</div>

<div class="mb-2">
<label>Link Type</label>
<select name="tipe" class="form-select" id="tipeLink">
<option value="internal">Internal (Halaman)</option>
<option value="external">External (URL)</option>
</select>
</div>

<div class="mb-2" id="internalBox">
<label>Pilih Halaman</label>
<select name="halaman_slug" class="form-select">
<option value="">-- Pilih Halaman --</option>
<?php
$q=mysqli_query($con,"SELECT slug,judul FROM halaman");
while($h=mysqli_fetch_assoc($q)){
echo "<option value='$h[slug]'>$h[judul]</option>";
}
?>
</select>
</div>

<div class="mb-2 d-none" id="externalBox">
<label>Link URL</label>
<input type="text" name="link" class="form-control">
</div>

<div class="mb-2">
<label>Parent Menu</label>
<select name="parent_id" class="form-select">
<option value="0">Menu Utama</option>
<?php
$q=mysqli_query($con,"SELECT id,nama FROM menu WHERE parent_id=0");
while($m=mysqli_fetch_assoc($q)){
echo "<option value='$m[id]'>$m[nama]</option>";
}
?>
</select>
</div>

<div class="mb-2">
<label>Lokasi</label>
<select name="lokasi" class="form-select">
<option value="header">Header</option>
<option value="footer">Footer</option>
</select>
</div>

</div>

<div class="modal-footer">
<button type="submit" class="btn btn-success">Simpan</button>
</div>

</form>
</div>
</div>
</div>
<?php include 'includes/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>

<script>

loadMenu();

function loadMenu(){
    fetch('aksi/menu_action.php?action=load')
    .then(res=>res.text())
    .then(data=>{
        document.getElementById('menuList').innerHTML=data;
        initAllSortable();
    });
}

/* ================================
   INIT NESTED SORTABLE
================================ */

function initSortable(el){

    new Sortable(el,{
        group:{
            name:'nested',
            pull:true,
            put:true
        },
        animation:150,
        fallbackOnBody:true,
        swapThreshold:0.65,
        handle:'.drag-handle',

        onAdd:function(evt){
            // otomatis buat UL jika pindah ke parent tanpa child
            saveOrder();
        },

        onEnd:function(){
            saveOrder();
        }
    });

    el.querySelectorAll(':scope > li > ul').forEach(child=>{
        initSortable(child);
    });
}


function initAllSortable(){
    document.querySelectorAll('.nested-sortable').forEach(el=>{
        initSortable(el);
    });
}

/* ================================
   BUILD HIERARCHY
================================ */

function buildHierarchy(container,parent=0,lokasi=null){

    let data=[];

    container.querySelectorAll(':scope > li').forEach((li,index)=>{

        let id = li.dataset.id;

        data.push({
            id: id,
            parent_id: parent,
            urutan: index+1,
            lokasi: lokasi
        });

        let child = li.querySelector(':scope > ul');

        if(child){
            data = data.concat(
                buildHierarchy(child, id, lokasi)
            );
        }

    });

    return data;
}



/* ================================
   SAVE ORDER
================================ */

function saveOrder(){

    let data=[];

    document.querySelectorAll('.menu-group').forEach(group=>{

        let root = group.querySelector(':scope > ul');
        if(!root) return;

        let lokasi = root.dataset.lokasi;

        data = data.concat(
            buildHierarchy(root,0,lokasi)
        );

    });

    fetch('aksi/menu_action.php?action=sort',{
        method:'POST',
        headers:{'Content-Type':'application/json'},
        body:JSON.stringify(data)
    });

}


/* ================================
   TOGGLE STATUS (Switch)
================================ */

document.addEventListener('change',function(e){
    if(e.target.classList.contains('toggle-switch')){
        let id = e.target.dataset.id;

        fetch('aksi/menu_action.php?action=toggle&id='+id);
    }
});

/* ================================
   SIMPAN MENU BARU
================================ */

formMenu.addEventListener('submit',function(e){
    e.preventDefault();

    let formData=new FormData(this);

    fetch('aksi/menu_action.php?action=simpan',{
        method:'POST',
        body:formData
    })
    .then(res=>res.json())
    .then(r=>{
        loadMenu();
        Swal.fire({
            icon:'success',
            title:'Berhasil',
            timer:1200,
            showConfirmButton:false
        });
        bootstrap.Modal.getInstance(
            document.getElementById('modalForm')
        ).hide();
    });
});

/* ================================
   TIPE LINK SWITCH
================================ */

document.getElementById('tipeLink').addEventListener('change',function(){
    if(this.value=='external'){
        externalBox.classList.remove('d-none');
        internalBox.classList.add('d-none');
    }else{
        externalBox.classList.add('d-none');
        internalBox.classList.remove('d-none');
    }
});


/*++++++++++++++++++++
COLLAPSE
=======================*/

document.addEventListener('click',function(e){
    if(e.target.classList.contains('toggle-collapse')){
        let li = e.target.closest('li');
        let child = li.querySelector(':scope > ul');

        if(child){
            child.classList.toggle('d-none');
            e.target.classList.toggle('bi-chevron-down');
            e.target.classList.toggle('bi-chevron-right');
        }
    }
});


document.addEventListener('dragover',function(e){

    let li = e.target.closest('li');

    if(li && !li.querySelector(':scope > ul')){
        let ul = document.createElement('ul');
        ul.classList.add('nested-sortable');
        ul.dataset.lokasi = li.closest('.nested-sortable').dataset.lokasi;
        li.appendChild(ul);
        initSortable(ul);
    }

});

</script>


</body>
</html>
