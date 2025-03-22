@extends('layouts.app')
@section('content')

<div class="main-content app-content">
    <div class="container-fluid">
        <!-- Page Header -->
        <div class="flex items-center justify-between page-header-breadcrumb flex-wrap gap-2">
            <div>
                <h1 class="page-title font-medium text-lg mb-0">العملاء</h1>
            </div>
            <div class="btn-list">
                <div class="flex gap-2 flex-wrap">
                    <div class="ti-btn-list">
                        <a href="{{ route('admin.users.create') }}" class="ti-btn ti-btn-primary btn-wave me-0 waves-effect waves-light"> 
                            <i class="ri-add-line align-middle leading-none"></i> 
                            إضافة عميل
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <!-- Page Header Close -->
        <!-- Start::row-1 -->
        <div class="grid grid-cols-12 gap-6">
            <div class="col-span-12">
                <div class="box">
                    <div class="box-header"><h5 class="box-title">جميع العملاء</h5></div>
                    <div class="box-body">
                        <div class="table-responsive">
                            <table class="ti-custom-table ti-custom-table-head !border border-defaultborder dark:border-defaultborder/10">
                                <thead>
                                    <tr class="border-b border-defaultborder dark:border-defaultborder/10">
                                        <th scope="col" class="text-start border-e border-defaultborder dark:border-defaultborder/10">الإسم الكامل</th>
                                        <th scope="col" class="text-start border-e border-defaultborder dark:border-defaultborder/10">رقم الهاتف</th>
                                        <th scope="col" class="text-start border-e border-defaultborder dark:border-defaultborder/10">الإيميل</th>
                                        <th scope="col" class="text-start border-e border-defaultborder dark:border-defaultborder/10">عدد الطلبات</th>
                                        <th scope="col" class="text-start border-e border-defaultborder dark:border-defaultborder/10">الحالة</th>
                                        <th scope="col" class="text-start border-e border-defaultborder dark:border-defaultborder/10">أنشئ بتاريخ</th>
                                        <th scope="col" class="text-start border-e border-defaultborder dark:border-defaultborder/10">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($users as $item)
                                        <tr class="border-b border-defaultborder dark:border-defaultborder/10">
                                            <th scope="row" class="border-e border-defaultborder dark:border-defaultborder/10">
                                                <a class="underline text-primary" href="{{ route('admin.users.edit', $item->id) }}">
                                                    {{ $item->name }}
                                                </a>
                                            </th>
                                            <td class="border-e border-defaultborder dark:border-defaultborder/10">{{ $item->phone }}</td>
                                            <td class="border-e border-defaultborder dark:border-defaultborder/10">{{ $item->email }}</td>
                                            <td class="border-e border-defaultborder dark:border-defaultborder/10">{{ $item->email }}</td>
                                            <td class="border-e border-defaultborder dark:border-defaultborder/10">
                                                @if ($item->active)
                                                    <span class="badge bg-success/10 text-success">شغال</span>
                                                @else
                                                    <span class="badge bg-danger/10 text-danger">متوقف</span>
                                                @endif
                                            </td>
                                            <td class="border-e border-defaultborder dark:border-defaultborder/10">
                                                <div>{{ $item->created_at->format('Y/m/d') . ' ' . $item->created_at->isoFormat('h:mm a') }}</div>
                                            </td>
                                            <td class="border-e border-defaultborder dark:border-defaultborder/10">
                                                <div class="hstack gap-2 flex-wrap">
                                                    <a href="{{ route('admin.users.edit', $item->id) }}" class="text-info text-[.875rem] leading-none me-2"><i class="ri-edit-line"></i></a>
                                                    <a href="javascript:void(0)" data-value="{{$item->id}}" class="delete_item text-danger text-[.875rem] leading-none"><i class="ri-delete-bin-5-line"></i></a>
                                                    <form id="destroy-form" action="{{ route('admin.users.destroy', $item->id) }}" method="POST" style="display: none;">
                                                    <input name="_method" type="hidden" value="delete" />
                                                        <input type="hidden" name="_token" value="'.csrf_token().'" />
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr class="text-center">
                                            <td colspan="7">لايوجد أي نتائج</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        
                    </div>
                </div>
            </div>
        </div>
        <!-- End::row-1 -->
   
    </div>
</div>


@endsection