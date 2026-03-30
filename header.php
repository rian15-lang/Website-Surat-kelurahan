<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
<style type="text/css">
  /* =====================
   SIDEBAR BASE
/*============================*/
.sidebar{
  position:fixed;
  inset:0 auto 0 0;
  width:260px;
  background:linear-gradient(180deg,#14532d,#166534);
  color:#e5e7eb;
  transition:width .3s, transform .3s;
  z-index:1040;
  overflow-y:auto;
}

.sidebar.collapsed{
  overflow:visible !important;
  width:80px;
}

.sidebar.collapsed .has-submenu{
  position:relative;
}

.sidebar.collapsed .has-submenu > .submenu{
  position:absolute;
  left:70px;
  top:50%;
  transform:translateY(-50%);
  display:none;
  background:#14532d;
  padding:6px;
  border-radius:5px;
  box-shadow:0 10px 25px rgba(0,0,0,.35);
  z-index:9999;
}

.sidebar.collapsed .has-submenu.open > .submenu{
  display:block;
}

/* icon only */
.sidebar.collapsed .submenu span{
  display:none;
}

.sidebar.collapsed .submenu a{
  display:flex;
  justify-content:center;
  padding:10px;
}

/* =====================
   BRAND
===================== */
.sidebar-brand{
  text-align:center;
  position:sticky;
  top:0;
  z-index:10;
  background:linear-gradient(180deg,#14532d,#166534);
  padding-top:0rem;
  margin-bottom:1rem;
}


.brand-logo{
  width:48px;
  transition:.3s;
}

.sidebar.collapsed .brand-logo{
  width:40px;
}

.sidebar.collapsed .brand-text{
  display:none;
}

/* =====================
   MAIN
===================== */
.main{
  margin-left:260px;
  transition:.3s;
}

.main.collapsed{
  margin-left:80px;
}

/* =====================
   MENU ITEM
===================== */
.sidebar .nav-link{
  color:#e5e7eb;
  margin:5px 3px;
  padding:6px 5px;
  border-radius:5px;
  display:flex;
  align-items:center;
  gap:8px;
  transition:.2s;
}

.sidebar .nav-link:hover,
.sidebar .nav-link.active{
  background:rgba(255,255,255,.15);
}

.sidebar .nav-link i{
  font-size:20px;
  min-width:24px;
  text-align:center;
}

.sidebar.collapsed .nav-link{
  justify-content:center;
  padding:2px 0;
}

.sidebar.collapsed .nav-link span,
.sidebar.collapsed .arrow{
  display:none;
}

/* =====================
   SUBMENU NORMAL
===================== */
.has-submenu .submenu{
  display:none;
  list-style:none;
  padding-left:30px;
}

.has-submenu.open .submenu{
  display:block;
}

.submenu a{
  display:flex;
  align-items:center;
  gap:10px;
  padding:8px 12px;
  color:#e5e7eb;
  border-radius:8px;
  text-decoration:none;
  font-size:14px;
}

.submenu a:hover{
  background:rgba(255,255,255,.15);
}

/* =====================
   COLLAPSED FLOATING SUBMENU (FIX)
===================== */
.sidebar.collapsed .has-submenu{
  position:relative;
}

.sidebar.collapsed .has-submenu > .submenu{
  position:absolute;
  left:65px;
  top:50%;
  transform:translateY(-50%);
  display:none;
  background:#14532d;
  padding:6px;
  border-radius:12px;
  box-shadow:0 10px 25px rgba(0,0,0,.35);
  min-width:64px;
  z-index:2000;
}

.sidebar.collapsed .has-submenu.open > .submenu{
  display:block;
}

/* ikon only */
.sidebar.collapsed .submenu span{
  display:none;
}

.sidebar.collapsed .submenu li{
  list-style:none;
}

.sidebar.collapsed .submenu a{
  display:flex;
  justify-content:center;
  padding:10px;
}

.sidebar.collapsed .submenu a i{
  font-size:18px;
  min-width:24px;
  text-align:center;
}


/* =====================
   MOBILE
===================== */
@media(max-width:768px){
  .sidebar{
    transform:translateX(-100%);
  }
  .sidebar.show{
    transform:translateX(0);
  }
  .main,
  .main.collapsed{
    margin-left:0;
  }


}


</style>

<style>
  .navbar {
    height: 60px;
  }

  .dropdown-toggle::after {
    display: none;
  }

  .navbar .btn-success {
    border-radius: 10px;
  }


</style>
