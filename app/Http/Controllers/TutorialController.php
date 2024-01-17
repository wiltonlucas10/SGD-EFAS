<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TutorialController extends Controller
{
    public function index()
    {
      $tutoriais = [];

      $tutoriais[] = (object) array('titulo' => 'Cadastrar Novo Curso', 'link' => 'cadastrar_novo_curso.pdf');
      $tutoriais[] = (object) array('titulo' => 'Cadastrar CFA', 'link' => 'cadastrar_cfa.pdf');
      $tutoriais[] = (object) array('titulo' => 'Cadastrar AAC', 'link' => 'cadastrar_aac.pdf');
      $tutoriais[] = (object) array('titulo' => 'Duvidas e Sugestões', 'link' => 'sugestao.pdf');
      $tutoriais[] = (object) array('titulo' => 'Importação de Militares via CSV', 'link' => 'importar_militares.pdf');
      $tutoriais[] = (object) array('titulo' => 'Primeiro acesso Discentes', 'link' => 'apresentacao_novo_sgd_discente.pdf');
      $tutoriais[] = (object) array('titulo' => 'Remover Militar da Turma / Pelotão', 'link' => 'remover_militar.pdf');
      $tutoriais[] = (object) array('titulo' => 'Solicitação de viagem', 'link' => 'solicitacao_de_viagem.pdf');



      return view('tutoriais.index', compact('tutoriais'));
    }
}
