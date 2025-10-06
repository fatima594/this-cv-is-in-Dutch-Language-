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
        /* اتجاه الصفحة من اليمين لليسار */
             /* اتجاه الصفحة من اليمين لليسار */
        .container {
            margin-left: 250px; /* تأكد من المسافة من الشريط الجانبي */
            padding: 20px; /* إضافة padding داخل المحتوى */
            direction: rtl !important;
            text-align: right !important;
        }
        /* محاذاة العنوان الرئيسي في الوسط */
        h1 {
            text-align: center;
            margin-bottom: 2rem;
        }

        /* محاذاة رؤوس الجدول في الوسط */
        thead th {
            text-align: center !important;
        }

        /* محاذاة خلايا الجدول في الوسط عمودياً وأفقياً */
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
        <h1 class="my-4">رسائل الاتصال</h1>

        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>الاسم</th>
                        <th>البريد الإلكتروني</th>
                        <th>الرسالة</th>
                        <th>تاريخ الإرسال</th>
                        <th>حذف الرسالة</th>

                    </tr>
                </thead>
                <tbody>
                    @foreach($contacts as $contact)
                        <tr>
                            <td>{{ $contact->id }}</td>
                            <td>{{ $contact->name }}</td>
                            <td>{{ $contact->email }}</td>
                            <td>{{ $contact->message }}</td>
                            <td>{{ $contact->created_at->format('Y-m-d') }}</td>
                            <td>
                                <form action="{{ route('admin.contact.destroy', $contact->id) }}" method="POST" style="display:inline;">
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
