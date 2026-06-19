@extends('layouts.app')
@section('title', 'Ошибка сервера — Меридиан Банк')
@section('meta_robots', 'noindex, nofollow')
@section('content')
@include('errors._card', ['code' => '500', 'icon' => 'exclamation-triangle', 'title' => 'Внутренняя ошибка сервера', 'message' => 'На сервере произошла непредвиденная ошибка. Попробуйте позже.'])
@endsection
