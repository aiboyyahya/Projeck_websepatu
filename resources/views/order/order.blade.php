@extends('layouts.app')

@section('title','Halaman Order')

@section('contect')
    <body>
        <div class="relative flex flex-col w-full max-w-[640px] min-h-screen gap-5 mx-auto bg-[#F5F5F0]">
            <div id="top-bar" class="flex justify-between items-center px-4 mt-[60px]">
                 <a href="{{ route('front.details', ['shoe' => $shoe->slug]) }}">
                    <img src="{{asset('assets/images/icons/back.svg')}}" class="w-10 h-10" alt="icon">
                </a>
                <p class="font-bold text-lg leading-[27px]">Booking</p>
                <div class="dummy-btn w-10"></div>
            </div>
            @livewire('order-form', ['shoe' => $shoe, 'orderData' => $orderData])

        </div>
    </body>
@endsection