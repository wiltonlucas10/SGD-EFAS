<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\DB;

use App\User;
use App\Militar;
use App\RoleUser;
use App\Fato;
use App\Pelotao;
use App\ResponsavelPelotao;
use App\Escolaridade;
use App\EstadoCivil;
use App\Cidade;
use App\Estado;
use App\Notification;
use App\Pgrad;
use App\Aac;
use Carbon\Carbon;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index(Request $request)
    {
        
        $user = Auth::user();
        
        if ($user->militar != null) {
            $notification = $user->militar->notification();
        } else {
            $notification = null;
        }

        $this->update_last_login($user->id);

        if (
            Auth::attempt(
                [
                    'nro_policia' => $user->nro_policia, 
                    'password' => $user->nro_policia
                ]
            )
        ) {
            return redirect()->intended('reset-senha');
        }

        if (Gate::allows('dashboard')) {
            return view('home.dashboard', compact('user', 'notification'));
        }

        if (Gate::allows('time-line')) {
            return redirect()->route('profile-id', ['id' => $user->id]);
        }
        
        return view('home');
    }

    public function documentacao(Request $request)
    {
        
        $user = Auth::user();
        
        if ($user->militar != null) {
            $notification = $user->militar->notification();
        } else {
            $notification = null;
        }

        $this->update_last_login($user->id);

        if (
            Auth::attempt(
                [
                    'nro_policia' => $user->nro_policia, 
                    'password' => $user->nro_policia
                ]
            )
        ) {
            return redirect()->intended('reset-senha');
        }
        
        return view('documentacao');
    }


    

    public function update_last_login($user_id)
    {
        try {
            DB::beginTransaction();
            $local_time = Carbon::now();
            $adjusted_time = $local_time->subHour();
            $user = User::find($user_id);
            $user->last_login = $adjusted_time;
            $user->save();
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            echo "Erro ao atualizar o último login: " . $e->getMessage();
        }
    }

    public function profile()
    {
        $user = Auth::user();
        return redirect()->route('profile-id', ['id' => $user->id]);
    }

    public function profileById($id)
    {
        if ($id == 1) {
            echo 'Este usuário não tem perfil cadastrado';
            exit();
        }
        if (Gate::allows('read-user')) {
            $user = User::find($id);
        } else {
            $user = Auth::user();
        }

        $positivos = Fato::where('comunicado_id', $user->militar->id)
            ->where('tipo_fato_id', 1)
            ->where('status_fato_id', '<>', 3)
            ->get();

        $negativos = Fato::where('comunicado_id', $user->militar->id)
            ->where('tipo_fato_id', 2)
            ->where('status_fato_id', '<>', 3)
            ->get();
            
        $neutros = Fato::where('comunicado_id', $user->militar->id)
            ->where('tipo_fato_id', 3)
            ->where('status_fato_id', '<>', 3)
            ->get();


            //TODO: não está funcionando
        // $devendoAcc = Fato::where('comunicado_id', $user->militar->id)
        //   ->where('tipo_fato_id', 2)
        //   ->where('status_fato_id', 6)
        //   ->rightJoin('matricula_aacs', 'fatos.id', '=', 'matricula_aacs.fato_id')->count();

        $acacPagas = Fato::where('comunicado_id', $user->militar->id)
            ->where('tipo_fato_id', 2)
            ->where('status_fato_id', 6)
            ->rightJoin(
                'matricula_aacs', 
                'fatos.id', 
                '=', 
                'matricula_aacs.fato_id'
            )
            ->count();

        $negativasCount = Fato::where('comunicado_id', $user->militar->id)
            -> where('tipo_fato_id', 2) 
            -> where('status_fato_id', 6) -> count();

        //Consulta a última data de Acac gerada.
        $lastAcacTime = Aac::orderBy('data_hora', 'desc') -> value('data_hora');


        // Verifica se a data/hora atual é menor que a data e hora da última Acac gerada no sistema.
        // if (time()->lt($lastAcacTime)) {
        //   if ($acacPagas > 0) {
        //     $acacPagas--;
        //   }
        // }
        // if (time() < $lastAcacTime->getTimestamp()) {
        //   if (($negativasCount - $acacPagas) < 0) {
        //       $teste = 0;
        //   } else {
        //     $teste = $negativasCount - $acacPagas;
        //   }

        // }


        if (Gate::allows('read-user')) {
            $fatos = Fato::where('comunicado_id', $user->militar->id)
                ->orderBy('data_hora', 'desc')
                ->where('status_fato_id', '<>', 3)
                ->get();
        } else {
            $fatos = Fato::where('comunicado_id', $user->militar->id)
                ->where('tipo_fato_id', '<>', 3)
                ->where('status_fato_id', '<>', 3)
                ->orderBy('data_hora', 'desc')
                ->get();
        }

        $pelotoes = Pelotao::where('titulo', 'like', '%pelot%')
            ->where(
                'curso_id', 
                'like', 
                ($user->militar == null || $user->militar->curso_id == null) 
                    ? '%' 
                    : $user->militar->curso_id
            )
            ->get();

        $pgrads = Pgrad::all();
        $militar = $user->militar;

        $estadosCivis = EstadoCivil::all();

        $escolaridades = Escolaridade::all();

        if ($militar->dados != null && $militar->dados->cidade != null) {
            $cidades = Cidade::where(
                'estado_id', 
                $militar->dados->cidade->estado->id
            )->get();
        } else {
            $cidades = [];
        }

        $estados = Estado::all();

        if ($user->militar != null) {
            $notification = $user->militar->notification();
        } else {
            $notification = null;
        }

        $militar_id = DB::table('militars')->where('user_id', $id)->first();

        if ($militar_id) {
            $viagens = DB::table('viagems')
                ->select(
                    'viagems.destino',
                    'viagems.data_ida',
                    'viagems.data_volta',
                    'status_viagems.titulo as status'
                )
                ->join(
                    'status_viagems', 
                    'status_viagems.id', 
                    '=', 
                    'viagems.status_viagem_id'
                )
                ->where('viagems.militar_id', $militar_id->id)
                ->orderBy('viagems.data_ida', 'desc') // ordena da mais recente para a mais antiga
                ->get();
        } else {
            $viagens = collect(); // retorna coleção vazia se não encontrar o militar
        }

        if ($militar->dados != null && $militar->dados->cidade != null) {
        $cidades_atual = Cidade::where(
            'estado_id', 
            $militar->dados->cidade->estado->id
        )->get();
        } else {
            $cidades_atual = collect();
        }

        $cidades_origem = $militar->dados && $militar->dados->cidadeOrigem
        ? Cidade::where(
                'estado_id', 
                $militar->dados->cidadeOrigem->estado->id
            )->get()
        : collect();

        return view(
            'profile-id', 
            compact(
                'user', 
                'cidades', 
                'estados', 
                'escolaridades', 
                'estadosCivis', 
                'militar', 
                'positivos', 
                'negativos', 
                'neutros', 
                'fatos', 
                'acacPagas', 
                'pelotoes', 
                'notification', 
                'pgrads', 
                'negativasCount', 
                'viagens',
                'cidades_atual',
                'cidades_origem'
            )
        );
    }

    public function settings()
    {
        return view('settings');
    }
  
    public function atas()
    {
        return view('atas');
    }
 
    public function atualizaPermissoesDicentes()
    {

        foreach (Militar::where('pgrad_id', '=', 18)->cursor() as $discente) {
            $ru = new RoleUser();
            $ru->role_id = 1;
            $ru->user_id = $discente->user->id;
            $ru->save();
            echo $ru->id;
        }

        //Coordenador CA
        foreach (Militar::where('pgrad_id', '=', 4)->cursor() as $discente) {
            $ru = new RoleUser();
            $ru->role_id = 8;
            $ru->user_id = $discente->user->id;
            $ru->save();
            echo $ru->id;
        }
        echo 'OK';

        //CHEFE DE CURSO 1 e 2 Ten
        foreach (Militar::where('pgrad_id', '=', 5)->cursor() as $discente) {
            $ru = new RoleUser();
            $ru->role_id = 7;
            $ru->user_id = $discente->user->id;
            $ru->save();
            echo $ru->id;
        }
        echo 'OK';

        foreach (Militar::where('pgrad_id', '=', 6)->cursor() as $discente) {
            $ru = new RoleUser();
            $ru->role_id = 7;
            $ru->user_id = $discente->user->id;
            $ru->save();
            echo $ru->id;
        }
        echo 'OK';

        //Sargentos Monitores
        foreach (Militar::where('pgrad_id', '=', 15)->cursor() as $discente) {
            $ru = new RoleUser();
            $ru->role_id = 6;
            $ru->user_id = $discente->user->id;
            $ru->save();
            echo $ru->id;
        }
        echo 'OK';
    }
}
