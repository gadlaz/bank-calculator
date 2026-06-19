@extends('layouts.app')
@section('title', 'Доступ запрещён — Меридиан Банк')
@section('meta_robots', 'noindex, nofollow')
@section('content')
@include('errors._card', ['code' => '403', 'icon' => 'shield-lock', 'title' => 'Доступ запрещён', 'message' => 'У вас недостаточно прав для просмотра этой страницы. Раздел доступен только администраторам.'])
@endsection
