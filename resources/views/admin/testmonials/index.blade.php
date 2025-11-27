@extends('admin.master')
@section('subtitle', __('keywords.testmonials'))
@section('content')
    <!-- simple table -->
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12">
                <h2 class="h5 page-title">{{ __('keywords.testmonials') }}</h2>
                <div class="d-flex justify-content-end mb-3">
                   <x-action-button href="{{ route('admin.testmonials.create') }}" type="create"></x-action-button>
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
                                        <th width="10%">{{ __('keywords.name') }}</th>
                                        <th width="10%">{{ __('keywords.position') }}</th>
                                        <th width="20%">{{ __('keywords.description') }}</th>
                                        <th width="10%">{{ __('image') }}</th>
                                        <th width= "15%">{{ __('keywords.actions') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if ($testmonials->count() > 0)
                                        @foreach ($testmonials as $testmonial)
                                            <tr>
                                                <td>{{ $testmonials->firstitem() + $loop->index }}</td>
                                                <td>{{ $testmonial->name }}</td>
                                                <td>{{ $testmonial->position}}</td>
                                                <td>{{ $testmonial->description }}</td>
                                                <td>
                                                  <img src="{{ asset('storage/testmonials/' . $testmonial->image) }}" width="50px" alt="image">

                                                </td>
                                               

                                                <td>
                                                   <x-action-button href="{{ route('admin.testmonials.edit',$testmonial) }}" type="edit"></x-action-button>
                                                   <x-action-button href="{{ route('admin.testmonials.show',$testmonial) }}" type="show"></x-action-button>
                                                   <x-delete-button href="{{ route('admin.testmonials.destroy',$testmonial) }}" recordId="{{ $testmonial->id }}"></x-delete-button>
                                                    
                                                </td>
                                                

                                            </tr>
                                        @endforeach
                                    @else
                                       <x-empty-alert></x-empty-alert>
                                    @endif


                                </tbody>
                            </table>
                            {{ $testmonials->links() }}

                        </div>
                    </div> <!-- simple table -->

                </div> <!-- .col-12 -->
            </div> <!-- .row -->
        </div> <!-- .container-fluid -->
    </div>
    
    @endsection
