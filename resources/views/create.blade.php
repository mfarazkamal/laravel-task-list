@extends('layouts.app')

@section('title', 'Add Tasks')

@section('styles')
    <style>
        .error-message {
            color: red;
            font-size: 0, 8rem;
        }
    </style>
@endsection

@section('content')

    <form method="POST" action="{{ route('tasks.store') }}">
        @csrf
        <div class="mb-4">
            <label for="title">
                Title
            </label>
            <input type="text" id="title" name="title" value="{{ old('title') }}" @class([
                'border rounded p-2',
                '!border-red-500' => $errors->has('title')
            ])>
            @error('title')
                <p class="text-red-500">This field is required</p>
            @enderror

        </div>

        <div class="mb-4">
            <label for="description">Description</label>
            <textarea name="description" id="description" rows="5" @class([
                'border rounded p-2',
                '!border-red-500' => $errors->has('description')
            ])></textarea>
            @error('description')
                <p class="text-red-500">This field is required</p>
            @enderror

        </div>


        <div class="mb-4">
            <label for="long_description">Long Description</label>
            <textarea name="long_description" id="long_description" rows="10" @class([
                'border rounded p-2',
                '!border-red-500' => $errors->has('long_description')
            ])></textarea>
            @error('long_description')
                <p class="text-red-500">This field is required</p>
            @enderror
        </div>

        <div>
            <button type="submit" class="homeBtn">Submit</button>
        </div>
    </form>
@endsection