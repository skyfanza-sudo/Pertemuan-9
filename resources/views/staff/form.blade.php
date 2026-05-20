@extends('layouts.index')
@section('content')
<div class="card">
    <div class="card-body">
        <br />
        @if($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <h5 class="card-title">Form Staff</h5>
        
        <form class="row g-3" method="POST" action="{{ route('staff.store') }}" enctype="multipart/form-data">
            @csrf
            
            <!-- NIP -->
            <div class="col-md-12">
                <label class="form-label">NIP</label>
                <input type="text" class="form-control" name="nip" value="{{ old('nip') }}" placeholder="NIP">
                @error('nip')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <!-- Nama Staff -->
            <div class="col-md-12">
                <label class="form-label">Nama</label>
                <input type="text" class="form-control" name="nama" value="{{ old('nama') }}" placeholder="Nama Staff">
                @error('nama')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>
            
            <!-- Jenis Kelamin -->
            <div class="col-md-12">
                <fieldset class="row mb-3">
                    <label class="form-label">Jenis Kelamin</label>
                    <div class="col-sm-10">
                        @foreach($ar_gender as $g)
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="gender" value="{{ $g }}" {{ old('gender') == $g ? 'checked' : '' }}>
                                <label class="form-check-label">
                                    {{ $g }}
                                </label>
                            </div>
                        @endforeach
                    </div>
                </fieldset>
                @error('gender')
                    <div class="text-danger small">{{ $message }}</div>
                @enderror 
            </div>
            
            <!-- Alamat -->
            <div class="col-12">
                <label class="form-label">Alamat</label>
                <textarea class="form-control" name="alamat" cols="50" rows="5" placeholder="Alamat">{{ old('alamat') }}</textarea>
                @error('alamat')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror  
            </div>

            <!-- Email -->
            <div class="col-md-12">
                <label class="form-label">Email</label>
                <input type="text" class="form-control" name="email" value="{{ old('email') }}" placeholder="Email">
                @error('email')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror  
            </div>

            <!-- Foto -->
            <div class="col-md-12">
                <label class="form-label">Foto</label>
                <input type="file" class="form-control" name="foto">
                @error('foto')
                    <div class="text-danger small mt-1">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <!-- Tombol Aksi -->
            <div class="text-center mt-4">
                <button type="submit" class="btn btn-primary btn-sm">Simpan</button>
                <a href="{{ url('/staff') }}" class="btn btn-secondary btn-sm">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
