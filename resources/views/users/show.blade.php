@extends('layouts.app')

@section('content')
@include('partials.app.breadcrumb')
<users-show-component :uuid="'{{$uuid}}'"></users-show-component>
@endsection
