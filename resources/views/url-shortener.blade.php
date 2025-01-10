<!-- resources/views/shortener.blade.php -->
@extends('layouts.master')

@section('title', 'URL Shortener')

@section('content')
    <h1>URL Shortener</h1>

    @if (session('shortened'))
        <div class="alert alert-success">
            Shortened URL: <a href="{{ session('shortened') }}" target="_blank">{{ session('shortened') }}</a>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    {{-- <form action="/shorten" method="POST">
        @csrf
        <div class="mb-3">
            <label for="url" class="form-label">Enter URL to Shorten</label>
            <input type="text" class="form-control" id="url" name="url" placeholder="Enter your URL" required>
        </div>
        <button type="submit" class="btn btn-primary">Shorten URL</button>
    </form> --}}


    <form action="/shorten" method="POST">
        @csrf
        <div class="mb-3">
            <label for="url" class="form-label">Enter URL to Shorten</label>
            <input type="text" class="form-control" id="url" name="url" placeholder="Enter your URL" required>
        </div>
    
        <div class="mb-3" id="customLinkDiv" style="display: none;">
            <label for="customLink" class="form-label">Custom URL</label>
            <input type="text" class="form-control" id="customLink" name="customLink" placeholder="Enter your custom url">
        </div>

        <div class="row">
            <div class="col-md-2 mr-0">
                <button type="button" class="btn btn-secondary" id="customButton">Custom URL</button>
            </div>

            <div class="col-md-2 ">
                <button type="submit" class="btn btn-primary">Shorten URL</button>
            </div>
        </div>
       
    </form>
    
    <script>
        document.getElementById('customButton').addEventListener('click', function() {
            var customLinkDiv = document.getElementById('customLinkDiv');
            if (customLinkDiv.style.display === "none") {
                customLinkDiv.style.display = "block";
            } else {
                customLinkDiv.style.display = "none";
            }
        });
    </script>
    
@endsection
