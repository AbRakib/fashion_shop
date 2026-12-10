@extends('admin.layout')
@section('content')
    <div class="fashion-card store-settings-page"><div class="card-body">
        <div class="store-settings-toolbar">
            <div class="store-settings-search"><i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i><input type="search" id="keyword_filtered" class="form-control" placeholder="Search by name, email or phone..." aria-label="Search users"></div>
            <button type="button" class="cash-in-primary" data-bs-toggle="modal" data-bs-target="#createUserModal"><i class="fa-solid fa-plus" aria-hidden="true"></i> Add User</button>
        </div>
        <div id="ajax-data-load"></div>
    </div></div>
@endsection

@section('css')
    @include('admin.setting._settings_design')
    <style>
        .store-settings-modal .user-form-field { position: relative; margin-bottom: 20px; }
        .store-settings-modal .user-form-field:last-child { margin-bottom: 0; }
        .store-settings-modal .user-form-field label { position: absolute; z-index: 1; top: -8px; left: 12px; padding: 0 6px; margin: 0; background: #fff; color: #263449; font-size: 11px; line-height: 16px; }
        .store-settings-modal .user-form-field label i { margin-right: 5px; color: #8998aa; }
        .store-settings-modal .user-form-field .form-control { padding: 10px 12px; }
        .store-settings-modal .user-form-field .form-control::placeholder { color: #8998aa; opacity: 1; }
        .store-settings-modal .user-modal-close { display: inline-flex; align-items: center; justify-content: center; border: 1px solid #c7d1dd; border-radius: 10px; background: #fff; color: #263449; padding: 11px 18px; font-size: 13px; font-weight: 600; }
        .store-settings-modal .user-modal-close:hover, .store-settings-modal .user-modal-close:focus-visible { background: #f7f5fa; border-color: #8441df; }
    </style>
    <style>
        .user-list-person { display: flex; align-items: center; gap: 12px; min-width: 190px; }
        .user-list-avatar { width: 42px; height: 42px; border-radius: 50%; object-fit: cover; background: #f3edfa; }
        .user-list-person strong, .user-list-person small { display: block; }
        .user-list-person small { color: #8998aa; margin-top: 3px; }
    </style>
@endsection

@section('modals')
    @include('admin.user.add')
    @include('admin.user.edit')
@endsection

@section('js')
    <script>
        var filterData = {
            keyword_filtered: ''
        };
        $(document).ready(function() {
            getData();

            filterData.keyword_filtered = $("#keyword_filtered").val()
            let searchTimer;
            $("#keyword_filtered").on('input', function() {
                filterData.keyword_filtered = $(this).val();
                clearTimeout(searchTimer);
                searchTimer = setTimeout(getData, 300);
            });

            $("#userStoreForm").on('submit', function(e) {
                var self = this;
                e.preventDefault();
                var formData = new FormData($(self)[0]);
                $(".ie-span").text("").hide();
                var url = $(self).attr('action');

                formPost(url, formData, function(res) {
                    if (res.status == 200) {
                        $("#createUserModal").modal('hide');
                        $(self)[0].reset();
                        showSuccessAlert('Success', res.message)
                        getData();
                    } else {
                        showErrorAlert('Error', res.message)
                    }
                }, 'show_input_error');
            });

            $(document).on("submit", "#userUpdateForm", function(e) {
                e.preventDefault();
                var formData = new FormData($(this)[0]);
                $(".ie-span").text("").hide();
                var url = $(this).attr('action');

                formPost(url, formData, function(res) {
                    if (res.status == 200) {
                        $("#editUserModal").modal('hide');
                        showSuccessAlert('Success', res.message)
                        getData();
                    } else {
                        showErrorAlert('Error', res.message)
                    }
                }, 'show_input_error');
            });

        });

        function getData() {
            getPaginatedListData("{{ route('backend.user.filtered') }}", "#ajax-data-load", filterData);
        }

        function getPaginatedData(button) {
            getPaginatedListData($(button).attr('data-href'), "#ajax-data-load", filterData);
        }

        function editItem(id) {
            let url = "{{ route('backend.user.edit', ':id') }}";
            url = url.replace(':id', id);
            ajaxGet(url, {}, function(response) {
                if (response.status == 200) {
                    $("#edit_user_data").html(response.view);
                    $("#editUserModal").modal('show');
                } else {
                    showErrorAlert('Error', response.message);
                }
            }, 'default');
        }

        function deleteItem(id) {
            let url = "{{ route('backend.user.delete', ':id') }}";
            url = url.replace(':id', id);
            deleteAjax(
                url,
                function(response) {
                    if (response.status == 200) {
                        showSuccessAlert('Success', response.message);
                        getData();
                    } else {
                        showErrorAlert('Error', response.message);
                    }
                },
                'default', {}
            );
        }
    </script>
@endsection
