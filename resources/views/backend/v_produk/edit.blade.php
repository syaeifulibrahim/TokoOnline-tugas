@extends('backend.v_layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <form action="{{ route('backend.produk.update', $produk->id) }}" method="post" enctype="multipart/form-data">
                    @method('put')
                    @csrf
                    
                    <div class="card-body">
                        <h4 class="card-title"> {{ $judul }} </h4>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Foto Utama</label>
                                    
                                    @if($produk->foto)
                                        <img src="{{ asset('storage/img-produk/' . $produk->foto) }}" class="img-thumbnail d-block mb-3" style="width: 100%; max-height: 300px; object-fit: cover;">
                                    @else
                                        <img src="{{ asset('storage/img-produk/img-default.jpg') }}" class="img-thumbnail d-block mb-3">
                                    @endif

                                    <img class="img-preview img-fluid mb-3 d-block" style="max-height: 300px; display:none;">
                                    
                                    <input type="file" class="form-control @error('foto') is-invalid @enderror" id="foto" name="foto" onchange="previewImage()">
                                    @error('foto')
                                    <span class="invalid-feedback alert-danger" role="alert">
                                        {{ $message }}
                                    </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-8">
                                
                                <div class="form-group">
                                    <label>Status</label>
                                    <select class="form-control @error('status') is-invalid @enderror" name="status">
                                        <option value="" {{ old('status', $produk->status) == '' ? 'selected' : '' }}> - Pilih Status - </option>
                                        <option value="1" {{ old('status', $produk->status) == '1' ? 'selected' : '' }}> Public </option>
                                        <option value="0" {{ old('status', $produk->status) == '0' ? 'selected' : '' }}> Blok </option>
                                    </select>
                                    @error('status')
                                    <span class="invalid-feedback alert-danger" role="alert">
                                        {{ $message }}
                                    </span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label>Kategori</label>
                                    <select class="form-control @error('kategori_id') is-invalid @enderror" name="kategori_id">
                                        <option value="">--Pilih Kategori--</option>
                                        @foreach ($kategori as $row)
                                            <option value="{{ $row->id }}" {{ old('kategori_id', $produk->kategori_id) == $row->id ? 'selected' : '' }}> 
                                                {{ $row->nama_kategori }} 
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('kategori_id')
                                    <span class="invalid-feedback alert-danger" role="alert">
                                        {{ $message }}
                                    </span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label>Nama Produk</label>
                                    <input type="text" class="form-control @error('nama_produk') is-invalid @enderror" name="nama_produk" value="{{ old('nama_produk', $produk->nama_produk) }}">
                                    @error('nama_produk')
                                    <span class="invalid-feedback alert-danger" role="alert">
                                        {{ $message }}
                                    </span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label>Detail</label>
                                    <textarea class="form-control @error('detail') is-invalid @enderror" name="detail" id="ckeditor">{{ old('detail', $produk->detail) }}</textarea>
                                    @error('detail')
                                    <span class="invalid-feedback alert-danger" role="alert">
                                        {{ $message }}
                                    </span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label>Harga</label>
                                    <input type="number" class="form-control @error('harga') is-invalid @enderror" name="harga" value="{{ old('harga', $produk->harga) }}">
                                    @error('harga')
                                    <span class="invalid-feedback alert-danger" role="alert">
                                        {{ $message }}
                                    </span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label>Berat</label>
                                    <input type="number" step="0.01" class="form-control @error('berat') is-invalid @enderror" name="berat" value="{{ old('berat', $produk->berat) }}">
                                    @error('berat')
                                    <span class="invalid-feedback alert-danger" role="alert">
                                        {{ $message }}
                                    </span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label>Stok</label>
                                    <input type="number" class="form-control @error('stok') is-invalid @enderror" name="stok" value="{{ old('stok', $produk->stok) }}">
                                    @error('stok')
                                    <span class="invalid-feedback alert-danger" role="alert">
                                        {{ $message }}
                                    </span>
                                    @enderror
                                </div>

                            </div>
                        </div>
                    </div>

                    <div class="border-top">
                        <div class="card-body">
                            <button type="submit" class="btn btn-primary">Perbaharui</button>
                            <a href="{{ route('backend.produk.index') }}">
                                <button type="button" class="btn btn-secondary">Kembali</button>
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    function previewImage() {
        const image = document.querySelector('#foto');
        const imgPreview = document.querySelector('.img-preview');

        imgPreview.style.display = 'block';

        const oFReader = new FileReader();
        oFReader.readAsDataURL(image.files[0]);

        oFReader.onload = function(oFREvent) {
            imgPreview.src = oFREvent.target.result;
        }
    }
</script>

<script src="{{ asset('ckeditor/ckeditor.js') }}"></script>
<script>
    ClassicEditor
        .create(document.querySelector('#ckeditor'))
        .catch(error => {
            console.error(error);
        });
</script>

@endsection