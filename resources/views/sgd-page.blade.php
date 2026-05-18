{{-- resources/views/admin/dashboard.blade.php --}}

@extends('adminlte::page')
@section('css')
  @yield('css2')
  <link rel="stylesheet" href="{{ asset('css/admin_custom.css') }}">
  {{-- <link rel="stylesheet" href="{{ asset('css/custom-sidebar.css') }}"> --}}

  <style type="text/css">

  </style>
@stop

@section('content_header')
  @if ($errors->any())
    <div class="alert alert-danger">
      <ul>
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
      </ul>
    </div><br />
  @endif

  @if (session()->get('danger'))
    <div class="alert alert-danger">
      {!! session()->get('danger') !!}
    </div><br />
  @endif
  
  @if(session()->get('success'))
    <div class="alert alert-success">
      {!! session()->get('success') !!}
    </div><br />
  @endif
  @yield('content_header')

@stop

@section('content')

  @yield('content2')
@stop
