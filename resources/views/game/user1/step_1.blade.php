@extends('game.user1.user1_layout')

@section('user1-contents')
    
        <div class="panel">
            <div>
                <h2>Who is playing?</h2>
                <p class="sub">Two partners, no more. Your partner can adjust their name when they join.</p>
            </div>
            <form id="fNames" action="{{ route('game.step_1.post') }}" method="POST">
                @csrf
                <div style="display:flex;flex-direction:column;gap:16px">
                    <div class="field"><label for="n1">Your name</label>
                        <input type="text" id="n1" name="player1_name" maxlength="24" autocomplete="off" value="">
                    </div>
    
                    @error('player1_name')
                        <p class="err" role="alert">{{ $message }}</p>
                    @enderror

                    <div class="field"><label for="n2">Your partner's name</label>
                        <input type="text" id="n2" name="player2_name" maxlength="24" autocomplete="off" value="">
                    </div>
    
                    @error('player2_name')
                        <p class="err" role="alert">{{ $message }}</p>
                    @enderror

                    <p class="err" id="err" role="alert"></p>
                    <div class="btns">
                        <button class="btn ghost" type="button" data-act="home">Back</button>
                        {{-- <a href="{{ route('game.step_2') }}"> --}}
                            {{-- </a> --}}
                        <button class="btn primary" type="submit">Continue</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

@endsection
