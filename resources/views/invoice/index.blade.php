@extends('layouts.invoice.master')
@section('title', 'KAZIBUFAST NETWORKS | Invoice')

@section('styles')
    <style>
        .text-white {
            color: white !important;
        }
    </style>
@endsection

@section('content')

    @include('layouts.invoice.header')

    <div class="w-100 d-flex flex-column flex-md-row align-items-stretch">
        @include('layouts.invoice.billing.index', ['billing' => $billing, 'subscription' => $subscription])
        @include('layouts.invoice.invoice.index', ['url' => $url])
        @include('layouts.invoice.modal.invoice', ['url' => $url])
    </div>

    @include('layouts.invoice.footer')
@endsection

@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const showModalBtn = document.getElementById('showModalBtn');
            const modal = document.getElementById('modal-background');
            const closeModalBtn = document.getElementById('closeModalBtn');
            
            showModalBtn.addEventListener('click', function () {
                modal.removeAttribute('hidden');
            });

            closeModalBtn.addEventListener('click', function () {
                modal.setAttribute('hidden', true);
            });
        });
    </script>
@endsection