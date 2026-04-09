@extends('layout.master')

@section('content')

<h2>Danh sách sản phẩm</h2>

<form method="GET" class="mb-3">
    <input type="text" name="search" placeholder="Tìm kiếm..." class="form-control mb-2">
    
    <select name="sort" class="form-control mb-2">
        <option value="">Sắp xếp</option>
        <option value="asc">Giá tăng</option>
        <option value="desc">Giá giảm</option>
    </select>

    <button class="btn btn-primary">Lọc</button>
</form>

<a href="/products/create" class="btn btn-success mb-3">Thêm</a>

<table class="table table-bordered">
<tr>
    <th>Tên</th>
    <th>Giá</th>
    <th>Danh mục</th>
    <th>Ảnh</th>
    <th>Action</th>
</tr>

@foreach($products as $product)
<tr>
    <td>{{ $product->name }}</td>
    <td>{{ $product->price }}</td>
    <td>{{ $product->category->name }}</td>
    <td>
        <img src="{{ asset('storage/'.$product->image) }}" width="80">
    </td>
    <td>
        <a href="/products/{{ $product->id }}/edit" class="btn btn-warning">Sửa</a>

        <form action="/products/{{ $product->id }}" method="POST" style="display:inline">
            <?php echo csrf_field(); ?>
            <?php echo method_field('DELETE'); ?>
            <button onclick="return confirm('Xóa?')" class="btn btn-danger">Xóa</button>
        </form>
    </td>
</tr>
@endforeach

</table>

{{ $products->links() }}

@endsection