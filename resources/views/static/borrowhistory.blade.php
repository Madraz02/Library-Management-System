@extends('layouts.user')
@section('title', 'Borrow History')

@section('content')
<div class="container">
    <h1>Borrow History</h1>
    @if($borrowRequests->isEmpty())
        <p>You have not borrowed any books yet.</p>
    @else
        <table class="table" id="borrowHistoryTable">
            <thead>
                <tr>
                    <th>Book Title</th>
                    <th>Pickup Date</th>
                    <th>Return Date</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($borrowRequests as $request)
                    <tr>
                        <td>{{ $request->book->title }}</td>
                        <td>{{ \Carbon\Carbon::parse($request->pickup_date)->format('Y-m-d') }}</td>
                        <td>{{ \Carbon\Carbon::parse($request->return_date)->format('Y-m-d') }}</td>
                        <td>
                            <span class="badge 
                            @if($request->status == 'pending') bg-warning text-dark @endif
                            @if($request->status == 'approved') bg-success text-white @endif
                            @if($request->status == 'borrowed') bg-primary text-white @endif
                            @if($request->status == 'returned') bg-secondary text-white @endif
                            @if($request->status == 'rejected') bg-danger text-white @endif">
                            {{ ucfirst($request->status) }}
                        </span>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection

@section('scripts')
<script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap4.min.js"></script>
<script>
    $(document).ready(function() {
        $('#borrowHistoryTable').DataTable({
            "initComplete": function () {
                this.api().columns().every(function () {
                    var column = this;
                    var select = $('<select><option value=""></option></select>')
                        .appendTo($(column.footer()).empty())
                        .on('change', function () {
                            var val = $.fn.dataTable.util.escapeRegex(
                                $(this).val()
                            );
                            column
                                .search(val ? '^' + val + '$' : '', true, false)
                                .draw();
                        });
                    column.data().unique().sort().each(function (d, j) {
                        select.append('<option value="' + d + '">' + d + '</option>')
                    });
                });
            }
        });
    });
</script>
@endsection
