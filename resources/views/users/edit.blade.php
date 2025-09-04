@extends('layouts.app')

@section('content')
@include('partials.app.breadcrumb')
<users-edit-component :uuid="'{{$uuid}}'"></users-edit-component>
@endsection
