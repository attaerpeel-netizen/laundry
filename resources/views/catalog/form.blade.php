@extends('layouts.app')

@section('title', $title)
@section('section', $title)

@section('content')
    <div class="page-heading">
        <div><p class="eyebrow">DATA MASTER</p><h1>{{ $title }}</h1><p class="page-description">Isi informasi dengan benar untuk menjaga data tetap akurat.</p></div>
        <a class="button button-secondary" href="{{ route($routePrefix.'.index') }}">Kembali</a>
    </div>
    <section class="surface form-card">
        <form method="POST" action="{{ $record->exists ? route($routePrefix.'.update', $record) : route($routePrefix.'.store') }}" class="app-form">
            @csrf
            @if ($record->exists) @method('PUT') @endif
            <div class="form-grid">
                @foreach ($fields as $field)
                    @php($value = old($field['name'], $record->{$field['name']} ?? ''))
                    <div class="form-field {{ ($field['type'] ?? '') === 'textarea' ? 'field-wide' : '' }}">
                        <label for="{{ $field['name'] }}">{{ $field['label'] }} @if ($field['required'] ?? false)<span class="required-mark">*</span>@endif</label>
                        @if (($field['type'] ?? '') === 'textarea')
                            <textarea id="{{ $field['name'] }}" name="{{ $field['name'] }}" rows="4" @required($field['required'] ?? false)>{{ $value }}</textarea>
                        @else
                            <input id="{{ $field['name'] }}" type="{{ $field['type'] ?? 'text' }}" name="{{ $field['name'] }}" value="{{ $value }}" @if (isset($field['step'])) step="{{ $field['step'] }}" @endif @if (isset($field['min'])) min="{{ $field['min'] }}" @endif @required($field['required'] ?? false)>
                        @endif
                        @error($field['name'])<small class="field-error">{{ $message }}</small>@enderror
                    </div>
                @endforeach
            </div>
            <div class="form-actions"><a class="button button-secondary" href="{{ route($routePrefix.'.index') }}">Batal</a><button class="button button-primary" type="submit">Simpan data</button></div>
        </form>
    </section>
@endsection
