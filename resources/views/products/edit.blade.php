@extends('layout.master')

@section('content')

<h3>Sửa sản phẩm</h3>

<a href="{{ route('products.index') }}" class="btn btn-secondary mb-3">
    ← Quay lại
</a>

<form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    {{-- HIỂN THỊ LỖI --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- TÊN --}}
    <input 
        name="name" 
        value="{{ old('name', $product->name) }}"
        class="form-control mb-2"
        placeholder="Tên sản phẩm"
    >

    {{-- GIÁ --}}
    <input 
        name="price" 
        value="{{ old('price', $product->price) }}"
        class="form-control mb-2"
        placeholder="Giá"
    >

    {{-- SỐ LƯỢNG --}}
    <input 
        name="quantity" 
        value="{{ old('quantity', $product->quantity) }}"
        class="form-control mb-2"
        placeholder="Số lượng"
    >

    {{-- DANH MỤC --}}
    <select name="category_id" class="form-control mb-2">
        <option value="">-- Chọn danh mục --</option>
        @foreach($categories as $c)
            <option value="{{ $c->id }}" 
                {{ old('category_id', $product->category_id) == $c->id ? 'selected' : '' }}>
                {{ $c->name }}
            </option>
        @endforeach
    </select>

    {{-- ẢNH CŨ --}}
    @if($product->image)
        <div class="mb-2">
            <p>Ảnh hiện tại:</p>
            <img src="{{ asset('storage/'.$product->image) }}" width="120">
        </div>
    @endif

    {{-- ẢNH MỚI --}}
    <input type="file" name="image" class="form-control mb-2">

    {{-- BUTTON --}}
    <button class="btn btn-success">Cập nhật</button>

</form>

@endsection