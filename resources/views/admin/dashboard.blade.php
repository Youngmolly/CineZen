@extends('adminlte::page')

@section('title', 'Dashboard Admin')

@section('content_header')
    <h1>Dashboard CineZen</h1>
@stop

@section('content')
    <!-- Baris Pertama: Pendapatan & Transaksi -->
    <div class="row">
        <!-- Card Pendapatan -->
        <div class="col-md-6">
            <div class="small-box bg-success">
                <div class="inner">
                    <h3>Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</h3>
                    <p>Total Pendapatan</p>
                </div>
                <div class="icon">
                    <i class="bi bi-cash-stack"></i> <!-- Ikon duit -->
                </div>
            </div>
        </div>

        <!-- Card Transaksi Hari Ini -->
        <div class="col-md-6">
            <div class="small-box bg-primary">
                <div class="inner">
                    <h3>{{ $transaksiHariIni }}</h3>
                    <p>Transaksi Hari Ini</p>
                </div>
                <div class="icon">
                    <i class="bi bi-receipt"></i> <!-- Ikon struk -->
                </div>
            </div>
        </div>
    </div>

    <!-- Baris Kedua: Film Disewa & Total User -->
    <div class="row">
        <!-- Card Film Disewa -->
        <div class="col-md-6">
            <div class="small-box bg-secondary">
                <div class="inner">
                    <h3>{{ $filmDisewa }}</h3>
                    <p>Total Film Disewa (Qty)</p>
                </div>
                <div class="icon">
                    <i class="bi bi-film"></i> <!-- Ikon film -->
                </div>
            </div>
        </div>

        <!-- Card Total User -->
        <div class="col-md-6">
            <div class="small-box bg-danger">
                <div class="inner">
                    <h3>{{ $totalUser }}</h3>
                    <p>Total Pengunjung Terdaftar</p>
                </div>
                <div class="icon">
                    <i class="bi bi-people"></i> <!-- Ikon orang -->
                </div>
            </div>
        </div>
    </div>
@stop