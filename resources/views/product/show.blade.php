@extends('layouts.app')
@section('title',$viewData["title"])
@section('subtitle',$viewData["subtitle"])
@section('content')
<div class="cart mb-3">
    <div class="row g-0">
        <div class="col-md-4">
            <img src="{{ asset('/img/'.$viewData["product"]->getImage()) }}" class="img-fluid rounded-start">
        </div>
        <div class="col-md-8">
            <div class="card-body">
                <h5 class="card-title">
                    {{ strtoupper($viewData["product"]->getName()) }} (${{$viewData["product"]->getPrice() }})
                </h5>
                <p class="cart-text">{{ $viewData["product"]->getDescription() }}</p>
                <p class="cart-text"><small class="text-muted">Thêm vào giỏ hàng</small></p>
            </div>
        </div>
    </div>
</div>
@endsection