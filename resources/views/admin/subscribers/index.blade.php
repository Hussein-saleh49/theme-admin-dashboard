@extends('admin.master')
@section('subtitle', __('keywords.subscribers'))
@section('content')
    <!-- simple table -->
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12">
                <h2 class="h5 page-title">{{ __('keywords.subscribers') }}</h2>
                
                <div class="row">
                    <!-- simple table -->

                    <x-auth-session-status class="mb-4" :status="session('status')" />
                    <div class="card shadow">
                        <div class="card-body">
                            <table class="table table-bordless" style="table-layout: fixed; width: 100%;">
                                <thead>
                                    <tr>

                                        <th width="5%">#</th>
                                      
                                        <th width="15%">{{ __('keywords.email') }}</th>

                                        <th width= "15%">{{ __('keywords.actions') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if ($subscribers->count() > 0)
                                        @foreach ($subscribers as $subscriber)
                                            <tr>
                                                <td>{{ $subscribers->firstitem() + $loop->index }}</td>
                                              
                                                <td>{{ $subscriber->email }}</td>
                                                
                                                <td>

                                                   
                                                   <x-delete-button href="{{ route('admin.subscribers.destroy',$subscriber) }}" recordId="{{ $subscriber->id }}"></x-delete-button>
                                                    
                                                </td>
                                                

                                            </tr>
                                        @endforeach
                                    @else
                                       <x-empty-alert></x-empty-alert>
                                    @endif


                                </tbody>
                            </table>
                            {{ $subscribers->links() }}

                        </div>
                    </div> <!-- simple table -->

                </div> <!-- .col-12 -->
            </div> <!-- .row -->
        </div> <!-- .container-fluid -->
    </div>
    
    @endsection
