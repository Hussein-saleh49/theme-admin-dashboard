@extends('admin.master')
@section('subtitle', __('keywords.messages'))
@section('content')
    <!-- simple table -->
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12">
                <h2 class="h5 page-title">{{ __('keywords.messages') }}</h2>
                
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
                                        <th width="15%">{{ __('keywords.email') }}</th>
                                        <th width="10%">{{ __('keywords.subject') }}</th>
                                        <th width="20%">{{ __('keywords.message') }}</th>
                                        <th width= "15%">{{ __('keywords.actions') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if ($messages->count() > 0)
                                        @foreach ($messages as $message)
                                            <tr>
                                                <td>{{ $messages->firstitem() + $loop->index }}</td>
                                                <td>{{ $message->name }}</td>
                                                <td>{{ $message->email }}</td>
                                                <td>{{ $message->subject}}</td>
                                                <td>{{ $message->message}}</td>
                                                
                                                <td>

                                                   <x-action-button href="{{ route('admin.messages.show',$message) }}" type="show"></x-action-button>
                                                   <x-delete-button href="{{ route('admin.messages.destroy',$message) }}" recordId="{{ $message->id }}"></x-delete-button>
                                                    
                                                </td>
                                                

                                            </tr>
                                        @endforeach
                                    @else
                                       <x-empty-alert></x-empty-alert>
                                    @endif


                                </tbody>
                            </table>
                            {{ $messages->links() }}

                        </div>
                    </div> <!-- simple table -->

                </div> <!-- .col-12 -->
            </div> <!-- .row -->
        </div> <!-- .container-fluid -->
    </div>
    
    @endsection
