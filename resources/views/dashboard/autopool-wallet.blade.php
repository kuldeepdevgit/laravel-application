@extends('dashboard.layout')

@section('title', $heading.' — '.$user->name)

@section('heading', $heading)

@section('content')
    <section class="panel">
        <h2>{{ $heading }}</h2>
        <div class="table-responsive">
            <table class="table table-bordered align-middle mb-0 team-table">
                <thead>
                    <tr>
                        <th scope="col">Pool name</th>
                        <th scope="col">Income</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($rows as $row)
                        <tr>
                            <td>{{ $row['name'] }}</td>
                            <td>₹{{ number_format((float) $row['income'], 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <th scope="row">Total income</th>
                        <td>₹{{ number_format((float) $total, 2) }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </section>
@endsection
