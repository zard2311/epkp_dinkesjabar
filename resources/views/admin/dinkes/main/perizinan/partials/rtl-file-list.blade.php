@php
    $showStatus = $showStatus ?? false;
@endphp

@if($files->count() > 0)
    <div class="table-responsive">
        <table class="table align-items-center table-flush">
            <thead class="thead-light">
                <tr>
                    <th class="text-left" style="width: {{ $showStatus ? '30%' : '40%' }};">Nama Berkas</th>
                    <th class="text-center" style="width: 20%;">Tgl Unggah</th>
                    <th class="text-left" style="width: 30%;">Keterangan</th>
                    @if($showStatus)
                        <th class="text-center" style="width: 10%;">Status</th>
                    @endif
                    <th class="text-center" style="width: 10%;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($files as $file)
                    @php
                        $fileIsLate = false;
                        if ($deadline && strtotime($deadline) !== false) {
                            $deadlineTime = strtotime($deadline . ' 23:59:59');
                            if ($file->created_at->timestamp > $deadlineTime) {
                                    $fileIsLate = true;
                            }
                        }
                    @endphp
                    <tr>
                        <td class="text-left text-wrap" style="max-width: 250px; white-space: normal;">
                            <a href="{{ route('admin.main.perizinan.rtl-perbaikan.download', [$identity->id, $file->id]) }}" class="font-weight-bold text-primary text-sm">
                                <i class="fas fa-file mr-1"></i> {{ $file->original_filename }}
                            </a>
                        </td>
                        <td class="text-center">
                            <small class="d-block text-dark font-weight-bold">
                                {{ $file->created_at->translatedFormat('d M Y H:i') }}
                            </small>
                            <small class="text-muted text-xs d-block">
                                {{ $file->created_at->diffForHumans() }}
                            </small>
                        </td>
                        <td class="text-left text-wrap" style="max-width: 200px; font-size: 12px; white-space: normal;">
                            {{ $file->description ?? '—' }}
                        </td>
                        @if($showStatus)
                            <td class="text-center">
                                @if($file->is_accepted)
                                    <span class="badge badge-success font-weight-bold d-block mb-1" style="font-size: 10px; padding: 4px 8px;">
                                        <i class="fas fa-check-circle mr-1"></i> Diterima
                                    </span>
                                @else
                                    <span class="badge badge-secondary text-muted font-weight-bold d-block mb-1" style="font-size: 10px; padding: 4px 8px; border: 1px dashed #ced4da; background-color: #f8f9fa;">
                                        Belum Diterima
                                    </span>
                                @endif
                                
                                @if($fileIsLate)
                                    <span class="badge badge-warning text-dark font-weight-bold" style="font-size: 10px; padding: 3px 6px;">
                                        Terlambat
                                    </span>
                                @else
                                    <span class="badge badge-success font-weight-bold" style="font-size: 10px; padding: 3px 6px;">
                                        Tepat Waktu
                                    </span>
                                @endif
                            </td>
                        @endif
                        <td class="text-center">
                            <div class="d-flex align-items-center justify-content-center">
                                @if(Auth::user()->hasRole('SuperAdmin') || Auth::user()->hasRole('Kabupaten') || Auth::user()->hasRole('dpmtsp'))
                                    <form action="{{ route('admin.main.perizinan.rtl-perbaikan.accept', [$identity->id, $file->id]) }}" method="POST" class="d-inline mr-1">
                                        @csrf
                                        <button type="submit" class="btn btn-sm {{ $file->is_accepted ? 'btn-success' : 'btn-outline-success' }} p-1" title="{{ $file->is_accepted ? 'Batalkan Penerimaan RTL' : 'Terima Bukti RTL' }}" style="width: 28px; height: 28px; display: inline-flex; align-items: center; justify-content: center;">
                                            <i class="fas fa-check m-0"></i>
                                        </button>
                                    </form>
                                @endif
                                <a href="{{ route('admin.main.perizinan.rtl-perbaikan.view-file', [$identity->id, $file->id]) }}" target="_blank" class="btn btn-sm btn-outline-primary p-1 mr-1" title="Lihat Berkas" style="width: 28px; height: 28px; display: inline-flex; align-items: center; justify-content: center;">
                                    <i class="fas fa-eye m-0"></i>
                                </a>
                                <a href="{{ route('admin.main.perizinan.rtl-perbaikan.download', [$identity->id, $file->id]) }}" class="btn btn-sm btn-outline-info p-1 mr-1" title="Unduh" style="width: 28px; height: 28px; display: inline-flex; align-items: center; justify-content: center;">
                                    <i class="fas fa-download m-0"></i>
                                </a>
                                @if(Auth::user()->hasRole('Puskesmas'))
                                    @if($file->is_accepted)
                                        <button type="button" class="btn btn-sm btn-light p-1 text-muted" title="Tidak dapat dihapus karena sudah diterima" disabled style="width: 28px; height: 28px; cursor: not-allowed; display: inline-flex; align-items: center; justify-content: center;">
                                            <i class="fas fa-trash m-0"></i>
                                        </button>
                                    @else
                                        <form action="{{ route('admin.main.perizinan.rtl-perbaikan.delete', [$identity->id, $file->id]) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus berkas bukti ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger p-1" title="Hapus" style="width: 28px; height: 28px; display: inline-flex; align-items: center; justify-content: center;">
                                                <i class="fas fa-trash m-0"></i>
                                            </button>
                                        </form>
                                    @endif
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@else
    <div class="text-center py-4 bg-light rounded" style="border: 1px dashed #dee2e6;">
        <p class="text-muted mb-0" style="font-size: 13px;">Belum ada berkas terunggah.</p>
    </div>
@endif
