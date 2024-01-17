@extends('sgd-page')
@section('css3')
<style media="screen">
/* Navegação Lateral */

.main-sidebar {
  background-color: #212121 !important;
  color: #FFF !important;
}
.nav-link{
  /* color:red !important; */
  /* background-color: #b71c1c !important; */
  color:#eceff1 !important;
}
.brand-text{
  color:#eceff1 !important;
}
.nav-link.active{
  /* color:red !important; */
  /* background-color: #b71c1c !important; */
  background-color: #28689F !important;
  color:#FFF !important;
}
.nav-treeview .nav-item .nav-link{
  background-color: rgba(0,0,0,.1) !important;
  color:#212529 !important;
}

.nav-treeview .nav-item .nav-link.active{
  background-color: #b71c1c !important;
  color:#FFF !important;
}

/* FIM Navegação Lateral */

/* Navegação Topo */
.main-header {
  background-color: #004d40  !important;
}
.main-header ul li a{
  color: #FFFFFF !important;
}
.user-footer a{
  background-color: #004d40  !important;
}
.user-header{
  background-color: #004d40 !important;
}


/* Fim Navegação Topo */
</style>

@stop
