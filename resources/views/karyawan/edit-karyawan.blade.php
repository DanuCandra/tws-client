@extends('layouts.main')

@section('content')


    <div class="col-12">
        <!-- start Employee Info -->
        <div class="card">
            <div class="card-header text-bg-primary">
                <h4 class="mb-0 text-white">Edit Data Karyawan</h4>
            </div>

            <form action="{{ url('/employees/' . $employee['id']) }}" method="POST">
                @csrf
                @method('PUT')
                <div>
                    <div class="card-body">
                        <h4 class="card-title">Informasi Karyawan</h4>

                        <div class="row pt-3">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">NIP</label>
                                    <input type="text" name="nip" value="{{ old('nip', $employee['nip']) }}"
                                        class="form-control" placeholder="Masukkan NIP" required>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Nama Lengkap</label>
                                    <input type="text" name="name" value="{{ old('name', $employee['name']) }}"
                                        class="form-control" placeholder="Masukkan Nama Lengkap" required>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Divisi</label>
                                    <input type="text" name="division" value="{{ old('division', $employee['division']) }}"
                                        class="form-control" placeholder="Masukkan Divisi" required>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Gaji</label>
                                    <input type="number" name="salary" value="{{ old('salary', $employee['salary']) }}"
                                        class="form-control" placeholder="Masukkan Gaji" required>
                                </div>
                            </div>
                        </div>
                    </div>

                    <hr />

                    <div class="form-actions">
                        <div class="card-body border-top">
                            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                            <a href="{{ url('/employees') }}" type="button"
                                class="btn bg-danger-subtle text-danger ms-6">
                                Batal
                            </a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
        <!-- end Employee Info -->
    </div>
@endsection
