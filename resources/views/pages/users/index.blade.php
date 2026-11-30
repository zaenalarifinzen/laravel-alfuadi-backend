@extends('layouts.dashboard')

@section('title', 'Users')

@push('style')
    <!-- CSS Libraries -->
    <link rel="stylesheet" href="{{ asset('library/selectric/public/selectric.css') }}">
@endpush

@section('main')
    <div class="main-content">
        <section class="section">
            <div class="section-header">
                <h1>Users</h1>
                <div class="section-header-button">
                    <a href="{{ route('dashboard.users.create') }}" class="btn btn-primary">Add New</a>
                </div>
                <div class="section-header-breadcrumb">
                    <div class="breadcrumb-item active"><a href="#">Dashboard</a></div>
                    <div class="breadcrumb-item">Users</div>
                </div>
            </div>
            <div class="section-body">
                <div class="row">
                    <div class="col-12">
                        @include('layouts.alert')
                    </div>
                </div>
                <h2 class="section-title">Users</h2>
                <p class="section-lead">
                    You can manage all Users, such as editing, deleting and more.
                </p>

                <div class="row mt-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h4>Pengguna</h4>
                                <div class="card-header-form">
                                    <form>
                                        <div class="input-group">
                                            <input type="text" class="form-control" placeholder="Cari" id="search-input"
                                                name="name">
                                            <div class="input-group-btn">
                                                {{-- make this button in not clickable --}}
                                                <button class="btn btn-primary"><i class="fas fa-search"></i></button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table-striped table">
                                        <thead>
                                            <tr>
                                                <th>ID</th>
                                                <th>Name</th>
                                                <th>Email</th>
                                                <th>Phone</th>
                                                <th>Created At</th>
                                                <th>Roles</th>
                                                <th>Verified</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody class="filterable-table">
                                            @foreach ($users as $user)
                                                <tr>
                                                    <td>
                                                        {{ $user->id }}
                                                    </td>
                                                    <td>
                                                        {{ $user->name }}
                                                    </td>
                                                    <td>
                                                        {{ $user->email }}
                                                    </td>
                                                    <td>
                                                        {{ $user->phone ?? '' }}
                                                    </td>
                                                    <td>
                                                        {{ $user->created_at ?? '' }}
                                                    </td>
                                                    <td>
                                                        {{ $user->roles }}
                                                    </td>
                                                    <td>
                                                        <span
                                                            class="badge {{ $user->email_verified_at ? 'badge-success' : '' }}">
                                                            {{ $user->email_verified_at ? 'Terverifikasi' : '' }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <div class="d-flex justify-content-left">
                                                            <a href='{{ route('dashboard.users.edit', $user->id) }}'
                                                                class="btn btn-sm btn-info btn-icon">
                                                                <i class="fas fa-edit" data-toggle="tooltip"
                                                                    data-original-title="Edit"></i>
                                                            </a>

                                                            @if (!$user->email_verified_at)
                                                                <form action="{{ route('dashboard.users.verify', $user->id) }}"
                                                                    method="POST" class="ml-2">
                                                                    @csrf
                                                                    <button type="button"
                                                                        class="btn btn-sm btn-success btn-icon confirm-verify"
                                                                        data-toggle="tooltip"
                                                                        data-original-title="Verifikasi">
                                                                        <i class="fas fa-check"></i>
                                                                    </button>
                                                                </form>
                                                            @endif

                                                            <form action="{{ route('dashboard.users.destroy', $user->id) }}"
                                                                method="POST" class="ml-2">
                                                                <input type="hidden" name="_method" value="DELETE" />
                                                                <input type="hidden" name="_token"
                                                                    value="{{ csrf_token() }}" />
                                                                <button type="button"
                                                                    class="btn btn-sm btn-danger btn-icon confirm-delete"
                                                                    data-toggle="tooltip" data-original-title="Hapus">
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
                                <div class="float-right">
                                    {{ $users->withQueryString()->links() }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection

@push('scripts')
    <!-- JS Libraies -->
    <script src="{{ asset('library/selectric/public/jquery.selectric.min.js') }}"></script>
    <script src="{{ asset('library/sweetalert/dist/sweetalert.min.js') }}"></script>


    <!-- Page Specific JS File -->
    <script>
        $(document).ready(function() {
            $("#search-input").on("keyup", function() {
                var value = $(this).val().toLowerCase();
                document.querySelectorAll(".filterable-table tr").forEach(function(row) {
                    if (row.textContent.toLowerCase().indexOf(value) > -1) {
                        row.style.display = "";
                    } else {
                        row.style.display = "none";
                    }
                });
            });
        });

        document.addEventListener("DOMContentLoaded", function() {
            document.querySelectorAll(".confirm-delete").forEach(btn => {
                btn.addEventListener("click", function(e) {
                    let form = this.closest("form");

                    swal({
                            title: "Hapus user?",
                            text: "User akan dihapus permanen dan tindakan ini tidak bisa dibatalkan",
                            icon: "warning",
                            buttons: {
                                cancel: {
                                    text: 'Batal',
                                    visible: true,
                                },
                                delete: {
                                    text: 'Ya, hapus',
                                    visible: true,
                                    className: 'btn-danger'
                                }
                            },
                            dangerMode: true,
                        })
                        .then((willDelete) => {
                            if (willDelete) {
                                form.submit();
                            }
                        });
                });
            });
            document.querySelectorAll(".confirm-verify").forEach(btn => {
                btn.addEventListener("click", function(e) {
                    let form = this.closest("form");

                    swal({
                            title: "Verifikasi user?",
                            text: "User akan diverifikasi dan email dianggap telah terverifikasi.",
                            icon: "info",
                            buttons: {
                                cancel: {
                                    text: 'Batal',
                                    visible: true,
                                },
                                verify: {
                                    text: 'Ya, verifikasi',
                                    visible: true,
                                    className: 'btn-success'
                                }
                            }
                        })
                        .then((willVerify) => {
                            if (willVerify) {
                                form.submit();
                            }
                        });
                });
            })
        });
    </script>
@endpush
