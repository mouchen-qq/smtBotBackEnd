@extends('layouts.app')
@section('content')

<div class="main-content app-content">
    <div class="container-fluid">
        <!-- Page Header -->
        <div class="flex items-center justify-between page-header-breadcrumb flex-wrap gap-2">
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.admins.index') }}" class="ti-btn ti-btn-primary btn-wave me-0 waves-effect waves-light"> 
                    <i class="ri-arrow-go-forward-line leading-none"></i>
                </a>
                <h1 class="page-title font-medium text-lg mb-0">تعديل المشرف: {{ $item->name }}</h1>
            </div>
        </div>
        <!-- Page Header Close -->
        <!-- Start::row-1 -->
        <div class="grid grid-cols-12 gap-6">
            <div class="col-span-12">
                <div class="box">
                    <div class="box-body">
                        <form class="ti-validation" method="POST" id="ajax-form" action="{{ route('admin.admins.update',$item->id) }}">
                            @csrf
                            @method('PUT')
                            <div class="grid lg:grid-cols-2 gap-6">
                                <div class="">
                                    <label class="ti-form-label dark:text-defaulttextcolor/80 mb-0">الإسم الكامل<span class="text-danger">*</span></label>
                                    <input type="text" value="{{ $item->name }}" name="name" class="my-auto ti-form-input rounded-sm" />
                                </div>
                                <div class="">
                                    <label class="ti-form-label dark:text-defaulttextcolor/80 mb-0">الهاتف<span class="text-danger">*</span></label>
                                    <input type="number" value="{{ $item->phone }}" name="phone" class="hide_arrow_input my-auto ti-form-input rounded-sm" />
                                </div>
                                <div class="">
                                    <label class="ti-form-label dark:text-defaulttextcolor/80 mb-0">البريد الإلكتروني<span class="text-danger">*</span></label>
                                    <input type="text" value="{{ $item->email }}" name="email" class="my-auto ti-form-input rounded-sm" />
                                </div>
                                <div class="">
                                    <label class="ti-form-label dark:text-defaulttextcolor/80 mb-0">كلمة السر (إختياري)</label>
                                    <input type="text" name="password" class="my-auto ti-form-input rounded-sm" />
                                </div>
                            </div>
                            <div class="mt-5">
                                <button type="submit" class="ajax-form-btn ti-btn ti-btn-primary ti-custom-validate-btn">تعديل</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- End::row-1 -->
   
    </div>
</div>


@endsection