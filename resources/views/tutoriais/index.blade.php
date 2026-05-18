@extends('sgd-page')
@section('title', 'Tutoriais')

@section('content_header')
  @if ($errors->any())
    <div class="alert alert-danger">
      <ul>
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
    <br />
  @endif

  @if(session()->get('success'))
    <div class="alert alert-success">
      {{ session()->get('success') }}
    </div>
    <br />
  @endif
@stop

@section('content')

<div class="row mb-3">
  <div class="col-12 d-flex justify-content-between">
    <a href="{{ url()->previous() }}">
      <button class="btn btn-primary font-weight-bold">
        <i class="fa fa-arrow-left mr-2"></i> Voltar
      </button>
    </a>
  </div>
</div>

<div class="card shadow">
  <div class="card-header bg-primary">
    <h3 class="text-center text-uppercase font-weight-bold text-white mb-0">
      Tutoriais
    </h3>
  </div>

 <div class="card-body">
  <div class="row">
<div class="card-body">
  <div class="row">

    @php
    $files = [];

    if(auth()->user()->can('super-user')) {
        $files = \Illuminate\Support\Facades\File::files(
          public_path('arquivos/tutoriais')
        );
    } elseif(auth()->user()->can('painel-administrativo')) {
        $files = \Illuminate\Support\Facades\File::files(
          public_path('arquivos/tutoriais_fiscalizador')
        );
    } else {
        $files = \Illuminate\Support\Facades\File::files(
          public_path('arquivos/tutoriais_discentes')
        );
    }
    @endphp


    @forelse($files as $file)
      @php
        // Nome do arquivo
        $filename = $file->getFilename();

        //(sem extensão, espaços bonitinhos e inicial maiúscula)
        $title = pathinfo($filename, PATHINFO_FILENAME);
            
        $title = str_replace(['-', '_'], ' ', $title);
        $title = ucwords($title);

        // Detecta extensão
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

        switch($ext) {
          case 'pdf':   
            $icon = 'fa-file-pdf text-danger'; 
            $desc = 'Documento em PDF para consulta.';
            break;
          case 'mp4': case 'avi': case 'mov':   
            $icon = 'fa-video text-primary'; 
            $desc = 'Vídeo explicativo passo a passo.';
            break;
          case 'doc': case 'docx':
            $icon = 'fa-file-word text-info';
            $desc = 'Arquivo Word com instruções.';
            break;
          case 'ppt': case 'pptx':
            $icon = 'fa-file-powerpoint text-warning';
            $desc = 'Apresentação em PowerPoint.';
            break;
          case 'xlsx': case 'xls':
            $icon = 'fa-file-excel text-success';
            $desc = 'Planilha Excel de apoio.';
            break;
          default:      
            $icon = 'fa-file-alt text-muted'; 
            $desc = 'Arquivo disponível para download/visualização.';
            break;
        }
      @endphp

      <div class="col-md-6 mb-4">
        <a href="{{ asset('arquivos/tutoriais/'.$filename) }}" target="_blank"
           class="tutorial-link d-flex align-items-center gap-3 p-3 border rounded shadow-sm text-decoration-none">
          <i class="fas {{ $icon }} fa-2x"></i>
          <div>
            <h5 class="fw-bold mb-1 ml-2">{{ $title }}</h5>
            <p class="text-muted mb-0 ml-2">{{ $desc }}</p>
          </div>
        </a>
      </div>
    @empty
      <div class="col-12 text-center text-muted">
        Nenhum tutorial disponível no momento.
      </div>
    @endforelse
  </div>
</div>


{{-- Estilo para os cards --}}
<style>
  .tutorial-link {
    display: flex;
    align-items: flex-start;
    padding: 1.2rem;
    border: 1px solid #ddd;
    border-radius: .5rem;
    text-decoration: none;
    color: #212529;
    background: #fff;
    box-shadow: 0 2px 6px rgba(0,0,0,0.05);
    transition: all .2s ease-in-out;
    height: 100%;
  }
  .tutorial-link:hover {
    background: #f8f9fa;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
  }
  .tutorial-icon {
    font-size: 2.5rem;
    margin-right: 1.5rem;
    margin-top: .2rem;
  }
</style>

@stop
