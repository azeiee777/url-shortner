<!-- resources/views/shortener.blade.php -->
@extends('layouts.master')

@section('title', 'URL Shortener')
@section('styles')
@endsection

@section('content')

    <div class="row">
        <div class="col-md-2">
        </div>
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Shorten Your URL</h5>
                </div>
                <div class="card-body">

                    @if (session('shortened'))
                        <div class="alert alert-success d-flex justify-content-between align-items-center">
                            <!-- Shortened URL -->
                            <span>
                                Shortened URL:
                                <a href="{{ session('shortened') }}" target="_blank"
                                    id="shortened-url">{{ session('shortened') }}</a>
                            </span>

                            <!-- Copy Button -->
                            <button class="btn btn-secondary btn-sm" id="copy-btn"
                                data-clipboard-target="#shortened-url">Copy</button>
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif

                    <form action="/shorten" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="url" class="form-label">Enter URL to Shorten</label>
                            <input type="text" class="form-control" id="url" name="url"
                                placeholder="Enter your URL" required>
                        </div>

                        <div class="mb-3" id="customLinkDiv" style="display: none;">
                            <label for="customLink" class="form-label">Custom URL</label>
                            <input type="text" class="form-control" id="customLink" name="customLink"
                                placeholder="Enter your custom url">
                        </div>

                        <div class="row">
                            <div class="col-md-3">
                                <button type="button" class="btn btn-secondary" id="customButton">Custom URL</button>
                            </div>

                            <div class="col-md-3">
                                <button type="submit" class="btn btn-primary">Shorten URL</button>
                            </div>
                        </div>
                    </form>

                </div>
            </div>

        </div>
        <div class="col-md-2">
        </div>

        <!-- Toast Container -->
        <div aria-live="polite" aria-atomic="true" class="position-fixed bottom-0 end-0 p-3">
            <div id="toast" class="toast" style="display: none; min-width: 250px;">
                <div class="toast-header">
                    <strong class="me-auto">Success</strong>
                    <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
                <div class="toast-body">
                    Shortened URL copied to clipboard!
                </div>
            </div>
        </div>

    </div>

    <script>
        document.getElementById('customButton').addEventListener('click', function() {
            var customLinkDiv = document.getElementById('customLinkDiv');
            if (customLinkDiv.style.display === "none") {
                customLinkDiv.style.display = "block";
            } else {
                customLinkDiv.style.display = "none";
            }
        });

        document.getElementById('copy-btn').addEventListener('click', function() {
            // Get the URL text
            var urlText = document.getElementById('shortened-url').textContent;

            // Create a temporary textarea element
            var tempTextArea = document.createElement('textarea');
            tempTextArea.value = urlText;
            document.body.appendChild(tempTextArea);

            // Select and copy the text
            tempTextArea.select();
            document.execCommand('copy');

            // Remove the temporary textarea element
            document.body.removeChild(tempTextArea);
            alert('Shortened URL copied to clipboard!');
            // Show the toast notification
            var toast = new bootstrap.Toast(document.getElementById('toast'));
            toast.show();
        });
        
    </script>

@endsection

@section('scripts')

@endsection
