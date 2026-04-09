@extends('layout.master')

@section('content')

<h3>Thêm sản phẩm</h3>

<form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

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
        value="{{ old('name') }}"
        class="form-control mb-2" 
        placeholder="Tên sản phẩm"
    >

    {{-- GIÁ --}}
    <input 
        name="price" 
        value="{{ old('price') }}"
        class="form-control mb-2" 
        placeholder="Giá"
    >

    {{-- SỐ LƯỢNG --}}
    <input 
        name="quantity" 
        value="{{ old('quantity') }}"
        class="form-control mb-2" 
        placeholder="Số lượng"
    >

    {{-- DANH MỤC --}}
    <select name="category_id" class="form-control mb-2">
        <option value="">-- Chọn danh mục --</option>
        @foreach($categories as $c)
            <option value="{{ $c->id }}" 
                {{ old('category_id') == $c->id ? 'selected' : '' }}>
                {{ $c->name }}
            </option>
        @endforeach
    </select>

    {{-- ẢNH --}}
    <input type="file" name="image" class="form-control mb-2">

    {{-- BUTTON --}}
    <button class="btn btn-primary">Lưu</button>

</form>

@endsection