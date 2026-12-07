@extends('front.master.master')

@section('title', 'Seja muito bem vindo')

@section('content')
<div class="container"></div>
    <div class="row py-4">
        <div class="col-12">
            Meu nome é: {{ $user->name }} 

            {!! $alert !!}

            {{-- Teste --}}
        </div>
    </div>
    <div class="row">
        <div class="col-6">
            <h1 class="gustavoweb">Sintaxe do PHP</h1>
            Bloco PHP que não fiz
        </div>
        <div class="col-6">
            <h1>Sintaxe do Blade</h1>

            @if (!empty($user->email))
            <p>[IF] O usuário informou um e-mail</p>
            @elseif($user)
            <p>[ELSEIF] Existe um objeto usuário</p>
            @else
            <p>[ELSE] Não existe um objeto usuário</p>
            @endif
            
            
            <p>[TERNÁRIA] {{ (!empty($user->email) ? 'O usuário informou um e-mail' : 'Existe um objeto usuário')}}</p>
            <p>[TERNÁRIA DUPLA] {{ (!empty($user->email) ? 'O usuário informou um e-mail' : ($user ? 'Existe um objeto usuário' : 'Não existe um objeto usuário')) }}</p>
            
            
            @isset($user)
            <p>[ISSET] Existe um usuário</p>
            @endisset
            
            @empty($user)
                <p>[EMPTY] O usuário esta vazio </p>
                @endempty
                
                <?php $var = 1; ?>
                @switch($var)
                @case('1')
                    <p>[CASE] 1</p>
                    @break
                    @case('2')
                    <p>[CASE] 2</p>
                    @break
                    @default
                    <p>[CASE] Default</p>
                    @break
                    @endswitch
            
                    
                    <h2>Listagem de Cursos</h2>
            
                    @for ($i = 0; $i < count($courses); $i++)
                    <p>{{ $courses[$i]['name'] }} - {{ $courses[$i]['tutor'] }}</p>
            @endfor
            
            
            @foreach ($courses as $course)
                <p style="background-color: {{ ($loop->index % 2 === 0 ? 'red' : 'blue') }};">{{ $course['name'] }} - {{ $course['tutor'] }}</p>
                
            @endforeach
        </div>
    </div>
    <div class="row">
        <div class="col-12">
            @component('front.components.alert', ['type' => 'danger', 'datetime' => date('d/m/Y H:i:s')])
                Mensagem de Teste
            @endcomponent
        </div>
    </div>
    <div class="row">
        <div class="col-12">
            @alert(['type' => 'success', 'datetime' => date('d/m/Y H:i:s')])
                Esta Mensagem estásendo gerada através do meu componente
            @endalert
        </div>
    </div>
</div>





@endsection