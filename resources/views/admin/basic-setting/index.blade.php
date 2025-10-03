<?php $page = 'form-basic-inputs'; ?>
@extends('layout.mainlayout_admin')
@section('content')
    <main class="h-full pb-16 overflow-y-auto">
        <div class="container px-6 mx-auto grid">
            <h2 class="my-6 text-2xl font-semibold text-gray-700 dark:text-gray-200">
               Basic Setting
            </h2>
            @include('admin.basic-setting.nav-setting')
            @include('admin.basic-setting.footer-setting')
            @include('admin.basic-setting.update-password')

        </div>
    </main>
@endsection
