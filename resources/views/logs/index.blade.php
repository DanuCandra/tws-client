@extends('layouts.main')

@section('content')
<div class="datatables">
    <div class="card">
        <div class="card-body">

            <h4 class="card-title mb-3">Log Aktivitas API</h4>

            <div class="table-responsive">
                <table id="file_export" class="table w-100 table-striped table-bordered display text-nowrap">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>User ID</th>
                            <th>Token</th>
                            <th>Endpoint</th>
                            <th>Method</th>
                            <th>IP</th>
                            <th>User Agent</th>
                            <th>Request Body</th>
                            <th>Waktu</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($logs as $log)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $log['user_id'] ?? '-' }}</td>
                                <td>{{ Str::limit($log['token'], 20) }}</td>
                                <td>{{ $log['endpoint'] }}</td>
                                <td>{{ $log['method'] }}</td>
                                <td>{{ $log['ip_address'] }}</td>
                                <td>{{ Str::limit($log['user_agent'], 25) }}</td>
                                <td>
                                    <pre style="font-size: 11px; white-space: pre-wrap;">
{{ json_encode($log['request_body'], JSON_PRETTY_PRINT) }}
                                    </pre>
                                </td>
                                <td>{{ $log['created_at'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>

                    <tfoot>
                        <tr>
                            <th>No</th>
                            <th>User ID</th>
                            <th>Token</th>
                            <th>Endpoint</th>
                            <th>Method</th>
                            <th>IP</th>
                            <th>User Agent</th>
                            <th>Request Body</th>
                            <th>Waktu</th>
                        </tr>
                    </tfoot>
                </table>
            </div>

        </div>
    </div>
</div>
@endsection
