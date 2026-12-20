@if(request()->filled('search'))
    <input type="hidden" name="return_search" value="{{ request('search') }}">
@endif
@if(request()->filled('status_filter'))
    <input type="hidden" name="return_status_filter" value="{{ request('status_filter') }}">
@endif
