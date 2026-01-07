@extends('layouts.mz')

@section('content')
  <nav class="nav-wrapper blue lighten-2">
      <ul id="nav-mobile" class="left">
        <a href="/vue" class="valign-wrapper" style="height: 64px;"><i class="material-icons">keyboard_arrow_left</i></a>
      </ul>
    <a href="#" class="brand-logo center">Logo</a>
  </nav>
  <section>
    <div class="top center">
      <div class="image-container circle valign-wrapper">
        <img src="{{ asset($user['profile_picture']) }}" class="materialboxed circle">
      </div>
        <h4 class="center">{{ $user['name'] }}</h4>
        @if (!Auth::check() || (!$self && $friendship == null))
          <button 
            id="add-friend" 
            data-id="{{ $user['id'] }}" 
            class="waves-effect waves-light blue btn">
            <i class="material-icons">add</i>&nbsp;&nbsp;
            <span>Add Friend</span>
          </button>
        @elseif($friendship == 'accepted' && Auth::check())
          <button 
            id="remove-friend" 
            data-id="{{ $user['id'] }}" 
            class="waves-effect grey lighten-3 btn grey-text text-darken-2">
            <i class="material-icons">delete</i>&nbsp;&nbsp;
            <span>Remove Friend</span>
          </button>
        @elseif($friendship == 'pending' && Auth::check())
          <button 
            id="cancel-request" 
            data-id="{{ $user['id'] }}" 
            class="btn waves-effect blue">
            <i class="material-icons">close</i>&nbsp;&nbsp;
            <span>Cancel request</span>
          </button>
        @endif
    </div>
    <div class="friends">
      <h4 class="center head"><span>
        &nbsp;&nbsp;Friends
        <span class="badge blue white-text">&nbsp;{{ count($friends) }}</span>&nbsp;&nbsp;
      </span></h4>
      <div class="row">
        @foreach ($friends as $friend)
          <div class="col s4 l3 xl2">
            <a href="/profile/{{ $friend['id'] }}" class="black-text"><div class="card">
              <div class="card-image">
                <img src="{{ asset($friend['profile_picture']) }}" class="img-responsive">
              </div>
              <div class="card-content">
                <span class="card-title">{{ $friend['name'] }}</span>
              </div>
            </div></a>
          </div>
        @endforeach
      </div>
    </div>
  </section>
@endsection

@section('styles')
  <link rel="stylesheet" href="{{ asset('css/profile.css') }}">
@endsection

@section('scripts')
  <script src="{{ asset('js/profile.js') }}"></script>
@endsection