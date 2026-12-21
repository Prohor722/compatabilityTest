@extends('game.user1.user1_layout')

@section('user1-contents')
    <div class="panel add-ques-section">
        <div>
            <h2>Add your own question</h2>
            <p class="sub">Ask what you really want to know.
                <i>
                    <strong>{{ $partnerName }}</strong>
                </i>
                can add some too when they join.
            </p>
        </div>

        <form id="fQ" action="{{ route('questions.store') }}" method="POST" novalidate>
            @csrf

            <!-- Hidden values -->
            <input type="hidden" id="game_id" value="{{ session('gameId') }}">
            <input type="hidden" id="player_id" value="{{ session('player_id') }}">

            <div class="addrow">
                <div class="field">
                    <label for="qin">Your question</label>
                    <input type="text" id="qin" maxlength="140" autocomplete="off"
                        placeholder="Do you want a dog someday?">
                </div>

                <button onclick="addQuestion()" class="btn primary" type="button">
                    Add
                </button>
            </div>

            <p class="warn" id="warn" aria-live="polite"></p>
            <p class="err" id="err" role="alert"></p>
        </form>

        <div>
            @if (count($questions) > 0)
                <p class="count" id="qcount">{{ count($questions) }} question's added</p>
            @endif
            <div id="qlist" style="margin-top:8px">
                <ul class="qs">
                    @foreach ($questions as $question)
                        <li>
                            <span>{{ $question }}</span>
                            <button class="rm" data-act="rmq" data-i="0"
                                aria-label="Remove question: {{ $question }}">×
                            </button>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
        <label class="switch" for="maybe">
            <input type="checkbox" id="maybe" checked="">
            <span>
                <b>Add a Maybe option to every question</b>
                <small>You will both see Yes, Maybe and No.</small>
            </span>
        </label>
        <div class="btns">
            <a href="{{ route('game.step_1') }}">
                <button class="btn ghost" data-act="toNames">Back</button>
            </a>
            <a href="{{ route('game.step_3') }}">
                <button class="btn primary" data-act="toCount">Continue</button>
            </a>
        </div>
    </div>
@endsection
