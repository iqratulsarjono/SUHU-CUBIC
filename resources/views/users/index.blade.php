<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Manajemen User | Monitoring Suhu CUBIC</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f3f6fb;
            margin: 0;
            padding: 30px;
            color: #1e293b;
        }

        .container {
            max-width: 1100px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 8px 25px rgba(15, 23, 42, 0.06);
        }

        h2 {
            margin-top: 0;
            margin-bottom: 20px;
            color: #0f172a;
        }

        .top-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }

        a,
        button {
            display: inline-block;
            padding: 9px 14px;
            border: none;
            border-radius: 7px;
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
            font-family: inherit;
            transition: 0.2s;
        }

        .primary {
            background: #2563eb;
            color: white;
        }

        .primary:hover {
            background: #1d4ed8;
        }

        .secondary {
            background: #e2e8f0;
            color: #334155;
        }

        .secondary:hover {
            background: #cbd5e1;
        }

        .danger {
            background: #dc2626;
            color: white;
        }

        .danger:hover {
            background: #b91c1c;
        }

        .message {
            background: #dcfce7;
            color: #166534;
            padding: 12px;
            margin: 15px 0;
            border-radius: 8px;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
            padding: 12px;
            margin: 15px 0;
            border-radius: 8px;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            min-width: 600px;
        }

        th,
        td {
            padding: 13px 15px;
            border-bottom: 1px solid #e2e8f0;
            text-align: left;
        }

        th {
            background: #f8fafc;
            color: #334155;
            font-weight: 600;
        }

        tbody tr:hover {
            background: #f8fafc;
        }

        .actions {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .actions form {
            margin: 0;
        }

        .role-admin {
            display: inline-block;
            background: #dbeafe;
            color: #1d4ed8;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .role-user {
            display: inline-block;
            background: #f1f5f9;
            color: #475569;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .pagination {
            margin-top: 20px;
        }

        .logout-form {
            margin-left: auto;
        }

        @media (max-width: 600px) {
            body {
                padding: 15px;
            }

            .container {
                padding: 18px;
            }

            .logout-form {
                margin-left: 0;
            }
        }
    </style>
</head>

<body>
<div class="container">

    <h2>Manajemen User</h2>

    <div class="top-actions">

        <a href="{{ route('dashboard') }}" class="secondary">
            Dashboard
        </a>

        <a href="{{ route('users.create') }}" class="primary">
            + Tambah User
        </a>

        <form
            action="{{ route('logout') }}"
            method="POST"
            class="logout-form"
            onsubmit="return confirm('Apakah Anda yakin ingin logout?')"
        >
            @csrf

            <button type="submit" class="danger">
                Logout
            </button>
        </form>

    </div>

    @if(session('success'))
        <div class="message">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="error">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Username</th>
                    <th>Hak Akses</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($users as $user)
                    <tr>
                        <td>
                            {{ $users->firstItem() + $loop->index }}
                        </td>

                        <td>
                            {{ $user->name }}
                        </td>

                        <td>
                            {{ $user->username }}
                        </td>

                        <td>
                            @if($user->isSuperAdmin())
                                <span class="role-admin">
                                    Super Admin
                                </span>
                            @elseif($user->is_admin)
                                <span class="role-admin">
                                    Admin
                                </span>
                            @else
                                <span class="role-user">
                                    User
                                </span>
                            @endif
                        </td>

                        <td>
                            <div class="actions">

                                <a
                                    class="primary"
                                    href="{{ route('users.edit', $user) }}"
                                >
                                    Edit
                                </a>

                                @if(auth()->id() !== $user->id)
                                    <form
                                        action="{{ route('users.destroy', $user) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus user {{ $user->username }}?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            class="danger"
                                            type="submit"
                                        >
                                            Hapus
                                        </button>
                                    </form>
                                @endif

                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align: center;">
                            Belum ada user.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination">
        {{ $users->links() }}
    </div>

</div>
</body>
</html>
