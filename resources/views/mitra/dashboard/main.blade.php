@extends('layouts.main')

@section('title', 'Dashboard Mitra')

@section('content')
<div class="container-fluid" style="background-color: #FFFFFF; padding: 20px; margin-top: 40px;">
    <div class="row justify-content-center">
        <div class="col-12 col-lg-10 col-xl-8">
            <!-- Hero Section -->
            <div class="row justify-content-center mb-4">
                <div class="col-12">
                    <div style="background: linear-gradient(90deg, #0D4690 0%, #FFFFFF 100%); color: white; border-radius: 16px; padding: 0px; display: flex; align-items: flex-start; position: relative; height: 300px; width: 100%; max-width: 1116px; margin: 0 auto;">
                        <div style="margin-right: 20px; padding-top: 28px;">
                            <h1 style="font-size: 32px; font-weight: 600; margin-bottom: 5px; padding-left: 40px;">
                                Halo, {{ Auth::user()->name }}!
                            </h1>
                            <p style="font-size: 16px; font-weight: 600; margin-bottom: 2px; padding-left: 40px; padding-top: 6px;">
                                Selamat Datang di Dashboard Utama Stakeholder
                            </p>
                            <p style="font-size: 16px; font-weight: 600; margin-bottom: 2px; padding-left: 40px;">
                                Management System
                            </p>
                            <p style="font-size: 16px; font-weight: 400; margin-bottom: 0; padding-left: 40px; padding-top: 21px;">
                                Solusi inovatif untuk mengelola data anda
                            </p>
                        </div>
                        <div style="margin-left: auto; padding-top: 26px; padding-left: 10px">
                            <img src="{{ asset('images/girl-base.png') }}" alt="Ilustrasi Dashboard"
                                style="max-width: 200px; height: auto;">
                        </div>
                        <div style="position: absolute; bottom: 0; left: 6px;">
                            <img src="{{ asset('images/cube-cube.png') }}" alt="Kubus Kecil"
                                style="max-width: 128px; height: auto;">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Title Section -->
            <div class="row justify-content-center">
                <div class="col-12">
                    <div style="width: 100%; max-width: 1116px; margin: 0 auto;">
                        <h2 style="font-size: 1.5rem; font-weight: bold; text-align: left; margin: 40px 0;">
                            Dashboard Mitra
                        </h2>
                    </div>
                </div>
            </div>

            <!-- Cards Section -->
            <div class="row justify-content-center">
                <div class="col-12">
                    <div style="width: 100%; max-width: 1116px; margin: 0 auto;">
                        <div class="row g-3">
                            <!-- Card 1: Universitas, Lembaga (NGO) & Komunitas -->
                            <div class="col-12 col-md-6 col-lg-4">
                                <div class="card h-100" style="border-radius: 16px; border: 1px solid #E7EDF4; background: #FFF; box-shadow: 0px 1px 4px 0px rgba(0, 0, 0, 0.10); 
                                    background-image: url('{{ asset('images/mortarboard.png') }}');
                                    background-repeat: no-repeat;
                                    background-position: left;
                                    background-size: 206px;
                                    min-height: 200px;">
                                    <div class="card-body d-flex flex-column justify-content-between" style="position: relative; padding: 20px;">
                                        <h5 class="card-title" style="position: absolute; top: 24px; left: 24px; font-size: 1rem; font-weight: bold; text-align: left; margin: 0;">
                                            Satisfaction Survey
                                        </h5>
                                        <a href="{{ route('survey.form') }}" class="btn" 
                                            style="position: absolute; bottom: 20px; right: 20px; background-color: #E89229; color: #ffffff; border-radius: 8px; cursor: pointer; font-size: 16px; border: none; width: 80px; height: 38px; display: flex; align-items: center; justify-content: center; text-decoration: none;">
                                            <span>Isi</span>
                                        </a>
                                    </div>
                                </div>
                            </div>

                            <!-- Card 2: Riwayat Pengisian Survey -->
                            <div class="col-12 col-md-6 col-lg-4">
                                <div class="card h-100" style="border-radius: 16px; border: 1px solid #E7EDF4; background: #FFF; box-shadow: 0px 1px 4px 0px rgba(0, 0, 0, 0.10); 
                                    background-image: url('{{ asset('images/building.png') }}');
                                    background-repeat: no-repeat;
                                    background-position: left;
                                    background-size: 206px;
                                    min-height: 200px;">
                                    <div class="card-body d-flex flex-column justify-content-between" style="position: relative; padding: 20px;">
                                        <h5 class="card-title" style="position: absolute; top: 24px; left: 24px; font-size: 1rem; font-weight: bold; text-align: left; margin: 0;">
                                            Riwayat Pengisian Survey
                                        </h5>
                                        <a href="{{ route('survey.history') }}" class="btn" 
                                            style="position: absolute; bottom: 20px; right: 20px; background-color: #E89229; color: #ffffff; border-radius: 8px; cursor: pointer; font-size: 16px; border: none; width: 80px; height: 38px; display: flex; align-items: center; justify-content: center; text-decoration: none;">
                                            <span>Lihat</span>
                                        </a>
                                    </div>
                                </div>
                            </div>

                            <!-- Card 3: Ajukan MoU -->
                            <div class="col-12 col-md-6 col-lg-4">
                                <div class="card h-100" style="border-radius: 16px; border: 1px solid #E7EDF4; background: #FFF; box-shadow: 0px 1px 4px 0px rgba(0, 0, 0, 0.10); 
                                    background-image: url('{{ asset('images/briefcase.png') }}');
                                    background-repeat: no-repeat;
                                    background-position: left;
                                    background-size: 206px;
                                    min-height: 200px;">
                                    <div class="card-body d-flex flex-column justify-content-between" style="position: relative; padding: 20px;">
                                        <h5 class="card-title" style="position: absolute; top: 24px; left: 24px; font-size: 1rem; font-weight: bold; text-align: left; margin: 0;">
                                            Ajukan MoU
                                        </h5>
                                        <a href="{{ route('mitra.mou.create') }}" class="btn" 
                                            style="position: absolute; bottom: 20px; right: 20px; background-color: #E89229; color: #ffffff; border-radius: 8px; cursor: pointer; font-size: 16px; border: none; width: 120px; height: 38px; display: flex; align-items: center; justify-content: center; text-decoration: none;">
                                            <span>Ajukan MoU</span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection