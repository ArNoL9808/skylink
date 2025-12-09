@extends('layouts.app') @section('content')
@if ( Auth::user()->role_id == 1)
<div class="container-fluid">
    <dashboard-component :user_admin="{{Auth::user()}}"></dashboard-component>
</div>
@elseif(Auth::user()->role_id == 3)
<users-show-component :uuid="'{{Auth::user()->uuid}}'"></users-show-component>
@endif
@endsection