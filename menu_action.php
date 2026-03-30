<?php
include '../../config/database.php';

if($_GET['action']=='load'){

$q=mysqli_query($con,"SELECT * FROM menu ORDER BY lokasi, parent_id, urutan ASC");

$menus=[];
while($m=mysqli_fetch_assoc($q)){
    $menus[$m['lokasi']][$m['parent_id']][]=$m;
}

function renderMenu($lokasi,$parent,$menus){
    if(!isset($menus[$lokasi][$parent])) return;

    echo "<ul class='nested-sortable' data-lokasi='$lokasi'>";
    foreach($menus[$lokasi][$parent] as $m){

        $checked = $m['status']=='aktif'?'checked':'';
        $childCount = isset($menus[$lokasi][$m['id']]) 
            ? count($menus[$lokasi][$m['id']]) : 0;

        echo "<li data-id='{$m['id']}'>

            <div class='menu-card'>

                <div class='menu-left'>
                    <i class='bi bi-chevron-down toggle-collapse'></i>
                    <i class='bi bi-grip-vertical drag-handle'></i>
                    <span class='menu-title'>{$m['nama']}</span>
                    
                    ".($childCount>0 ? 
                        "<span class='badge bg-primary ms-2'>$childCount</span>" 
                        : "")."
                </div>

                <div class='menu-right'>

                    <span class='menu-location'>
                        <i class='bi bi-geo-alt'></i> {$m['lokasi']}
                    </span>

                    <div class='form-check form-switch ms-3'>
                        <input class='form-check-input toggle-switch'
                            type='checkbox'
                            data-id='{$m['id']}'
                            $checked>
                    </div>

                </div>

            </div>";

        renderMenu($lokasi,$m['id'],$menus);

        echo "</li>";
    }
    echo "</ul>";
}

foreach(['header','footer','sidebar'] as $lok){
    echo "<h6 class='mt-4 text-uppercase'>$lok Menu</h6>";
    echo "<div class='menu-group'>";
    renderMenu($lok,0,$menus);
    echo "</div>";
}
}


if($_GET['action']=='simpan'){
$nama=$_POST['nama'];
$link=$_POST['link'] ?? null;
$slug=$_POST['halaman_slug'] ?? null;
$parent=$_POST['parent_id'];
$lokasi=$_POST['lokasi'];

mysqli_query($con,"INSERT INTO menu
(nama,link,halaman_slug,parent_id,lokasi)
VALUES
('$nama','$link','$slug','$parent','$lokasi')");

echo json_encode(['status'=>'ok']);
}

if($_GET['action']=='sort'){
$data=json_decode(file_get_contents("php://input"),true);

foreach($data as $d){
    mysqli_query($con,"UPDATE menu SET 
        parent_id='{$d['parent_id']}',
        urutan='{$d['urutan']}',
        lokasi='{$d['lokasi']}'
        WHERE id='{$d['id']}'");
}

echo json_encode(['status'=>'ok']);
}


if($_GET['action']=='toggle'){
$id=$_GET['id'];
$q=mysqli_fetch_assoc(mysqli_query($con,"SELECT status FROM menu WHERE id='$id'"));
$new=$q['status']=='aktif'?'nonaktif':'aktif';
mysqli_query($con,"UPDATE menu SET status='$new' WHERE id='$id'");
echo json_encode(['status'=>'ok']);
}
