<?php $page = 'form-basic-inputs'; ?>
@extends('layout.mainlayout')
@section('content')
    <section class="binduz-er-about-us-area pb-60">
        <div class=" container">
            <div class="row">
                <div class=" col-lg-12">
                    <div class="binduz-er-about-us-content">
                        <h4 class="binduz-er-title">{{ $privacyPolicy->privacy_policy_heading_one ?? '' }}</h4>
                        <p>
                            {!! $privacyPolicy->privacy_policy_description_one ?? '' !!}
                        </p>
                    </div>

                </div>

            </div>
        </div>
    </section>
@endsection
