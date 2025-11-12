@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
    <div class="page-breadcrumb">
        <div class="row">
            <div class="col-7 align-self-center">
                <h3 class="page-title text-truncate text-dark font-weight-medium mb-1">
                    Halo, {{ Auth::user()->name }}! 👋
                </h3>
                <div class="d-flex align-items-center">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb m-0 p-0">
                            <li class="breadcrumb-item">
                                <a href="">Dashboard</a>
                            </li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid">
        <div class="row">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body">
                    <p class="mb-0">
                        Selamat datang di <strong>Dashboard Author</strong>!  
                        Di sini kamu dapat mengelola <strong>materi pembelajaran</strong>, membuat dan mengedit <strong>ESD</strong>, 
                        serta memantau aktivitas yang kamu lakukan di platform ini.
                    </p>
                </div>
            </div>
        </div>
    </div>
@endsection
