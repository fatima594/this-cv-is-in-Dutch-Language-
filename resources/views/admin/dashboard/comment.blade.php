@extends('admin.dashboard.master')

@section('content')
     <!-- Success Message -->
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
        /* جعل المحتوى من اليمين لليسار */
        .container, table {
            direction: rtl !important;
            text-align: right !important;
        }

        /* محاذاة العنوان في الوسط */
        h1 {
            text-align: center;
            margin-bottom: 2rem;
        }

        /* محاذاة رؤوس الأعمدة في الوسط */
        thead th {
            text-align: center !important;
        }

        /* محاذاة بيانات الجدول في الوسط */
        tbody td {
            vertical-align: middle;
            text-align: center !important;
        }

        /* تحسين عرض الجدول على الشاشات الصغيرة */
        .table-responsive {
            overflow-x: auto;
        }
    </style>

    <div class="container">
        <h1>عدد التعليقات: {{ $commentsCount }}</h1>

        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>الاسم</th>
                    <th>التعليق</th>
                    <th>تاريخ الإنشاء</th>
                    <th>حذف التعليق</th
                </tr>
                </thead>
                <tbody>
                @foreach($comments as $comment)
                    <tr>
                        <td>{{ $comment->id }}</td>
                        <td>{{ $comment->name }}</td>
                        <td>{{ $comment->body }}</td>
                        <td>{{ $comment->created_at->format('Y-m-d') }}</td>
                             <td>
                                <form action="{{ route('admin.comment.destroy', $comment->id) }}" method="POST" style="display:inline;">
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
