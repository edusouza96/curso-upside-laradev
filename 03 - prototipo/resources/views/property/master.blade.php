<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>LaraDev: CRUD Imobi</title>
    <link rel="stylesheet" href="<?= asset('css/app.css');?>">
</head>
<body>
    <nav class="navbar navbar-expand-md navbar-dark bg-dark">
        <div class="container">
            <a href="#" class="navbar-brand">LaraDev</a>
            <ul class="navbar-nav ml-auto">
                <li class="nav-item"><a class="nav-link" href="<?= url('imoveis/');?>">Listar todos os Imóvel</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= url('imoveis/novo/');?>">Cadastrar Novo Imóvel</a></li>
            </ul>
        </div>
    </nav>
    @yield('content')
    <script src="asset('js/app.css')"></script>
</body>
</html>