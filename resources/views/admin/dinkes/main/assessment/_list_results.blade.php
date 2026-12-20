                    <div class="table-responsive">
                        <table class="table align-items-center table-flush" id="book-table">
                            <thead class="thead-light text-center">
                            <tr>
                                <th scope="col" class="text-left">ID-TH Lembar Kerja - <br>Puskesmas - <br>Daerah</th>
                                <th scope="col">Status <br> Pengisian</th>
                                <th scope="col">Tervalidasi</th>
                                <th scope="col">Self Assessment</th>
                                <th scope="col">Action</th>
                            </tr>
                            </thead>
                            <tbody>
@foreach ($data as $key => $item)
                                <tr class="text-center" id="puskesmas-{{ $item->id }}">
                                    <th scope="row" class="text-left">
                                        <b>Laporan Triwulan {{$item->type}}</b><br>
                                        ID {{$item->id}} - Tahun {{$item->year}}<br>
                                        {{ $item->admins->code ?? '-' }} <br>
                                        {{ $item->admins->name ?? '(Akun Terhapus)' }} <br>
                                        <span class="font-weight-normal">{{ optional($item->admins)->region ? $item->admins->region->name : '-' }}</span>
                                    </th>
                                    <td class="td-mobile-status">
                                        @if($item->is_open == 1)
                                            <span class="badge badge-success p-2" style="font-size: 13px;">OPEN</span>
                                        @else
                                            <span class="badge badge-danger p-2" style="font-size: 13px;">CLOSED</span>
                                        @endif
                                    </td>
                                    @php
                                        $result = 4;
                                    @endphp
                                    <td class="assessment-metric-cell td-mobile-section" data-label="Tervalidasi">
                                        <div class="assessment-metric-row">
                                            <span class="assessment-metric-label">
                                                Nilai Cakupan Kegiatan <a href="#modal-performance" data-toggle="modal"
                                                                          data-target="#modal-performance"
                                                                          class="text-info"><i
                                                        class="fas fa-question-circle"></i></a>
                                            </span>
                                            <span class="assessment-metric-val">
                                                    @php
                                                        $temp_penilaian = 0;
                                                        $temp_penilaian_sa = 0;
                                                        $nilai_sa = null;
                                                    @endphp
                                                    @php
                                                        $waiting_to_verified_penilaian = false;
                                                    @endphp
                                                    @if($item->subAssessment->isNotEmpty())
                                                        @foreach ($item->subAssessment as $i)
                                                            @if($i->name != 'MANAGEMENT')
                                                                @php
                                                                    // Cek apakah semua part sub assessment (klaster 2-5) sudah tervalidasi
                                                                    $partSubs = $i->partSubAssessment;
                                                                    if ($partSubs->isNotEmpty()) {
                                                                        // Gunakan partSubAssessment sebagai sumber kebenaran
                                                                        $isFullyVerified = $partSubs->every(function($part) {
                                                                            return $part->status == 1 ||
                                                                                   ($part->total_filled > 0 && $part->total_verified >= $part->total_filled);
                                                                        });
                                                                    } else {
                                                                        // Fallback ke parent row jika tidak ada part
                                                                        $cakupanTarget = 203;
                                                                        $isFullyVerified = ($i->status == 1 || ($i->total_filled > 0 && $i->total_verified >= $i->total_filled) || $i->total_verified >= $cakupanTarget);
                                                                    }
                                                                    // Cek apakah ada yang menunggu validasi (hanya jika belum selesai semua)
                                                                    if (!$isFullyVerified) {
                                                                        if ($partSubs->isNotEmpty()) {
                                                                            // Ada part yang sudah terisi (SA selesai) tapi belum tervalidasi
                                                                            foreach ($partSubs as $part) {
                                                                                if ($part->total_filled > 0 && $part->total_verified < $part->total_filled) {
                                                                                    $waiting_to_verified_penilaian = true;
                                                                                    break;
                                                                                }
                                                                            }
                                                                        } elseif ($i->performance) {
                                                                            foreach ($i->performance as $p) {
                                                                                if ($p->status == 1) {
                                                                                    $waiting_to_verified_penilaian = true;
                                                                                    break;
                                                                                }
                                                                            }
                                                                        }
                                                                    }
                                                                @endphp
                                                                {{--                                                                @if($i->status == 1)--}}
                                                                @php
                                                                    $effectiveResult = ($isFullyVerified && $i->sub_total_sa !== null && $i->sub_total_sa !== '') 
                                                                        ? $i->sub_total_sa 
                                                                        : $i->sub_total_result;
                                                                @endphp
                                                                {{ $effectiveResult }}%
                                                                @if($effectiveResult >= 91)
                                                                    @php
                                                                        $temp_penilaian = 1;
                                                                    @endphp
                                                                    <span
                                                                        class="badge badge-success ml-1">Baik</span>
                                                                @elseif($effectiveResult >= 81 || $effectiveResult >= 90)
                                                                    @php
                                                                        $temp_penilaian = 2;
                                                                    @endphp
                                                                    <span
                                                                        class="badge badge-warning ml-1">Sedang</span>
                                                                @else
                                                                    @php
                                                                        $temp_penilaian = 3;
                                                                    @endphp
                                                                    <span
                                                                        class="badge badge-danger ml-1">Kurang</span>
                                                                @endif
                                                                @php
                                                                    $nilai_sa = $i->sub_total_sa;
                                                                @endphp
                                                                @if($i->sub_total_sa >= 91)
                                                                    @php
                                                                        $temp_penilaian_sa = 1;
                                                                    @endphp
                                                                @elseif($i->sub_total_sa >= 81 || $i->sub_total_sa >= 90)
                                                                    @php
                                                                        $temp_penilaian_sa = 2;
                                                                    @endphp
                                                                @else
                                                                    @php
                                                                        $temp_penilaian_sa = 3;
                                                                    @endphp
                                                                @endif
                                                                {{--                                                                @endif--}}

                                                            @endif
                                                        @endforeach
                                                    @endif
                                            </span>
                                        </div>
                                        <div class="assessment-metric-row">
                                            <span class="assessment-metric-label">
                                                Nilai Management <a href="#modal-management"
                                                                    data-toggle="modal"
                                                                    data-target="#modal-management"
                                                                    class="text-info"><i
                                                        class="fas fa-question-circle"></i></a>
                                            </span>
                                            <span class="assessment-metric-val">
                                                    @php
                                                        $temp_management = 0;
                                                        $temp_management_sa = 0;
                                                        $nilai_management_sa = null;
                                                    @endphp
                                                    @php
                                                        $waiting_to_verified_management = false;
                                                    @endphp
                                                    @if($item->subAssessment->isNotEmpty())
                                                        @foreach ($item->subAssessment as $i)
                                                            @if($i->name == 'MANAGEMENT')
                                                                @php
                                                                    $mgmtTarget = 110;
                                                                    // Perlu total_filled > 0 agar tidak false positive saat belum ada data
                                                                    $isMgmtFullyVerified = ($i->status == 1 || ($i->total_filled > 0 && $i->total_verified >= $i->total_filled) || ($i->total_filled > 0 && $i->total_verified >= $mgmtTarget));
                                                                    $effectiveMgmtResult = ($isMgmtFullyVerified && $i->sub_total_sa !== null && $i->sub_total_sa !== '') 
                                                                        ? $i->sub_total_sa 
                                                                        : $i->sub_total_result;
                                                                    // Cek ada item management yang belum divalidasi (status==1 = SA submitted, belum validasi)
                                                                    if (!$isMgmtFullyVerified && $i->management) {
                                                                        foreach ($i->management as $m) {
                                                                            if ($m->status == 1) {
                                                                                $waiting_to_verified_management = true;
                                                                                break;
                                                                            }
                                                                        }
                                                                    }
                                                                @endphp
                                                                {{ $effectiveMgmtResult }}
                                                                @if($effectiveMgmtResult >= 8.5)
                                                                    @php
                                                                        $temp_management = 1;
                                                                    @endphp
                                                                    <span
                                                                        class="badge badge-success ml-1">Baik</span>
                                                                @elseif($effectiveMgmtResult >= 5.5 || $effectiveMgmtResult >= 8.4)
                                                                    @php
                                                                        $temp_management = 2;
                                                                    @endphp
                                                                    <span
                                                                        class="badge badge-warning ml-1">Sedang</span>
                                                                @else
                                                                    @php
                                                                        $temp_management = 3;
                                                                    @endphp
                                                                    <span
                                                                        class="badge badge-danger ml-1">Kurang</span>
                                                                @endif
                                                                @php
                                                                    $nilai_management_sa = $i->sub_total_sa;
                                                                @endphp
                                                                @if($i->sub_total_sa >= 8.5)
                                                                    @php
                                                                        $temp_management_sa = 1;
                                                                    @endphp
                                                                @elseif($i->sub_total_sa >= 5.5 || $i->sub_total_sa >= 8.4)
                                                                    @php
                                                                        $temp_management_sa = 2;
                                                                    @endphp
                                                                @else
                                                                    @php
                                                                        $temp_management_sa = 3;
                                                                    @endphp
                                                                @endif
                                                                {{--                                                                @endif--}}

                                                            @endif
                                                        @endforeach
                                                    @endif
                                            </span>
                                        </div>
                                        <div class="assessment-metric-row">
                                            <span class="assessment-metric-label">
                                                Kelompok Puskesmas <a href="#modal-puskesmas"
                                                                      data-toggle="modal"
                                                                      data-target="#modal-puskesmas"
                                                                      class="text-info"><i
                                                        class="fas fa-question-circle"></i></a>
                                            </span>
                                            <span class="assessment-metric-val">
                                                    @php
                                                        $highest = max($temp_penilaian, $temp_management);
                                                        if($temp_penilaian == 0 || $temp_management == 0){
                                                            echo '<span class="badge badge-warning badge-kelompok-wrap">Belum Selesai</span>';
                                                        }else{
                                                            if($highest == 1){
                                                                echo '<span class="badge badge-success badge-kelompok-wrap">Puskesmas Kelompok 1: Baik</span>';
                                                            }elseif($highest == 2){
                                                                echo '<span class="badge badge-warning badge-kelompok-wrap">Puskesmas Kelompok 2: Cukup</span>';
                                                            }elseif($highest == 3){
                                                                echo '<span class="badge badge-danger badge-kelompok-wrap">Puskesmas Kelompok 3: Kurang</span>';
                                                            }else{
                                                                echo '<span class="badge badge-warning badge-kelompok-wrap">Belum Selesai</span>';
                                                            }
                                                        }
                                                    @endphp
                                            </span>
                                        </div>
                                        @hasanyrole('SuperAdmin|Kabupaten')
                                        @if($waiting_to_verified_management || $waiting_to_verified_penilaian)
                                            <span class="badge badge-danger mt-1">Butuh Validasi segera</span>
                                        @endif
                                        @endhasanyrole
                                    </td>
                                    <td class="assessment-metric-cell td-mobile-section" data-label="Self Assessment">
                                        <div class="assessment-metric-row">
                                            <span class="assessment-metric-label">
                                                Nilai Cakupan Kegiatan <a href="#modal-performance" data-toggle="modal"
                                                                          data-target="#modal-performance"
                                                                          class="text-info"><i
                                                        class="fas fa-question-circle"></i></a>
                                            </span>
                                            <span class="assessment-metric-val">
                                                    {{--                                                    @if($nilai_sa)--}}
                                                    {{ $nilai_sa }}%
                                                    @if($temp_penilaian_sa == 1)
                                                        <span class="badge badge-success ml-1">Baik</span>
                                                    @elseif($temp_penilaian_sa == 2)
                                                        <span class="badge badge-warning ml-1">Sedang</span>
                                                    @else
                                                        <span class="badge badge-danger ml-1">Kurang</span>
                                                    @endif
                                                    {{--                                                    @else--}}
                                                    {{--                                                        <span class="badge badge-warning ml-1">Belum Selesai</span>--}}
                                                    {{--                                                    @endif--}}
                                            </span>
                                        </div>
                                        <div class="assessment-metric-row">
                                            <span class="assessment-metric-label">
                                                Nilai Management <a href="#modal-management"
                                                                    data-toggle="modal"
                                                                    data-target="#modal-management"
                                                                    class="text-info"><i
                                                        class="fas fa-question-circle"></i></a>
                                            </span>
                                            <span class="assessment-metric-val">
                                                    {{--                                                    @if($nilai_management_sa)--}}
                                                    {{ $nilai_management_sa }}
                                                    @if($temp_management_sa == 1)
                                                        <span class="badge badge-success ml-1">Baik</span>
                                                    @elseif($temp_management_sa == 2)
                                                        <span class="badge badge-warning ml-1">Sedang</span>
                                                    @else
                                                        <span class="badge badge-danger ml-1">Kurang</span>
                                                    @endif
                                                    {{--                                                    @else--}}
                                                    {{--                                                        <span class="badge badge-warning ml-1">Belum Selesai</span>--}}
                                                    {{--                                                    @endif--}}
                                            </span>
                                        </div>
                                        <div class="assessment-metric-row">
                                            <span class="assessment-metric-label">
                                                Kelompok Puskesmas <a href="#modal-puskesmas"
                                                                      data-toggle="modal"
                                                                      data-target="#modal-puskesmas"
                                                                      class="text-info"><i
                                                        class="fas fa-question-circle"></i></a>
                                            </span>
                                            <span class="assessment-metric-val">
                                                    @php
                                                        $highest_sa = max($temp_penilaian_sa, $temp_management_sa);
                                                        if($temp_penilaian_sa == 0 || $temp_management_sa == 0){
                                                            echo '<span class="badge badge-warning badge-kelompok-wrap">Belum Selesai</span>';
                                                        }else{
                                                            if($highest_sa == 1){
                                                                echo '<span class="badge badge-success badge-kelompok-wrap">Puskesmas Kelompok 1: Baik</span>';
                                                            }elseif($highest_sa == 2){
                                                                echo '<span class="badge badge-warning badge-kelompok-wrap">Puskesmas Kelompok 2: Cukup</span>';
                                                            }elseif($highest_sa == 3){
                                                                echo '<span class="badge badge-danger badge-kelompok-wrap">Puskesmas Kelompok 3: Kurang</span>';
                                                            }else{
                                                                echo '<span class="badge badge-warning badge-kelompok-wrap">Belum Selesai</span>';
                                                            }
                                                        }
                                                    @endphp
                                            </span>
                                        </div>
                                    </td>
                                    <td class="td-mobile-action">
                                        <div class="d-flex d-md-none align-items-center" style="gap: 8px;">
                                            <a href="{{route('admin.main.sub_assessment.index',Crypt::encryptString($item->id))}}?page={{ request('page') }}&search={{ request('search') }}&last_id={{ $item->id }}"
                                               class="btn btn-sm btn-success flex-fill">
                                                <i class="fas fa-eye mr-1"></i> Input Penilaian
                                            </a>
                                            <div class="dropdown">
                                                <a class="btn btn-sm btn-outline-secondary" href="#"
                                                   role="button"
                                                   data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"
                                                   data-boundary="viewport">
                                                    <i class="fas fa-ellipsis-v"></i> Lainnya
                                                </a>
                                                <div class="dropdown-menu dropdown-menu-right dropdown-menu-arrow">
                                                    <a href="#" class="dropdown-item" onclick="openImportModal('{{Crypt::encryptString($item->id)}}')"><i class="fas fa-file-excel"></i>
                                                        Import Excel</a>
                                                    @if($temp_penilaian != 0 && $temp_management != 0)
                                                        <a href="{{route('admin.main.assessment.report',Crypt::encryptString($item->id))}}?page={{ request('page') }}&search={{ request('search') }}&last_id={{ $item->id }}"
                                                           class="dropdown-item"><i class="fas fa-file"></i>
                                                            Report</a>
                                                    @else
                                                        <a href="" class="dropdown-item text-muted"><i class="fas fa-file"></i>
                                                            Report</a>
                                                    @endif
                                                    @hasanyrole('SuperAdmin|Kabupaten')
                                                    @if($item->is_open == 1)
                                                        <a href="{{route('admin.main.assessment.status',Crypt::encryptString($item->id))}}"
                                                           class="dropdown-item"><i class="fas fa-edit"></i>
                                                            Close Penginputan</a>
                                                    @else
                                                        <a href="{{route('admin.main.assessment.status',Crypt::encryptString($item->id))}}"
                                                           class="dropdown-item"><i class="fas fa-edit"></i>
                                                            Open Penginputan</a>
                                                    @endif
                                                    <a href="{{route('admin.main.assessment.edit',Crypt::encryptString($item->id))}}"
                                                       class="dropdown-item"><i class="fas fa-edit"></i>
                                                        Edit</a>
                                                    <a href="#"
                                                       class="dropdown-item btn-hapus-assessment"
                                                       data-delete-url="{{ route('admin.main.assessment.delete', [Crypt::encryptString($item->id)]) }}"
                                                       data-delete-name="{{ $item->admins->name ?? 'ID '.$item->id }} - Tahun {{ $item->year }}">
                                                        <i class="fas fa-trash-alt"></i> Delete
                                                    </a>
                                                    @endhasanyrole
                                                </div>
                                            </div>
                                        </div>
                                        <div class="dropdown d-none d-md-inline-block">
                                            <a class="btn btn-sm btn-icon-only text-white bg-success" href="#"
                                               role="button"
                                               data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"
                                               data-boundary="viewport">
                                                <i class="fas fa-ellipsis-v"></i>
                                            </a>
                                            <div class="dropdown-menu dropdown-menu-right dropdown-menu-arrow">
                                                <a href="{{route('admin.main.sub_assessment.index',Crypt::encryptString($item->id))}}?page={{ request('page') }}&search={{ request('search') }}&last_id={{ $item->id }}"
                                                   class="dropdown-item"><i class="fas fa-eye"></i>
                                                    Input Penilaian</a>
                                                <a href="#" class="dropdown-item" onclick="openImportModal('{{Crypt::encryptString($item->id)}}')"><i class="fas fa-file-excel"></i>
                                                    Import Excel</a>
                                                @if($temp_penilaian != 0 && $temp_management != 0)
                                                    <a href="{{route('admin.main.assessment.report',Crypt::encryptString($item->id))}}?page={{ request('page') }}&search={{ request('search') }}&last_id={{ $item->id }}"
                                                       class="dropdown-item"><i class="fas fa-file"></i>
                                                        Report</a>
                                                @else
                                                    <a href="" class="dropdown-item text-muted"><i
                                                            class="fas fa-file"></i>
                                                        Report</a>
                                                @endif
                                                @hasanyrole('SuperAdmin|Kabupaten')
                                                @if($item->is_open == 1)
                                                    <a href="{{route('admin.main.assessment.status',Crypt::encryptString($item->id))}}"
                                                       class="dropdown-item"><i class="fas fa-edit"></i>
                                                        Close Penginputan</a>
                                                @else
                                                    <a href="{{route('admin.main.assessment.status',Crypt::encryptString($item->id))}}"
                                                       class="dropdown-item"><i class="fas fa-edit"></i>
                                                        Open Penginputan</a>
                                                @endif
                                                @endhasanyrole
                                                @hasanyrole('SuperAdmin|Kabupaten')

                                                <a href="{{route('admin.main.assessment.edit',Crypt::encryptString($item->id))}}"
                                                   class="dropdown-item"><i class="fas fa-edit"></i>
                                                    Edit</a>
                                                <a href="#"
                                                   class="dropdown-item btn-hapus-assessment"
                                                   data-delete-url="{{ route('admin.main.assessment.delete', [Crypt::encryptString($item->id)]) }}"
                                                   data-delete-name="{{ $item->admins->name ?? 'ID '.$item->id }} - Tahun {{ $item->year }}">
                                                    <i class="fas fa-trash-alt"></i> Delete
                                                </a>
                                                @endhasanyrole
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                        <div class="card-footer py-4">
                            <div class="pagination justify-content-end mb-0">
                                {{ $data->links('pagination::bootstrap-4') }}
                            </div>
                        </div>
                    </div>
