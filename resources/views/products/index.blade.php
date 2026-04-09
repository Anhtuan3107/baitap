@extends('layout.master')

@section('content')

<h3 class="mb-3">Danh sách sản phẩm</h3>

<a href="{{ route('products.create') }}" class="btn btn-primary mb-3">
    + Thêm sản phẩm
</a>

<!-- SEARCH + SORT -->
<form method="GET" class="row mb-3">
    <div class="col-md-4">
        <input 
            type="text" 
            name="keyword" 
            class="form-control" 
            placeholder="Tìm sản phẩm..."
            value="{{ request('keyword') }}"
        >
    </div>

    <div class="col-md-3">
        <select name="sort" class="form-control">
            <option value="">-- Sắp xếp --</option>
            <option value="asc" {{ request('sort')=='asc' ? 'selected' : '' }}>Giá tăng</option>
            <option value="desc" {{ request('sort')=='desc' ? 'selected' : '' }}>Giá giảm</option>
        </select>
    </div>

    <div class="col-md-2">
        <button class="btn btn-success">Tìm</button>
    </div>
</form>

<!-- TABLE -->
<table class="table table-bordered table-hover">
    <thead class="table-dark">
        <tr>
            <th>Tên</th>
            <th>Giá</th>
            <th>Số lượng</th>
            <th>Danh mục</th>
            <th>Ảnh</th>
            <th width="180">Hành động</th>
        </tr>
    </thead>

    <tbody>
    @forelse($products as $p)
        <tr>
            <td>{{ $p->name }}</td>
            <td>{{ number_format($p->price) }}</td>
            <td>{{ $p->quantity }}</td>

            <td>
                {{ $p->category->name ?? 'Không có' }}
            </td>

            <td>
                @if($p->image)
                    <img src="{{ asset('storage/'.$p->image) }}" width="80">
                @else
                    Không ảnh
                @endif
            </td>

            <td>
                <a href="{{ route('products.edit',$p->id) }}" class="btn btn-warning btn-sm">
                    Sửa
                </a>

                <form action="{{ route('products.destroy',$p->id) }}" 
                      method="POST" 
                      style="display:inline"
                      onsubmit="return confirm('Bạn có chắc muốn xóa?')">

                    @csrf
                    @method('DELETE')

                    <button class="btn btn-danger btn-sm">
                        Xóa
                    </button>
                </form>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="6" class="text-center text-danger">
                Không có dữ liệu
            </td>
        </tr>
    @endforelse
    </tbody>
</table>

<!-- PAGINATION -->
<div>
    {{ $products->links() }}
</div>

@endsection
