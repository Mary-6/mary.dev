@extends('layouts.admin')
@section('content')
<div class="top"><h1>{{ $item->exists ? 'Edit' : 'Add' }} {{ $config['label'] }}</h1><a class="small neutral" href="{{ route('admin.resource.index',$resource) }}">Back</a></div>
<form class="card" method="post" enctype="multipart/form-data" action="{{ $item->exists ? route('admin.resource.update',[$resource,$item->id]) : route('admin.resource.store',$resource) }}">
@csrf @if($item->exists)@method('put')@endif
@foreach($config['fields'] as $name=>$field)
    <div class="field">
        @if($field['type']==='checkbox')
            <label><input style="width:auto" type="checkbox" name="{{ $name }}" value="1" @checked(old($name,$item->{$name} ?? false))> {{ $field['label'] }}</label>
        @else
            <label>{{ $field['label'] }}</label>
            @if($field['type']==='textarea')<textarea name="{{ $name }}">{{ old($name,$item->{$name} ?? '') }}</textarea>
            @elseif($field['type']==='select')<select name="{{ $name }}">@foreach($field['options'] as $value=>$label)<option value="{{ $value }}" @selected(old($name,$item->{$name} ?? '')===$value)>{{ $label }}</option>@endforeach</select>
            @elseif($field['type']==='file')<input type="file" name="{{ $name }}" accept="image/*">
            @else<input type="{{ $field['type'] }}" name="{{ $name }}" value="{{ old($name,$item->{$name} ?? '') }}">@endif
        @endif
        @error($name)<div class="error">{{ $message }}</div>@enderror
    </div>
@endforeach
<button class="btn" type="submit">Save</button>
</form>
@endsection
