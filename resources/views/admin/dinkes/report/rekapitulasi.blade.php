<table style="border: 1px black;" class="border">
    <tr>
        <th>ID Lembar Kerja</th>
        <th scope="col" class="text-left">Kabupaten/Kota</th>
        <th>Nama Puskesmas</th>
        <th scope="col">Cakupan Manajemen</th>
        <th scope="col">Cakupan Pelayanan</th>
        <th scope="col">Baik</th>
        <th scope="col">Cukup</th>
        <th scope="col">Kurang</th>
        <th scope="col">Feedback Ada</th>
        <th scope="col">Feedback Tidak Ada</th>
        <th scope="col">Manajemen Selesai</th>
        <th scope="col">Pelayanan Selesai</th>
    </tr>
    @foreach($admin as $puskesmas)
        @if($puskesmas->assessmentsYearOnly)
            @php
                $management = $puskesmas->assessmentsYearOnly->management ? $puskesmas->assessmentsYearOnly->management->sub_total_sa : 0;
                $performance = $puskesmas->assessmentsYearOnly->performance ? $puskesmas->assessmentsYearOnly->performance->sub_total_sa : 0;

                $hasRecommendation = false;
                $recommendationManagement = false;
                if($puskesmas->assessmentsYearOnly->management){
                    if($puskesmas->assessmentsYearOnly->management->isManagementHasRecommendation){
                        $recommendationManagement = true;
                    }
                }
                 $recommendationPerformance = false;
                if($puskesmas->assessmentsYearOnly->performance){
                    if($puskesmas->assessmentsYearOnly->performance->isPerformanceHasRecommendation){
                        $recommendationPerformance = true;
                    }
                }

                if($recommendationManagement != false || $recommendationPerformance != false){
                    $hasRecommendation = true;
                }
            @endphp
            @if($management >= 8.5)
                @php
                    $temp_management = 1;
                @endphp
            @elseif($management >= 5.5 || $management >= 8.4)
                @php
                    $temp_management = 2;
                @endphp
            @else
                @php
                    $temp_management = 3;
                @endphp
            @endif
            @if($performance >= 91)
                @php
                    $temp_penilaian = 1;
                @endphp

            @elseif($performance >= 81 || $performance >= 90)
                @php
                    $temp_penilaian = 2;
                @endphp

            @else
                @php
                    $temp_penilaian = 3;
                @endphp
            @endif
            @php
                $highest = max($temp_penilaian, $temp_management);
            @endphp
            <tr>
                <td>
                    {{$puskesmas->assessmentsYearOnly->id}}
                </td>
                <td>
                    {{$puskesmas->region ? $puskesmas->region->name : '-'}}
                </td>
                <td>
                    {{$puskesmas->name}}
                </td>
                <td @if($management >= 8.5) style="color: green" @endif>
                    {{$management}}
                </td>
                <td @if($performance >= 91) style="color: green" @endif>
                    {{$performance}}
                </td>
                <td>
                    @if($highest == 1)
                        Baik
                    @endif
                </td>
                <td>
                    @if($highest == 2)
                        Cukup
                    @endif
                </td>
                <td>
                    @if($highest == 3)
                        Kurang
                    @endif
                </td>
                @if($hasRecommendation)
                    <td>
                        Ya
                    </td>
                    <td>

                    </td>
                @else
                    <td>

                    </td>
                    <td>
                        Tidak
                    </td>
                @endif
                <td>
                    @if($puskesmas->assessmentsYearOnly->management)
                        @if($puskesmas->assessmentsYearOnly->management->status_sa == 1)
                            (Selesai)
                        @else
                            (Belum Selesai)
                        @endif
                    @endif
                </td>
                <td>
                    @if($puskesmas->assessmentsYearOnly->performance)
                        @if($puskesmas->assessmentsYearOnly->performance->status_sa == 1)
                            (Selesai)
                        @else
                            (Belum Selesai)
                        @endif
                    @endif
                </td>
                @if($puskesmas->assessmentsYearOnly->performance)
                    @if($puskesmas->assessmentsYearOnly->performance->partSubAssessment)
                        @foreach($puskesmas->assessmentsYearOnly->performance->partSubAssessment as $klaster)
                            <td>
                                {{$klaster->cluster_name}}:
                            </td>
                            <td>
                                {{$klaster->sub_total_sa}}
                            </td>
                        @endforeach
                    @else
                        <td>0</td>
                    @endif
                @else
                    <td>0</td>
                @endif
            </tr>
        @else
            <tr>
                <td>
                    -
                </td>
                <td>
                    {{$puskesmas->region ? $puskesmas->region->name : '-'}}
                </td>
                <td>
                    {{$puskesmas->name}}
                </td>
                <td>
                    0%
                </td>
                <td>
                    0
                </td>
                <td>

                </td>
                <td>

                </td>
                <td>
                    Kurang
                </td>
                <td>

                </td>
                <td>
                    Tidak
                </td>
            </tr>
        @endif
    @endforeach
</table>

{{--{{$admin->count()}}--}}
