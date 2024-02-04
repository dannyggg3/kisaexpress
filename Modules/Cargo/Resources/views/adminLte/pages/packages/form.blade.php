@csrf


@php

     $userBranch = Modules\Cargo\Entities\Branch::where('user_id',auth()->user()->id)->first();
        $branch_id= null;
        if($userBranch){
            $branch_id= $userBranch->id;
        }else{
        $userStaff  = Modules\Cargo\Entities\Staff::where('user_id',auth()->user()->id)->first();
        if($userStaff){
            $branch_id= $userStaff->branch_id;
        }
        }


@endphp


<!--begin::Input group --  Full name -->
<div class="row mb-6">
    <!--begin::Label-->
    <label class="col-lg-4 col-form-label required fw-bold fs-6">{{ __('cargo::view.table.name') }}</label>
    <!--end::Label-->

    <!--begin::Input group-->
    <div class="col-lg-8 fv-row">
        <div class="input-group lang_container" id="lang_container_name">
            <select  @php   $branch_id != null? print 'readonly' : print ''; @endphp

            @endphp class="change_language form-control form-control-sm badge badge-light fw-bold py-4 px-3 mw-100px">
                <option value="{{ app()->getLocale() }}" data-flag="{{ Config::get('current_lang_image') }}" selected>
                    {{ get_current_lang()['name'] }}
                </option>
                @foreach (get_langauges_except_current() as $locale)
                    <option value="{{ $locale['code'] }}" data-flag="{{ $locale['icon'] }}">
                        {{ $locale['name'] }}
                    </option>
                @endforeach
            </select>
            <input @php   $branch_id != null? print 'readonly' : print ''; @endphp type="text" placeholder="{{ __('cargo::view.table.name') }}" name="name[{{ app()->getLocale() }}]"
                title="{{ app()->getLocale() }}"
                class="form-control section-title form-control-multilingual form-control-{{ app()->getLocale() }} @error('name.' . get_current_lang()['code']) is-invalid @enderror"
                value="{{ isset($model) && isset(json_decode($model->name, true)[app()->getLocale()]) ? json_decode($model->name, true)[app()->getLocale()] : '' }}">
            @foreach (get_langauges_except_current() as $locale)
                <input type="text" placeholder="{{ __('cargo::view.table.name') }}"
                    name="name[{{ $locale['code'] }}]" title="{{ $locale['code'] }}"
                    class="form-control section-title form-control-multilingual form-control-{{ $locale['code'] }} @error('name.' . get_current_lang()['code']) is-invalid @enderror  d-none"
                    value="{{ isset($model) && isset(json_decode($model->name, true)[$locale['code']]) ? json_decode($model->name, true)[$locale['code']] : '' }}">
            @endforeach
            @error('name.' . get_current_lang()['code'])
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>
    </div>
    <!--end::Input group-->
</div>
<!--end::Input group-->

<!--begin::Input group --  Cost -->
<div class="row mb-6">
    <!--begin::Label-->
    <label class="col-lg-4 col-form-label required fw-bold fs-6">Pais</label>
    <!--end::Label-->

    <!--begin::Input group-->
    <div class="col-lg-8 fv-row">
        <div class="input-group mb-4">
            <select @php   $branch_id != null? print 'readonly' : print ''; @endphp name="country_id" class="form-control form-control-lg @error('country_id') is-invalid @enderror">
                <option value="">Seleecione un pais</option>
                @foreach ($countries as $country)
                    <option value="{{ $country->id }}"
                        {{ old('country_id', isset($model) ? $model->country_id : '') == $country->id ? 'selected' : '' }}>
                        {{ $country->name }}
                    </option>
                @endforeach
            </select>
            @error('country_id')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>
    </div>
    <!--end::Input group-->
</div>
<!--end::Input group-->

<!--begin::Input group --  Cost -->
<div class="row mb-6">
    <!--begin::Label-->
    <label class="col-lg-4 col-form-label required fw-bold fs-6">Por libra</label>
    <!--end::Label-->

    <!--begin::Input group-->
    <div class="col-lg-8 fv-row">
        <div class="input-group mb-4">
            <input @php   $branch_id != null? print 'readonly' : print ''; @endphp type="number" min="0" name="cost"
                class="form-control form-control-lg @error('cost') is-invalid @enderror"
                placeholder="{{ __('cargo::view.table.cost') }}"
                step="0.01"
                value="{{ old('cost', isset($model) ? $model->cost : 0) }}" />
            @error('cost')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>
    </div>
    <!--end::Input group-->
</div>
<!--end::Input group-->


@if ($branch_id != null)
    <!--begin::Input group --  Cost -->
    <div class="row mb-6">
        <!--begin::Label-->
        <label class="col-lg-4 col-form-label required fw-bold fs-6">Por libra agencia</label>
        <!--end::Label-->

        <!--begin::Input group-->
        <div class="col-lg-8 fv-row">
            <div class="input-group mb-4">
                <input type="number" min="0" name="price_agencia"
                    class="form-control form-control-lg @error('price_agencia') is-invalid @enderror"
                    placeholder="{{ __('cargo::view.table.price_agencia') }}"
                    step="0.01"
                    value="{{ old('price_agencia', isset($model) ? $model->price_agencia : 0) }}" />

            </div>
        </div>
        <!--end::Input group-->
    </div>
    <!--end::Input group-->

@endif




<!--begin::Input group --  Mínimo de libras -->
<div class="row mb-6">
    <!--begin::Label-->
    <label class="col-lg-4 col-form-label required fw-bold fs-6">Mínimo de libras</label>
    <!--end::Label-->

    <!--begin::Input group-->
    <div class="col-lg-8 fv-row">
        <div class="input-group mb-4">
            <input @php   $branch_id != null? print 'readonly' : print ''; @endphp type="number" min="0" name="min_pound"
                class="form-control form-control-lg @error('min_pound') is-invalid @enderror"
                placeholder="{{ __('cargo::view.table.min_pound') }}"
                value="{{ old('min_pound', isset($model) ? $model->min_pound : 0) }}" />
            @error('min_pound')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>
    </div>
    <!--end::Input group-->
</div>
<!--end::Input group-->

<!--begin::Input group --  Corte de guía -->
<div class="row mb-6">
    <!--begin::Label-->
    <label class="col-lg-4 col-form-label required fw-bold fs-6">Corte de guía</label>
    <!--end::Label-->

    <!--begin::Input group-->
    <div class="col-lg-8 fv-row">
        <div class="input-group mb-4">
            <input @php   $branch_id != null? print 'readonly' : print ''; @endphp type="number" min="0" name="guide_cut"
                class="form-control form-control-lg @error('guide_cut') is-invalid @enderror"
                placeholder="{{ __('cargo::view.table.guide_cut') }}"
                step="0.01"
                value="{{ old('guide_cut', isset($model) ? $model->guide_cut : 0) }}" />
            @error('guide_cut')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>
    </div>
    <!--end::Input group-->
</div>
<!--end::Input group-->

<!--begin::Input group --  % IVA -->
<div class="row mb-6">
    <!--begin::Label-->
    <label class="col-lg-4 col-form-label required fw-bold fs-6">% IVA</label>
    <!--end::Label-->

    <!--begin::Input group-->
    <div class="col-lg-8 fv-row">
        <div class="input-group mb-4">
            <input @php   $branch_id != null? print 'readonly' : print ''; @endphp type="number" min="0" name="iva_por"
                class="form-control form-control-lg @error('iva_por') is-invalid @enderror"
                placeholder="{{ __('cargo::view.table.iva_por') }}"
                step="0.01"
                value="{{ old('iva_por', isset($model) ? $model->iva_por : 0) }}" />
            @error('iva_por')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>
    </div>
    <!--end::Input group-->
</div>
<!--end::Input group-->

<!--begin::Input group --  % SEGURO -->
<div class="row mb-6">
    <!--begin::Label-->
    <label class="col-lg-4 col-form-label required fw-bold fs-6">% SEGURO</label>
    <!--end::Label-->

    <!--begin::Input group-->
    <div class="col-lg-8 fv-row">
        <div class="input-group mb-4">
            <input @php   $branch_id != null? print 'readonly' : print ''; @endphp type="number" min="0" name="seguro_por"
                class="form-control form-control-lg @error('seguro_por') is-invalid @enderror"
                placeholder="{{ __('cargo::view.table.seguro_por') }}"
                step="0.01"
                value="{{ old('seguro_por', isset($model) ? $model->seguro_por : 0) }}" />
            @error('seguro_por')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>
    </div>
    <!--end::Input group-->
</div>
<!--end::Input group-->


<!--begin::Input group --  Cargo domicilio fijo -->
<div class="row mb-6">
    <!--begin::Label-->
    <label class="col-lg-4 col-form-label required fw-bold fs-6">Cargo domicilio fijo</label>
    <!--end::Label-->

    <!--begin::Input group-->
    <div class="col-lg-8 fv-row">
        <div class="input-group mb-4">
            <input @php   $branch_id != null? print 'readonly' : print ''; @endphp type="number" min="0" name="cargo_domicilio_fijo"
                class="form-control form-control-lg @error('cargo_domicilio_fijo') is-invalid @enderror"
                placeholder="{{ __('cargo::view.table.cargo_domicilio_fijo') }}"
                step="0.01"
                value="{{ old('cargo_domicilio_fijo', isset($model) ? $model->cargo_domicilio_fijo : 0) }}" />
            @error('cargo_domicilio_fijo')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>
    </div>
    <!--end::Input group-->
</div>
<!--end::Input group-->

<!--begin::Input group --  Impuestos fijos -->
<div class="row mb-6">
    <!--begin::Label-->
    <label class="col-lg-4 col-form-label required fw-bold fs-6">Impuestos fijos</label>
    <!--end::Label-->

    <!--begin::Input group-->
    <div class="col-lg-8 fv-row">
        <div class="input-group mb-4">
            <input @php   $branch_id != null? print 'readonly' : print ''; @endphp type="number" min="0" name="impuestos_fijos"
                class="form-control form-control-lg @error('impuestos_fijos') is-invalid @enderror"
                placeholder="{{ __('cargo::view.table.impuestos_fijos') }}"
                step="0.01"
                value="{{ old('impuestos_fijos', isset($model) ? $model->impuestos_fijos : 0) }}" />
            @error('impuestos_fijos')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>
    </div>
    <!--end::Input group-->
</div>
<!--end::Input group-->


<!--begin::Input group --  Otros cargos -->
<div class="row mb-6">
    <!--begin::Label-->
    <label class="col-lg-4 col-form-label required fw-bold fs-6">Otros cargos</label>
    <!--end::Label-->

    <!--begin::Input group-->
    <div class="col-lg-8 fv-row">
        <div class="input-group mb-4">
            <input @php   $branch_id != null? print 'readonly' : print ''; @endphp type="number" min="0" name="otros_cargos"
                class="form-control form-control-lg @error('otros_cargos') is-invalid @enderror"
                placeholder="{{ __('cargo::view.table.otros_cargos') }}"
                step="0.01"
                value="{{ old('otros_cargos', isset($model) ? $model->otros_cargos : 0) }}" />
            @error('otros_cargos')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>
    </div>
    <!--end::Input group-->
</div>
<!--end::Input group-->


<!--begin::Input group --  % Descuento -->
<div class="row mb-6">
    <!--begin::Label-->
    <label class="col-lg-4 col-form-label required fw-bold fs-6">% Descuento</label>
    <!--end::Label-->

    <!--begin::Input group-->
    <div class="col-lg-8 fv-row">
        <div class="input-group mb-4">
            <input @php   $branch_id != null? print 'readonly' : print ''; @endphp type="number" min="0" name="descuento_por"
                class="form-control form-control-lg @error('descuento_por') is-invalid @enderror"
                placeholder="{{ __('cargo::view.table.descuento_por') }}"
                step="0.01"
                value="{{ old('descuento_por', isset($model) ? $model->descuento_por : 0) }}" />
            @error('descuento_por')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>
    </div>
    <!--end::Input group-->
</div>
<!--end::Input group-->
