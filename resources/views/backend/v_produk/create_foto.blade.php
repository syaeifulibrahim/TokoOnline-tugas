@extends('backend.v_layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-6 offset-md-3">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title mb-4">{{ $judul }} <br><small>Untuk Produk: {{ $produk->nama_produk }}</small></h4>

                    <form action="{{ route('backend.produk.store_foto', $produk->id) }}" method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="form-group text-center">
                            <img class="img-preview img-fluid mb-3" style="max-height: 300px; border: 2px dashed #ddd; padding: 5px; display:none;">
                            <input type="file" class="form-control @error('foto_tambahan') is-invalid @enderror" id="foto_tambahan" name="foto_tambahan" onchange="previewImage()">
                            @error('foto_tambahan') <span class="invalid-feedback text-start">{{ $message }}</span> @enderror
                        </div>

                        <div class="form-group mt-4">
                            <button type="submit" class="btn btn-primary btn-block">Upload Foto</button>
                            <a href="{{ route('backend.produk.show', $produk->id) }}" class="btn btn-secondary btn-block mt-2">Kembali</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function previewImage() {
        const image = document.querySelector('#foto_tambahan');
        const imgPreview = document.querySelector('.img-preview');
        if (image.files && image.files[0]) {
            imgPreview.style.display = 'inline-block';
            const oFReader = new FileReader();
            oFReader.readAsDataURL(image.files[0]);
            oFReader.onload = function(oFREvent) { imgPreview.src = oFREvent.target.result; }
        }
    }
</script>
@endsection