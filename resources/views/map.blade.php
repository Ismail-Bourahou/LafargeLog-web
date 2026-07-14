@extends('sidebar')
@section('content')

<style>


    .trajectory-container {
        width: 600px;
        margin: 20px auto;
        padding: 30px;
        border: 1px solid #ccc;
        border-radius: 5px;
        background-color: rgba(255, 255, 255, 0.9); /* Opacité ajustée pour plus de visibilité */
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        text-align: center;
        position: relative; /* Assurez-vous que le contenu est au-dessus de l'overlay */
        margin-left: 600px;
    }

    .trajectory-info {
        margin-bottom: 10px;
        font-size: 16px;
        display: inline-block;
        color: #333; /* Texte foncé pour contraster avec le fond clair */
    }

    .view-button {
        padding: 8px 12px;
        background-color: #947f56;
        color: #fff;
        border: none;
        border-radius: 20px;
        cursor: pointer;
        transition: background-color 0.3s ease;
    }

    .view-button:hover {
        background-color: #544425;
    }

    h1 {
            color: #554630;
            margin-left: 750px;
            margin-top: 70px;
        }

    .no-data {
        color: #fff;
        background-color: #544425;
        padding: 20px;
        border-radius: 10px;
        text-align: center;
        margin-top: 50px;
        margin-left: 550px;
        width: 40%;
    }
</style>

    <h1><i class="fa-solid fa-route"></i> Trajectories</h1>
    @if (!empty($trajectoryData))
        @foreach ($trajectoryData as $key => $trajectory)
            <div class="trajectory-container">
                <div class="trajectory-info">
                    <p><strong>Time:</strong> {{ $trajectory['heure'] }}</p>
                </div>
                <button class="view-button" onclick="plotTrajectory({{ json_encode($trajectory['points']) }})">View Trajectory</button>
            </div>
        @endforeach
    @else
        <p class="no-data">No trajectory data available for this user.</p>
    @endif

<script>
    // Function to plot trajectory on Google Maps
    function plotTrajectory(points) {
        // Generate the Google Maps URL with encoded polyline
        var mapUrl = 'https://www.google.com/maps/dir/';
        points.forEach(function(point) {
            mapUrl += point.latitude + ',' + point.longitude + '/';
        });

        // Redirect to Google Maps with the trajectory plotted
        window.location.href = mapUrl;
    }
</script>

@endsection
