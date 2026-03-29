@extends('layouts.app')

@php

    // Dữ liệu Dự án tiêu biểu
    $featuredProjects = \App\Models\Project::latest()->limit(4)->get();
@endphp

@section('content')

    {{-- 1. HERO BANNER (Clean & Corporate) --}}
    <section class="relative w-full min-h-[75vh] flex items-center bg-[#003b73] py-20 overflow-hidden">
        {{-- Background mờ nhẹ cho có chiều sâu, không làm rối chữ --}}
        <div class="absolute inset-0 z-0 bg-[url('/images/banner-bg.jpg')] opacity-10 bg-cover bg-center mix-blend-overlay">
        </div>

        <div class="relative z-10 max-w-7xl mx-auto px-4 w-full">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">

                {{-- CỘT TRÁI: TEXT & BUTTONS --}}
                <div class="lg:col-span-6 text-left space-y-6">
                    <span class="text-white/70 font-bold uppercase tracking-[0.2em] text-[13px] block mb-2 border-l-2 border-[#E27121] pl-3">
                        CÔNG TY TNHH MỘT THÀNH VIÊN THÀNH PHÚ TG
                    </span>

                    {{-- Dòng kẻ ngang trang trí --}}
                    <div class="w-20 h-1 bg-[#00a2e8]"></div>

                    <p class="text-lg md:text-xl font-bold text-white uppercase tracking-wide leading-snug">
                        <span class="text-[#E27121]">PHÒNG THÍ NGHIỆM LAS-XD1412</span>
                    </p>

                    {{-- SLOGAN 3 DÒNG --}}
                    <div class="space-y-3" role="heading" aria-level="1">

                        <div class="flex items-center gap-4 pl-4 border-l-4 border-white/60">
                            <span
                                class="text-4xl md:text-5xl lg:text-[58px] font-black uppercase tracking-tight text-white drop-shadow-md leading-none">
                                UY TÍN
                            </span>
                        </div>

                        <div class="flex items-center gap-4 pl-4 border-l-4 border-[#E27121]">
                            <span
                                class="text-4xl md:text-5xl lg:text-[58px] font-black uppercase tracking-tight text-[#E27121] drop-shadow-md leading-none">
                                CHẤT LƯỢNG
                            </span>
                        </div>

                        <div class="flex items-center gap-4 pl-4 border-l-4 border-[#00a2e8]">
                            <span
                                class="text-4xl md:text-5xl lg:text-[58px] font-black uppercase tracking-tight text-[#00a2e8] drop-shadow-md leading-none">
                                BỀN VỮNG
                            </span>
                        </div>

                    </div>

                    {{-- Accent bar 3 màu --}}
                    <div class="flex items-center gap-1 pt-2">
                        <div class="h-[3px] w-10 bg-white rounded-full"></div>
                        <div class="h-[3px] w-10 bg-[#E27121] rounded-full"></div>
                        <div class="h-[3px] w-10 bg-[#00a2e8] rounded-full"></div>
                    </div>

                    <p class="text-base text-gray-300 max-w-md leading-relaxed">
                        Đơn vị tư vấn, khảo sát và xử lý nền móng công trình hàng đầu tại Tiền Giang.
                    </p>

                    <div class="flex flex-wrap gap-4 pt-4">
                        <a href="/du-an"
                            class="border border-[#00a2e8] text-[#00a2e8] hover:bg-[#00a2e8] hover:text-white font-bold uppercase py-3 px-8 text-sm transition-colors duration-300">
                            KHÁM PHÁ DỰ ÁN
                        </a>
                        <a href="/lien-he"
                            class="border border-white text-white hover:bg-white hover:text-[#003b73] font-bold uppercase py-3 px-8 text-sm transition-colors duration-300">
                            LIÊN HỆ TƯ VẤN
                        </a>
                    </div>
                </div>

                {{-- CỘT PHẢI: 2 CHỨNG CHỈ --}}
                <div class="lg:col-span-6 flex justify-center lg:justify-end gap-6 relative">
                    {{-- Ô 1: CHỨNG CHỈ 1 --}}
                    <div
                        class="w-1/2 max-w-[280px] bg-white p-2 shadow-2xl hover:-translate-y-2 transition-transform duration-500">
                        <img src="{{ asset('images/0.png') }}" alt="Chứng chỉ 1"
                            class="w-full h-auto object-contain border border-gray-100">
                    </div>

                    {{-- Ô 2: CHỨNG CHỈ 2 --}}
                    <div
                        class="w-1/2 max-w-[280px] bg-white p-2 shadow-2xl hover:-translate-y-2 transition-transform duration-500">
                        <img src="{{ asset('images/01.png') }}" alt="Chứng chỉ 2"
                            class="w-full h-auto object-contain border border-gray-100">
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 2. GIỚI THIỆU TRUNG TÂM --}}
    <section class="py-24 bg-white">
        <div class="mx-auto max-w-7xl px-4">
            <div class="flex flex-col lg:flex-row gap-16 items-center">
                {{-- Ảnh Giới thiệu --}}
                <div class="w-full lg:w-5/12">
                    <img src="{{ asset('images/03.png') }}" class="w-full h-auto shadow-lg" alt="Văn phòng trung tâm">
                </div>

                {{-- Nội dung Giới thiệu --}}
                <div class="w-full lg:w-7/12 space-y-6">
                    <h2 class="text-[#0088cc] text-2xl md:text-3xl font-extrabold uppercase leading-tight mb-6">
                        PHÒNG THÍ NGHIỆM LAS-XD 1412
                    </h2>
                    <div class="text-gray-600 text-[15px] leading-relaxed space-y-4">
                        <p>Công Ty TNHH Một Thành Viên Thành Phú TG được thành lập ngày 22/5/2014 theo Giấy Chứng Nhận Đăng
                            Ký Kinh Doanh do Sở Kế Hoạch Và Đầu Tư tỉnh Tiền Giang cấp. Trụ sở chính tại số 148A Đoàn Thị
                            Nghiệp, phường Đạo Thạnh, tỉnh Đồng Tháp.</p>
                        <p>Công ty cung cấp đầy đủ các dịch vụ tư vấn và kỹ thuật xây dựng — từ khảo sát địa chất, thiết kế
                            kiến trúc, kết cấu, điện, hạ tầng kỹ thuật, đến thí nghiệm vật liệu và kiểm định chất lượng công
                            trình xây dựng.</p>
                        <p class="font-semibold text-gray-800 italic">
                            Mã số thuế: 1201471949 &nbsp;|&nbsp; ĐT: 0273.6250339 - 0977716678
                        </p>
                    </div>
                    <div class="pt-4">
                        <a href="/gioi-thieu"
                            class="inline-block px-8 py-2.5 border border-[#0088cc] text-[#0088cc] font-semibold text-sm hover:bg-[#0088cc] hover:text-white transition-colors duration-300 rounded-sm">
                            Xem Thêm <i class="fa-solid fa-angle-right ml-2"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 3. DỊCH VỤ (Layout Equal Height Cards) --}}
    <section class="py-24 bg-[#f8fafc]">
        <div class="mx-auto max-w-7xl px-4">
            {{-- Tiêu đề Section --}}
            <div class="text-center mb-16">
                <h2 class="text-3xl font-black text-[#0088cc] uppercase tracking-wide">DỊCH VỤ</h2>
                <div class="w-16 h-1 bg-[#0088cc] mx-auto mt-4"></div>
            </div>

            {{-- Grid Cards --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                @forelse($servicesHome as $service)
                    <div
                        class="bg-white border border-gray-100 flex flex-col h-full shadow-sm hover:shadow-xl transition-all duration-300 group">
                        {{-- Ảnh dịch vụ --}}
                        <div class="h-48 w-full overflow-hidden">
                            @php
                                $img = $service->image;
                                $path = (str_starts_with($img ?? '', 'http') || str_contains($img ?? '', 'images/'))
                                    ? asset($img)
                                    : asset('images/' . $img);
                            @endphp
                            <img src="{{ $service->image ? $path : asset('images/banner.jpg') }}" alt="{{ $service->title }}"
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                        </div>
                        {{-- Nội dung dịch vụ --}}
                        <div class="p-8 flex flex-col flex-grow items-center text-center">
                            <h3 class="text-[17px] font-bold text-[#003b73] mb-3 uppercase">{{ $service->title }}</h3>
                            <p class="text-[13px] text-gray-500 line-clamp-3 mb-6 leading-relaxed">
                                {{ Str::limit($service->summary, 80) }}
                            </p>

                            {{-- Nút Xem chi tiết (luôn ép xuống đáy nhờ flex-grow của thẻ cha) --}}
                            <div class="mt-auto">
                                <a href="{{ route('services.show', $service->slug) }}"
                                    class="inline-block px-6 py-2 border border-[#00a2e8] text-[#00a2e8] text-[13px] font-semibold hover:bg-[#00a2e8] hover:text-white transition-colors duration-300">
                                    Xem Chi Tiết
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center text-gray-500 italic py-8">Đang cập nhật dịch vụ...</div>
                @endforelse
            </div>

            <div class="text-center mt-12">
                <a href="/dich-vu"
                    class="inline-block px-10 py-3 border border-[#0088cc] text-[#0088cc] font-bold text-sm hover:bg-[#0088cc] hover:text-white transition-colors duration-300">
                    Xem Tất Cả Dịch Vụ
                </a>
            </div>
        </div>
    </section>

    {{-- 4. VĂN PHÒNG HÀ NỘI --}}
    <section class="py-24 bg-white">
        <div class="mx-auto max-w-7xl px-4">
            <div class="flex flex-col md:flex-row gap-16 items-center">
                <div class="w-full md:w-5/12 space-y-8 pl-0 md:pl-8">
                    <div>
                        <h3 class="text-2xl font-black text-[#0088cc] uppercase tracking-wide">VĂN PHÒNG CÔNG TY TẠI
                            ĐỒNG THÁP</h3>
                        <div class="w-16 h-1 bg-[#0088cc] mt-4"></div>
                    </div>

                    <div class="space-y-6 text-[15px] text-gray-700">
                        <div class="flex items-start gap-4">
                            <i class="fa-solid fa-map-location-dot text-2xl text-[#00a2e8] mt-1"></i>
                            <div>
                                <p class="font-bold text-[#003b73]">Địa chỉ</p>
                                <p class="text-gray-600 mt-1">148A Đoàn Thị Nghiệp, phường Đạo Thạnh, tỉnh Đồng Tháp.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4">
                            <i class="fa-solid fa-phone-volume text-2xl text-[#00a2e8] mt-1"></i>
                            <div>
                                <p class="font-bold text-[#003b73]">Số điện thoại</p>
                                <p class="text-gray-600 mt-1">0273.6250339 - Hotline: 0977.716678</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="w-full md:w-7/12">
                    <img src="{{ asset('images/Group-635707.png') }}" alt="Bản đồ Việt Nam"
                        class="w-full max-w-lg mx-auto object-contain">
                </div>
            </div>
        </div>
    </section>

    {{-- 5. DỰ ÁN --}}
    <section class="py-24 bg-[#f8fafc] border-t border-gray-100">
        <div class="mx-auto max-w-7xl px-4">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-black text-[#0088cc] uppercase tracking-wide">DỰ ÁN</h2>
                <div class="w-16 h-1 bg-[#0088cc] mx-auto mt-4"></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                @forelse($featuredProjects as $project)
                    <div
                        class="bg-white border border-gray-100 flex flex-col h-full shadow-sm hover:shadow-xl transition-all duration-300 group">
                        <div class="h-48 w-full overflow-hidden border-b border-gray-100">
                            <img src="{{ asset('images/' . $project->image) }}" alt="{{ $project->title }}"
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                        </div>
                        <div class="p-8 flex flex-col flex-grow items-center text-center">
                            <h3 class="text-[15px] font-bold text-[#003b73] mb-2 uppercase leading-snug line-clamp-2">
                                {{ $project->title }}
                            </h3>
                            <p class="text-[12px] text-gray-400 mb-6 tracking-widest">
                                {{ $project->created_at->format('d/m/Y') }}
                            </p>

                            <div class="mt-auto">
                                <a href="{{ route('projects.show', $project->slug) }}"
                                    class="inline-block px-6 py-2 border border-[#00a2e8] text-[#00a2e8] text-[13px] font-semibold hover:bg-[#00a2e8] hover:text-white transition-colors duration-300">
                                    Xem Chi Tiết
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center text-gray-500 italic py-8">Đang cập nhật dự án...</div>
                @endforelse
            </div>

            <div class="text-center mt-12">
                <a href="/du-an"
                    class="inline-block px-10 py-3 border border-[#0088cc] text-[#0088cc] font-bold text-sm hover:bg-[#0088cc] hover:text-white transition-colors duration-300">
                    Xem Tất Cả Dự Án
                </a>
            </div>
        </div>
    </section>
@endsection