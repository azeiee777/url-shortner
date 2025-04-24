@extends('layouts.master')

@section('title', 'tinyUrls - URL Shortener')
@section('styles')
    <style>
        .feature-box {
            border-radius: 8px;
            transition: all 0.3s ease;
            background: #fff;
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.1);
        }

        .feature-box:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.15);
        }

        .icon-wrapper {
            width: 80px;
            height: 80px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f8f9fa;
            border-radius: 50%;
        }

        .feature-icon {
            font-size: 2rem;
            color: #0d6efd;
        }

        .feature-box h4 {
            font-size: 1.2rem;
            margin-bottom: 0.5rem;
        }

        .feature-box p {
            color: #6c757d;
            font-size: 0.9rem;
            margin-bottom: 0;
        }
    </style>
@endsection

@section('content')

    <!-- link Section -->
    <div class="row">
        <div class="col-md-2"></div>
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Shorten Your URL</h5>
                </div>
                <div class="card-body">
                    
                     <!-- Display Validation Errors -->
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif


                    @if (session('shortened'))
                        <div class="alert alert-success d-flex justify-content-between align-items-center">
                            <!-- Shortened URL -->
                            <span>
                                Shortened URL:
                                <a href="{{ session('shortened') }}" target="_blank"
                                    id="shortened-url">{{ session('shortened') }}</a>
                            </span>

                            <!-- Copy Button -->
                            <button class="btn btn-secondary btn-sm" id="copy-btn">Copy</button>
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
        <div class="col-md-2"></div>

        <!-- Toast Container -->
        <div aria-live="polite" aria-atomic="true" class="position-fixed top-0 start-50 translate-middle-x p-5">
            <div id="toast" class="toast" style="min-width: 200px;">
                <div class="toast-header">
                    <strong class="me-auto">Success</strong>
                    {{-- <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button> --}}
                </div>
                <div class="toast-body">
                    Shortened URL copied to clipboard!
                </div>
            </div>
        </div>
    </div>
    
    
    <br><br><br><br><br>
    <!-- Features Section -->
    <div class="row">
        <div class="features-section">
            <div class="container">
                
                <div class="col-md-12">
                    <div class="row text-center">
                    
                        <div class="col-md-3 mb-4">
                            <div class="feature-box p-3">
                                <div class="icon-wrapper mb-3">
                                    <i class="fas fa-link feature-icon"></i>
                                </div>
                                <h4>Custom URLs</h4>
                                <p>Create memorable custom short links for your brand</p>
                            </div>
                        </div>
                        
                        <div class="col-md-3 mb-4">
                            <div class="feature-box p-3">
                                <div class="icon-wrapper mb-3">
                                    <i class="fas fa-bolt feature-icon"></i>
                                </div>
                                <h4>Lightning Fast</h4>
                                <p>Generate shortened URLs instantly with our optimized system</p>
                            </div>
                        </div>
        
                        <div class="col-md-3 mb-4">
                            <div class="feature-box p-3">
                                <div class="icon-wrapper mb-3">
                                    <i class="fas fa-shield-alt feature-icon"></i>
                                </div>
                                <h4>Secure</h4>
                                <p>All URLs are protected against malicious attacks</p>
                            </div>
                        </div>
        
                        <div class="col-md-3 mb-4">
                            <div class="feature-box p-3">
                                <div class="icon-wrapper mb-3">
                                    <i class="fas fa-chart-line feature-icon"></i>
                                </div>
                                <h4>Analytics</h4>
                                <p>Track clicks and visitor statistics for your shortened URLs</p>
                            </div>
                        </div>
                    
                    </div>
                </div>
               
                
            </div>
        </div>
    </div>
    
    

@endsection
@section('meta_description', 'About our fast and secure URL shortening service.')
@section('meta_keywords', 'about, tiny urls, url shortening')

@section('scripts')

    <script>
        $(document).ready(function() {
            // Toggle visibility of custom URL input div
            $('#customButton').click(function() {
                $('#customLinkDiv').toggle();
            });

            // Copy shortened URL to clipboard
            $('#copy-btn').click(function() {
                // Get the URL to copy
                var urlText = $('#shortened-url').attr('href'); // Use the href attribute for the URL

                // Create a temporary textarea element
                var tempTextArea = $('<textarea>');
                tempTextArea.val(urlText);
                $('body').append(tempTextArea);

                // Select and copy the text
                tempTextArea.select();
                document.execCommand('copy');

                // Remove the temporary textarea element
                tempTextArea.remove();

                // Show the toast notification
                var toastElement = $('#toast')[0];
                var toast = new bootstrap.Toast(toastElement, {
                    animation: true,
                    autohide: true,
                    delay: 2000
                });
                toast.show(); // Show the toast

                // Optionally, you can display a success message in the UI instead of the alert
            });
        });
    </script>

@endsection
