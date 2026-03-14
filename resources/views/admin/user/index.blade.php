@extends('admin.layouts.main')

@section('title', 'Пользователи')
@section('page_title', 'Пользователи')

@section('content')
    <div class="row">

        <div class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header">
                    <h6 class="m-0 font-weight-bold text-primary">
                        Список пользователей
                    </h6>
                </div>

                <div class="card-body">
                    @if($users->count())
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Имя</th>
                                    <th>Email</th>
                                    <th>Подтверждён</th>
                                    <th>Роль</th>
                                    <th>Дата регистрации</th>
                                    <th></th>
                                </tr>
                                </thead>
                                <tbody>

                                @foreach($users as $user)
                                    <tr>

                                        {{-- MODAL EDIT USER --}}
                                        <div class="modal fade" id="editUser{{ $user->id }}" tabindex="-1">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <form action="{{ route('admin.User.update', $user->id) }}"
                                                          method="POST">
                                                        @csrf
                                                        @method('PATCH')

                                                        <div class="modal-header">
                                                            <h5 class="modal-title">
                                                                Редактировать пользователя
                                                            </h5>
                                                            <button type="button"
                                                                    class="btn-close"
                                                                    data-bs-dismiss="modal"></button>
                                                        </div>

                                                        <div class="modal-body">
                                                            <div class="mb-3">
                                                                <label class="form-label">Имя</label>
                                                                <input type="text"
                                                                       name="name"
                                                                       class="form-control"
                                                                       value="{{ $user->name }}"
                                                                       required>
                                                            </div>

                                                            <div class="mb-3">
                                                                <label class="form-label">Email</label>
                                                                <input type="email"
                                                                       name="email"
                                                                       class="form-control"
                                                                       value="{{ $user->email }}"
                                                                       required>
                                                            </div>

                                                            <div class="mb-3">
                                                                <label class="form-label">
                                                                    Новый пароль (необязательно)
                                                                </label>
                                                                <input type="password"
                                                                       name="password"
                                                                       class="form-control">
                                                            </div>
                                                            <div class="mb-3">
                                                                <label class="form-label">Роль</label>
                                                                <select name="role" class="form-select" required>

                                                                    @foreach(\App\Models\User::getRoles() as $value => $label)
                                                                        <option value="{{ $value }}"
                                                                            {{ $user->role == $value ? 'selected' : '' }}>
                                                                            {{ $label }}
                                                                        </option>
                                                                    @endforeach

                                                                </select>
                                                            </div>
                                                        </div>


                                                        <div class="modal-footer">
                                                            <button class="btn btn-secondary"
                                                                    data-bs-dismiss="modal">
                                                                Отмена
                                                            </button>
                                                            <button class="btn btn-primary">
                                                                Сохранить
                                                            </button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>

                                        <td>{{ $user->id }}</td>
                                        <td>
                                            <strong>{{ $user->name }}</strong>
                                        </td>
                                        <td>{{ $user->email }}</td>
                                        <td>
                                            @if($user->email_verified_at)
                                                <span class="badge bg-success">Да</span>
                                            @else
                                                <span class="badge bg-secondary">Нет</span>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge bg-{{(int) $user->role === \App\Models\User::ROLE_ADMIN ? 'danger' : 'info' }}">
                                                {{ \App\Models\User::getRoles()[(int) $user->role] ?? '—' }}

                                            </span>
                                        </td>

                                        <td>{{ $user->created_at->format('d.m.Y') }}</td>
                                        <td class="text-end">
                                            <div class="btn-group btn-group-sm">
                                                <button class="btn btn-outline-primary"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#editUser{{ $user->id }}">
                                                    <i class="fas fa-edit"></i>
                                                </button>

                                                <form action="{{ route('admin.User.destroy', $user->id) }}"
                                                      method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="btn btn-outline-danger"
                                                            onclick="return confirm('Удалить пользователя?')">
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
                        <p class="text-muted mb-0">Пользователей пока нет</p>
                    @endif
                </div>
            </div>
        </div>

        {{-- СОЗДАНИЕ ПОЛЬЗОВАТЕЛЯ --}}
        <div class="col-lg-4">
            <div class="card shadow mb-4">
                <div class="card-header">
                    <h6 class="m-0 font-weight-bold text-primary">
                        Создать пользователя
                    </h6>
                </div>

                <div class="card-body">
                    <form action="{{ route('admin.User.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Имя</label>
                            <input type="text"
                                   name="name"
                                   class="form-control @error('name') is-invalid @enderror"
                                   value="{{ old('name') }}"
                                   required>
                            @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email"
                                   name="email"
                                   class="form-control @error('email') is-invalid @enderror"
                                   value="{{ old('email') }}"
                                   required>
                            @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Пароль</label>
                            <input type="password"
                                   name="password"
                                   class="form-control @error('password') is-invalid @enderror"
                                   required>
                            @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Роль</label>
                            <select name="role"
                                    class="form-select @error('role') is-invalid @enderror"
                                    required>
                                <option value="">Выберите роль</option>

                                @foreach(\App\Models\User::getRoles() as $value => $label)
                                    <option value="{{ $value }}"
                                        {{ old('role') == $value ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                @endforeach

                            </select>

                            @error('role')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>


                        <button class="btn btn-primary w-100">
                            Создать пользователя
                        </button>
                    </form>
                </div>
            </div>
        </div>

    </div>
@endsection
