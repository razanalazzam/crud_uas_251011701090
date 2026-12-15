@extends('layouts.admin')

@section('title', 'Data Menu Dessert — Kelana©afe')

@section('content')
<div class="d-flex justify-content-between align-items-end flex-wrap gap-3 mb-4">
    <div>
        <div class="text-uppercase small text-muted-warm" style="letter-spacing: 0.14em;">Panel Pengelola</div>
        <h1 class="font-serif h2 mb-0">Daftar Menu Dessert</h1>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('desserts.exportPdf') }}" class="btn btn-pill btn-outline-warm btn-sm">Export PDF</a>
        <a href="{{ route('desserts.create') }}" class="btn btn-pill btn-terracotta btn-sm">+ Tambah Dessert</a>
    </div>
</div>

<div class="kelana-surface p-3 p-md-4">
    <div class="table-responsive">
        <table id="dessertsTable" class="table kelana-table w-100">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Foto</th>
                    <th>Nama Dessert</th>
                    <th>Kategori</th>
                    <th>Komposisi</th>
                    <th>Harga</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($desserts as $item)
                    <tr>
                        <td>{{ $item->id_dessert }}</td>
                        <td>
                            <img src="{{ $item->gambar_url }}" alt="{{ $item->nama_dessert }}" style="width: 52px; height: 52px; object-fit: cover; border-radius: 6px; border: 1px solid var(--border-warm);">
                        </td>
                        <td class="fw-medium">{{ $item->nama_dessert }}</td>
                        <td><span class="kelana-badge">{{ $item->kategori }}</span></td>
                        <td class="small text-muted-warm">{{ \Illuminate\Support\Str::limit($item->komposisi, 48) }}</td>
                        <td class="kelana-price">{{ $item->harga_format }}</td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('desserts.show', $item->id_dessert) }}" class="btn btn-pill btn-outline-warm btn-sm">Detail</a>
                            <a href="{{ route('desserts.edit', $item->id_dessert) }}" class="btn btn-pill btn-outline-warm btn-sm">Edit</a>
                            <button type="button"
                                class="btn btn-pill btn-outline-warm btn-sm text-danger btn-delete-trigger"
                                data-bs-toggle="modal"
                                data-bs-target="#deleteModal"
                                data-action="{{ route('desserts.destroy', $item->id_dessert) }}"
                                data-nama="{{ $item->nama_dessert }}">
                                Hapus
                            </button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content kelana-surface border-0 p-2">
            <div class="modal-header border-0">
                <h5 class="modal-title font-serif fs-4">Konfirmasi Hapus</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body text-muted-warm">
                Yakin ingin menghapus menu <strong id="deleteTargetName" class="text-dark"></strong>? Data dan foto yang terhubung akan dihapus permanen.
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-pill btn-outline-warm btn-sm" data-bs-dismiss="modal">Batal</button>
                <form id="deleteForm" method="POST" action="">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-pill btn-terracotta btn-sm">Ya, Hapus</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function () {
    $('#dessertsTable').DataTable({
        language: {
            search: "Cari:",
            lengthMenu: "Tampilkan _MENU_ data",
            info: "Menampilkan _START_–_END_ dari _TOTAL_ menu",
            infoEmpty: "Belum ada data",
            zeroRecords: "Menu tidak ditemukan",
            paginate: {
                previous: "Sebelumnya",
                next: "Berikutnya"
            }
        }
    });

    $('.btn-delete-trigger').on('click', function () {
        $('#deleteForm').attr('action', $(this).data('action'));
        $('#deleteTargetName').text($(this).data('nama'));
    });
});
</script>
@endpush