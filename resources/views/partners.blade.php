@extends('layouts.app')

@section('content')
@php
$title = 'Đối tác - Khách hàng - CÔNG TY TNHH MỘT THÀNH VIÊN THÀNH PHÚ TG';
$partners = [
'Fuji Bắc Giang',
'Coma18',
'Vinaco',
'An Phát',
'Up Shine Lighting',
'BOVIET',
'CDC LEASING',
'Nhiều nhà thầu và chủ đầu tư khác',
];
@endphp

<section class="relative w-full h-[35vh] min-h-[300px] bg-[#003366] overflow-hidden">
    <img src="{{ asset('images/banner.jpg') }}" alt="Đối tác" class="absolute inset-0 w-full h-full object-cover opacity-30 animate-slow-zoom">
    <div class="absolute inset-0 bg-gradient-to-t from-[#003366] to-transparent"></div>
    <div class="relative max-w-7xl mx-auto px-4 h-full flex flex-col justify-center items-center text-center pt-10">
        <p class="text-[#E27121] font-bold tracking-[0.3em] uppercase mb-4 border-b-2 border-[#E27121] inline-block pb-1">Mạng lưới hợp tác</p>
        <h1 class="text-4xl md:text-5xl font-black text-white uppercase tracking-widest leading-tight">Đối tác - Khách hàng</h1>
    </div>
</section>

<section class="mx-auto w-full max-w-7xl px-5 py-12">
    <div class="text-center max-w-3xl mx-auto mb-12">
        <p class="text-gray-600 text-lg">
            Thành Phú TG đồng hành cùng các chủ đầu tư, nhà thầu xây dựng và đơn vị sản xuất trong các dự án hạ tầng,
            công nghiệp và dân dụng. Chúng tôi cam kết cung cấp dữ liệu khảo sát, thí nghiệm và kiểm định chính xác để hỗ trợ
            ra quyết định kỹ thuật an toàn, hiệu quả.
        </p>
        <div class="w-24 h-1 bg-[#E27121] mx-auto mt-6"></div>
    </div>

    <div class="mt-10 grid gap-5 md:grid-cols-2 lg:grid-cols-4">
        @foreach ($partners as $partner)
        <div class="rounded-2xl border border-black/10 bg-white p-5 text-center shadow-soft">
            <p class="font-semibold">{{ $partner }}</p>
        </div>
        @endforeach
    </div>

    <div class="mt-12 rounded-3xl border border-black/10 bg-stone p-6">
        <h2 class="text-2xl font-display">Bạn cần xác minh năng lực trước khi hợp tác?</h2>
        <p class="mt-3 text-black/70">
            Chúng tôi sẵn sàng cung cấp hồ sơ năng lực, phạm vi chứng chỉ LAS-XD 1412, thiết bị hiện có và danh mục dự án
            tương đồng theo yêu cầu của gói thầu.
        </p>
        <a href="/lien-he" class="mt-5 inline-flex items-center justify-center rounded-full bg-brand px-6 py-3 text-white font-semibold">
            Liên hệ nhận hồ sơ năng lực
        </a>
    </div>
</section>
@endsection