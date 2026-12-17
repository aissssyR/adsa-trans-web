@if($l = glob(public_path('uploads/logo.*')))<img src="/uploads/{{ basename($l[0]) }}?v={{ filemtime($l[0]) }}" alt="Logo" style="max-height:64px">@endif
