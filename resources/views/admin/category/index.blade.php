@extends('admin.layouts.main')

@section('title', 'Категории')

@section('page_title', 'Категории')

@section('content')
    <div class="row">

        {{-- СПИСОК КАТЕГОРИЙ --}}
        <div class="col-lg-7">
            <div class="card shadow mb-4">
                <div class="card-header">
                    <h6 class="m-0 font-weight-bold text-primary">Список категорий</h6>
                </div>

                <div class="card-body">
                    @if($categories->count())
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Название</th>
                                    <th>Посты</th>
                                    <th></th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($categories as $category)
                                    <tr>

                                        {{-- MODAL EDIT --}}
                                        <div class="modal fade" id="editCategory{{ $category->id }}" tabindex="-1">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <form action="{{ route('admin.category.update', $category->id) }}" method="POST">
                                                        @csrf
                                                        @method('PATCH')

                                                        <div class="modal-header">
                                                            <h5 class="modal-title">Редактировать категорию</h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                        </div>

                                                        <div class="modal-body">
                                                            <div class="mb-3">
                                                                <label class="form-label">Название</label>
                                                                <input type="text"
                                                                       name="title"
                                                                       class="form-control"
                                                                       value="{{ $category->title }}"
                                                                       required>
                                                            </div>
                                                        </div>

                                                        <div class="modal-footer">
                                                            <button class="btn btn-secondary" data-bs-dismiss="modal">Отмена</button>
                                                            <button class="btn btn-primary">Сохранить</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>

                                        <td>{{ $category->id }}</td>
                                        <td>
                                            <strong>{{ $category->title }}</strong>
                                        </td>
                                        <td>
                                        <span class="badge bg-info">
                                            {{ $category->posts_count ?? 0 }}
                                        </span>
                                        </td>
                                        <td class="text-end">
                                            <div class="btn-group btn-group-sm">
                                                <button class="btn btn-outline-primary"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#editCategory{{ $category->id }}">
                                                    <i class="fas fa-edit"></i>
                                                </button>

                                                <form action="{{ route('admin.category.destroy', $category->id) }}"
                                                      method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="btn btn-outline-danger"
                                                            onclick="return confirm('Удалить категорию?')">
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
                    @else
                        <p class="text-muted mb-0">Категорий пока нет</p>
                    @endif
                </div>
            </div>
        </div>

        {{-- СОЗДАНИЕ КАТЕГОРИИ --}}
        <div class="col-lg-5">
            <div class="card shadow mb-4">
                <div class="card-header">
                    <h6 class="m-0 font-weight-bold text-primary">
                        Создать категорию
                    </h6>
                </div>

                <div class="card-body">
                    <form action="{{ route('admin.category.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Название</label>
                            <input type="text"
                                   name="title"
                                   class="form-control @error('title') is-invalid @enderror"
                                   value="{{ old('title') }}"
                                   required>
                            @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button class="btn btn-primary w-100">
                            Создать категорию
                        </button>
                    </form>
                </div>
            </div>
        </div>

    </div>
@endsection
