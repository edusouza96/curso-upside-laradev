@extends('property.master')

@section('content')
<div class="container my-3">
    <h1>Formulário de edição::Imóveis</h1>

    <?php
    $property = $property[0];
    ?>
    <form action="<?= url('/imoveis/update', ['id' => $property->id]); ?>" method="POST">
        
        <?= csrf_field(); ?>
        <?= method_field('PUT'); ?>
        <div class="form-group">
            <label for="title">Titulo do Imóvel</label>
            <input class="form-control" type="text" name="title" id="title" value="<?=$property->title?>">
        </div>
        
        <div class="form-group">
            <label for="description">Descrição</label>
            <textarea class="form-control" cols="30" rows="10" name="description" id="description"><?=$property->description?></textarea>
        </div>

        <div class="form-group">
            <label for="rental_price">Valor de Alocação</label>
            <input class="form-control" type="text" name="rental_price" id="rental_price" value="<?=$property->rental_price?>">
        </div>

        <div class="form-group">
            <label for="sale_price">Valor de Compra</label>
            <input class="form-control" type="text" name="sale_price" id="sale_price" value="<?=$property->sale_price?>">
        </div>

        <button type="submit" class="btn btn-primary">Atualizar Imóvel</button>
    </form>
</div>
@endsection