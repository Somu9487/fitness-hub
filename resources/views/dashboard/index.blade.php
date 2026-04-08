@extends('layouts.app')

@section('content')

<h2 class="mb-4">Dashboard</h2>

<div class="row">

    <div class="col-md-3">
        <div class="card shadow p-3">
            <h6>Total Members</h6>
            <h3>{{ $totalMembers }}</h3>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow p-3">
            <h6>Total Revenue</h6>
            <h3>₹{{ $monthlyRevenue }}</h3>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow p-3">
            <h6>Today's Check-ins</h6>
            <h3>{{ $todayCheckIns }}</h3>
        </div>
    </div>

</div>

<canvas id="chart" class="mt-4"></canvas>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
const labels = {!! json_encode($months->pluck('label')) !!};
const dataValues = {!! json_encode($months->pluck('value')) !!};

new Chart(document.getElementById('chart'), {
    type: 'bar',
    data: {
        labels: labels,
        datasets: [{
            label: 'Revenue',
            data: dataValues
        }]
    }
});
</script>

@endsection