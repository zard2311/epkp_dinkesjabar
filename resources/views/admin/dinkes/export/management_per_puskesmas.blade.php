<table>
    <thead>
    <tr>
        <th>LEMBAR KERJA ID: {{ $subAssessment->assessment->id }} TAHUN {{ $subAssessment->assessment->year }}</th>
        <th>PUSKESMAS: {{ $subAssessment->admins->name }}</th>
        <th>KAB/KOTA: {{ $subAssessment->admins->region->name }}</th>
        <th>Terinput: {{ $subAssessment->total_filled }} Indikator</th>
        <th>Nilai SA: {{ $subAssessment->sub_total_sa }}%</th>
        <th>Indeks SA:
            @if($subAssessment->sub_total_sa >= 8.5)
                Baik
            @elseif($subAssessment->sub_total_sa >= 5.5 || $subAssessment->sub_total_sa < 8.5)
                Sedang
            @else
                Kurang
            @endif
        </th>
    </tr>
    <tr>
        <th scope="col">No</th>
        <th scope="col" class="text-left">Kategori</th>
        <th scope="col" class="text-left">Nama</th>
        <th scope="col" class="text-left">Skala 0</th>
        <th scope="col" class="text-left">Skala 4</th>
        <th scope="col" class="text-left">Skala 7</th>
        <th scope="col" class="text-left">Skala 10</th>
        <th scope="col" class="text-left">Nilai SA</th>
        <th scope="col" class="text-left">Nilai Tervalidasi</th>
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
                </td>
                <td class="text-justify table-break-line">
                    <div>
                        {{$item->value0}}
                    </div>
                    <br>
                </td>
                <td class="text-justify table-break-line">
                    <div>
                        {{$item->value4}}
                    </div>
                    <br>
                </td>
                <td class="text-justify table-break-line">
                    <div>
                        {{$item->value7}}
                    </div>
                    <br>
                </td>
                <td class="text-justify table-break-line">
                    <div>
                        {{$item->value10}}
                    </div>
                    <br>
                </td>
                <td>
                    @if ($item->management)
                        {{$item->management->value}}
                    @endif
                </td>
                <td>
                    @if ($item->management)
                        @if($item->management->status == 2)
                            {{$item->management->value}}
                        @else
                            Belum Divalidasi
                        @endif
                    @else
                        Belum Input
                    @endif
                </td>
                <td class="table-break-line-medium">
                    @if($item->management)
                        @if($item->management->status == 1)
                            Menunggu Validasi
                        @elseif ($item->management->status == 2)
                            Disetujui
                        @else
                            Ditolak
                        @endif
                    @else
                        Belum Diinput
                    @endif
                </td>
                <td>
                    @if ($item->management)
                        @if ($item->management->note)
                            {{$item->management->note}}
                            <br>
                        @endif
                    @endif
                </td>
                <td>
                    @if ($item->management)
                        @if($item->management->document)
                            <a href="{{ route('admin.main.management.download',Crypt::encryptString($item->management->id)) }}"
                               class="btn btn-info mt-2 mr-0"><i class="fas fa-file"></i>Download Dokumen</a>
                        @endif
                        @if($item->management->document_link)
                            <a href="{{ $item->management->document_link }}"
                               class="btn btn-info mt-2 mr-0"><i class="fas fa-file"></i>Link Dokumen</a>
                        @endif
                    @endif
                </td>
            </tr>
        @endforeach
    @endforeach
    </tbody>
</table>
