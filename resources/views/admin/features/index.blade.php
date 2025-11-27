@extends('admin.master')
@section('subtitle', __('keywords.features'))
@section('content')
    <!-- simple table -->
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12">
                <h2 class="h5 page-title">{{ __('keywords.features') }}</h2>
                <div class="d-flex justify-content-end mb-3">
                   <x-action-button href="{{ route('admin.features.create') }}" type="create"></x-action-button>
                </div>

                <div class="row">
                    <!-- simple table -->

                  @if (session("status"))
                                <div class="alert alert-success">{{ session("status") }}</div>
                            @endif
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
                                    @if ($features->count() > 0)
                                        @foreach ($features as $feature)
                                            <tr>
                                                <td>{{ $features->firstitem() + $loop->index }}</td>
                                                <td>{{ $feature->title }}</td>
                                                <td>
                                                   {{ $feature->icon }} 
                                                </td>

                                                <td>
                                                   <x-action-button href="{{ route('admin.features.edit',$feature) }}" type="edit"></x-action-button>
                                                   <x-action-button href="{{ route('admin.features.show',$feature) }}" type="show"></x-action-button>
                                                   <x-delete-button href="{{ route('admin.features.destroy',$feature) }}" recordId="{{ $feature->id }}"></x-delete-button>
                                                    
                                                </td>
                                                

                                            </tr>
                                        @endforeach
                                    @else
                                       <x-empty-alert></x-empty-alert>
                                    @endif


                                </tbody>
                            </table>
                            {{ $features->links() }}

                        </div>
                    </div> <!-- simple table -->

                </div> <!-- .col-12 -->
            </div> <!-- .row -->
        </div> <!-- .container-fluid -->
    </div>
    
    @endsection
