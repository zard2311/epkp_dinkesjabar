<table style="border: 1px black;">
    <tr>
        <th>No</th>
        <th>Code</th>
        <th>Nama Puskesmas</th>
        <th>Kabupaten</th>
        <th>Input SA Performance</th>
        <th>Score SA Performance</th>
        <th>Status SA Performance</th>
        <th>Index SA Performance</th>
        <th>Input SA Management</th>
        <th>Score SA Management</th>
        <th>Status SA Management</th>
        <th>Index SA Management</th>
        <th>Kategori Puskesmas</th>
    </tr>
    @foreach($admin as $key => $item)
        @php
            $performance = 0;
            $management = 0;
            $selected = null;
        @endphp
        @foreach($item->assessments as $k)
            @if($k->performance)
                @if($performance < $k->performance->total_filled)
                    @php
                        $selected = $k;
                        $performance = $k->performance->total_filled;
                    @endphp
                @endif
                {{--            {{$k->performance->total_filled }}--}}
                {{--        @else--}}
                {{--            0--}}
            @endif
            @if($k->management)
                @if($management < $k->management->total_filled)
                    @php
                        $selected = $k;
                        $management = $k->management->total_filled;
                    @endphp
                @endif
                {{--            {{$k->management->total_filled }}--}}
                {{--        @else--}}
                {{--            0--}}
            @endif
        @endforeach
        @php
            $indexPerformance = 3;
            $indexManagement = 3;
            $wordManagement = '<span style="color:red">Kurang</span>';
            $wordPerformance = '<span style="color:red">Kurang</span>';
        @endphp
        @if($selected)
            @if($selected->performance)
                @if($selected->performance->sub_total_sa >= 91)
                    @php
                        $indexPerformance = 1;
                        $wordPerformance = '<span style="color:green">Baik</span>';
                    @endphp
                @elseif($selected->performance->sub_total_sa >= 81 || $selected->performance->sub_total_sa >= 90)
                    @php
                        $indexPerformance = 2;
                        $wordPerformance = '<span style="color:#ffc107">Sedang</span>';
                    @endphp
                @else
                    @php
                        $indexPerformance = 3;
                    @endphp
                @endif
            @endif
            @if($selected->management)
                @if($selected->management->sub_total_sa >= 8.5)
                    @php
                        $indexManagement = 1;
                        $wordManagement = '<span style="color:green">Baik</span>';
                    @endphp
                @elseif($selected->management->sub_total_sa >= 5.5 || $selected->management->sub_total_sa >= 8.4)
                    @php
                        $indexManagement = 2;
                        $wordManagement = '<span style="color:#ffc107">Sedang</span>';
                    @endphp
                @else
                    @php
                        $indexManagement = 3;
                    @endphp
                @endif
            @endif
        @endif

        <tr>
            <td>{{$key+1 }}</td>
            <td>{{$item->code }}</td>
            <td>{{$item->name }}</td>
            <td>{{$item->region->name }}</td>
            <td>{{ $selected ? ($selected->performance ? $selected->performance->total_filled : 0) : 0 }}</td>
            <td>{{ $selected ? ($selected->performance ? $selected->performance->sub_total_sa : 0) : 0 }}</td>
            <td>{{ $selected ? ($selected->performance ? ($selected->performance->status_sa == 0 ? 'Belum Selesai': 'Selesai') : 0) : 'Belum Mengisi' }}</td>
            <td>{!! $wordPerformance !!}</td>
            <td>{{ $selected ? ($selected->management ? $selected->management->total_filled : 0) : 0 }}</td>
            <td>{{ $selected ? ($selected->management ? $selected->management->sub_total_sa : 0) : 0 }}</td>
            <td>{{ $selected ? ($selected->management ? ($selected->management->status_sa == 0 ? 'Belum Selesai': 'Selesai') : 0) : 'Belum Mengisi' }}</td>
            <td>{!! $wordManagement !!}</td>
            <td>
                @php
                    $highest = max($indexPerformance, $indexManagement);
                    if($highest == 1){
                        echo '<span style="color:green">Puskesmas Kelompok 1: Baik</span>';
                    }elseif($highest == 2){
                        echo '<span style="color:#ffc107">Puskesmas Kelompok 2: Cukup</span>';
                    }elseif($highest == 3){
                        echo '<span style="color:red">Puskesmas Kelompok 3: Kurang</span>';
                    }else{
                        echo '<span class="badge badge-warning">Belum Selesai</span>';
                    }
                @endphp
            </td>
        </tr>
        {{--        --}}{{--    {{dd($selected->performance->total_filled)}}--}}
        {{--        --}}{{--    {{dd($item->assessments->management)}}--}}
        {{--        {{$key+1 }} - {{$item->id }} - {{$item->name }} - {{$item->region->name }}--}}
        {{--        - {{ $selected ? ($selected->performance ? $selected->performance->total_filled : 0) : 0 }}--}}
        {{--        - {{ $selected ? ($selected->management ? $selected->management->total_filled : 0) : 0 }}--}}
        {{--        --}}{{--    {{$key+1 }} - {{$item->id }} - {{$item->name }} - {{$item->region->name }}--}}
        {{--        <br>--}}
    @endforeach
</table>

{{$admin->count()}}
