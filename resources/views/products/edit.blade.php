@extends('layout.master')

@section('content')

<h2>Sửa sản phẩm</h2>

<form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label>Tên sản phẩm</label>
        <input type="text" name="name" value="{{ $product->name }}" class="form-control">
    </div>

    <div class="mb-3">
        <label>Giá</label>
        <input type="number" name="price" value="{{ $product->price }}" class="form-control">
    </div>

    <div class="mb-3">
        <label>Số lượng</label>
        <input type="number" name="quantity" value="{{ $product->quantity }}" class="form-control">
    </div>

    <div class="mb-3">
        <label>Danh mục</label>
        <select name="category_id" class="form-control">
            @foreach($categories as $c)
                <option value="{{ $c->id }}" 
                    {{ $c->id == $product->category_id ? 'selected' : '' }}>
                    {{ $c->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label>Ảnh sản phẩm</label><br>

        @if($product->image)
            <img src="{{ asset('storage/'.$product->image) }}" width="120" class="mb-2">
        @endif

        <input type="file" name="image" class="form-control">
    </div>

    <button type="submit" class="btn btn-primary">Cập nhật</button>
    <a href="{{ route('products.index') }}" class="btn btn-secondary">Quay lại</a>

</form>

@endsection