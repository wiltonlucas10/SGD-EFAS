
@extends('sgd-page')
@section('title', 'Curso')

@section('content_header')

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

  <br>
  <!-- <a class="btn btn-default" href="{{ route('new-militar') }}">Adicionar novo Militar</a> -->
  <div class="row">
    <div class="col-sm-12 col-md-10">
      @can('create-pelotao')
        <a class="btn btn-primary float-left" href="{{ route('new-pelotao') }}">Cadastrar Pelotão</a>
      @endcan
    </div>
    <div class="col-sm-12 col-md-2 ">
      <a class="btn btn-primary float-right" href="{{ route('cursos') }}">Voltar</a>

    </div>
  </div>

@stop

@section('content')


  <div class="card" >

    <div class="card-header">
        <div class="card-title">
          <strong>{{ $curso->titulo }}</strong>
        </div>
    </div>

    <div class="card-body">
      <table id="table-users" class="table table-hover" width="100%">
          <thead>
            <tr>
              <th>
                ID
              </th>
              <th>
                Pelotão
              </th>
              <th>
                Militares
              </th>
              <th>
                CA / CIA
              </th>
              <th></th>
            </tr>
          </thead>
          <tbody>
          @forelse($curso->pelotoes as $p)
            <tr>
              <td>{{ $p->id }}</td>
              <td>{{ $p->titulo }}</td>
              <td> <a href="{{ route('turma', $p->id) }}">{{ $p->militares->count() }}</a> </td>
              <td>
                <form class="altera_ca" action="{{ route('altera-ca-pelotao') }}" method="post">
                    @csrf
                    <input type="hidden" name="id" value="{{ $p->id }}">
                    <select class="form-control" name="ca_id">
                      <option value="">Selecione...</option>
                      @forelse($cas as $ca)
                        @if($p->ca != null && $p->ca->id == $ca->id)
                          <option selected value="{{ $ca->id }}">{{ $ca->titulo }}</option>
                        @else
                          <option value="{{ $ca->id }}">{{ $ca->titulo }}</option>
                        @endif
                      @empty
                        <option value="">Nenhum CA disponível.</option>
                      @endforelse
                    </select>

              </form>

              </td>
              <td style="text-align:right">
                <a href="{{ route('form-pelotao', $p->id) }}" class="btn btn-primary float-left"> <i class="fas fa-edit"></i> </a>

                <form class="apaga_pelotao" action="{{ route('delete-pelotao') }}" method="post">
                  @csrf
                  @method('DELETE')
                  <input type="hidden" name="id" value="{{ $p->id }}">
                  <button type="submit" class="btn btn-danger"> <i class="fas fa-trash"></i> </a>
                </form>
             </td>
            </tr>
          @empty
            <p> Nenhuma usuário cadastrado.</p>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
@stop

@section('plugins.Datatables', true)
@section('js')
    <script type="text/javascript">
    $(document).ready(function() {
      // $('#table-users').DataTable({
      //       "language": {
      //           "lengthMenu": "Exibindo _MENU_ registros por página",
      //           "zeroRecords": "Nada encontrado",
      //           "info": "Exibindo _PAGE_ página de _PAGES_ - Total de registros _MAX_",
      //           "infoEmpty": "Nenhum registro disponível",
      //           "infoFiltered": "(Total de _MAX_ registros)",
      //           "search": "Buscar:",
      //           "previous": "Anterior",
      //           "next": "Próxima",
      //       },
      //       "columnDefs": [
      //         { "orderable": false, "targets": [0] }
      //       ],
      //   });

      $('.altera_ca').on('change',function(e){
            e.preventDefault() // Don't post the form, unless confirmed
            if (confirm('Tem certeza que quer alterar o CA / CIA deste pelotão?')) {
                // Post the form
                $(e.target).closest('form').submit() // Post the surrounding form
            }
        });

    });
    </script>
@stop
