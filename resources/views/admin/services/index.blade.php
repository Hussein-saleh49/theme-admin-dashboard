@extends('admin.master')
@section('subtitle', __('keywords.services'))
@section('content')
    <!-- simple table -->
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12">
                <h2 class="h5 page-title">{{ __('keywords.services') }}</h2>
                <div class="d-flex justify-content-end mb-3">
                   <x-action-button href="{{ route('admin.services.create') }}" type="create"></x-action-button>
                </div>

                <div class="row">
                    <!-- simple table -->

                    <x-auth-session-status class="mb-4" :status="session('status')" />
                    <div class="card shadow">
                        <div class="card-body">
                            <table class="table table-bordless" style="table-layout: fixed; width: 100%;">
                                <thead>
                                    <tr>

                                        <th width="5%">#</th>
                                        <th width="70%">{{ __('keywords.title') }}</th>
                                        <th width="10%">{{ __('keywords.icon') }}</th>
                                        <th width= "15%">{{ __('keywords.actions') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if ($services->count() > 0)
                                        @foreach ($services as $service)
                                            <tr>
                                                <td>{{ $services->firstitem() + $loop->index }}</td>
                                                <td>{{ $service->title }}</td>
                                                <td>
                                                    {{ $service->icon }} 
                                                </td>

                                                <td>
                                                   <x-action-button href="{{ route('admin.services.edit',$service) }}" type="edit"></x-action-button>
                                                   <x-action-button href="{{ route('admin.services.show',$service) }}" type="show"></x-action-button>
                                                   <x-delete-button href="{{ route('admin.services.destroy',$service) }}" recordId="{{ $service->id }}"></x-delete-button>
                                                    
                                                </td>
                                                

                                            </tr>
                                        @endforeach
                                    @else
                                       <x-empty-alert></x-empty-alert>
                                    @endif


                                </tbody>
                            </table>
                            {{ $services->links() }}

                        </div>
                    </div> <!-- simple table -->

                </div> <!-- .col-12 -->
            </div> <!-- .row -->
        </div> <!-- .container-fluid -->
    </div>
    
    @endsection
