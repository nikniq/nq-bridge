@extends('layouts.app')
@section('title', 'Play bridge')
@section('content')
<main>
    <header class="hero"><div><div class="eyebrow">A seat is always open</div><h1>Play a hand.<br>Stay for the score.</h1><p>Enjoy a relaxed bridge practice deal right in your browser. No account needed to play. Sign in when you want to keep a record of your results.</p></div><a class="button lime" href="#table" id="new-deal">↻ &nbsp; New deal</a></header>
    <section id="table" class="table" aria-label="Bridge card table">
        <div class="table-head"><span>♠ &nbsp; PRACTICE TABLE</span><span id="trump-label">TRUMP · ♠ SPADES</span></div>
        <div class="seat opponent" id="north"><strong>North · dummy</strong><div class="backs"></div></div>
        <div class="center"><div class="playing" id="trick"></div><div class="scorebox" id="trick-count">Your side 0 · Opponents 0 tricks</div></div>
        <div class="seat opponent" id="west"><strong>West</strong><div class="backs"></div></div>
        <div class="seat opponent" id="east"><strong>East</strong><div class="backs"></div></div>
        <div class="seat opponent" id="south"><strong>You · South</strong></div>
    </section>
    <div class="play-area"><div id="game-status" class="status" aria-live="polite">Choose a card to lead. Follow suit when you can.</div><button type="button" class="button light" id="restart">Deal again</button></div>
    <div class="hand" id="hand" aria-label="Your hand"></div>
    <section class="below">
        <div class="panel"><span class="eyebrow">Save this result</span><h2>Keep your scorecard</h2>
        @auth
            <p>Enter your contract result below. Your score will be saved privately to your account.</p>
            @if($errors->any())<div class="errors">{{ $errors->first() }}</div>@endif
            <form method="post" action="{{ route('scores.store') }}">@csrf
                <div class="form-grid"><div class="field"><label for="contract">Contract</label><input id="contract" name="contract" placeholder="3NT" maxlength="8" required></div><div class="field"><label for="declarer">Declarer</label><select id="declarer" name="declarer"><option>South</option><option>North</option><option>East</option><option>West</option></select></div></div>
                <div class="form-grid"><div class="field"><label for="result">Tricks taken</label><input id="result" name="result" type="number" min="0" max="13" value="0" required></div><div class="field"><label for="points">Score (points)</label><input id="points" name="points" type="number" min="-7600" max="7600" value="0" required></div></div>
                <div class="form-grid"><div class="field"><label for="played_at">Date played</label><input id="played_at" name="played_at" type="date" value="{{ now()->toDateString() }}" required></div><div class="field"><label for="notes">Notes <span class="subtle">(optional)</span></label><input id="notes" name="notes" maxlength="500" placeholder="Table, partner, or thoughts"></div></div>
                <button type="submit">Save score</button>
            </form>
        @else
            <p>Create an account to save your contracts, results, and notes in one place. You can keep playing as a guest.</p><a class="button" href="{{ route('register') }}">Create a free account</a> <a class="button light" href="{{ route('login') }}">Log in</a>
        @endauth
        </div>
        <div class="panel"><span class="eyebrow">Your recent record</span><h2>Score history</h2>
        @auth @if($scores->isEmpty())<p>Your scorecard is ready. Save your first result above.</p>@else
            <table class="history"><thead><tr><th>Date</th><th>Contract</th><th>By</th><th>Tricks</th><th>Points</th></tr></thead><tbody>@foreach($scores as $score)<tr><td>{{ $score->played_at->format('M j, Y') }}</td><td>{{ $score->contract }}</td><td>{{ $score->declarer }}</td><td>{{ $score->result }}</td><td>{{ $score->points > 0 ? '+' : '' }}{{ $score->points }}</td></tr>@endforeach</tbody></table>
        @endif @else<p>Log in to see your saved results here. Guest deals are not stored and are free to play again any time.</p><a href="{{ route('login') }}">Log in to view scores →</a>@endauth
        </div>
    </section>
</main>
@endsection
@push('scripts')
<script>
(() => {
 const suits=['♣','♦','♥','♠'], ranks=['2','3','4','5','6','7','8','9','10','J','Q','K','A'], order={}; ranks.forEach((r,i)=>order[r]=i);
 const seats=['South','West','North','East'], hands={}, trick=[], handEl=document.querySelector('#hand'), trickEl=document.querySelector('#trick'), statusEl=document.querySelector('#game-status');
 let turn=0, leader=0, tricksSouth=0, tricksOpp=0, over=false;
 const red=s=>s==='♥'||s==='♦';
 function deal(){let deck=suits.flatMap(s=>ranks.map((r,i)=>({s,r,v:i})));for(let i=deck.length-1;i>0;i--){let j=Math.floor(Math.random()*(i+1));[deck[i],deck[j]]=[deck[j],deck[i]]}seats.forEach((s,i)=>hands[s]=deck.slice(i*13,(i+1)*13).sort((a,b)=>suits.indexOf(a.s)-suits.indexOf(b.s)||a.v-b.v));trick.length=0;turn=leader=0;tricksSouth=tricksOpp=0;over=false;render();statusEl.textContent='Choose a card to lead. Follow suit when you can.';document.querySelector('#result')?.setAttribute('value','0')}
 function render(){handEl.innerHTML='';hands.South.forEach((c,i)=>{let b=document.createElement('button');b.type='button';b.className=red(c.s)?'red':'';b.textContent=c.r+c.s;b.setAttribute('aria-label',c.r+' '+c.s);b.disabled=over||turn!==0;b.onclick=()=>play(0,i);handEl.appendChild(b)});trickEl.innerHTML='';trick.forEach(t=>{let d=document.createElement('div');d.className='played-card '+(red(t.card.s)?'red':'');d.innerHTML='<span>'+t.card.r+'</span><span>'+t.card.s+'</span>';trickEl.appendChild(d)});document.querySelector('#trick-count').textContent=`Your side ${tricksSouth} · Opponents ${tricksOpp} tricks`;['North','West','East'].forEach(s=>{document.querySelector('#'+s.toLowerCase()+' .backs').innerHTML='<i class="card-back"></i>'.repeat(hands[s].length)})}
 function play(seat,idx){if(over)return;let player=seats[seat], card=hands[player][idx];if(seat===0&&trick.length){let leadSuit=trick[0].card.s;if(hands.South.some(c=>c.s===leadSuit)&&card.s!==leadSuit){statusEl.textContent='You have a card in the suit led; please follow suit.';return}}hands[player].splice(idx,1);trick.push({seat,card});render();if(trick.length<4){turn=(seat+1)%4;if(turn!==0){let suit=trick[0].card.s, legal=hands[seats[turn]].map((c,i)=>({c,i})).filter(x=>!hands[seats[turn]].some(y=>y.s===suit)||x.c.s===suit);setTimeout(()=>play(turn,legal[Math.floor(Math.random()*legal.length)].i),350)}else statusEl.textContent='Your turn — follow the suit led if possible.'}else setTimeout(resolveTrick,450)}
 function resolveTrick(){let leadSuit=trick[0].card.s,winner=trick.reduce((best,t)=>{let a=t.card.s==='♠'?100+t.card.v:(t.card.s===leadSuit?t.card.v:-1),b=best.card.s==='♠'?100+best.card.v:(best.card.s===leadSuit?best.card.v:-1);return a>b?t:best}).seat; if(winner===0||winner===2)tricksSouth++;else tricksOpp++;leader=winner;turn=winner;trick.length=0;if(hands.South.length===0){over=true;statusEl.textContent=`Deal complete. Your side took ${tricksSouth} tricks; opponents took ${tricksOpp}.`;let result=document.querySelector('#result');if(result)result.value=tricksSouth;document.querySelector('#contract')?.focus()}else statusEl.textContent=seats[winner]+' won the trick and leads.';render();if(!over&&turn!==0){let i=Math.floor(Math.random()*hands[seats[turn]].length);setTimeout(()=>play(turn,i),350)}}
 document.querySelector('#new-deal').onclick=e=>{e.preventDefault();deal();document.querySelector('#table').scrollIntoView({behavior:'smooth'})};document.querySelector('#restart').onclick=deal;deal();
})();
</script>
@endpush
