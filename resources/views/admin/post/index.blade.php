@extends('admin.layouts.main')

@section('title', 'Посты')
@section('page_title', 'Посты')

@section('content')
    <div class="row">

        {{-- Список постов --}}
        <div class="col-lg-7">
            <div class="card shadow-sm mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 text-primary">Список постов</h6>
                </div>

                <div class="card-body p-0">
                    @if($posts->count())
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                <tr>
                                    <th>ID</th>
                                    <th>Заголовок</th>
                                    <th>Категория</th>
                                    <th>Теги</th>
                                    <th>Статус</th>
                                    <th>Дата</th>
                                    <th width="90"></th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($posts as $post)
                                    <tr>
                                        {{-- MODAL PREVIEW --}}
                                        <div class="modal fade" id="previewPost{{ $post->id }}" tabindex="-1" aria-labelledby="previewPostLabel{{ $post->id }}" aria-hidden="true">
                                            <div class="modal-dialog modal-lg modal-dialog-scrollable">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title" id="previewPostLabel{{ $post->id }}">{{ $post->title }}</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                            <div class="mb-3 text-center">
                                                                <img src="{{ asset('storage/'.$post->image) }}" class="img-fluid rounded" style="max-height:600px" alt="Изображение поста">
                                                            </div>

                                                        <p><strong>Категория:</strong> {{ $post->category->title ?? '—' }}</p>

                                                        <p>
                                                            <strong>Теги:</strong>
                                                            @foreach($post->tags as $tag)
                                                                <span class="badge bg-info text-dark me-1">{{ $tag->title }}</span>
                                                            @endforeach
                                                        </p>
                                                        <hr>
                                                        <div>{!! $post->content !!}</div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Закрыть</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        {{-- MODAL EDIT --}}
                                        <div class="modal fade" id="editPost{{ $post->id }}" tabindex="-1">
                                            <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                                                <div class="modal-content">
                                                    <form action="{{ route('admin.Post.update',$post->id) }}"
                                                          method="POST"
                                                          enctype="multipart/form-data">
                                                        @csrf
                                                        @method('PATCH')

                                                        <div class="modal-header">
                                                            <h5 class="modal-title">Редактировать пост</h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                        </div>

                                                        <div class="modal-body">

                                                            <div class="mb-3">
                                                                <label class="form-label">Заголовок</label>
                                                                <input type="text" name="title"
                                                                       class="form-control"
                                                                       value="{{ $post->title }}">
                                                            </div>

                                                            <div class="mb-3">
                                                                <label class="form-label">Изображение</label>

                                                                @if($post->image)
                                                                    <div class="mb-2">
                                                                        <img src="{{ asset('storage/'.$post->image) }}"
                                                                             class="img-thumbnail"
                                                                             style="max-width:160px">
                                                                    </div>
                                                                @endif

                                                                <input type="file" name="image"
                                                                       class="form-control"
                                                                       accept="image/*">
                                                            </div>

                                                            <div class="mb-3">
                                                                <label class="form-label">Контент</label>
                                                                <textarea name="content"
                                                                          id="editor{{ $post->id }}"
                                                                          rows="6"
                                                                          class="form-control">{{ $post->content }}</textarea>
                                                            </div>
                                                            <div class="mb-3">
                                                                <label class="form-label">Категория</label>
                                                                <select name="category_id" class="form-select">
                                                                    @foreach($categories as $category)
                                                                        <option value="{{ $category->id }}"
                                                                            {{ $post->category_id == $category->id ? 'selected' : '' }}>
                                                                            {{ $category->title }}
                                                                        </option>
                                                                    @endforeach
                                                                </select>
                                                            </div>

                                                            <div class="mb-3">
                                                                <label class="form-label">Теги</label>
                                                                <select name="tags[]" class="form-select" multiple>
                                                                    @foreach($tags as $tag)
                                                                        <option value="{{ $tag->id }}"
                                                                            {{ $post->tags->contains($tag->id) ? 'selected' : '' }}>
                                                                            {{ $tag->title }}
                                                                        </option>
                                                                    @endforeach
                                                                </select>
                                                            </div>

                                                            <input type="hidden" name="published" value="0">
                                                            <div class="form-check">
                                                                <input class="form-check-input" type="checkbox"
                                                                       name="published" value="1"
                                                                    {{ $post->published ? 'checked' : '' }}>
                                                                <label class="form-check-label">Опубликован</label>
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

                                        <td>{{ $post->id }}</td>
                                        <td>
                                            <strong>{{ $post->title }}</strong>
                                            <div class="small text-muted">
                                                {{ Str::limit(strip_tags($post->content),50) }}
                                            </div>
                                        </td>
                                        <td>{{ $post->category->title ?? '—' }}</td>
                                        <td>
                                            @foreach($post->tags as $tag)
                                                <span class="badge bg-info text-dark me-1">{{ $tag->title }}</span>
                                            @endforeach
                                        </td>
                                        <td>
                                            @if($post->published)
                                                <span class="badge bg-success">Опубликован</span>
                                            @else
                                                <span class="badge bg-secondary">Черновик</span>
                                            @endif
                                        </td>
                                        <td>{{ $post->created_at->format('d.m.Y') }}</td>
                                        <td class="text-end">
                                            <div class="btn-group btn-group-sm">
                                                <button class="btn btn-outline-info" data-bs-toggle="modal" data-bs-target="#previewPost{{ $post->id }}">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                                <button class="btn btn-outline-primary"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#editPost{{ $post->id }}">
                                                    <i class="fas fa-edit"></i>
                                                </button>

                                                <form action="{{ route('admin.Post.destroy',$post->id) }}" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="btn btn-outline-danger"
                                                            onclick="return confirm('Удалить пост?')">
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

                        <div class="p-3">
                            {{ $posts->links() }}
                        </div>

                    @else
                        <div class="p-4 text-center text-muted">Постов пока нет</div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Создание поста --}}
        <div class="col-lg-5">
            <div class="card shadow-sm mb-4">
                <div class="card-header">
                    <h6 class="mb-0 text-primary">Создать пост</h6>
                </div>

                <div class="card-body">
                    <form action="{{ route('admin.Post.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Заголовок</label>
                            <input type="text" name="title"
                                   class="form-control @error('title') is-invalid @enderror"
                                   value="{{ old('title') }}">
                            @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Изображение</label>
                            <input type="file" name="image"
                                   class="form-control @error('image') is-invalid @enderror"
                                   accept="image/*">
                            @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Контент</label>
                            <textarea name="content" id="editor"
                                      rows="6"
                                      class="form-control @error('content') is-invalid @enderror">{{ old('content') }}</textarea>
                            @error('content') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Категория</label>
                            <select name="category_id"
                                    class="form-select @error('category_id') is-invalid @enderror">
                                <option value="">— Выбрать —</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}"
                                        {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                        {{ $category->title }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Теги</label>
                            <select name="tags[]" class="form-select" multiple>
                                @foreach($tags as $tag)
                                    <option value="{{ $tag->id }}"
                                        {{ collect(old('tags'))->contains($tag->id) ? 'selected' : '' }}>
                                        {{ $tag->title }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <input type="hidden" name="published" value="0">
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox"
                                   name="published" value="1"
                                {{ old('published') ? 'checked' : '' }}>
                            <label class="form-check-label">Опубликовать</label>
                        </div>

                        <button class="btn btn-primary w-100">
                            Создать пост
                        </button>
                    </form>
                </div>
            </div>
        </div>

    </div>

    @push('scripts')
        <script src="https://cdn.ckeditor.com/ckeditor5/40.2.0/classic/ckeditor.js"></script>
        <script>
            ClassicEditor.create(document.querySelector('#editor'), { language: 'ru' });

            @foreach($posts as $post)
            ClassicEditor.create(document.querySelector('#editor{{ $post->id }}'), { language: 'ru' });
            @endforeach
        </script>
    @endpush

@endsection
