@extends('layouts.master')
@section('title', 'Free Link and QR Code Tools | TinyUrls')
@section('meta_description', 'Free tools for sharing links: QR code generator, WhatsApp link and QR maker, UTM builder, campaign links, greeting cards and celebration pages.')
@section('content')
<x-page-hero tone="ink" :who="['qr', 'share']" title="Free tools for sharing links" lead="Make a QR code, start WhatsApp chats, or tag a campaign properly."/>
<x-room tone="paper" class="snug">@include('partials.tool-tiles')</x-room>
<x-finale title="Every tool works better with a short link" lead="Shorten it first and you can count each scan and tap." label="Shorten a link"/>
@endsection
