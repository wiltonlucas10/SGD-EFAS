@extends('sgd-page')

@section('content')

<div class="row">
  <div class="col-sm-12 col-md-10">
    @if ($errors->any())
      <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
        </ul>
      </div><br />
    @endif
    @if(session()->get('success'))
      <div class="alert alert-success">
        {{ session()->get('success') }}
      </div><br />
    @endif
  </div>

</div>
<br>

@if(!session()->get('success'))
<div class="row justify-content-md-center">
 <div class="card" style="width: 36rem;">
  <div class="card-header {{ $tipo == 'falha'?'bg-danger':'bg-primary' }}">
    <div class="card-title col-12"  style="text-align:center; font-size:20px;">
      <strong style="text-transform:uppercase">{{ $tipo == 'falha'?'Reportar falhas no sistema':'Sugerir melhorias no sistema' }}</strong>
    </div>
  </div>
  <div class="card-body">

      <form action="{{ route('store-report') }}" method="post">
          @method('POST')
          @csrf

          <div class="row justify-content-md-center">
            <div class="col-md-12 col-sm-12">
              <div class="form-group">
                <label>{{ $tipo == 'falha'?'Descreva abaixo a falha encontrada.':'Descreva abaixo a melhoria sugerida.' }}</label>

                <div class="input-group">
                  <textarea name="texto" rows="8" cols="80"></textarea>
                  <input type="hidden" name="tipo" value="{{ $tipo }}">
                </div>
                <!-- /.input group -->
              </div>
              <!-- /.form group -->
            </div>

          <div class="row justify-content-md-center">
            <div class="col-md-12 col-sm-12">
              <button type="submit" class="btn {{ $tipo == 'falha'?'btn-danger':'btn-primary' }}" style="min-width:100%" name="solicitar">Enviar</button>
            </div>
          </div>

      </form>

  </div>
</div>
</div>
@endif
@endsection

@section('js')
    <script type="text/javascript">

    </script>
@stop
