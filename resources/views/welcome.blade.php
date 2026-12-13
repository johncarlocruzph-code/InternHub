<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'InternHub') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=ibm-plex-sans:400,500,600&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="landing">
        <div class="landing-bar">
            <a href="{{ url('/') }}" class="brand">InternHub</a>

            <div class="row-actions">
                @auth
                    <a href="{{ route('dashboard') }}" class="btn btn-secondary btn-sm">Go to dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="link">Log in</a>
                    <a href="{{ route('register') }}" class="btn btn-primary btn-sm">Register</a>
                @endauth
            </div>
        </div>

        <div class="landing-hero">
            <div>
                <h1>Log your OJT days. Get them approved.</h1>
                <p class="lead">InternHub keeps your daily time record, weekly reports, and certificates together, so you always know which entries your coordinator has approved and how many hours you have completed.</p>

                <div class="landing-actions">
                    @auth
                        <a href="{{ route('dashboard') }}" class="btn btn-primary">Go to dashboard</a>
                    @else
                        <a href="{{ route('register') }}" class="btn btn-primary">Create an account</a>
                        <a href="{{ route('login') }}" class="btn btn-secondary">Log in</a>
                    @endauth
                </div>

                <p class="landing-note">Staging system for a class project. Use fake data only.</p>
            </div>

            <div class="card" aria-hidden="true">
                <div class="list-row">
                    <h3>Sample time record</h3>
                    <p>Example data</p>
                </div>
                <div class="table-wrap">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Time</th>
                                <th>Task</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="num">2026-12-01</td>
                                <td class="num">08:00 to 17:00</td>
                                <td>Set up the office workstation</td>
                                <td><span class="badge badge-approved">Approved</span></td>
                            </tr>
                            <tr>
                                <td class="num">2026-12-02</td>
                                <td class="num">08:00 to 17:00</td>
                                <td>Prepared the weekly report</td>
                                <td><span class="badge badge-approved">Approved</span></td>
                            </tr>
                            <tr>
                                <td class="num">2026-12-03</td>
                                <td class="num">08:30 to 16:30</td>
                                <td>Tested the inventory spreadsheet</td>
                                <td><span class="badge badge-pending">Pending</span></td>
                            </tr>
                            <tr>
                                <td class="num">2026-12-04</td>
                                <td class="num">09:00 to 17:00</td>
                                <td>Attended the department meeting</td>
                                <td><span class="badge badge-rejected">Rejected</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
