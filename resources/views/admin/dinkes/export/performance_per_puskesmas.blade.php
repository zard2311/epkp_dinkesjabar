<table>
    <thead>
    <tr>
        <th>LEMBAR KERJA ID: {{ $subAssessment->assessment->id }} TAHUN {{ $subAssessment->assessment->year }}</th>
        <th>PUSKESMAS: {{ $subAssessment->admins->name }}</th>
        <th>KAB/KOTA: {{ $subAssessment->admins->region->name }}</th>
        <th>KLASTER: {{ $partAssessment->cluster_name ? Str::upper($partAssessment->cluster_name) : '' }}</th>
        <th>Terinput: {{ $subAssessment->total_filled }} Indikator</th>
        {{--        <th>Nilai SA: {{ $subAssessment->sub_total_sa }}%</th>--}}
        {{--        <th>Indeks SA:--}}
        {{--            @if($subAssessment->sub_total_sa >= 91)--}}
        {{--                Baik--}}
        {{--            @elseif($subAssessment->sub_total_sa >= 81 || $subAssessment->sub_total_sa < 91)--}}
        {{--                Sedang--}}
        {{--            @else--}}
        {{--                Kurang--}}
        {{--            @endif--}}
        {{--        </th>--}}
    </tr>
    <tr>
        <th scope="col">No</th>
        <th scope="col" class="text-left">Kategori</th>
        <th scope="col" class="text-left">Nama - <br> Sub Kategori</th>
        <th scope="col" class="text-left">Deskripsi</th>
        <th scope="col" class="text-left">Numerator</th>
        <th scope="col" class="text-left">Denominator</th>
        <th scope="col" class="text-left">Cara Perhitungan</th>
        <th scope="col" class="text-left">Target</th>
        <th scope="col">Inputan Pencapaian Puskesmas(Numerator)</th>
        <th scope="col">Inputan Target Sasaran Puskesmas (Denominator)</th>
        <th scope="col">Nilai SA</th>
        <th scope="col">Nilai Tervalidasi</th>
        <th scope="col">Status</th>
        <th scope="col">Note</th>
        <th scope="col">Dokumen</th>
    </tr>
    </thead>
    <tbody>
    @foreach ($category as $key => $cat)
        @foreach ($data->where('c_id',$cat->id) as $k => $item)
            <tr class="text-center">
                <th scope="row">
                    {{$cat->orders}}.{{($item->subCategory ? $item->subCategory->orders : '')}}.{{ $item->orders }}
                </th>
                <td>
                    @if($item->category)
                        {{ $item->category->name }}
                    @endif
                </td>
                <td class="text-left table-break-line-small">
                    {{$item->name}}
                    @if($item->subCategory)
                        <br><small class="mb-0">{{ $item->subCategory->name }}</small>
                    @endif
                </td>
                <td class="text-justify table-break-line">
                    <div>
                        {{$item->desc}}
                    </div>
                    <br>
                </td>
                <td>{{ $item->desc_numerator }}</td>
                <td>{{ $item->desc_denominator }}</td>
                <td>Numerator / Denominator x 100%</td>
                <td>Target
                    @if($item->target_type == 1)
                        >=
                    @else
                        Kurang dari
                    @endif
                    {{ $item->target }}%
                </td>
                <td>
                    @if($item->performance)
                        {{$item->performance->numerator}}
                    @else
                        Belum Diinput
                    @endif
                </td>
                <td>
                    @if($item->performance)
                        {{$item->performance->denominator}}
                    @else
                        Belum Diinput
                    @endif
                </td>
                <td class="font-weight-bold">
                    @if($item->performance)
                        {{$item->performance->result}}%
                    @else
                        0%
                    @endif
                </td>
                <td class="font-weight-bold">
                    @if($item->performance)
                        @if($item->performance->status == 2)
                            {{$item->performance->result}}%
                        @else
                            Belum Tervalidasi
                        @endif
                    @else
                        Belum Input
                    @endif
                </td>
                <td class="table-break-line-medium">
                    @if($item->performance)
                        @if($item->performance->status == 1)
                            Menunggu Validasi
                        @elseif ($item->performance->status == 2)
                            Disetujui
                        @else
                            Ditolak
                        @endif
                    @else
                        Belum Diinput
                    @endif
                </td>
                <td>
                    @if ($item->performance)
                        @if ($item->performance->note)
                            {{$item->performance->note}}
                            <br>
                        @endif
                    @endif
                </td>
                <td>
                    @if ($item->performance)
                        @if($item->performance->document)
                            <a href="{{ route('admin.main.performance.download',Crypt::encryptString($item->performance->id)) }}"
                               class="btn btn-info mt-2 mr-0"><i class="fas fa-file"></i>Download Dokumen</a>
                        @endif
                        @if($item->performance->document_link)
                            <a href="{{ $item->performance->document_link }}"
                               class="btn btn-info mt-2 mr-0"><i class="fas fa-file"></i>Link Dokumen</a>
                        @endif
                    @endif
                </td>
            </tr>
        @endforeach
    @endforeach
    </tbody>
</table>
