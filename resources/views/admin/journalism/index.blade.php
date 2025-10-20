@extends('layouts.admin')

@section('title', 'إدارة الصحافة')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1>إدارة الصحافة</h1>
                <a href="{{ route('admin.journalism.create') }}" class="btn btn-success">
                    <i class="fas fa-plus me-2"></i>ADD
                </a>
            </div>

            <!-- Tabs -->
            <div class="mb-4">
                <div class="btn-group" role="group">
                    <input type="radio" class="btn-check" name="journalism-tabs" id="arabic-tab" autocomplete="off" {{ request('type') != 'local' ? 'checked' : '' }}>
                    <label class="btn btn-outline-info" for="arabic-tab" onclick="filterJournalism('arabic')">الصحافة العربية</label>

                    <input type="radio" class="btn-check" name="journalism-tabs" id="local-tab" autocomplete="off" {{ request('type') == 'local' ? 'checked' : '' }}>
                    <label class="btn btn-outline-secondary" for="local-tab" onclick="filterJournalism('local')">الصحافة المحلية</label>
                </div>
            </div>

            <div class="card" style="border: none; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                <div class="card-body p-0">
                    @if($journalism->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-borderless">
                            <thead style="background: #f8f9fa;">
                                <tr>
                                    <th style="padding: 15px; color: #666; font-weight: 500;">newspaper</th>
                                    <th style="padding: 15px; color: #666; font-weight: 500;">description</th>
                                    <th style="padding: 15px; color: #666; font-weight: 500;">file</th>
                                    <th style="padding: 15px; color: #666; font-weight: 500;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($journalism as $article)
                                <tr style="border-bottom: 1px solid #f0f0f0;">
                                    <td style="padding: 15px;">
                                        <strong>{{ $article->newspaper }}</strong>
                                    </td>
                                    <td style="padding: 15px;">
                                        {{ Str::limit($article->description, 80) }}
                                    </td>
                                    <td style="padding: 15px;">
                                        <span class="text-muted small">{{ $article->file_path }}</span>
                                    </td>
                                    <td style="padding: 15px;">
                                        <div class="btn-group" role="group">
                                            <button class="btn btn-outline-danger btn-sm"
                                                style="border-radius: 4px; margin-right: 5px;"
                                                onclick="deleteArticle({{ $article->id }})">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                            <a href="{{ route('admin.journalism.edit', $article) }}"
                                                class="btn btn-outline-warning btn-sm"
                                                style="border-radius: 4px;">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        </div>
                                        <form id="delete-form-{{ $article->id }}"
                                            action="{{ route('admin.journalism.destroy', $article) }}"
                                            method="POST"
                                            style="display: none;">
                                            @csrf
                                            @method('DELETE')
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex justify-content-center p-3">
                        <nav>
                            <ul class="pagination pagination-sm">
                                <li class="page-item {{ $journalism->onFirstPage() ? 'disabled' : '' }}">
                                    <a class="page-link" href="{{ $journalism->previousPageUrl() }}">&laquo;</a>
                                </li>
                                <li class="page-item active">
                                    <span class="page-link">1</span>
                                </li>
                                <li class="page-item {{ $journalism->hasMorePages() ? '' : 'disabled' }}">
                                    <a class="page-link" href="{{ $journalism->nextPageUrl() }}">&raquo;</a>
                                </li>
                            </ul>
                        </nav>
                    </div>
                    @else
                    <div class="text-center py-5">
                        <i class="fas fa-newspaper fa-3x text-muted mb-3"></i>
                        <p class="text-muted">لا توجد مقالات صحفية</p>
                        <a href="{{ route('admin.journalism.create') }}" class="btn btn-success">إضافة أول مقال</a>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function filterJournalism(type) {
        window.location.href = '{{ route("admin.journalism.index") }}?type=' + type;
    }

    function deleteArticle(id) {
        if (confirm('هل أنت متأكد من حذف هذا المقال؟')) {
            document.getElementById('delete-form-' + id).submit();
        }
    }
</script>
@endsection