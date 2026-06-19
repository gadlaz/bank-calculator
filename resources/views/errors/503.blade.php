@extends('layouts.app')
@section('title', 'Сервис недоступен — Меридиан Банк')
@section('meta_robots', 'noindex, nofollow')
@section('content')
@include('errors._card', ['code' => '503', 'icon' => 'tools', 'title' => 'Сервис временно недоступен', 'message' => 'Ведутся технические работы. Пожалуйста, зайдите немного позже.'])
@endsection
