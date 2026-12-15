@extends('layouts.master')
@section('title', 'Free Link and QR Code Tools | TinyUrls')
@section('meta_description', 'Free tools for sharing links: QR code generator, WhatsApp link and QR maker, UTM builder, campaign links and celebration pages.')
@section('content')
<div class="container"><div class="page-intro"><h1>Free tools for sharing links</h1><p>Make a QR code, start WhatsApp chats, or tag a campaign properly.</p></div><div style="padding-bottom:70px">@include('partials.tool-tiles')</div></div>
@endsection
