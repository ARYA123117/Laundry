@extends('layouts.app')
@section('title','Dashboard')
@section('content')
@include('_head',['t'=>'Halo, '.explode(' ',$u->name)[0],'s'=>now()->locale('id')->translatedFormat('l, d F Y')])
@include('dash._'.$u->role)
@endsection
