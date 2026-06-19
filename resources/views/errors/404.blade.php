@extends('layouts.app')
@section('title', 'Страница не найдена — Меридиан Банк')
@section('meta_robots', 'noindex, nofollow')
@section('content')
@include('errors._card', ['code' => '404', 'icon' => 'compass', 'title' => 'Страница не найдена', 'message' => 'Запрашиваемая страница не существует или была перемещена. Проверьте адрес или вернитесь на главную.'])
@endsection
