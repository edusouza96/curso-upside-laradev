@extends('front.master.master-with-sidebar')

@section('title', 'O melhor curso de Laravel do Brasil')

@section('css')
    <style>
        .teste{
            color: purple;
        }
    </style>
@endsection

@section('js')
    <script>
        alert('Teste');
    </script>
@endsection

@section('sidebar')
    @parent
    <h1 class="teste">Listagem de Artigos</h1>

    <ul>
        <li>Lorem ipsum dolor sit amet.</li>
        <li>Neque eaque alias cumque quasi?</li>
        <li>Nihil quos cupiditate temporibus officia.</li>
    </ul>
@endsection

@section('content')
    <h1>Conteúdo</h1>
@endsection