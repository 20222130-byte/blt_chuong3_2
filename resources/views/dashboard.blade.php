@extends('layout.master')

@section('content')

<h2>Dashboard</h2>

<div class="row">
    <div class="col-md-6">
        <div class="alert alert-info">
            Tổng sản phẩm: {{ $totalProducts }}
        </div>
    </div>

    <div class="col-md-6">
        <div class="alert alert-warning">
            Tổng danh mục: {{ $totalCategories }}
        </div>
    </div>
</div>

<h4>5 sản phẩm mới</h4>

<ul>
@foreach($latestProducts as $p)
<li>{{ $p->name }}</li>
@endforeach
</ul>

@endsection