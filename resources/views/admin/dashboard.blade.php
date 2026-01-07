<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="description" content="">
<meta name="author" content="Mark Otto, Jacob Thornton, and Bootstrap contributors">
<meta name="generator" content="Astro v5.9.2">
<title>oneHealth | Consultas agendadas</title>
<link rel="canonical" href="https://getbootstrap.com/docs/5.3/examples/dashboard/">
<script src="../assets/js/color-modes.js"></script>
<link href="{{asset('css/bootstrap.min.css')}}" rel="stylesheet">
<meta name="theme-color" content="#712cf9">
<link href="{{asset('css/dashboard.css')}}" rel="stylesheet">
<link href="{{asset('css/bootstrap.min.css')}}" rel="stylesheet">
<style>
.bd-placeholder-img{font-size:1.125rem;text-anchor:middle;-webkit-user-select:none;-moz-user-select:none;user-select:none}@media (min-width: 768px){.bd-placeholder-img-lg{font-size:3.5rem}}.b-example-divider{width:100%;height:3rem;background-color:#0000001a;border:solid rgba(0,0,0,.15);border-width:1px 0;box-shadow:inset 0 .5em 1.5em #0000001a,inset 0 .125em .5em #00000026}.b-example-vr{flex-shrink:0;width:1.5rem;height:100vh}.bi{vertical-align:-.125em;fill:currentColor}.nav-scroller{position:relative;z-index:2;height:2.75rem;overflow-y:hidden}.nav-scroller .nav{display:flex;flex-wrap:nowrap;padding-bottom:1rem;margin-top:-1px;overflow-x:auto;text-align:center;white-space:nowrap;-webkit-overflow-scrolling:touch}.btn-bd-primary{--bd-violet-bg: #712cf9;--bd-violet-rgb: 112.520718, 44.062154, 249.437846;--bs-btn-font-weight: 600;--bs-btn-color: var(--bs-white);--bs-btn-bg: var(--bd-violet-bg);--bs-btn-border-color: var(--bd-violet-bg);--bs-btn-hover-color: var(--bs-white);--bs-btn-hover-bg: #6528e0;--bs-btn-hover-border-color: #6528e0;--bs-btn-focus-shadow-rgb: var(--bd-violet-rgb);--bs-btn-active-color: var(--bs-btn-hover-color);--bs-btn-active-bg: #5a23c8;--bs-btn-active-border-color: #5a23c8}.bd-mode-toggle{z-index:1500}.bd-mode-toggle .bi{width:1em;height:1em}.bd-mode-toggle .dropdown-menu .active .bi{display:block!important}
</style>
</head> 
<body> 
<!-- 
<header class="navbar sticky-top bg-dark flex-md-nowrap p-0 shadow" data-bs-theme="dark"> <a class="navbar-brand col-md-3 col-lg-2 me-0 px-3 fs-6 text-white" href="#">Company name</a> <ul class="navbar-nav flex-row d-md-none"> <li class="nav-item text-nowrap"> <button class="nav-link px-3 text-white" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSearch" aria-controls="navbarSearch" aria-expanded="false" aria-label="Toggle search"> <svg class="bi" aria-hidden="true"><use xlink:href="#search"></use></svg> </button> </li> <li class="nav-item text-nowrap"> <button class="nav-link px-3 text-white" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebarMenu" aria-controls="sidebarMenu" aria-expanded="false" aria-label="Toggle navigation"> <svg class="bi" aria-hidden="true"><use xlink:href="#list"></use></svg> </button> </li> </ul> <div id="navbarSearch" class="navbar-search w-100 collapse"> <input class="form-control w-100 rounded-0 border-0" type="text" placeholder="Search" aria-label="Search"> 
<form action="" method="GET" class="d-none d-md-inline-block form-inline ms-auto me-0 me-md-3 my-2 my-md-0">
    </div> 
    
        <div class="input-group">
            <input type="search" name="busca" value="" class="form-control" aria-describedby="btnNavbarSearch" aria-label="Search for..." placeholder="Pesquise algo...">
            <button type="submit" class="btn btn-info" id="btnNavbarSearch" type="button">
            <svg xmlns="http://www.w3.org/2000/svg" class="svg-inline--fa fa-magnifying-glass" role="img" aria-hidden="true" viewBox="0 0 512 512" focusable="false" data-prefix="fas" data-icon="magnifying-glass" data-fa-i2svg=""><path fill="currentColor" d="M 416 208 c 0 45.9 -14.9 88.3 -40 122.7 L 502.6 457.4 c 12.5 12.5 12.5 32.8 0 45.3 s -32.8 12.5 -45.3 0 L 330.7 376 c -34.4 25.2 -76.8 40 -122.7 40 C 93.1 416 0 322.9 0 208 S 93.1 0 208 0 S 416 93.1 416 208 Z M 208 352 a 144 144 0 1 0 0 -288 a 144 144 0 1 0 0 288 Z" /></svg>
           </button>
        </div>
    </form>
    <ul class="navbar-nav flex-row d-md-none"> 
    <li class="nav-item text-nowrap"> <button class="nav-link px-3 text-white" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSearch" aria-controls="navbarSearch" aria-expanded="false" aria-label="Toggle search"> <svg class="bi" aria-hidden="true"><use xlink:href="#search"></use></svg> </button> </li> <li class="nav-item text-nowrap"> <button class="nav-link px-3 text-white" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebarMenu" aria-controls="sidebarMenu" aria-expanded="false" aria-label="Toggle navigation"> <svg class="bi" aria-hidden="true"><use xlink:href="#list"></use></svg> 
</button> 
</li> </ul>
</header> -->

<nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">

            <a class="navbar-brand ps-3" href="index.html">Painél administrativo</a>

            <form action="" method="GET" class="d-none d-md-inline-block form-inline ms-auto me-0 me-md-3 my-2 my-md-0">

                <div class="input-group">
                    <input type="search" name="busca" value="" class="form-control" aria-describedby="btnNavbarSearch" aria-label="Search for..." placeholder="Pesquise algo...">
                    <button type="submit" class="btn btn-info" id="btnNavbarSearch" type="button">
                    <svg xmlns="http://www.w3.org/2000/svg" class="svg-inline--fa fa-magnifying-glass" role="img" aria-hidden="true" viewBox="0 0 512 512" focusable="false" data-prefix="fas" data-icon="magnifying-glass" data-fa-i2svg=""><path fill="currentColor" d="M 416 208 c 0 45.9 -14.9 88.3 -40 122.7 L 502.6 457.4 c 12.5 12.5 12.5 32.8 0 45.3 s -32.8 12.5 -45.3 0 L 330.7 376 c -34.4 25.2 -76.8 40 -122.7 40 C 93.1 416 0 322.9 0 208 S 93.1 0 208 0 S 416 93.1 416 208 Z M 208 352 a 144 144 0 1 0 0 -288 a 144 144 0 1 0 0 288 Z" /></svg>
                   </button>
                </div>
            </form>
        
            <ul class="navbar-nav flex-row d-md-none"> <li class="nav-item text-nowrap"> <button class="nav-link px-3 text-white" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSearch" aria-controls="navbarSearch" aria-expanded="false" aria-label="Toggle search"> <svg class="bi" aria-hidden="true"><use xlink:href="#search"></use></svg> </button> </li> <li class="nav-item text-nowrap"> <button class="nav-link px-3 text-white" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebarMenu" aria-controls="sidebarMenu" aria-expanded="false" aria-label="Toggle navigation"> <svg class="bi" aria-hidden="true"><use xlink:href="#list"></use></svg> </button> </li> </ul>
            
        </nav> 


        <div class="container-fluid"> <div class="row"> 

        <div class="sidebar border border-right col-md-3 col-lg-2 p-0 bg-body-tertiary"> 
        <div class="offcanvas-md offcanvas-end bg-body-tertiary" tabindex="-1" id="sidebarMenu" aria-labelledby="sidebarMenuLabel"> <div class="offcanvas-header"> <h5 class="offcanvas-title" id="sidebarMenuLabel">Company name</h5> <button type="button" class="btn-close" data-bs-dismiss="offcanvas" data-bs-target="#sidebarMenu" aria-label="Close"></button> </div> <div class="offcanvas-body d-md-flex flex-column p-0 pt-lg-3 overflow-y-auto"> 
            
        <ul class="nav flex-column"> 
            
        <li class="nav-item"> <a class="nav-link d-flex align-items-center gap-2 active" aria-current="page" href="{{route ('admin.index')}}">
        
        <i class="fa fa-calendar text-muted"></i> Consultas agendedas
        
    </a> 
        </li> 
    
    <li class="nav-item"> <a class="nav-link d-flex align-items-center gap-2" href="{{route ('get-doctores.index')}}">
    
    <i class="fa fa-user-doctor text-muted"></i>Doctores

    </a>
    </li> 

    <li class="nav-item"> <a class="nav-link d-flex align-items-center gap-2" href="{{ route ('doctor.create') }}">
    <i class="fa fa-user-tie text-muted"></i>Adicionar doctor
</a> 

    <li class="nav-item"> <a class="nav-link d-flex align-items-center gap-2" href="{{ route ('admin.create') }}">
    <i class="fa fa-user-tie text-muted"></i>Adicionar administrador
</a> 

</li> 

</ul> 
    <hr class="my-3"> <ul class="nav flex-column mb-auto"> 
    <!-- <li class="nav-item"> <a class="nav-link d-flex align-items-center gap-2" href="#">
    <i class="fa fa-cog text-muted"></i> Settings
    </a> </li>  -->
    <li class="nav-item"> <a class="nav-link d-flex align-items-center gap-2" href="#">
    <i class="fa fa-sign-out text-muted"></i> Terminar sessão
    </a> </li> 
</ul> 
</div> 
</div> 
</div> 

<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4"> 
    
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom"> 

<h1 class="h2">Consultas agendadas</h1> <div class="btn-toolbar mb-2 mb-md-0"> 

<div class="btn-group me-2"> <button type="button" class="btn btn-sm btn-outline-secondary">Share</button> <button type="button" class="btn btn-sm btn-outline-secondary">Export</button> </div> <button type="button" class="btn btn-sm btn-outline-secondary dropdown-toggle d-flex align-items-center gap-1"> <svg class="bi" aria-hidden="true"><use xlink:href="#calendar3">

</use></svg>

Esta semana
</button> 
</div> 
</div>


<div class="table-responsive small"> 

<table class="table table-striped table-sm"> 

<thead class="bg-dark">
     <tr class="bg-dark"> 
        <th class="bg-info text-light" scope="col">#</th> 
        <th class="bg-info text-light" scope="col">Nome</th> 
        <th class="bg-info text-light" scope="col">Especialidade</th> 
        <th class="bg-info text-light" scope="col">Consulta feita em</th> 
        <th class="bg-info text-light" scope="col">Contacto</th> 
        <th class="bg-info text-light" scope="col">Ações</th> 
    </tr> 
    </thead> 
    
    <tbody>
        @foreach($consultas as $dado)
        <tr> 
            <td>{{$dado->id}}</td> 
            <td>{{$dado->nome}}</td>
            <td>{{$dado->especialidade}}</td>
            <td>{{$dado->created_at}}</td> 
            
            <td>
                <a href="https://wa.me/{{$dado->telefone}}" class="btn btn-success text-light"><i class=" fab fa-whatsapp"></i></a>
                <a href="mailto:{{$dado->email}}" class="btn btn-primary text-light"><i class=" fa fa-envelope-open"></i></a>
                <a href="sms:+244{{$dado->telefone}}" class="btn btn-dark text-light"><i class=" fa fa-comment-sms"></i></a>


            </td> 

            <td style="display:flex">

      <button type="button" class="btn btn-info text-light" data-bs-toggle="modal" data-bs-target="#ver{{$dado->id}}">
      <i class="fa fa-eye" style="color:aliceblue;"></i>
      </button>

      <button type="button" class="btn btn-info text-light" data-bs-toggle="modal" data-bs-target="#att">
          <i class=" fa fa-pencil"></i>
        </button>
                
            <form action="{{route('consultas.destroy', $dado->id)}}" method="post" >
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger text-light"><i class="fa fa-trash-alt"></i></button>
        </form>
                


            </td> 
        </tr>

</tr> 



    
<!-- The Modal -->
<div class="modal" id="att">
  <div class="modal-dialog">
    <div class="modal-content">

      <!-- Modal Header -->
      <div class="modal-header">
        <h4 class="modal-title">Att</h4>
        <button type="button" class="btn-close btn btn-light flex-end" data-bs-dismiss="modal">&times;</button>
      </div>

      <!-- Modal body -->
      <div class="modal-body">
        <h1>Funcionalidade será adicionada em breve</h1>
    </div>

      <!-- Modal footer -->
      <div class="modal-footer">
        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Ok</button>
      </div>

    </div>
  </div>
</div> 


    
<!-- The Modal -->
<div class="modal" id="ver{{$dado->id}}">
  <div class="modal-dialog">
    <div class="modal-content">

      <!-- Modal Header -->
      <div class="modal-header">
        <h4 class="modal-title">{{$dado->nome}}</h4>
        <button type="button" class="btn-close btn btn-light flex-end" data-bs-dismiss="modal">&times;</button>
      </div>

      <!-- Modal body -->
      <div class="modal-body">
        <h4>Descrição :</h4>
        <p>{{$dado->descricao}}</p>
        <hr>
        <p>Adicionad em: {{$dado->created_at}}</p>
        <a href="https://wa.me/{{$dado->telefone}}" class="btn btn-success text-light"><i class=" fab fa-whatsapp"></i></a>
                <a href="mailto:{{$dado->email}}" class="btn btn-primary text-light"><i class=" fa fa-envelope-open"></i></a>
                <a href="sms:+244{{$dado->telefone}}" class="btn btn-dark text-light"><i class=" fa fa-comment-sms"></i></a>
      </div>

      <!-- Modal footer -->
      <div class="modal-footer">
        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Ok</button>
      </div>

    </div>
  </div>
</div> 

@endforeach
 </tbody> 
</table> 

</div> 
</main> 
</div>
 </div>

<script src="{{asset('js/bootstrap.js')}}" class="astro-vvvwv3sm"></script> 
<script src="{{asset('js/bootstrap.min.js')}}" class="astro-vvvwv3sm"></script> 
<script src="{{asset('js/bootstrap.bundle.js')}}" class="astro-vvvwv3sm"></script> 
<script src="{{asset('js/bootstrap.bundle.min.js')}}" class="astro-vvvwv3sm"></script> 
<script src="{{asset('js/all.js')}}" class="astro-vvvwv3sm"></script> 
<script src="{{asset('js/dashboard.js')}}" class="astro-vvvwv3sm"></script> 
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.3.2/dist/chart.umd.js" integrity="sha384-eI7PSr3L1XLISH8JdDII5YN/njoSsxfbrkCTnJrzXt+ENP5MOVBxD+l6sEG4zoLp" crossorigin="anonymous" class="astro-vvvwv3sm"></script><script src="dashboard.js" class="astro-vvvwv3sm"></script> 
</body>
</html>