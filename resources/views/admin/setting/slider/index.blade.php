@extends('admin.layout')
@section('content')
    <div class="card">
        <div class="card-body">
            <div class="row">
                <div class="col-md-4">
                    <div class="input-group">
                        <input type="text" 
                            id="keyword_filtered" 
                            class="form-control text-start" 
                            placeholder="Search..." 
                            name="search" />
                        <button type="button" 
                            class="btn btn-primary"
                            onclick="getData()">
                            <i class="fa-solid fa-magnifying-glass"></i>
                        </button>
                    </div>
                </div>
                <div class="col-md-8">
                    <div class="float-end">
                        <div class=" mb-3">
                            <button type="button" class="btn btn-primary waves-effect waves-light mb-3"
                                data-bs-toggle="modal" 
                                data-bs-target="#createModal">
                                <i class="fa-solid fa-plus"></i> Add Slider
                            </button>
                        </div>
                        
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-12" id="ajax-data-load"> 
                                        
                </div>
            </div>
        </div>
    </div>
@endsection

@section('modals')
    @include('admin.setting.slider.add')
    @include('admin.setting.slider.edit')
@endsection

@section('js')
    <script>
        var filterData = {
            keyword_filtered: ''
        };
        $(document).ready(function(){
            getData();
            filterData.keyword_filtered = $("#keyword_filtered").val()
            $("#keyword_filtered").on('input', function () {
                filterData.keyword_filtered = $(this).val();
            });
        });

        $(document).on("change", ".slider-image-input", function() {
            const file = this.files && this.files[0];
            const previewSelector = $(this).data("preview");

            if (!previewSelector) {
                return;
            }

            const $preview = $(previewSelector);

            if (!file) {
                $preview.hide().attr("src", "");
                return;
            }

            const reader = new FileReader();
            reader.onload = function(e) {
                $preview.attr("src", e.target.result).show();
            };
            reader.readAsDataURL(file);
        });

        $(document).on("submit", "#sliderStoreForm", function(e) {
            var self = this;
            e.preventDefault();
            var formData = new FormData($(self)[0]);
            var url = $(self).attr('action');

            formPost(url, formData, function (res) {
                if(res.status == 200){
                    $("#createModal").modal('hide');
                    $(self)[0].reset();
                    showSuccessAlert('Success',res.message)
                    getData();
                }else{
                    showErrorAlert('Error',res.message)
                }
            }, 'show_input_error');
        });

        $(document).on("submit", "#sliderUpdateForm", function(e) {
            e.preventDefault();
            var formData = new FormData($(this)[0]);
            var url = $(this).attr('action');

            formPost(url, formData, function (res){
                if(res.status == 200){
                    $("#editModal").modal('hide');
                    showSuccessAlert('Success',res.message)
                    getData();
                }else{
                    showErrorAlert('Error',res.message)
                }
            }, 'show_input_error');
        });

        function getData(){
            getPaginatedListData("{{ route('backend.slider.filtered') }}", "#ajax-data-load", filterData);
        }

        function getPaginatedData(button) {
            getPaginatedListData($(button).attr('data-href'), "#ajax-data-load", filterData);
        }

        function editItem(id) {
            let url = "{{route('backend.slider.edit', ':id')}}";
            url = url.replace(':id', id);
            ajaxGet(url, {}, function(response) {
                if (response.status == 200) {                    
                    $("#edit_slider_data").html(response.view);
                    $("#editModal").modal('show');
                } else {
                    showErrorAlert('Error', response.message);
                }
            }, 'default');
        }

        function deleteItem(id){
            let url = "{{route('backend.slider.delete', ':id')}}";
            url = url.replace(':id', id);
            deleteAjax(
                url, 
                function (response) {
                    if (response.status == 200) {                    
                        showSuccessAlert('Success', response.message);
                        getData();
                    } else {
                        showErrorAlert('Error', response.message);
                    }
                },
                'default',
                {} 
            );
        }

        function toggleStatus(id, element) {
            const previousState = !element.checked;
            let url = "{{ route('backend.slider.toggle.status', ':id') }}";
            url = url.replace(':id', id);

            ajaxGet(url, {}, function(response) {
                if (response.status == 200) {
                    showSuccessAlert('Success', response.message);
                    getData();
                } else {
                    element.checked = previousState;
                    showErrorAlert('Error', response.message);
                }
            }, 'default');
        }
    </script>  
@endsection
