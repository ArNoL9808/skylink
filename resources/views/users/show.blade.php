@extends('layouts.app')

@section('content')
@include('partials.app.breadcrumb')
<users-show-component :uuid="'{{$uuid}}'" :admin_role='{{$admin_role}}'></users-show-component>
@endsection
