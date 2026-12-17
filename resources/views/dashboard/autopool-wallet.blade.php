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
                        <th scope="col">2x Matrix</th>
                        <th scope="col">Left Member</th>
                        <th scope="col">Right Member</th>
                        <th scope="col">Left BV</th>
                        <th scope="col">Right BV</th>
                        <th scope="col">Total Income</th>
                        <th scope="col">Self Income</th>
                        <th scope="col">Sponsor Income</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($rows as $row)
                        <tr>
                            <td>{{ $row['name'] }}</td>
                            <td>{{ number_format((int) $row['left_members']) }}</td>
                            <td>{{ number_format((int) $row['right_members']) }}</td>
                            <td>{{ number_format((float) $row['left_bv'], 2) }}</td>
                            <td>{{ number_format((float) $row['right_bv'], 2) }}</td>
                            <td>₹{{ number_format((float) $row['income'], 2) }}</td>
                            <td>₹{{ number_format((float) $row['self_income'], 2) }}</td>
                            <td>₹{{ number_format((float) $row['sponsor_income'], 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <th scope="row">Total</th>
                        <td>{{ number_format((int) $leftMemberTotal) }}</td>
                        <td>{{ number_format((int) $rightMemberTotal) }}</td>
                        <td>{{ number_format((float) $leftTotal, 2) }}</td>
                        <td>{{ number_format((float) $rightTotal, 2) }}</td>
                        <td>₹{{ number_format((float) $total, 2) }}</td>
                        <td>₹{{ number_format((float) $selfTotal, 2) }}</td>
                        <td>₹{{ number_format((float) $sponsorTotal, 2) }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </section>
@endsection
