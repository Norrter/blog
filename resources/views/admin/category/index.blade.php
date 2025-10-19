@extends('admin.layouts.main')

@section('title', 'Категории - Админка блога')

@section('page_title', 'Управление категориями')

@section('content')
    <div class="row">
        <div class="col-md-8">
            <!-- Список категорий -->
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">Список категорий</h6>
                    <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#createCategoryModal">
                        <i class="fas fa-plus me-1"></i> Добавить категорию
                    </button>
                </div>
                <div class="card-body">
                    @if(isset($categories) && count($categories) > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                <tr>
                                    <th>Название</th>
                                    <th>URL</th>
                                    <th>Статус</th>
                                    <th>Посты</th>
                                    <th>Действия</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($categories as $category)
                                    <tr>
                                        <td>
                                            <strong>{{ $category->title }}</strong>
                                            @if($category->description)
                                                <br><small class="text-muted">{{ Str::limit($category->description, 50) }}</small>
                                            @endif
                                        </td>
                                        <td>
                                            <code>/category/{{ $category->slug }}</code>
                                        </td>
                                        <td>
                                            @if($category->is_active)
                                                <span class="badge bg-success">Активна</span>
                                            @else
                                                <span class="badge bg-secondary">Неактивна</span>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge bg-info">{{ $category->posts_count ?? 0 }}</span>
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editCategoryModal{{ $category->id }}">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <a href="#" class="btn btn-outline-info">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <button type="button" class="btn btn-outline-danger">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-tags fa-3x text-muted mb-3"></i>
                            <p class="text-muted">Категории еще не созданы</p>
                            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createCategoryModal">
                                <i class="fas fa-plus me-1"></i> Создать первую категорию
                            </button>
                        </div>
                    @endif
                </div>
            </div>
        </div>

{{--        <div class="col-md-4">--}}
{{--            <!-- Статистика категорий -->--}}
{{--            <div class="card shadow mb-4">--}}
{{--                <div class="card-header py-3">--}}
{{--                    <h6 class="m-0 font-weight-bold text-primary">Статистика категорий</h6>--}}
{{--                </div>--}}
{{--                <div class="card-body">--}}
{{--                    <div class="text-center">--}}
{{--                        <i class="fas fa-tags fa-3x text-primary mb-3"></i>--}}
{{--                        <h4>{{ $categories->count() ?? 0 }} категорий</h4>--}}
{{--                        <p class="text-muted">в системе</p>--}}
{{--                    </div>--}}
{{--                    <hr>--}}
{{--                    <div class="small">--}}
{{--                        <div class="d-flex justify-content-between mb-2">--}}
{{--                            <span>Активные категории:</span>--}}
{{--                            <strong>{{ $categories->where('is_active', true)->count() ?? 0 }}</strong>--}}
{{--                        </div>--}}
{{--                        <div class="d-flex justify-content-between mb-2">--}}
{{--                            <span>Неактивные:</span>--}}
{{--                            <strong>{{ $categories->where('is_active', false)->count() ?? 0 }}</strong>--}}
{{--                        </div>--}}
{{--                        <div class="d-flex justify-content-between">--}}
{{--                            <span>Всего постов:</span>--}}
{{--                            <strong>{{ $categories->sum('posts_count') ?? 0 }}</strong>--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--            </div>--}}

            <!-- Быстрые действия -->
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-bolt me-1"></i> Быстрые действия
                    </h6>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createCategoryModal">
                            <i class="fas fa-plus me-2"></i> Новая категория
                        </button>
                        <a href="#" class="btn btn-outline-secondary">
                            <i class="fas fa-sync-alt me-2"></i> Обновить список
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Модальное окно создания категории -->
    <div class="modal fade" id="createCategoryModal" tabindex="-1" aria-labelledby="createCategoryModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="createCategoryModalLabel">Создание новой категории</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="#" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="title" class="form-label">Название категории <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="title" name="title" required
                                   placeholder="Введите название категории">
                        </div>

                        <div class="mb-3">
                            <label for="slug" class="form-label">URL-адрес (slug)</label>
                            <input type="text" class="form-control" id="slug" name="slug"
                                   placeholder="avtomaticeski-generiruetsa">
                            <div class="form-text">Человеко-понятный URL для SEO.</div>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Описание категории</label>
                            <textarea class="form-control" id="description" name="description" rows="3"
                                      placeholder="Краткое описание категории..."></textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="parent_id" class="form-label">Родительская категория</label>
                                    <select class="form-select" id="parent_id" name="parent_id">
                                        <option value="">-- Без родительской категории --</option>
                                        <option value="1">Программирование</option>
                                        <option value="2">Дизайн</option>
                                        <option value="3">Маркетинг</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Статус</label>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" checked>
                                        <label class="form-check-label" for="is_active">
                                            Активная категория
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="meta_title" class="form-label">Meta Title</label>
                            <input type="text" class="form-control" id="meta_title" name="meta_title"
                                   placeholder="Meta заголовок для SEO">
                        </div>

                        <div class="mb-3">
                            <label for="meta_description" class="form-label">Meta Description</label>
                            <textarea class="form-control" id="meta_description" name="meta_description" rows="2"
                                      placeholder="Meta описание для SEO..."></textarea>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Отмена</button>
                    <button type="button" class="btn btn-success">
                        <i class="fas fa-save me-1"></i> Создать категорию
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Модальное окно редактирования категории (пример для одной категории) -->
    <div class="modal fade" id="editCategoryModal1" tabindex="-1" aria-labelledby="editCategoryModalLabel1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editCategoryModalLabel1">Редактирование категории</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="#" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="edit_title_1" class="form-label">Название категории</label>
                            <input type="text" class="form-control" id="edit_title_1" name="title" value="Программирование" required>
                        </div>

                        <div class="mb-3">
                            <label for="edit_slug_1" class="form-label">URL-адрес</label>
                            <input type="text" class="form-control" id="edit_slug_1" name="slug" value="programming">
                        </div>

                        <div class="mb-3">
                            <label for="edit_description_1" class="form-label">Описание</label>
                            <textarea class="form-control" id="edit_description_1" name="description" rows="3">Статьи о программировании и разработке</textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="edit_parent_id_1" class="form-label">Родительская категория</label>
                                    <select class="form-select" id="edit_parent_id_1" name="parent_id">
                                        <option value="">-- Без родительской категории --</option>
                                        <option value="2">Дизайн</option>
                                        <option value="3">Маркетинг</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Статус</label>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="edit_is_active_1" name="is_active" value="1" checked>
                                        <label class="form-check-label" for="edit_is_active_1">
                                            Активная категория
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Отмена</button>
                    <button type="button" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i> Сохранить изменения
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Автогенерация slug из title
            const titleInput = document.getElementById('title');
            const slugInput = document.getElementById('slug');

            if (titleInput && slugInput) {
                titleInput.addEventListener('blur', function() {
                    if (!slugInput.value) {
                        const slug = titleInput.value
                            .toLowerCase()
                            .trim()
                            .replace(/[^a-z0-9а-яё\s-]/g, '')
                            .replace(/\s+/g, '-')
                            .replace(/-+/g, '-');
                        slugInput.value = slug;
                    }
                });
            }

            // Подсчет символов для textarea
            const textareas = document.querySelectorAll('textarea');
            textareas.forEach(textarea => {
                const maxLength = textarea.id === 'meta_description' ? 160 : 500;
                const counter = document.createElement('div');
                counter.className = 'form-text char-count';
                counter.textContent = `0/${maxLength} символов`;
                textarea.parentNode.insertBefore(counter, textarea.nextElementSibling);

                textarea.addEventListener('input', function() {
                    const count = this.value.length;
                    counter.textContent = `${count}/${maxLength} символов`;
                    if (count > maxLength) {
                        counter.classList.add('text-danger');
                    } else {
                        counter.classList.remove('text-danger');
                    }
                });

                // Инициализация счетчика
                const initialCount = textarea.value.length;
                counter.textContent = `${initialCount}/${maxLength} символов`;
                if (initialCount > maxLength) {
                    counter.classList.add('text-danger');
                }
            });
        });
    </script>

    <style>
        .char-count {
            font-size: 0.875rem;
            margin-top: 0.25rem;
        }
        .table td {
            vertical-align: middle;
        }
    </style>
@endsection
