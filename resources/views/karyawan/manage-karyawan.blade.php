@extends('layouts.main')

@section('content')
    <div class="datatables">
        <!-- start File export -->
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h4 class="card-title mb-0">Semua Karyawan</h4>
                    <a href="{{ url('/employees/create') }}" class="btn btn-primary">
                        <i class="ti ti-plus me-1"></i> Tambah Karyawan
                    </a>
                </div>

                <p class="card-subtitle mb-3"></p>

                <div class="table-responsive">
                    <table id="file_export" class="table w-100 table-striped table-bordered display text-nowrap">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>NIP</th>
                                <th>Nama</th>
                                <th>Devisi</th>
                                <th>Gaji</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($employees as $kar)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $kar['nip'] }}</td>
                                    <td>{{ $kar['name'] }}</td>
                                    <td>{{ $kar['division'] }}</td>
                                    <td>{{ 'Rp ' . number_format($kar['salary'], 0, ',', '.') }}</td>

                                    <td>
                                        <div class="d-flex gap-2">
                                            <!-- Tombol Edit -->
                                            <button type="button" class="btn mb-1 bg-warning-subtle text-warning px-4 fs-4"
                                                data-bs-toggle="modal" data-bs-target="#edit_user_{{ $kar['id'] }}">
                                                <i class="ti ti-edit"></i>
                                            </button>

                                            <!-- Tombol Hapus -->
                                            <button type="button" class="btn mb-1 bg-danger-subtle text-danger px-4 fs-4"
                                                data-bs-toggle="modal" data-bs-target="#hapus_user_{{ $kar['id'] }}">
                                                <i class="ti ti-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>

                                <!-- Modal Edit -->
                                <div id="edit_user_{{ $kar['id'] }}" class="modal fade" tabindex="-1"
                                    aria-labelledby="edit_user_label_{{ $kar['id'] }}" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-scrollable modal-lg">
                                        <div class="modal-content">
                                            <div class="modal-header modal-colored-header bg-warning text-white">
                                                <h4 class="modal-title text-white"
                                                    id="edit_user_label_{{ $kar['id'] }}">
                                                    Konfirmasi Edit User
                                                </h4>
                                                <button type="button" class="btn-close btn-close-white"
                                                    data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <h5 class="mt-0">Apakah Anda yakin ingin mengedit data karyawan ini?</h5>
                                                <p>Nama User: <strong>{{ $kar['name'] }}</strong><br>
                                                    Divisi: <strong>{{ $kar['division'] }}</strong></p>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                                                    Batal
                                                </button>
                                                <a href="{{ url('/employees/' . $kar['id'] . '/edit') }}" type="button"
                                                    class="btn bg-warning-subtle text-warning">
                                                    Ya, Edit Sekarang
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Modal Hapus -->
                                <div id="hapus_user_{{ $kar['id'] }}" class="modal fade" tabindex="-1"
                                    aria-labelledby="hapus_user_label_{{ $kar['id'] }}" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-scrollable modal-lg">
                                        <div class="modal-content">
                                            <div class="modal-header modal-colored-header bg-danger text-white">
                                                <h4 class="modal-title text-white"
                                                    id="hapus_user_label_{{ $kar['id'] }}">
                                                    Konfirmasi Hapus User
                                                </h4>
                                                <button type="button" class="btn-close btn-close-white"
                                                    data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <h5 class="mt-0">Apakah Anda yakin ingin menghapus karyawan ini?</h5>
                                                <p>Nama: <strong>{{ $kar['name'] }}</strong><br>
                                                    Devisi: <strong>{{ $kar['division'] }}</strong></p>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                                                    Batal
                                                </button>

                                                <form action="{{ url('/employees/' . $kar['id']) }}" method="POST"
                                                    style="display:inline;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn bg-danger-subtle text-danger">
                                                        Ya, Hapus Sekarang
                                                    </button>
                                                </form>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach

                        </tbody>

                        <tfoot>
                            <tr>
                                <th>No</th>
                                <th>NIP</th>
                                <th>Nama</th>
                                <th>Devisi</th>
                                <th>Gaji</th>
                                <th>Action</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

    </div>
    <!-- Add your content here -->
@endsection
