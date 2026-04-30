@extends('v_layouts.app')

@section('content')

<div class="section">
    <div class="container">
        <div class="row">

            <!-- DETAIL PRODUK -->
            <div class="col-md-12">
                <h3 class="title" style="margin-bottom:20px;">DETAIL PRODUK</h3>

                <div class="row">

                    <!-- GAMBAR -->
                    <div class="col-md-6">
                        <div class="product-view">
                            <img src="{{ asset('storage/img-produk/thumb_md_' . $row->foto) }}" 
                                 style="width:100%; height:400px; object-fit:cover; border-radius:10px;">
                        </div>

                        <!-- THUMBNAIL -->
                        <div class="product-view-thumbs" style="margin-top:10px; display:flex; gap:10px;">
                            
                            <!-- foto utama -->
                            <img src="{{ asset('storage/img-produk/thumb_sm_' . $row->foto) }}" 
                                 width="80" style="border:1px solid #ddd; padding:3px;">

                            <!-- foto tambahan -->
                            @foreach($fotoProdukTambahan as $foto)
                                <img src="{{ asset('storage/img-produk/' . $foto->foto) }}" 
                                     width="80" style="border:1px solid #ddd; padding:3px;">
                            @endforeach

                        </div>
                    </div>

                    <!-- INFO PRODUK -->
                    <div class="col-md-6">
                        <div class="product-body">

                            <div class="product-label" style="margin-bottom:10px;">
                                <span>Kategori</span>
                                <span class="sale">
                                    {{ optional($row->kategori)->nama_kategori }}
                                </span>
                            </div>

                            <h2 class="product-name" style="font-weight:bold;">
                                {{ $row->nama_produk }}
                            </h2>

                            <h3 class="product-price" style="font-size:28px; margin:10px 0;">
                                Rp. {{ number_format($row->harga, 0, ',', '.') }}
                            </h3>

                            <!-- DESKRIPSI (SUDAH FIX HTML) -->
                            <div style="margin-top:15px;">
                                {!! $row->detail !!}
                            </div>

                            <hr>

                            <p><strong>BERAT:</strong> {{ $row->berat }} Gram</p>
                            <p><strong>STOK:</strong> {{ $row->stok }}</p>

                            <div class="product-btns" style="margin-top:20px;">
                                <form action="#" method="POST">
                                    @csrf
                                    <button type="submit" class="primary-btn add-to-cart">
                                        <i class="fa fa-shopping-cart"></i> PESAN
                                    </button>
                                </form>
                            </div>

                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

@endsection