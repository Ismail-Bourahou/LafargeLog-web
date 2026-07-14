@extends('sidebar')
@section('content')

<style>
    #tab {
        background-color: #e8eaef;
        padding: 20px;
        border-radius: 10px;
        margin-left: 350px;
        margin-top: -400px;
        margin-right: 80px;
    }

    .table thead {
        color: #fff;
    }

    .trj {
        width: 100%;
        padding: 10px;
        background-color: #a59b85;
        color: #fff;
        border: none;
        border-radius: 100px;
        cursor: pointer;
    }

    .trj:hover {
        background-color: #a4936f;
    }

    #search-input input {
        border-radius: 5px;
        border: 1px solid #ccc;
        padding: 5px 10px;
        box-shadow: 4px 4px 4px 4px #544425;

    }
    #search-input{
        margin-left: 35px;
    }

    #search-icon {
        color: #544425;
        margin-right: 10px;
    }

    /* Container */
    .container {
        width: 90%;
        margin: 0 auto;
    }

    /* Flexbox */
    .d-flex {
        display: flex;
    }

    .justify-content-center {
        justify-content: center;
    }

    .align-items-center {
        align-items: center;
    }

    .justify-content-between {
        justify-content: space-between;
    }

    /* Table Styles */
    .table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
    }

    .table th,
    .table td {
        padding: 12px;
        border: 1px solid #dee2e6;
    }

    .table th {
        background-color: #544425;
        font-weight: bold;
    }

    h1 {
        font-size: 50px;
        color: #554630;
        margin-left: 800px;
        margin-top: 100px;
    }
</style>

<h1><i class='bx bx-user icon'></i>&nbsp;Users</h1>
<div class="d-flex justify-content-center align-items-center" style="height: 1000px;">
    <div class="container" id="tab">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div id="search-input">
                <i id="search-icon" class="fas fa-search"></i>
                <input type="text" placeholder="Search by name" id="search-box">
            </div>
        </div>
        <table class="table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Trajectories</th>
                </tr>
            </thead>
            <tbody id="user-table-body">
                @foreach($users as $user)
                    <tr>
                        <td>{{ $user->displayName }}</td>
                        <td>{{ $user->email }}</td>
                        <td>
                            <form action="{{ route('user.trajectory', ['userId' => $user->uid]) }}" method="GET">
                                <button type="submit" class="trj"><i class="fa-regular fa-eye"></i>&nbsp;View</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const searchBox = document.getElementById('search-box');
        searchBox.addEventListener('keyup', function() {
            const value = searchBox.value.toLowerCase();
            const rows = document.querySelectorAll('#user-table-body tr');
            rows.forEach(function(row) {
                const displayName = row.querySelector('td').textContent.toLowerCase();
                if (displayName.indexOf(value) > -1) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
    });
</script>
@endsection
