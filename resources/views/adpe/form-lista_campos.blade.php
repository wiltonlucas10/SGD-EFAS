@extends('adpe.adpe-page')

@section('content')

<div class="row">
  <div class="col-sm-12 col-md-10">
  </div>
  <div class="col-sm-12 col-md-2 ">
    <a class="btn btn-primary float-right" href="{{ URL::previous() }}">Voltar</a>
  </div>
</div>
<br>

  <div class="card">
    <div class="card-header">
      <h3>Itens avaliados - {{ $adpe->titulo }}</h3>
    </div>
    <div class="card-body">
      <form class="" action="index.html" method="post">
        @csrf
        <div class="row justify-content-md-center">
          @forelse($campos as $campo)
            <div class="col-md-4">
              <div class="form-group">
                <input 
                  type="checkbox" 
                  name="{{$campo->id}}" 
                  value="" 
                  @if($adpe->lista_campos->whereIn('adpe_campo_id', $campo->id)->count() > 0)checked @endif
                />
                <label for="{{$campo->id}}" style="margin-right:10px;" >{{ $campo->titulo }}</label>
              </div>
            </div>
          @empty
            <div class="col-md-5">
            </div>
          @endforelse
        </div>
      </form>
    </div>
  </div>

@stop
