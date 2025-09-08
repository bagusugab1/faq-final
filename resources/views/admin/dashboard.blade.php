@extends('layout.admin')
@section('content')
    <style>
        .dashboard {
            padding: 20px;
        }

        .card-container {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            margin-top: 15px;
        }

        .card {
            flex: 0 0 calc(33.33% - 20px);
            /* 3 per baris */
            background: #28a745;
            color: #fff;
            border-radius: 10px;
            padding: 20px;
            text-align: center;
            box-sizing: border-box;
        }

        .card h3 {
            color: #fff;
            font-size: 2.2rem;
            margin-bottom: 8px;
        }

        .card p {
            margin: 0;
            font-size: 1.1rem;
        }

        /* Responsive untuk mobile */
        @media (max-width: 768px) {
            .card {
                flex: 0 0 calc(50% - 20px);
                /* 2 per baris */
            }
        }

        @media (max-width: 480px) {
            .card {
                flex: 0 0 100%;
                /* 1 per baris */
            }
        }
    </style>
    <div class="dashboard">
        <h2>Dashboard Admin</h2>
        <div class="card-container">
            <div class="card">
                <div class="inner">
                    <h3>{{ $totalAdminBidang }}</h3>
                    <p>Jumlah Admin</p>
                </div>
                <div class="icon">
                    <i class="fas fa-user"></i>
                </div>
            </div>

            <div class="card">
                <div class="inner">
                    <h3>{{ $totalSuperAdmin }}</h3>
                    <p>Jumlah Super Admin</p>
                </div>
                <div class="icon">
                    <i class="fas fa-user-shield"></i>
                </div>
            </div>

            <div class="card">
                <div class="inner">
                    <h3>{{ $totalUser }}</h3>
                    <p>Jumlah User</p>
                </div>
                <div class="icon">
                    <i class="fa-solid fa-users"></i>
                </div>
            </div>

            <div class="card">
                <div class="inner">
                    <h3>{{ $totalUnitKerja}}</h3>
                    <p>Jumlah Bidang</p>
                </div>
                <div class="icon">
                    <i class="fa-solid fa-building-shield"></i>
                </div>
            </div>

            <div class="card">
                <div class="inner">
                    <h3>{{ $totalLayanan }}</h3>
                    <p>Jumlah Layanan</p>
                </div>
                <div class="icon">
                    <i class="fa-solid fa-warehouse"></i>
                </div>
            </div>

            <div class="card">
                <div class="inner">
                    <h3>{{ $totalFaq }}</h3>
                    <p>Jumlah FAQ</p>
                </div>
                <div class="icon">
                    <i class="fa-solid fa-comment-dots"></i>
                </div>
            </div>

        </div>
    </div>
@endsection