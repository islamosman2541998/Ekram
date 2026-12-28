@extends('admin.app')

@section('title', trans('attribute.show_attribute'))
@section('title_page', trans('attribute.show', ['name' => @$items->trans->where('locale',$current_lang)->first()?->title]) )
@section('content')

    <div class="container-fluid">

        <div class="row">
            <div class="row">
                <div class="col-12 m-3">
                    <div class="row mb-3 text-end">
                        <div>
                            <a href="{{ route('admin.eccommerce.attributes-set.index') }}"
                                class="btn btn-outline-primary waves-effect waves-light ml-3">@lang('button.cancel')</a>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-body">

                            <form action="{{ route('admin.eccommerce.attributes-set.update', $items->id) }}" method="post"
                                enctype="multipart/form-data">
                                @csrf
                                @method('put')
                                <div class="row">
                                    <div class="col-md-9">
                                        @foreach ($languages as $key => $locale)
                                            <div class="accordion mt-4 mb-4" id="accordionExample">
                                                <div class="accordion-item border rounded">
                                                    <h2 class="accordion-header" id="headingOne{{ $key }}">
                                                        <button class="accordion-button fw-medium" type="button"
                                                            data-bs-toggle="collapse"
                                                            data-bs-target="#collapseOne{{ $key }}"
                                                            aria-expanded="true"
                                                            aria-controls="collapseOne{{ $key }}">
                                                            {{ trans('lang.' . Locale::getDisplayName($locale)) }}
                                                        </button>
                                                    </h2>
                                                    <div id="collapseOne{{ $key }}"
                                                        class="accordion-collapse collapse show mt-3"
                                                        aria-labelledby="headingOne{{ $key }}"
                                                        data-bs-parent="#accordionExample">
                                                        <div class="accordion-body">



                                                            {{-- title ------------------------------------------------------------------------------------- --}}
                                                            <div class="row mb-3">
                                                                <label for="example-text-input"
                                                                    class="col-sm-2 col-form-label">{{ trans('admin.title_in') . trans('lang.' . Locale::getDisplayName($locale)) }}</label>
                                                                <div class="col-sm-10">
                                                                    <input class="form-control" type="text"
                                                                        name="{{ $locale }}[title]"
                                                                        value="{{ @$items->trans->where('locale', $locale)->first()?->title }}" disabled
                                                                        id="title{{ $key }}">
                                                                </div>
                                                                @if ($errors->has($locale . '.title'))
                                                                    <span
                                                                        class="missiong-spam">{{ $errors->first($locale . '.title') }}</span>
                                                                @endif
                                                            </div>

                                                            {{-- slug ------------------------------------------------------------------------------------- --}}
                                                            {{-- Start Slug --}}
                                                            <div class="row mb-3 slug-section">
                                                                <label for="example-text-input"
                                                                    class="col-sm-2 col-form-label">{{ trans('admin.slug_in') . trans('lang.' . Locale::getDisplayName($locale)) }}
                                                                </label>

                                                                <div class="col-sm-10">
                                                                    <input type="text" id="slug{{ $key }}" disabled
                                                                        name="{{ $locale }}[slug]"
                                                                        value="{{ @$items->trans->where('locale', $locale)->first()?->slug }}"class="form-control slug"
                                                                        required>
                                                                    @if ($errors->has($locale . '.slug'))
                                                                        <span
                                                                            class="missiong-spam">{{ $errors->first($locale . '.slug') }}</span>
                                                                    @endif
                                                                </div>
                                                                @include('admin.layouts.scriptSlug')
                                                                {{-- End Slug --}}
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                        @endforeach
                                    </div>
                                </div>
                        </div>


                        <div class="col-md-3">

                            <div class="accordion mt-4 mb-4" id="accordionExample">
                                <div class="accordion-item border rounded">
                                    <h2 class="accordion-header" id="headingOne">
                                        <button class="accordion-button fw-medium" type="button" data-bs-toggle="collapse"
                                            data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                            {{ trans('admin.settings') }}
                                        </button>
                                    </h2>
                                    <div id="collapseOne" class="accordion-collapse collapse show"
                                        aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                                        <div class="accordion-body">

                                            {{-- sort ------------------------------------------------------------------------------------- --}}
                                            <div class="col-12">
                                                <div class="row mb-3">
                                                    <label for="example-number-input"> @lang('categories.sort')</label>
                                                    <div class="col-12">
                                                        <input class="form-control" type="number" name="sort" disabled
                                                            value="{{ $items->sort }}">
                                                    </div>
                                                    @error('sort')
                                                        <span class="text-danger">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>
                                            {{-- parent Category ------------------------------------------------------------------------------------- --}}
                                            <div class="row mb-3 title-section">
                                                <label for="example-text-input"
                                                    class="col-sm-12 col-form-label">@lang('attribute.display_layout')</label>
                                                <div class="col-sm-12">
                                                    <select class="form-select form-select-sm" name="display_layout"
                                                        aria-label=".form-select-sm example">
                                                        <option value="" disabled>@lang('attribute.display_layout')</option>
                                                        @foreach (App\Enums\AttributesSetEnum::values() as $display_layout)
                                                            <option value="{{ $display_layout }}"
                                                                {{ $display_layout == $items->display_layout ? 'selected' : '' }}>
                                                                {{ $display_layout }}</option>
                                                        @endforeach
                                                    </select>

                                                </div>
                                            </div>



                                            {{-- Status ------------------------------------------------------------------------------------- --}}
                                            <div class="row col-12">
                                                <label class="col-md-6"
                                                    for="example-number-input">{{ trans('admin.status') }}</label>
                                                <div class="col-sm-6">
                                                    <input class="form-check form-switch" name="status" type="checkbox" disabled
                                                        id="switch3" switch="success"
                                                        {{ @$items->status == 1 ? 'checked' : '' }} value="1">
                                                    <label class="form-label" for="switch3"
                                                        data-on-label=" @lang('admin.yes') "
                                                        data-off-label=" @lang('admin.no')"></label>
                                                </div>
                                                @error('status')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                            {{-- feature ------------------------------------------------------------------------------------- --}}
                                            <div class="row col-12">
                                                <label class="col-md-6" for="example-number-input"
                                                    for="available">{{ trans('categories.feature') }}</label>
                                                <div class="col-sm-6">
                                                    <input class="form-check form-switch" name="feature" type="checkbox" disabled
                                                        id="switch1" switch="success"
                                                        {{ @$items->feature == 1 ? 'checked' : '' }} value="1">
                                                    <label class="form-label" for="switch1"
                                                        data-on-label=" @lang('admin.yes') "
                                                        data-off-label=" @lang('admin.no')"></label>
                                                    @error('feature')
                                                        <span class="text-danger">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>

                                            {{-- is_searchable ------------------------------------------------------------------------------------- --}}
                                            <div class="row col-12">
                                                <label class="col-md-6" for="example-number-input"
                                                    for="available">{{ trans('attribute.is_searchable') }}</label>
                                                <div class="col-sm-6">
                                                    <input class="form-check form-switch" name="is_searchable" disabled
                                                        type="checkbox" id="switch4" switch="success"
                                                        {{ @$items->is_searchable == 1 ? 'checked' : '' }} value="1">
                                                    <label class="form-label" for="switch4"
                                                        data-on-label=" @lang('admin.yes') "
                                                        data-off-label=" @lang('admin.no')"></label>
                                                    @error('is_searchable')
                                                        <span class="text-danger">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>

                        {{-- Butoooons ------------------------------------------------------------------------- --}}
                        <div class="row mb-3 text-end">
                            <div>
                                <a href="{{ route('admin.eccommerce.attributes-set.index') }}"
                                    class="btn btn-outline-primary waves-effect waves-light ml-3">@lang('button.cancel')</a>
                            </div>
                        </div>

                    </div>
                </div>




                </form>

            </div>
        </div>
    </div> <!-- end col -->
    </div>
    </div> <!-- end row-->

    </div> <!-- container-fluid -->

@endsection


@section('script')
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="{{ asset('site/js/ckeditor/ckeditor.js') }}"></script>
@endsection
