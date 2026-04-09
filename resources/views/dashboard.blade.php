@extends('layout.master')

@section('content')

<h3 class="mb-4">📊 Dashboard</h3>

<div class="row">

    <!-- Tổng sản phẩm -->
    <div class="col-md-6">
        <div class="card text-white bg-primary mb-3">
            <div class="card-body">
                <h5 class="card-title">Tổng sản phẩm</h5>
                <h2>{{ $totalProduct }}</h2>
            </div>
        </div>
    </div>

    <!-- Tổng danh mục -->
    <div class="col-md-6">
        <div class="card text-white bg-success mb-3">
            <div class="card-body">
                <h5 class="card-title">Tổng danh mục</h5>
                <h2>{{ $totalCategory }}</h2>
            </div>
        </div>
    </div>

</div>

<!-- Sản phẩm mới -->
<div class="card">
    <div class="card-header">
        <h5>🆕 5 sản phẩm mới nhất</h5>
    </div>

    <div class="card-body">
        <table class="table table-bordered">
            <tr>
                <th>Tên</th>
                <th>Giá</th>
                <th>Ảnh</th>
            </tr>

            @foreach($newProducts as $p)
            <tr>
                <td>{{ $p->name }}</td>
                <td>{{ number_format($p->price) }}</td>
                <td>
                    @if($p->image)
                        <img src="{{ asset('storage/'.$p->image) }}" width="80">
                    @endif
                </td>
            </tr>
            @endforeach

        </table>
    </div>
</div>

@endsection