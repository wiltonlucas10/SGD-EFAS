<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use App\Produto;
use App\Fabricante;
use App\Kardex;
use App\UnidadeMedida;

class ProdutoController extends Controller
{
    private $produto;

    public function __construct(Produto $produto)
    {
      $this->produto = $produto;
      // if(Gate::denies('read-produto'))
      // {
      //   abort(403, 'Unauthorized');
      // };
    }

    public function index()
    {
      if(Gate::denies('read-produto')) abort(403, 'Unauthorized');

      $produtos =  Produto::paginate(20);
      // return $produtos;
      return view('erp.produto.list', compact('produtos'));
    }

    public function edit($id)
    {
      if(Gate::denies('update-produto')) abort(403, 'Unauthorized');
      $produto = Produto::find($id);
      $fabricantes = Fabricante::all();
      $unidades = UnidadeMedida::all();
      return view('erp.produto.forms/edit-produto', compact('produto', 'fabricantes', 'unidades'));
    }


    public function create()
    {
      if(Gate::denies('create-produto')) abort(403, 'Unauthorized');

      $fabricantes = Fabricante::all();
      $unidades = UnidadeMedida::all();
      return view('erp.produto.forms/new-produto', compact('fabricantes', 'unidades'));
    }

    public function store(Request $request)
    {
      if(Gate::denies('create-produto')) abort(403, 'Unauthorized');

        $produto = new Produto();
        $produto->nome = $request->get('nome');
        $produto->descricao = $request->get('descricao');
        $produto->unidade_medida_id = $request->get('unidade_medida_id');        // $produto->custo = $request->get('custo');
        $produto->fabricante_id = $request->get('fabricante_id');
        $produto->codigo_barras = $request->get('codigo_barras');
        $produto->preco_venda = $request->get('preco_venda');
        $produto->save();

        return redirect('/produto')->with('success', 'Dados atualizados com sucesso!');
    }

    public function update(Request $request, $id)
    {
      if(Gate::denies('update-produto')) abort(403, 'Unauthorized');

      $produto = Produto::find($id);
      $produto->nome = $request->get('nome');
      $produto->descricao = $request->get('descricao');
      $produto->unidade_medida_id = $request->get('unidade_medida_id');
      $produto->fabricante_id = $request->get('fabricante_id');
      $produto->codigo_barras = $request->get('codigo_barras');
      $produto->preco_venda = $request->get('preco_venda');
      $produto->save();

      return redirect('/produto')->with('success', 'Dados atualizados com sucesso!');
    }

    public function destroy($id)
    {
      if(Gate::denies('delete-produto')) abort(403, 'Unauthorized');

      $produto = Produto::find($id);
      $produto->delete();
      return redirect('/produto')->with('success', 'Produto excluido com sucesso!');
    }

    public function buscaByCodigoBarras($codigo_barras)
    {
      $produto = Produto::where('codigo_barras', '=', "$codigo_barras")->with('fabricante')->with('unidade_medida')->get()->first();
      // dd($produto);
      if($produto == null)return response('Não encontrado!',404);
      $kardex = Kardex::where('produto_id', $produto->id)->get()->first();
      if($kardex != null){
        $produto->saldo = $kardex->saldo;
      }

      return response()->json($produto);
    }


    public function buscaByName($q)
    {
      $produtos = Produto::where('nome','LIKE','%'.$q.'%')->orWhere('descricao','LIKE','%'.$q.'%')->with('fabricante')->get();

      foreach ($produtos as $produto) {
        $kardex = Kardex::where('produto_id', $produto->id)->get()->first();
        if($kardex != null){
          $produto->saldo = $kardex->saldo;
        }
      }
      if($produtos != null){
        return response()->json($produtos);
      }else{
        return response('não encontrado!', 404);
      }
    }
}
