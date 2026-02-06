@extends('layouts.main')

@section('container')
    <!-- HERO -->
    <header class="masthead" style="background-image: url('{{ asset('assets/img/home-bg.jpg') }}')">
        <div class="container">
            <div class="site-heading">
                <h1>Employee Blog</h1>
                <span class="subheading">
                    Information, Activities & Stories of Company Employees
                </span>
            </div>
        </div>
    </header>
@endsection