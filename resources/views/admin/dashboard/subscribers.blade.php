@extends('admin.dashboard.master')

@section('content')
       @if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@if (session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif
    <style>
        .container, table {
            direction: rtl !important;
            text-align: right !important;
        }
        h1 {
            text-align: center;
            margin-bottom: 2rem;
        }
        thead th {
            text-align: center !important;
        }
        tbody td {
            vertical-align: middle;
            text-align: center !important;
        }
        .table-responsive {
            overflow-x: auto;
        }
    </style>

    <div class="container">
        <h1 class="my-4">قائمة المشتركين</h1>

        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>البريد الإلكتروني</th>
                        <th>تاريخ الاشتراك</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($subscribers as $subscriber)
                        <tr>
                            <td>{{ $subscriber->id }}</td>
                            <td>{{ $subscriber->email }}</td>
                            <td>{{ $subscriber->created_at->format('Y-m-d') }}</td>
                                 <td>
                                <form action="{{ route('admin.subscriber.destroy', $subscriber->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('هل أنت متأكد من الحذف؟')">حذف</button>
                        </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
