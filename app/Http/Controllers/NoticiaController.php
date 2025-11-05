<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\NoticiaJornal;

class NoticiaController extends Controller
{
    public function formulario(request $request)
    {
        return view('formulario');

    }
    public function salva_formulario(Request $request)
    {
        $noticia = new NoticiaJornal();
        $noticia->titulo = $request->input('titulo');
        $noticia->conteudo = $request->input('conteudo');
        $noticia->autor = $request->input('autor');
        $noticia->categoria = $request->input('categoria');
        $noticia->save();

        return redirect('/formulario')->with('success', 'Notícia cadastrada com sucesso!');
    }

    public function visualiza_formulario($id)
    {
        $noticia = NoticiaJornal::find($id);

        return view('formulario_visualizar')->with('noticia', $noticia);

    }



    public function formulario_alterar($id)
    {
        $noticia = NoticiaJornal::find($id);

        return view('altera_formulario')->with('noticia', $noticia);

    }


    public function muda_formulario(Request $request)
    {
        $noticia = NoticiaJornal::find($request->id);
        $noticia->titulo = $request->input('titulo');
        $noticia->conteudo = $request->input('conteudo');
        $noticia->autor = $request->input('autor');
        $noticia->categoria = $request->input('categoria');
        $noticia->save();

        return redirect('/formulario');
    }



    public function formulario_deletar($id)
    {
        $noticia = NoticiaJornal::find($id);

        return view('deleta_formulario')->with('noticia', $noticia);

    }

    public function deleta(Request $request)
    {
        NoticiaJornal::where('id', $request->id)->delete();

        return redirect('/formulario');
    }

public function tabela()
{
    $noticias = NoticiaJornal::all();
    return view('tabela', compact('noticias'));
}

public function mostra_noticia_filtro(Request $request){
       $noticias= NoticiaJornal::where('Titulo','LIKE','%'.$request->noticia_selecao.'%')->get()->all();
     
        return view('tabela', ['noticias' => $noticias]);
    }
}   







