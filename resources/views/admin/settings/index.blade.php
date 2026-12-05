@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">{{ __('messages.site_settings') }}</h1>
    </div>



    <div class="card shadow mb-4">
        <div class="card-body">
            <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <ul class="nav nav-tabs mb-4" id="settingsTabs" role="tablist">
                    @foreach($settings as $group => $groupSettings)
                        <li class="nav-item">
                            <a class="nav-link {{ $loop->first ? 'active' : '' }}" 
                               id="{{ $group }}-tab" 
                               data-toggle="tab" 
                               href="#{{ $group }}" 
                               role="tab">
                                {{ __('messages.' . $group . '_settings') }}
                            </a>
                        </li>
                    @endforeach
                </ul>

                <div class="tab-content" id="settingsTabContent">
                    @foreach($settings as $group => $groupSettings)
                        <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}" 
                             id="{{ $group }}" 
                             role="tabpanel">
                            
                            <div class="row">
                                @foreach($groupSettings as $setting)
                                    <div class="col-md-6 mb-4">
                                        <div class="form-group">
                                            <label for="{{ $setting->key }}">{{ __('messages.' . $setting->key) }}</label>
                                            
                                            @switch($setting->type)
                                                @case('textarea')
                                                    <textarea class="form-control" 
                                                              id="{{ $setting->key }}" 
                                                              name="{{ $setting->key }}" 
                                                              rows="3">{{ old($setting->key, $setting->value) }}</textarea>
                                                    @break

                                                @case('file')
                                                    @if($setting->value)
                                                        <div class="mb-2">
                                                            <img src="{{ asset($setting->value) }}" 
                                                                 alt="{{ __('messages.' . $setting->key) }}" 
                                                                 class="img-thumbnail" 
                                                                 style="max-height: 100px;">
                                                        </div>
                                                    @endif
                                                    <input type="file" 
                                                           class="form-control-file" 
                                                           id="{{ $setting->key }}" 
                                                           name="{{ $setting->key }}">
                                                    @break

                                                @case('email')
                                                    <input type="email" 
                                                           class="form-control" 
                                                           id="{{ $setting->key }}" 
                                                           name="{{ $setting->key }}" 
                                                           value="{{ old($setting->key, $setting->value) }}">
                                                    @break

                                                @case('url')
                                                    <input type="url" 
                                                           class="form-control" 
                                                           id="{{ $setting->key }}" 
                                                           name="{{ $setting->key }}" 
                                                           value="{{ old($setting->key, $setting->value) }}">
                                                    @break

                                                @case('color')
                                                    <input type="color" 
                                                           class="form-control" 
                                                           id="{{ $setting->key }}" 
                                                           name="{{ $setting->key }}" 
                                                           value="{{ old($setting->key, $setting->value) }}">
                                                    @break

                                                    
                                                @default
                                                    <input type="text" 
                                                           class="form-control" 
                                                           id="{{ $setting->key }}" 
                                                           name="{{ $setting->key }}" 
                                                           value="{{ old($setting->key, $setting->value) }}">
                                            @endswitch
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> {{ __('messages.save_settings') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
    .nav-tabs .nav-link {
        color: #4e73df;
    }
    .nav-tabs .nav-link.active {
        color: #2e59d9;
        font-weight: bold;
    }
</style>
@endsection
