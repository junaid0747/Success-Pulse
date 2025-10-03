<?php $page = 'form-basic-inputs'; ?>
@extends('layout.mainlayout')
@section('content')
    <div class="container mt-5">
        <h2 class="text-center">Frequently Asked Questions</h2>

        <div class="faq-section mt-5 mb-5">
            <!-- Question 1 -->
            @foreach ($courseFaqs as $faqs)
            <div class="faq-item">
                <button class="faq-question" data-bs-toggle="collapse" data-bs-target="#faq1">
                   {{ $faqs->question ?? ' What is Laravel?' }}
                    <span>+</span>
                </button>
                <div id="faq1" class="collapse">
                    <p class="p-3">{{ $faqs->answer ?? 'Laravel is a PHP framework used for web application development.' }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>



@endsection
