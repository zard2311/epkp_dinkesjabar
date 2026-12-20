<table style="border: 1px black;">
    <tr>
        <th>ID</th>
        <th scope="col" class="text-left">Puskesmas</th>
        <th>Daerah</th>
        <th scope="col">Nilai Cakupan <br> Kegiatan SA</th>
        <th scope="col">Index Cakupan <br> Kegiatan SA</th>
        <th scope="col">Nilai Management <br> SA</th>
        <th scope="col">Index Management <br> SA</th>
        <th scope="col">Kelompok Puskesmas <br> SA</th>
        <th scope="col">Nilai Cakupan <br> Kegiatan Tervalidasi</th>
        <th scope="col">Index Cakupan <br> Kegiatan Tervalidasi</th>
        <th scope="col">Nilai Management <br> Tervalidasi</th>
        <th scope="col">Index Management <br> Tervalidasi</th>
        <th scope="col">Kelompok Puskesmas <br> Tervalidasi</th>
    </tr>
    @foreach($statusAllRegion as $statusAll)
        @foreach($statusAll['table'] as $key => $item)
            @php
                $var = 0;
            @endphp
            <tr>
                <td>
                    {{$item['assessment_id']}}
                </td>
                <td>{{$item['name']}}
                </td>
                <td>
                    <span class="font-weight-normal">{{$item['region']}}</span>
                </td>
                <td class="text-center">
                    <div class="row">
                        <div class="col-12 col-md-4 pl-0">
                            <div
                                class="d-flex justify-content-center justify-content-md-start align-items-center">
                                {{ $item['performance_sa'] != 0 ? $item['performance_sa'].'%' : '' }}
                            </div>
                        </div>
                    </div>
                </td>
                <td class="text-center">
                    <div class="row">
                        <div class="col-12 col-md-4 pl-0">
                            <div
                                class="d-flex justify-content-center justify-content-md-start align-items-center">
                                @if($item['score_performance_sa'] == 1)
                                    <span class="badge badge-success ml-1">Baik</span>
                                @elseif($item['score_performance_sa'] == 2)
                                    <span class="badge badge-warning ml-1">Sedang</span>
                                @elseif($item['score_performance_sa'] == 3)
                                    <span class="badge badge-danger ml-1">Kurang</span>
                                @else
                                    <span class="badge badge-warning ml-1">Belum Selesai</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </td>
                <td class="text-center">
                    <div class="row mt-1">
                        <div class="col-12 col-md-4 pl-0">
                            <div
                                class="d-flex justify-content-center justify-content-md-start align-items-center">
                                {{ $item['management_sa'] != 0 ? $item['management_sa'] : '' }}

                            </div>
                        </div>
                    </div>
                </td>
                <td class="text-center">
                    <div class="row mt-1">
                        <div class="col-12 col-md-4 pl-0">
                            <div
                                class="d-flex justify-content-center justify-content-md-start align-items-center">
                                @if($item['score_management_sa'] == 1)
                                    <span class="badge badge-success ml-1">Baik</span>
                                @elseif($item['score_management_sa'] == 2)
                                    <span class="badge badge-warning ml-1">Sedang</span>
                                @elseif($item['score_management_sa'] == 3)
                                    <span class="badge badge-danger ml-1">Kurang</span>
                                @else
                                    <span class="badge badge-warning ml-1">Belum Selesai</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </td>

                <td class="text-center">
                    <div class="row mt-1">
                        <div class="col-12 col-md-4 pl-0">
                            <div
                                class="d-flex justify-content-center justify-content-md-start align-items-center">
                                @if($item['kelompok_sa'] == 1)
                                    <span
                                        class="badge badge-success ml-1">Puskesmas Kelompok 1: Baik</span>
                                @elseif($item['kelompok_sa'] == 2)
                                    <span
                                        class="badge badge-warning ml-1">Puskesmas Kelompok 2: Cukup</span>
                                @elseif($item['kelompok_sa'] == 3)
                                    <span class="badge badge-danger ml-1">Puskesmas Kelompok 3: Kurang</span>
                                @else
                                    <span class="badge badge-warning ml-1">Belum Selesai</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </td>
                <td class="text-center">
                    <div class="row">
                        <div class="col-12 col-md-4 pl-0">
                            <div
                                class="d-flex justify-content-center justify-content-md-start align-items-center">
                                {{ $item['performance'] != 0 ? $item['performance'].'%' : '' }}

                            </div>
                        </div>
                    </div>
                </td>
                <td class="text-center">
                    <div class="row">
                        <div class="col-12 col-md-4 pl-0">
                            <div
                                class="d-flex justify-content-center justify-content-md-start align-items-center">
                                @if($item['score_performance'] == 1)
                                    <span class="badge badge-success ml-1">Baik</span>
                                @elseif($item['score_performance'] == 2)
                                    <span class="badge badge-warning ml-1">Sedang</span>
                                @elseif($item['score_performance'] == 3)
                                    <span class="badge badge-danger ml-1">Kurang</span>
                                @else
                                    <span class="badge badge-warning ml-1">Belum Selesai</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </td>
                <td class="text-center">
                    <div class="row mt-1">
                        <div class="col-12 col-md-4 pl-0">
                            <div
                                class="d-flex justify-content-center justify-content-md-start align-items-center">
                                {{ $item['management'] != 0 ? $item['management'] : '' }}
                            </div>
                        </div>
                    </div>
                </td>
                <td class="text-center">
                    <div class="row mt-1">
                        <div class="col-12 col-md-4 pl-0">
                            <div
                                class="d-flex justify-content-center justify-content-md-start align-items-center">
                                @if($item['score_management'] == 1)
                                    <span class="badge badge-success ml-1">Baik</span>
                                @elseif($item['score_management'] == 2)
                                    <span class="badge badge-warning ml-1">Sedang</span>
                                @elseif($item['score_management'] == 3)
                                    <span class="badge badge-danger ml-1">Kurang</span>
                                @else
                                    <span class="badge badge-warning ml-1">Belum Selesai</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </td>
                <td class="text-center">
                    <div class="row mt-1">
                        <div class="col-12 col-md-4 pl-0">
                            <div
                                class="d-flex justify-content-center justify-content-md-start align-items-center">
                                @if($item['kelompok'] == 1)
                                    <span
                                        class="badge badge-success ml-1">Puskesmas Kelompok 1: Baik</span>
                                @elseif($item['kelompok'] == 2)
                                    <span
                                        class="badge badge-warning ml-1">Puskesmas Kelompok 2: Cukup</span>
                                @elseif($item['kelompok'] == 3)
                                    <span class="badge badge-danger ml-1">Puskesmas Kelompok 3: Kurang</span>
                                @else
                                    <span class="badge badge-warning ml-1">Belum Selesai</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </td>
            </tr>
        @endforeach
    @endforeach
</table>

{{--{{$admin->count()}}--}}
