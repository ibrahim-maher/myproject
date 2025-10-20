@extends('layouts.admin')

@section('title', 'إدارة رسائل الزوار')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>رسائل الزوار</h1>
    <div class="d-flex gap-2">
        <span class="badge bg-primary">المجموع: {{ $visitors->total() }}</span>
        <span class="badge bg-warning">غير مقروءة: {{ $visitors->where('is_read', false)->count() }}</span>
    </div>
</div>

<div class="card card-admin">
    <div class="card-body">
        @if($visitors->count() > 0)
        <div class="table-responsive">
            <table class="table">
                <thead class="table-admin">
                    <tr>
                        <th>الاسم</th>
                        <th>البريد الإلكتروني</th>
                        <th>الدولة</th>
                        <th>الرسالة</th>
                        <th>التاريخ</th>
                        <th>الحالة</th>
                        <th>الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($visitors as $visitor)
                    <tr class="{{ !$visitor->is_read ? 'table-warning' : '' }}">
                        <td>
                            <strong>{{ $visitor->name }}</strong>
                            @if(!$visitor->is_read)
                            <span class="badge bg-warning ms-1">جديدة</span>
                            @endif
                        </td>
                        <td>{{ $visitor->email }}</td>
                        <td>{{ $visitor->country }}</td>
                        <td>{{ Str::limit($visitor->message, 50) }}</td>
                        <td>{{ $visitor->created_at->format('Y/m/d H:i') }}</td>
                        <td>
                            @if($visitor->is_read)
                            <span class="badge bg-success">مقروءة</span>
                            @else
                            <span class="badge bg-warning">غير مقروءة</span>
                            @endif
                        </td>
                        <td>
                            <div class="btn-group" role="group">
                                <a href="{{ route('admin.visitors.show', $visitor) }}"
                                    class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-eye"></i>
                                </a>
                                @if(!$visitor->is_read)
                                <form action="{{ route('admin.visitors.mark-read', $visitor) }}"
                                    method="POST"
                                    class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-sm btn-outline-success" title="وضع علامة مقروء">
                                        <i class="fas fa-check"></i>
                                    </button>
                                </form>
                                @endif
                                <form action="{{ route('admin.visitors.destroy', $visitor) }}"
                                    method="POST"
                                    class="d-inline"
                                    onsubmit="return confirm('هل أنت متأكد من حذف هذه الرسالة؟')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-center">
            {{ $visitors->links() }}
        </div>
        @else
        <div class="text-center py-4">
            <i class="fas fa-envelope fa-3x text-muted mb-3"></i>
            <p class="text-muted">لا توجد رسائل من الزوار</p>
        </div>
        @endif
    </div>
</div>
@endsection