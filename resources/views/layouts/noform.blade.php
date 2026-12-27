@extends('layouts.base')

@section('PageTittle')
    @isset($pageTittle)
        {{ $pageTittle }}
    @else
        Form
    @endisset
@endsection

@section('CustomActions')

@endsection

@section('BaseBody')
<!-- Page header -->
<div class="page-header d-print-none text-white">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <!-- Page pre-title -->
                <div class="page-pretitle">
                    @yield('CustomPreTittle')
                </div>
                <h2 class="page-title">
                    @yield('CustomTittle')
                </h2>
            </div>
            @hasSection('CustomActions')
            <div class="col-auto ms-auto d-print-none">
                <div class="btn-list">
                    @yield('CustomActions')
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Page body -->
<div class="page-body">
    <div class="container-xl">
        <div class="row row-deck row-cards">
            <div class="col-12">
                <div class="card">
                    <div class="card-body border-bottom py-3">
                        @include('parts.messages')
                        
                        @yield('CustomBody')
                    </div>
                </div>
            </div>
            <div class="col-12">
                <div class="card">
                    @hasSection('CustomPart')
                        @yield('CustomPart')
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection