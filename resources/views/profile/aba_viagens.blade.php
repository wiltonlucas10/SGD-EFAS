<div class="row">
  <div class="card border border-dark w-100">
    <div 
      class="card-header border-bottom border-dark" 
      style="background: #A08F63"
    >
      <h3 class="text-uppercase text-center">
        viagens - lista simplificada
      </h3>
    </div>
    <div class="card-body">
      <table width="100%" class="table table-bordered">
        <thead class="bg-dark text-white text-center text-uppercase">
            <tr>
                <th class="align-middle">Destino</th>
                <th class="align-middle">Data Ida</th>
                <th class="align-middle">Data Retorno</th>
                <th class="align-middle">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($viagens as $viagem)
                <tr class="text-center text-uppercase">
                    <td class="align-middle">{{ $viagem->destino }}</td>
                    <td class="align-middle">{{ \Carbon\Carbon::parse($viagem->data_ida)->format('d/m/Y') }}</td>
                    <td class="align-middle">{{ \Carbon\Carbon::parse($viagem->data_volta)->format('d/m/Y') }}</td>
                    <td class="align-middle">{{ $viagem->status ?? 'Sem status' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">Nenhuma viagem encontrada</td>
                </tr>
            @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>

