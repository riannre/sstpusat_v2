@if (session()->get('navbar') == 'TopBar')
    
    @include('layouts.app')
@else
    @include('layouts.app_side')
@endif