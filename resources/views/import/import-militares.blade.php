@extends('sgd-page')

@section('content')

<div class="row mb-3">
    <div class="col-12 d-flex justify-content-start"> 
        <a class="btn btn-primary" href="{{ route('import-militares') }}">
            <i class="fa fa-arrow-left mr-2"></i> Voltar
        </a>
    </div>
</div>

<div class="card shadow border-0">
    <div class="card-header bg-primary text-white">
        <h3 class="text-center text-uppercase font-weight-bold mb-0">
            Militares importados para o Sistema
        </h3>
    </div>
</div>

<div class="card-body bg-light">

    {{-- Debug no console --}}
    <script>
        const militares = @json($militares);
        console.table(militares);
    </script>

    {{-- Resumo --}}
    @php
        $total = count($militares);
        $novos = collect($militares)->where('novo', true)->count();
        $existentes = $total - $novos;
    @endphp

    <div class="mb-3">
        <strong>Total de militares processados:</strong> {{ $total }} |
        <span class="text-success"><strong>Novos:</strong> {{ $novos }}</span> |
        <span class="text-danger"><strong>Já cadastrados:</strong> {{ $existentes }}</span>
    </div>

    <div class="table-responsive">
        <table class="table table-striped table-bordered table-hover">
            <thead class="thead-dark">
                <tr>
                    <th>#</th>
                    <th>Nº PM</th>
                    <th>Nome</th>
                    <th>P/Grad</th>
                    <th>Turma/Pelotão</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($militares as $m)
                    <tr class="{{ $m['novo'] ? 'table-success' : 'table-danger' }}">
                        <td>{{ $m['count'] }}</td>
                        <td>{{ $m['nro_policia'] }}</td>
                        <td>{!! $m['nome_completo'] !!}</td>
                        <td>{{ $m['pgrad_id'] }} PM</td>
                        <td>{{ $m['pelotao_id'] }}</td>
                        <td>
                            @if($m['novo'])
                                <span class="badge badge-success">Cadastrado com Sucesso!</span>
                            @else
                                <span class="badge badge-danger">Já Cadastrado</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted">Nenhum militar importado.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

@stop
