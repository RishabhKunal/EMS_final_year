@extends('layouts.admin')

@section('title')
  {{ __('AI Chat') }}
@endsection

@section('header')
  <div class="d-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0">{{ __('AI Chat') }}</h1>
    <form action="{{ route('chat.clear') }}" method="post">
      @csrf
      <button type="submit" class="btn btn-outline-secondary">
        <i class="fas fa-trash-alt"></i>
        <span class="ps-1">{{ __('Clear Chat') }}</span>
      </button>
    </form>
  </div>
@endsection

@section('content')
  <section class="row">
    <div class="col-12">
      <div class="card flex-fill">
        <div class="card-header">
          <h5 class="card-title mb-0">{{ __('General AI Assistant') }}</h5>
        </div>
        <div class="card-body">
          @if ($errors->has('message'))
            <div class="alert alert-danger">
              {{ $errors->first('message') }}
            </div>
          @endif

          <div class="border rounded p-3 mb-3" style="min-height: 360px; max-height: 520px; overflow-y: auto;">
            @forelse ($messages as $message)
              <div class="mb-3">
                <div class="small text-muted mb-1">
                  {{ $message['role'] === 'user' ? __('You') : __('AI Assistant') }}
                </div>
                <div class="p-3 rounded {{ $message['role'] === 'user' ? 'bg-light border' : 'bg-body-secondary border' }}">
                  {!! nl2br(e($message['content'])) !!}
                </div>
              </div>
            @empty
              <div class="text-muted">
                {{ __('Start a conversation. Your messages stay in the current session.') }}
              </div>
            @endforelse
          </div>

          <form action="{{ route('chat.store') }}" method="post">
            @csrf
            <div class="mb-3">
              <label for="message" class="form-label">{{ __('Message') }}</label>
              <textarea name="message" id="message" rows="4" class="form-control" placeholder="{{ __('Ask anything...') }}" required>{{ old('message') }}</textarea>
            </div>
            <button type="submit" class="btn btn-primary">
              <i class="fas fa-paper-plane"></i>
              <span class="ps-1">{{ __('Send') }}</span>
            </button>
          </form>
        </div>
      </div>
    </div>
  </section>
@endsection
