@extends('layouts.admin')

@section('content')
    <div class="row g-4 mb-4">
        @foreach ($stats as $s)
            <div class="col-lg-3 col-md-6">
                <div class="sp-card sp-metric-card">
                    <div>
                        <div class="label">{{ $s['label'] }}</div>
                        <div class="value">{{ $s['value'] }}</div>
                    </div>
                    <div class="sp-metric-icon">
                        <i class="bi bi-people"></i>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="sp-searchbar">
        <div class="sp-search-large">
            <i class="bi bi-search"></i>
            <input class="form-control sp-input" type="text" placeholder="Search Users" disabled>
        </div>
        <a class="sp-actionbtn" href="#"><i class="bi bi-sort-down"></i> Sort</a>
        <a class="sp-actionbtn" href="#"><i class="bi bi-arrow-clockwise"></i> Refresh</a>
    </div>

    <div class="sp-card">
        <div class="sp-card-inner">
            <table class="sp-table">
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Contact</th>
                        <th>Phone</th>
                        <th>Average Sleep</th>
                        <th>Sleep Quality</th>
                        <th>Status</th>
                        <th>Last Active</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $u)
                        <tr>
                            <td>
                                <div style="font-weight:700;">{{ $u['name'] }}</div>
                                <div style="opacity:.75;">{{ $u['user_id'] }}</div>
                            </td>
                            <td>{{ $u['email'] }}</td>
                            <td>{{ $u['phone'] }}</td>
                            <td>{{ $u['avg_sleep'] }}</td>
                            <td>{{ $u['quality'] }}</td>
                            <td>
                                @if ($u['status'] === 'Active')
                                    <span class="sp-pill active">Active</span>
                                @else
                                    <span class="sp-pill inactive">Not Active</span>
                                @endif
                            </td>
                            <td>{{ $u['last_active'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
