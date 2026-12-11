@extends('layouts.app')

@section('content')

<div class="container mt-5">
    <div class="card border-0 shadow-sm mx-auto text-center" style="max-width:600px;">

        <div class="card-header py-3" style="background:#D7C2AE; color:#29231F;">
            <h4 class="mb-0">Contact Admin</h4>
        </div>

        <div class="card-body p-4">
            <p style="color:#29231F;">
                Ada pertanyaan atau keluhan? Hubungi admin melalui WhatsApp.
            </p>

            <a href="https://wa.me/6285719991893?text=Halo%20Admin%20BookStore"
               target="_blank"
               class="btn text-white"
               style="background:#795548;">
                💬 Chat Admin via WhatsApp
            </a>
        </div>

    </div>
</div>

@endsection
