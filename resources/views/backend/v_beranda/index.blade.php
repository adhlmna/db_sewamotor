@extends('backend.v_layouts.app')

@section('content')

<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card shadow-sm border-0">
                <div class="card-body">

                    <h3 class="mb-3 text-primary">{{ $judul }}</h3>

                    <div class="alert alert-info">

                        {{-- TULISAN DI ATAS --}}
                        <h5 class="mb-2">
                            Selamat Datang, <b>{{ Auth::user()->nama }}</b>!
                        </h5>

                        <p class="mb-3">
                            Anda login sebagai
                            <b>
                                @if (Auth::user()->role == 1)
                                    Super Admin
                                @elseif(Auth::user()->role == 0)
                                    Admin
                                @endif
                            </b>.
                            Ini adalah halaman utama dari aplikasi Penyewaan Motor.
                        </p>

                        {{-- GRAFIK --}}
                        <div class="mt-4">
                            <canvas id="myChart" style="max-height:400px;"></canvas>
                        </div>

                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.5.0"></script>

<script>
const labels = ["YAMAHA", "HONDA", "KAWASAKI"];
const values = [30, 18, 12];

new Chart("myChart", {
    type: "bar",
    data: {
        labels: labels,
        datasets: [{
            label: "Jumlah Penyewaan",
            data: values,
            backgroundColor: [
                "rgba(0,0,255,1)",
                "rgba(0,0,255,0.7)",
                "rgba(0,0,255,0.4)"
            ]
        }]
    },
    options: {
        indexAxis: 'y',
        responsive: true,
        scales: {
            x: {
                beginAtZero: true
            }
        }
    }
});
</script>
@endpush
