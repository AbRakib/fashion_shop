@extends('admin.layout')
@section('content')
    <div class="banner-grid">
        @for ($i = 0; $i < 2; $i++)
            @php $banner = $banners->get($i); @endphp
            <form class="banner-card" method="POST" enctype="multipart/form-data"
                action="{{ $banner ? route('backend.banner.update', $banner->id) : route('backend.banner.store') }}">
                @csrf
                <h3>Banner {{ $i + 1 }}</h3>
                <div class="banner-card-top">
                    <div>
                        <label class="image-label" for="banner-image-{{ $i }}">Image <span>*</span> <small>(Ratio:
                                4:3)</small></label>
                        <label class="banner-upload" for="banner-image-{{ $i }}">
                            <img id="banner-preview-{{ $i }}" class="banner-preview"
                                src="{{ $banner ? $banner->show_image : '' }}" alt="Banner preview"
                                @if (!$banner) hidden @endif>
                            <span class="upload-prompt" @if ($banner) hidden @endif><i
                                    class="fa-solid fa-cloud-arrow-up"></i><br>Drag files here or <b>Browse</b></span>
                        </label>
                        <input class="banner-file cropper-input" type="file" id="banner-image-{{ $i }}"
                            accept="image/*" data-preview="#banner-preview-{{ $i }}"
                            data-hidden="#banner-cropped-{{ $i }}" data-aspect-ratio="1.3333333333"
                            data-preserve-quality="true" data-max-width="1920" data-output-type="image/jpeg"
                            data-output-quality="0.85" {{ $banner ? '' : 'required' }}>
                        <input type="hidden" id="banner-cropped-{{ $i }}" class="banner-cropped">
                    </div>
                    <div class="banner-details">
                        <div class="banner-field"><label for="link-{{ $i }}">Link</label><input
                                id="link-{{ $i }}" name="link" value="{{ $banner->link ?? '' }}"
                                placeholder="{{ url('/') }}" maxlength="255"></div>
                        <button class="banner-save" type="submit">Save Banner {{ $i + 1 }}</button>
                    </div>
                </div>
            </form>
        @endfor
    </div>
@endsection
@section('css')
    <style>
        .banner-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 24px
        }

        .banner-card {
            background: #fff;
            border: 1px dashed #d9d9d9;
            border-radius: 10px;
            padding: 30px;
            color: #102b50
        }

        .banner-card h3 {
            font-size: 16px;
            font-weight: 600;
            margin: 0 0 20px
        }

        .banner-card-top {
            margin-bottom: 35px
        }

        .image-label {
            font-size: 13px;
            margin-bottom: 10px
        }

        .image-label span {
            color: #e34d4d
        }

        .image-label small,
        .image-help {
            color: #8a91a7;
            font-size: 11px
        }

        .banner-upload {
            height: 181px;
            border: 1px dashed #ccd9ee;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            cursor: pointer;
            overflow: hidden
        }

        .upload-prompt {
            font-size: 13px
        }

        .upload-prompt i {
            font-size: 32px;
            color: #20b4c7;
            margin-bottom: 15px
        }

        .upload-prompt b {
            color: #18abc2;
            font-weight: 400
        }

        .banner-preview {
            width: 100%;
            height: 100%;
            object-fit: contain
        }

        .banner-file {
            position: absolute;
            width: 1px;
            height: 1px;
            opacity: 0
        }

        .image-help {
            display: block;
            margin-top: 6px
        }

        .banner-colors {
            display: grid;
            gap: 16px
        }

        .banner-field {
            position: relative;
            border: 1px solid #d0dcef;
            border-radius: 9px;
            min-height: 44px;
            margin-bottom: 22px
        }

        .banner-colors .banner-field {
            margin: 0
        }

        .banner-field label {
            position: absolute;
            top: -9px;
            left: 12px;
            background: white;
            padding: 0 6px;
            font-size: 13px;
            line-height: 16px
        }

        .banner-field>input:not([type=color]) {
            width: 100%;
            height: 43px;
            border: 0;
            border-radius: 9px;
            padding: 0 14px;
            outline: none;
            color: #102b50;
            background: transparent;
            font-size: 13px
        }

        .banner-field input::placeholder,
        .color-field span {
            color: #8291a5
        }

        .color-field {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 6px 9px 6px 14px;
            font-size: 13px
        }

        .color-field input {
            width: 32px;
            height: 27px;
            padding: 0;
            border: 1px solid #999;
            background: white;
            cursor: pointer
        }

        .banner-save {
            background: #8739e8;
            color: #fff;
            border: 0;
            border-radius: 8px;
            padding: 10px 18px;
            font-weight: 600
        }

        .banner-file:focus-visible+.image-help,
        .banner-upload:focus-within {
            outline: 2px solid #8739e8
        }

        @media(max-width:1100px) {
            .banner-grid {
                grid-template-columns: 1fr
            }
        }

        @media(max-width:560px) {
            .banner-card {
                padding: 20px
            }

            .banner-card-top {
                grid-template-columns: 1fr;
                gap: 20px
            }
        }
    </style>
    <style>
        .banner-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr))
        }

        .banner-card-top {
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(0, 1.65fr);
            gap: 40px;
            margin-bottom: 0
        }

        .banner-card-top>div:first-child {
            min-width: 0
        }

        .image-label {
            display: block
        }

        .banner-upload {
            width: 100%;
            height: auto;
            aspect-ratio: 4/3;
            margin: 0
        }

        .banner-preview {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover
        }

        .banner-preview[hidden],
        .upload-prompt[hidden] {
            display: none !important
        }

        .banner-details {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            padding-top: 31px;
            padding-bottom: 24px
        }

        .banner-details .banner-field {
            width: 100%;
            margin-bottom: 20px
        }

        .banner-details .banner-save {
            margin-top: auto
        }

        @media(max-width:1100px) {
            .banner-grid {
                grid-template-columns: 1fr
            }
        }

        @media(max-width:560px) {
            .banner-card-top {
                grid-template-columns: 1fr;
                gap: 20px
            }

            .banner-details {
                padding: 0
            }

            .banner-details .banner-save {
                margin-top: 0
            }
        }
    </style>
@endsection
@section('modals')
    @include('admin.common.cropper')
@endsection
@section('css_plugins')
    <link rel="stylesheet" href="{{ asset('admin/css/cropper.min.css') }}">
@endsection
@section('js_plugins')
    <script src="{{ asset('admin/js/cropper.min.js') }}"></script>
    <script src="{{ asset('admin/js/cropper.js') }}"></script>
@endsection
@section('js')
    <script>
        let pendingBannerInput = null;
        let previousBannerCrop = '';
        $(document).on('change', '.banner-file', function() {
            if (!this.files.length) return;
            pendingBannerInput = this;
            previousBannerCrop = $(this).closest('.banner-card').find('.banner-cropped').val();
        });
        $('#cropperModal').on('hidden.bs.modal', function() {
            if (!pendingBannerInput) return;
            const card = $(pendingBannerInput).closest('.banner-card');
            if (card.find('.banner-cropped').val() !== previousBannerCrop) {
                card.find('.banner-preview').prop('hidden', false);
                card.find('.upload-prompt').prop('hidden', true);
            } else {
                pendingBannerInput.value = '';
                if (previousBannerCrop) pendingBannerInput.required = false;
            }
            pendingBannerInput = null;
        });
        $(document).on('dragover drop', '.banner-upload', function(e) {
            e.preventDefault();
            if (e.type === 'drop' && e.originalEvent.dataTransfer.files.length) {
                const input = $(this).siblings('.banner-file')[0];
                input.files = e.originalEvent.dataTransfer.files;
                $(input).trigger('change');
            }
        });
        $(document).on('submit', '.banner-card', function(e) {
            e.preventDefault();
            const form = this,
                button = $(form).find('.banner-save');
            button.prop('disabled', true);
            const formData = new FormData(form),
                cropped = $(form).find('.banner-cropped').val();
            if (cropped) {
                const parts = cropped.split(','),
                    bytes = atob(parts[1]);
                const data = new Uint8Array(bytes.length);
                for (let i = 0; i < bytes.length; i++) data[i] = bytes.charCodeAt(i);
                const type = parts[0].match(/:(.*?);/)[1];
                formData.set('image', new Blob([data], {
                    type: type
                }), 'banner.' + (type === 'image/png' ? 'png' : 'jpg'));
            }
            formPost(form.action, formData, function(res) {
                button.prop('disabled', false);
                if (res.status == 200) {
                    showSuccessAlert('Success', res.message);
                    location.reload();
                } else {
                    showErrorAlert('Error', res.message);
                }
            }, 'show_input_error');
            setTimeout(function() {
                button.prop('disabled', false);
            }, 5000);
        });
    </script>
@endsection
